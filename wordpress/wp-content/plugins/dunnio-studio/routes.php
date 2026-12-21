<?php
defined('ABSPATH') || exit;

function dn_landing($term) {
    return $term instanceof WP_Term && $term->taxonomy==='product_cat' && !$term->parent &&
        in_array($term->slug,['san-pham-may-do','vai-phu-kien-vai'],true);
}
function dn_ancestors($term) {
    $terms=[];
    foreach (array_reverse(get_ancestors($term->term_id,$term->taxonomy,'taxonomy')) as $id) {
        $parent=get_term($id,$term->taxonomy);
        if ($parent instanceof WP_Term) $terms[]=$parent;
    }
    return $terms;
}
function dn_primary_term($id,$taxonomy='product_cat') {
    $terms=get_the_terms($id,$taxonomy);
    if (!$terms || is_wp_error($terms)) return null;
    $primary=dn_meta(get_post($id),'_dn_topics')['primary']??0;
    foreach ($terms as $term) if ($primary===$term->term_id) return $term;
    usort($terms,fn($a,$b)=>count(dn_ancestors($b))<=>count(dn_ancestors($a)) ?: $a->term_id<=>$b->term_id);
    return $terms[0];
}
// Only register unambiguous published slugs. Never install a catch-all rewrite.
function dn_routes() {
    global $wpdb;
    static $map=null,$version='';
    $stamp=wp_cache_get_last_changed('posts').wp_cache_get_last_changed('terms');
    if ($map!==null && $version===$stamp) return $map;
    $version=$stamp;
    $reserved=['wp-admin','wp-json','wp-login.php','wp-content','wp-includes','wp-sitemap.xml','sitemap.xml','semantic-sitemap.json','robots.txt','feed','embed','trackback','author','search','page','tag','category','mau','nhom-mau','product','product-category','product-tag','cart','shop','checkout','my-account','mac-dep','tin-tuc'];
    foreach (get_post_types(['public'=>true],'objects') as $pt) {
        if (!empty($pt->rewrite['slug'])) $reserved[]=explode('/',trim($pt->rewrite['slug'],'/'))[0];
    }
    $map=['category'=>[],'product'=>[],'legacy'=>[]];
    $taken=array_fill_keys($reserved,true);
    foreach ($wpdb->get_col("SELECT post_name FROM $wpdb->posts WHERE post_type IN ('page','post','attachment') AND post_status IN ('publish','private','inherit','future')") as $slug) $taken[$slug]=true;
    foreach(get_terms(['taxonomy'=>'category','hide_empty'=>false]) as $term) $taken[$term->slug]=true;
    $terms=get_terms(['taxonomy'=>'product_cat','hide_empty'=>false]);
    $counts=array_count_values(wp_list_pluck($terms,'slug'));
    foreach ($terms as $term) {
        $slug=$term->slug;
        if (dn_landing($term)) continue;
        if (!isset($taken[$slug]) && $counts[$slug]===1 && !is_numeric($slug)) $map['category'][$slug]=$term->term_id;
        $taken[$slug]=true;
        if ($term->parent) {
            $path=implode('/',array_merge(wp_list_pluck(dn_ancestors($term),'slug'),[$slug]));
            $map['legacy'][$path]=$term->term_id;
        }
    }
    foreach ($wpdb->get_results("SELECT ID,post_name FROM $wpdb->posts WHERE post_type='product' AND post_status='publish' AND post_password=''") as $p) {
        if (!isset($taken[$p->post_name]) && !is_numeric($p->post_name)) $map['product'][$p->post_name]=(int)$p->ID;
    }
    return $map;
}
add_filter('term_link',function($url,$term,$tax){
    if ($tax==='category' && in_array($term->slug,['mac-dep','tin-tuc'],true)) return home_url('/'.$term->slug.'/');
    if ($tax==='product_cat' && (dn_landing($term) || (dn_routes()['category'][$term->slug]??null)===$term->term_id)) return home_url('/'.$term->slug.'/');
    return $url;
},20,3);
add_filter('post_type_link',function($url,$post,$leave){
    if (!$leave && $post->post_type==='product' && (dn_routes()['product'][$post->post_name]??null)===$post->ID) return home_url('/'.$post->post_name.'/');
    return $url;
},50,3);
add_action('parse_request',function($wp){
    if (is_admin() || !$wp->request || !in_array($_SERVER['REQUEST_METHOD']??'GET',['GET','HEAD'],true)) return;
    $path=trim($wp->request,'/');
    $routes=dn_routes();
    if (isset($routes['product'][$path])) {
        $wp->query_vars=['post_type'=>'product','p'=>$routes['product'][$path]];
    } elseif (isset($routes['category'][$path])) {
        $wp->query_vars=['product_cat'=>$path];
    } elseif (isset($routes['legacy'][$path]) && !get_page_by_path($path,OBJECT,['page'])) {
        $term=get_term($routes['legacy'][$path],'product_cat');
        $wp->query_vars=['product_cat'=>$term->slug];
    } elseif (preg_match('~^(mac-dep|tin-tuc)/page/(\d+)$~D',$path,$m)) {
        $wp->query_vars=['category_name'=>$m[1],'paged'=>(int)$m[2]];
    }
},20);
add_action('template_redirect',function(){
    global $wp;
    if (is_404() || is_feed() || is_preview() || is_embed() || is_paged() || !in_array($_SERVER['REQUEST_METHOD']??'GET',['GET','HEAD'],true)) return;
    if (is_tax('product_cat')) $target=get_term_link(get_queried_object());
    elseif (is_singular('product')) $target=get_permalink(get_queried_object_id());
    else return;
    $path=wp_parse_url(wp_unslash($_SERVER['REQUEST_URI']),PHP_URL_PATH);
    if (!is_string($target) || $path===wp_parse_url($target,PHP_URL_PATH) || empty($wp->request)) return;
    // Browser filters may repeat color. PHP's $_GET would silently lose the first values.
    $params=[];
    foreach (explode('&',wp_unslash($_SERVER['QUERY_STRING']??'')) as $pair) {
        if ($pair==='') continue;
        $name=urldecode(explode('=',$pair,2)[0]);
        if (in_array($name,['product_cat','product','name','post_type','p','page_id','pagename','taxonomy','term'],true)) continue;
        $params[]=$pair;
    }
    wp_safe_redirect($target.($params?'?'.implode('&',$params):''),301);
    exit;
},2);

