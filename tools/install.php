<?php
if (PHP_SAPI!=='cli') exit;
$site=__DIR__.'/../wordpress';
$state=__DIR__.'/../.dunnio-local';
$_SERVER['HTTP_HOST']='127.0.0.1:8090';
$_SERVER['REQUEST_URI']='/';
$_SERVER['SERVER_PROTOCOL']='HTTP/1.1';
$_SERVER['SERVER_NAME']='127.0.0.1';
$_SERVER['SERVER_PORT']='8090';
$_SERVER['REMOTE_ADDR']='127.0.0.1';
$phase=$argv[1]??'core';
if ($phase==='core') define('WP_INSTALLING',true);
ini_set('error_log',$state.'/php.log');
require $site.'/wp-load.php';
if (DB_NAME!=='dunnio_demo' || DB_HOST!=='127.0.0.1:3318' || wp_get_environment_type()!=='local') exit(1);
require_once ABSPATH.'wp-admin/includes/admin.php';
require_once ABSPATH.'wp-admin/includes/upgrade.php';
add_filter('pre_wp_mail','__return_true');
function dn_checked($id) {
    if (is_wp_error($id)) throw new RuntimeException($id->get_error_message());
    return $id;
}
function dn_phase($next) {
    passthru(escapeshellarg(PHP_BINARY).' -d memory_limit=768M -d max_execution_time=0 '.escapeshellarg(__FILE__).' '.$next,$exit);
    exit($exit);
}
if ($phase==='core') {
    if (!is_blog_installed()) {
        $lines=file($state.'/Admin.txt',FILE_IGNORE_NEW_LINES);
        wp_install('Dunnio Tailor','dunnio_editor','studio@example.invalid',false,'',substr($lines[2],10));
        update_option('blogdescription','Nhà may Duy Nguyễn');
        update_option('timezone_string','Asia/Ho_Chi_Minh');
        update_option('default_comment_status','closed');
        update_option('default_ping_status','closed');
        update_option('permalink_structure','/%category%/%postname%/');
        update_option('woocommerce_permalinks',['product_base'=>'/mau','category_base'=>'nhom-mau']);
        update_option('woocommerce_currency','VND');
        update_option('woocommerce_default_country','VN');
        update_option('woocommerce_allow_tracking','no');
        update_option('woocommerce_onboarding_profile',['completed'=>true,'skipped'=>true]);
        update_option('woocommerce_task_list_hidden','yes');
        update_option('woocommerce_coming_soon','no');
        update_option('woocommerce_store_pages_only','no');
        foreach (get_posts(['post_type'=>['post','page'],'posts_per_page'=>-1]) as $item) {
            wp_update_post(['ID'=>$item->ID,'post_status'=>'draft']);
        }
    }
    echo "WordPress ready\n";
    dn_phase('plugins');
}
wp_set_current_user(1);
if ($phase==='plugins') {
    if (get_stylesheet()!=='dunnio') switch_theme('dunnio');
    foreach (['dunnio-studio/dunnio-studio.php','woocommerce/woocommerce.php'] as $plugin) {
        if (!is_plugin_active($plugin)) dn_checked(activate_plugin($plugin));
    }
    echo "Plugins activated\n";
    dn_phase('content');
}
require __DIR__.'/seed.php';
