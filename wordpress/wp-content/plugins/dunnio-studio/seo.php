<?php
defined('ABSPATH') || exit;

// Preview core sitemaps only on this local installation. Keep the robots policy.
function dn_local_xml() {
    return wp_get_environment_type()==='local' && !get_option('blog_public') &&
        preg_match('~^/wp-sitemap(?:-[a-z0-9_-]+)?\.(xml|xsl)$~iD',wp_parse_url($_SERVER['REQUEST_URI']??'',PHP_URL_PATH));
}
add_filter('wp_sitemaps_enabled',fn($enabled)=>$enabled || dn_local_xml());
add_action('send_headers',function(){if (dn_local_xml()) header('X-Robots-Tag: noindex, nofollow');});
add_filter('wp_sitemaps_add_provider',fn($provider,$name)=>$name==='users'?false:$provider,10,2);
add_filter('wp_sitemaps_post_types',fn($types)=>array_intersect_key($types,array_flip(['post','page','product'])));
add_filter('wp_sitemaps_taxonomies',fn($types)=>array_intersect_key($types,array_flip(['category','product_cat'])));
add_filter('wp_sitemaps_posts_query_args',function($args,$type){
    $args['has_password']=false;
    if ($type==='page') {
        $args['post__not_in']=array_filter(array_map('wc_get_page_id',['shop','cart','checkout','myaccount']),fn($id)=>$id>0);
        if ($saved=get_page_by_path('da-luu')) $args['post__not_in'][]=$saved->ID;
    }
    if ($type==='product') $args['tax_query']=[['taxonomy'=>'product_visibility','field'=>'slug','terms'=>['exclude-from-catalog'],'operator'=>'NOT IN']];
    return $args;
},10,2);
add_filter('wp_sitemaps_taxonomies_query_args',function($args,$taxonomy){
    if ($taxonomy==='product_cat') {
        $args['exclude']=array_filter(array_map(fn($slug)=>get_term_by('slug',$slug,$taxonomy)->term_id??0,['san-pham-may-do','vai-phu-kien-vai']));
    }
    return $args;
},10,2);