function dn_page_object() {
    $o=get_queried_object();
    if ($o instanceof WP_Post && $o->post_type==='page' && in_array($o->post_name,['san-pham-may-do','vai-phu-kien-vai'],true)) {
        return get_term_by('slug',$o->post_name,'product_cat')?:$o;
    }
    return $o;
}
function dn_object_url($obj) {
    return $obj instanceof WP_Term?get_term_link($obj):get_permalink($obj);
}
function dn_trail() {
    $object=dn_page_object();
    $list=[['name'=>'Trang chủ','url'=>home_url('/')]];
    if (is_front_page()) return $list;
    $parents=[];
    if ($object instanceof WP_Term) $parents=dn_ancestors($object);
    elseif ($object instanceof WP_Post) {
        if ($object->post_type==='page') $parents=array_map('get_post',array_reverse(get_post_ancestors($object)));
        else {
            $term=dn_primary_term($object->ID,$object->post_type==='product'?'product_cat':'category');
            if ($term) $parents=array_merge(dn_ancestors($term),[$term]);
        }
    } else return $list;
    foreach(array_merge($parents,[$object]) as $node) {
        $list[]=['name'=>wp_specialchars_decode($node->name??$node->post_title,ENT_QUOTES),'url'=>dn_object_url($node)];
    }
    if (is_paged()) $list[]=['name'=>'Trang '.absint(get_query_var('paged')),'url'=>get_pagenum_link(get_query_var('paged'),false)];
    return $list;
}
