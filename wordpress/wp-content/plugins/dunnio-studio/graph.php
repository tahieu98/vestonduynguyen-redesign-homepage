<?php
defined('ABSPATH') || exit;

function dn_public_posts($type,$extra=[]) {
    $args=['post_type'=>$type,'numberposts'=>-1,'post_status'=>'publish','has_password'=>false,'orderby'=>'ID','order'=>'ASC'];
    if ($type==='product') $args['tax_query']=[['taxonomy'=>'product_visibility','field'=>'slug','terms'=>['exclude-from-catalog'],'operator'=>'NOT IN']];
    return get_posts(array_replace($args,$extra));
}
function dn_graph_key($obj) {
    return $obj instanceof WP_Term?$obj->taxonomy.':'.$obj->term_id:$obj->post_type.':'.$obj->ID;
}
function dn_safe_entity($obj) {
    if ($obj instanceof WP_Term) return in_array($obj->taxonomy,['product_cat','category'],true);
    if (!$obj instanceof WP_Post || !in_array($obj->post_type,['post','product'],true) || $obj->post_status!=='publish' || $obj->post_password!=='') return false;
    return $obj->post_type!=='product' || !has_term('exclude-from-catalog','product_visibility',$obj);
}
function dn_entity_lookup($key) {
    [$type,$id]=explode(':',$key,2);
    $o=in_array($type,['category','product_cat'],true)?get_term((int)$id,$type):get_post((int)$id);
    return dn_safe_entity($o) && dn_graph_key($o)===$key?$o:null;
}
function dn_topics($obj) {
    $settings=dn_meta($obj,'_dn_topics');
    $intent=$settings['intent']??'';
    $kind=$obj->taxonomy??$obj->post_type;
    $edges=[];
    if (in_array($kind,['post','category'],true)) {
        $links=$settings;
        if ($kind==='post' && empty($links['terms']) && empty($links['products'])) {
            $cat=dn_primary_term($obj->ID,'category');
            if ($cat) $links=dn_meta($cat,'_dn_topics');
        }
        foreach ($links['terms']??[] as $id) $edges[]='product_cat:'.$id;
        foreach ($links['products']??[] as $id) $edges[]='product:'.$id;
    }
    return ['intent'=>$intent?:($kind==='product'?'shop':($kind==='product_cat'?'compare':'learn')),'links'=>$edges];
}
function dn_entity_record($obj) {
    $key=dn_graph_key($obj);
    $type=$obj->taxonomy??$obj->post_type;
    $name=wp_specialchars_decode($obj->name??$obj->post_title,ENT_QUOTES);
    $text=$obj->description??($obj->post_excerpt.' '.strip_shortcodes($obj->post_content));
    $parents=[];
    $labels=[];
    if ($obj instanceof WP_Term) {
        if ($obj->parent) $parents[]=$type.':'.$obj->parent;
    } else {
        $terms=get_the_terms($obj,$type==='product'?'product_cat':'category')?:[];
        foreach ($terms as $term) {
            $parents[]=dn_graph_key($term);
            $labels[]=wp_specialchars_decode($term->name,ENT_QUOTES);
        }
        if ($type==='product') $labels[]=get_post_meta($obj->ID,'_sku',true);
    }
    $text=trim(preg_replace('/\s+/u',' ',wp_strip_all_tags(str_replace('<',' <',$text))));
    $record=compact('key','type','name','parents','labels')+['url'=>dn_object_url($obj),'text'=>mb_substr($text,0,1200)]+dn_topics($obj);
    $record['hash']=hash('sha256',wp_json_encode($record));
    return $record;
}
function dn_graph_feed() {
    $rows=[];
    foreach(['product','post'] as $type) {
        foreach(dn_public_posts($type) as $post) {
            $r=dn_entity_record($post);
            $rows[$r['key']]=$r;
            foreach($r['parents'] as $parent) {
                while ($parent && !isset($rows[$parent]) && ($term=dn_entity_lookup($parent))) {
                    $rows[$parent]=dn_entity_record($term);
                    $parent=$rows[$parent]['parents'][0]??null;
                }
            }
        }
    }
    ksort($rows);
    foreach ($rows as &$row) $row['links']=array_values(array_intersect($row['links'],array_keys($rows)));
    return $rows;
}
// A stale embedding must never expose an unpublished record or an outdated link.
function dn_matches($record,$records=null) {
    $index=get_option('dn_embedding_snapshot',[]);
    $key=$record['key'];
    if (($index['hashes'][$key]??'')!==$record['hash']) return [];
    $matches=[];
    foreach($index['edges'][$key]??[] as $to=>$similarity) {
        $target=$records[$to]??null;
        if ($records===null && ($obj=dn_entity_lookup($to))) $target=dn_entity_record($obj);
        if ($target && $target['hash']===($index['hashes'][$to]??'')) $matches[$to]=$similarity;
    }
    return $matches;
}
function dn_related($object) {
    if (!dn_safe_entity($object)) return [];
    $record=dn_entity_record($object);
    $links=[];
    if (in_array($record['type'],['product','product_cat'],true)) {
        foreach (dn_public_posts('post',['orderby'=>'date','order'=>'DESC']) as $article) {
            if (in_array($record['key'],dn_topics($article)['links'],true)) $links[dn_graph_key($article)]=$article;
            if (count($links)>=3) break;
        }
    }
    foreach (array_merge($record['links'],array_keys(dn_matches($record))) as $key) {
        if (($target=dn_entity_lookup($key))) $links[$key]=$target;
        if (count($links)>=5) break;
    }
    return $links;
}
function dn_semantic_sitemap() {
    $rows=dn_graph_feed();
    $index=get_option('dn_embedding_snapshot',[]);
    $graph=[];
    $stale=count($rows)!==count($index['hashes']??[]);
    foreach($rows as $key=>$row) {
        $stale=$stale || ($index['hashes'][$key]??null)!==$row['hash'];
        $node=['@id'=>$row['url'].'#entity','@type'=>['category'=>'CollectionPage','product_cat'=>'CollectionPage','product'=>'Product','post'=>'BlogPosting'][$row['type']],
            'name'=>$row['name'],'url'=>$row['url'],'identifier'=>$key,'dn:intent'=>$row['intent']];
        foreach ($row['parents'] as $parent) if (isset($rows[$parent])) $node[$row['type']==='product'?'category':'isPartOf'][]=['@id'=>$rows[$parent]['url'].'#entity'];
        foreach ($row['links'] as $link) $node['about'][]=['@id'=>$rows[$link]['url'].'#entity'];
        foreach (dn_matches($row,$rows) as $to=>$score) {
            $node['dn:similar'][]=['dn:target'=>['@id'=>$rows[$to]['url'].'#entity'],'dn:cosine'=>$score];
        }
        $graph[]=$node;
    }
    return ['@context'=>['@vocab'=>'https://schema.org/','dn'=>home_url('/').'#vocab-'],'@id'=>home_url('/semantic-sitemap.json'),
        '@type'=>'Dataset','name'=>'Duy Nguyễn · Bản đồ nội dung','dn:model'=>$index['model']??'','dn:indexedAt'=>$index['created']??'',
        'dn:needsRefresh'=>$stale,'@graph'=>$graph];
}
add_action('template_redirect',function(){
    global $wp;
    if ($wp->request==='sitemap.xml') {
        wp_safe_redirect(home_url('/wp-sitemap.xml'),301);
        exit;
    }
    if (trim($wp->request??'','/')!=='semantic-sitemap.json') return;
    if (!get_option('blog_public') && wp_get_environment_type()!=='local' && !current_user_can('manage_options')) return;
    status_header(200);
    nocache_headers();
    header('Content-Type: application/ld+json; charset=UTF-8');
    header('X-Robots-Tag: noindex');
    echo wp_json_encode(dn_semantic_sitemap(),JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE);
    exit;
},0);