function dn_catalog_items($term) {
    static $cache=[];
    return $cache[$term->term_id]??=dn_public_posts('product',[
        'orderby'=>['menu_order'=>'ASC','ID'=>'DESC'],
        'tax_query'=>[
            ['taxonomy'=>'product_cat','terms'=>[$term->term_id]],
            ['taxonomy'=>'product_visibility','field'=>'slug','terms'=>['exclude-from-catalog'],'operator'=>'NOT IN']
        ]
    ]);
}
function dn_description($o) {
    if ($o instanceof WP_Term) {
        $text=$o->description;
        if (!$text && dn_landing($o)) $text=get_page_by_path($o->slug)->post_content??'';
    } else $text=$o->post_excerpt?:$o->post_content;
    return wp_html_excerpt(trim(preg_replace('/\s+/u',' ',wp_strip_all_tags(strip_shortcodes($text)))),165,'…');
}
function dn_schema() {
    global $wp_query;
    $obj=dn_page_object();
    $url=is_paged()?get_pagenum_link(get_query_var('paged'),false):dn_object_url($obj);
    $desc=dn_description($obj);
    $root=home_url('/');
    $org=['@type'=>'Organization','@id'=>$root.'#organization','name'=>get_bloginfo('name'),'url'=>$root,'logo'=>get_template_directory_uri().'/assets/logo.png'];
    $site=['@type'=>'WebSite','@id'=>$root.'#website','name'=>get_bloginfo('name'),'url'=>$root,'publisher'=>['@id'=>$org['@id']],'inLanguage'=>'vi'];
    $page=['@type'=>$obj instanceof WP_Term?'CollectionPage':'WebPage','@id'=>$url.'#webpage','url'=>$url,'name'=>wp_specialchars_decode(wp_get_document_title(),ENT_QUOTES),'isPartOf'=>['@id'=>$site['@id']],'inLanguage'=>'vi'];
    if ($desc) $page['description']=$desc;
    $nodes=[$org,$site];
    if (!is_front_page()) {
        $crumb=['@type'=>'BreadcrumbList','@id'=>$url.'#breadcrumb','itemListElement'=>[]];
        foreach (dn_trail() as $i=>$entry) $crumb['itemListElement'][]=['@type'=>'ListItem','position'=>$i+1,'name'=>$entry['name'],'item'=>$entry['url']];
        $nodes[]=$crumb;
        $page['breadcrumb']=['@id'=>$crumb['@id']];
    }
    $entity=$url.'#entity';
    if ($obj instanceof WP_Term) {
        $page['@id']=$entity;
        $page['name']=wp_specialchars_decode($obj->name,ENT_QUOTES);
        if ($obj->parent) $page['isPartOf']=[['@id'=>$site['@id']],['@id'=>get_term_link((int)$obj->parent,$obj->taxonomy).'#entity']];
        $posts=$obj->taxonomy==='product_cat'?dn_catalog_items($obj):$wp_query->posts;
        $list=[];
        foreach ($posts as $p) if (dn_safe_entity($p)) $list[]=['@type'=>'ListItem','position'=>count($list)+1,'url'=>get_permalink($p),'name'=>$p->post_title];
        if ($list) $page['mainEntity']=['@type'=>'ItemList','numberOfItems'=>count($list),'itemListElement'=>$list];
        $main=&$page;
    } elseif (in_array($obj->post_type,['product','post'],true)) {
        $page['mainEntity']=['@id'=>$entity];
        $main=['@id'=>$entity,'url'=>$url,'name'=>$obj->post_title,'mainEntityOfPage'=>['@id'=>$page['@id']]];
        if ($desc) $main['description']=$desc;
        if ($image=get_the_post_thumbnail_url($obj,'full')) $main['image']=$image;
        if ($obj->post_type==='product') {
            $product=wc_get_product($obj->ID);
            $main['@type']='Product';
            if ($product->get_sku()) $main['sku']=$product->get_sku();
            if ($cat=dn_primary_term($obj->ID)) $main['category']=wp_specialchars_decode(implode(' > ',array_merge(wp_list_pluck(dn_ancestors($cat),'name'),[$cat->name])),ENT_QUOTES);
            if ($product->is_type('simple') && $product->get_price()!=='' && $product->is_purchasable()) {
                $main['offers']=['@type'=>'Offer','url'=>$url,'price'=>(string)wc_get_price_to_display($product),'priceCurrency'=>get_woocommerce_currency(),'availability'=>'https://schema.org/'.($product->is_on_backorder()?'BackOrder':($product->is_in_stock()?'InStock':'OutOfStock'))];
            }
        } else {
            $main+=['@type'=>'BlogPosting','headline'=>$obj->post_title,'datePublished'=>get_the_date(DATE_W3C,$obj),'dateModified'=>get_the_modified_date(DATE_W3C,$obj),'publisher'=>['@id'=>$org['@id']],'inLanguage'=>'vi'];
            if ($cat=dn_primary_term($obj->ID,'category')) {
                $main['articleSection']=$cat->name;
                $main['isPartOf']=['@id'=>get_term_link($cat).'#entity'];
            }
        }
    }
    if (isset($main)) {
        $editorial=dn_topics($obj)['links'];
        foreach (dn_related($obj) as $key=>$target) {
            $target_url=dn_object_url($target);
            if (in_array($key,$editorial,true)) $main['about'][]=['@id'=>$target_url.'#entity','name'=>$target->name??$target->post_title,'url'=>$target_url];
            else $page['relatedLink'][]=$target_url;
        }
        if ($obj instanceof WP_Post) $nodes[]=$main;
    }
    $nodes[]=$page;
    echo '<link rel="canonical" href="'.esc_url($url).'">'.PHP_EOL;
    if ($desc) echo '<meta name="description" content="'.esc_attr($desc).'">'.PHP_EOL;
    echo '<link rel="alternate" type="application/ld+json" title="Bản đồ nội dung" href="'.esc_url(home_url('/semantic-sitemap.json')).'">'.PHP_EOL;
    echo '<script type="application/ld+json">'.wp_json_encode(['@context'=>'https://schema.org','@graph'=>$nodes],JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE|JSON_HEX_TAG).'</script>'.PHP_EOL;
}
add_action('wp',function(){
    if (is_admin() || is_feed() || is_preview() || is_404() || !(is_singular(['page','post','product']) || is_tax('product_cat') || is_category())) return;
    $obj=get_queried_object();
    if ($obj instanceof WP_Post && ($obj->post_password!=='' || $obj->post_status!=='publish' || ($obj->post_type==='product' && !dn_safe_entity($obj)))) return;
    remove_action('wp_head','rel_canonical');
    add_filter('woocommerce_structured_data_type_for_page','__return_empty_array');
    add_action('wp_head','dn_schema',8);
});
