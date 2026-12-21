<?php
/**
 * Plugin Name: Dunnio Studio
 * Description: Đường dẫn danh mục, hệ thống showroom và yêu cầu tư vấn tại nhà may.
 * Version: 2.0.0
 */
defined('ABSPATH') || exit;
add_action('init', function () {
    register_post_type('dn_review', [
        'label'=>'Đánh giá khách hàng','public'=>false,'show_ui'=>true,'menu_icon'=>'dashicons-format-quote',
        'supports'=>['title','editor','excerpt','thumbnail','page-attributes'],
    ]);
    register_post_type('dn_visit', [
        'label' => 'Lịch tư vấn', 'public'=>false, 'show_ui'=>true, 'menu_icon'=>'dashicons-calendar-alt',
        'supports'=>['title','editor'], 'capabilities'=>['create_posts'=>'do_not_allow'],
        'capability_type'=>'page', 'map_meta_cap'=>true, 'delete_with_user'=>false,
    ]);
    register_post_type('dn_studio', [
        'label'=>'Showroom','public'=>false,'show_ui'=>true,'menu_icon'=>'dashicons-location',
        'supports'=>['title','editor','excerpt','thumbnail','page-attributes'],
    ]);

    add_rewrite_rule('^mac-dep/?$', 'index.php?category_name=mac-dep', 'top');
    add_rewrite_rule('^tin-tuc/?$', 'index.php?category_name=tin-tuc', 'top');
}, 30);
function dn_studios() {
    return get_posts(['post_type'=>'dn_studio','numberposts'=>-1,'orderby'=>'menu_order','order'=>'ASC']);
}
function dn_reviews() {
    return get_posts(['post_type'=>'dn_review','numberposts'=>-1,'orderby'=>'menu_order','order'=>'ASC']);
}
add_action('woocommerce_product_options_general_product_data',function(){
    woocommerce_wp_text_input(['id'=>'dn_colour','label'=>'Màu sắc','value'=>get_post_meta(get_the_ID(),'Màu sắc',true),
        'description'=>'Bộ lọc màu trong danh mục. Ví dụ Xanh, Nâu, Xám.']);
});
add_action('woocommerce_admin_process_product_object',function($product){
    // WooCommerce verifies the product form nonce before this hook runs.
    if (isset($_POST['dn_colour']) && current_user_can('edit_post',$product->get_id())) {
        $product->update_meta_data('Màu sắc',sanitize_text_field(wp_unslash($_POST['dn_colour'])));
    }
});
function dn_visit_submit() {
    check_admin_referer('dn_visit','dn_token');
    $read=static function($key){
        return sanitize_text_field(wp_unslash($_POST[$key]??''));
    };
    $name=$read('client');
    $phone=$read('phone');
    $studio=absint($read('studio'));
    $date=$read('day');
    if (!$name || mb_strlen($name)>90 || !preg_match('/^\+?[0-9]{9,15}$/',preg_replace('/[\s.-]/','',$phone)) ||
        ($studio && (get_post_type($studio)!=='dn_studio' || get_post_status($studio)!=='publish')) ||
        ($date && (!preg_match('/^\d{4}-\d{2}-\d{2}$/',$date) || $date < wp_date('Y-m-d') || date('Y-m-d',strtotime($date))!==$date))) {
        wp_die('Vui lòng kiểm tra họ tên, số điện thoại, ngày và showroom.', 'Thông tin chưa hợp lệ', ['response'=>400,'back_link'=>true]);
    }
    $branch=$studio?get_the_title($studio):'Chọn sau';
    $note=mb_substr(sanitize_textarea_field(wp_unslash($_POST['message']??'')),0,1500);
    $items=mb_substr($read('selection'),0,1100);
    $body="Điện thoại: $phone\nShowroom: $branch\nNgày dự kiến: $date\nMẫu quan tâm: $items\nGhi chú: $note";
    $result=wp_insert_post(wp_slash(['post_type'=>'dn_visit','post_status'=>'private','post_author'=>1,
        'post_title'=>$name.' · '.$branch,'post_content'=>$body]),true);
    if (is_wp_error($result)) wp_die('Chưa lưu được lịch hẹn. Vui lòng thử lại.');
    wp_safe_redirect(home_url('/dat-lich/?da-gui=1'),303);
    exit;
}
add_action('admin_post_nopriv_dn_visit','dn_visit_submit');
add_action('admin_post_dn_visit','dn_visit_submit');
add_filter('pre_wp_mail',function($result){
    return wp_get_environment_type()==='local' ? true : $result;
});
add_filter('woocommerce_allow_marketplace_suggestions','__return_false');
add_filter('woocommerce_admin_disabled','__return_true');

require_once __DIR__.'/sections.php';
require_once __DIR__.'/routes.php';
require_once __DIR__.'/graph.php';
require_once __DIR__.'/seo.php';
require_once __DIR__.'/layout-screen.php';
require_once __DIR__.'/index-screen.php';
