<?php
defined('ABSPATH') || exit;
add_action('after_setup_theme',function(){
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('woocommerce');
    add_theme_support('html5',['gallery','caption','style','script','search-form']);
    register_nav_menu('primary','Điều hướng chính');
});
add_filter('woocommerce_enqueue_styles','__return_empty_array');
add_action('template_redirect',function(){
    if (is_admin() || is_preview()) return;
    if (is_cart()) $target='da-luu';
    elseif (is_checkout()) $target='dat-lich';
    elseif (is_account_page()) $target='he-thong-cua-hang';
    elseif (is_shop()) $target='san-pham-may-do';
    else return;
    wp_safe_redirect(home_url('/'.$target.'/'));
    exit;
});
add_action('wp_enqueue_scripts',function(){
    foreach(['woocommerce','wc-add-to-cart','wc-cart-fragments','wc-order-attribution','wc-single-product','wc-zoom','wc-photoswipe','wc-flexslider'] as $script) wp_dequeue_script($script);
},1000);
add_filter('wp_resource_hints',fn($urls,$rel)=>$rel==='dns-prefetch'?[]:$urls,10,2);
add_action('wp_enqueue_scripts',function(){
    $uri=get_template_directory_uri();
    foreach (['base','studio'] as $file) {
        wp_enqueue_style('dn-'.$file,"$uri/$file.css",[],filemtime(__DIR__."/$file.css"));
    }
    wp_enqueue_script('dn-site',"$uri/studio.js",[],filemtime(__DIR__.'/studio.js'),true);
    if (is_front_page()) wp_enqueue_script('dn-home',"$uri/home.js",[],filemtime(__DIR__.'/home.js'),true);
},30);
add_filter('template_include',function($file){
    if (is_tax('product_cat') || is_post_type_archive('product')) return __DIR__.'/catalog.php';
    if (is_singular('product')) return __DIR__.'/single-product.php';
    return $file;
},100);
add_filter('show_admin_bar','__return_false');
function dn_asset($name){ return esc_url(get_template_directory_uri().'/assets/'.$name); }
function dn_url($path=''){return esc_url(home_url('/'.trim($path,'/').($path?'/':'')));}
function dn_pic($id,$size='large',$class=''){
    if (has_post_thumbnail($id)) return get_the_post_thumbnail($id,$size,['class'=>$class,'alt'=>get_the_title($id)]);
    return '<img class="'.esc_attr($class).'" src="'.dn_asset('tailoring.webp').'" alt="">';
}
function dn_read($id) {
    return max(1,(int)ceil(str_word_count(remove_accents(wp_strip_all_tags(get_post_field('post_content',$id))))/190)).' phút đọc';
}
require_once __DIR__.'/content-sections.php';
function dn_crumb($label=''){
    $trail=dn_trail();
    if(count($trail)===1 && $label) $trail[]=['name'=>$label,'url'=>''];
    echo '<nav class="crumb" aria-label="Đường dẫn">';
    foreach ($trail as $i=>$entry) {
        if ($i) echo '<span aria-hidden="true">/</span>';
        $name=esc_html($entry['name']);
        echo $i===array_key_last($trail)?'<strong aria-current="page">'.$name.'</strong>':'<a href="'.esc_url($entry['url']).'">'.$name.'</a>';
    }
    echo '</nav>';
}
function dn_category($id){ return dn_primary_term($id); }
function dn_icon($key) {
    $icons=[
        'heart'=>'<path d="M12 20 4 12C-2 5 7 0 12 6 17 0 26 5 20 12Z"/>',
        'search'=>'<circle cx="10" cy="10" r="7"/><path d="m15 15 6 6"/>',
        'menu'=>'<path d="M2 7H22M2 16H22"/>',
        'arrow'=>'<path d="M2 12H22M14 4L22 12 14 20"/>',
        'filters'=>'<path d="M2 7H8M12 7H22M2 17H14M18 17H22"/><circle cx="10" cy="7" r="2"/><circle cx="16" cy="17" r="2"/>',
        'close'=>'<path d="M4 4L20 20M20 4L4 20"/>',
        'calendar'=>'<rect x="3" y="5" width="18" height="16" rx="1"/><path d="M8 2V8 M16 2V8 M3 11H21"/>'
    ];
    return '<svg aria-hidden="true" width="23" height="23" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.55">'.$icons[$key].'</svg>';
}
function dn_heart($id){
    return '<button class="save" aria-label="Lưu mẫu '.esc_attr(get_the_title($id)).'" aria-pressed="false" data-save="'.(int)$id.'" type="button">'.dn_icon('heart').'</button>';
}
function dn_card($post){
    $id=$post->ID;
    $term=dn_category($id);
    $color=get_post_meta($id,'Màu sắc',true);
    $product=wc_get_product($id);
    if (!$product) return;
    ?>
    <article class="piece" data-piece="<?=$id?>" data-color="<?=esc_attr($color)?>" data-title="<?=esc_attr(get_the_title($id))?>" data-index="<?=(int)$post->menu_order?>">
    <a href="<?=esc_url(get_permalink($id))?>">
        <div class="piece-image"><?=dn_pic($id,'large')?></div>
        <div class="piece-data"><span><?=esc_html($term?->name)?></span><span><?=esc_html($product->get_sku())?></span></div>
        <h3><?=esc_html(get_the_title($id))?></h3>
        <?php if($product->get_price()!==''): ?><span><?=wp_kses_post($product->get_price_html())?></span><?php endif; ?>
    </a><?=dn_heart($id)?></article>
<?php }
function dn_story($story) {
    $id=$story->ID; ?>
    <article class="story-card"><a href="<?=esc_url(get_permalink($id))?>">
    <div class="story-image"><?=dn_pic($id)?></div>
    <div class="piece-data"><span><?=esc_html(get_the_category($id)[0]->name??'Cẩm nang')?></span><span><?=esc_html(dn_read($id))?></span></div>
    <h3><?=esc_html(get_the_title($id))?></h3></a></article>
<?php }
