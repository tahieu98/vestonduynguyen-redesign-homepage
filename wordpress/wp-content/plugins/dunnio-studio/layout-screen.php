<?php
defined('ABSPATH') || exit;

function dn_layout_url($obj) {
    $query=['page'=>'dn-layout-editor','object'=>$obj->term_id??$obj->ID];
    if ($obj instanceof WP_Term) $query['taxonomy']=$obj->taxonomy;
    return add_query_arg($query,admin_url('admin.php'));
}
function dn_layout_target() {
    $tax=sanitize_key($_GET['taxonomy']??'');
    $id=absint($_GET['object']??get_option('page_on_front'));
    if (in_array($tax,['product_cat','category'],true)) {
        $obj=get_term($id,$tax);
        if ($obj instanceof WP_Term && current_user_can('edit_term',$id)) return $obj;
    } else {
        $obj=get_post($id);
        if ($obj && $id && in_array($obj->post_type,['page','product','post'],true) && current_user_can('edit_post',$id)) return $obj;
    }
    wp_die('Bạn không có quyền chỉnh sửa nội dung này.','',['response'=>403]);
}
function dn_layout_screen() {
    $obj=dn_layout_target();
    $edit=$obj instanceof WP_Term?get_edit_term_link($obj->term_id,$obj->taxonomy):get_edit_post_link($obj->ID);
    $url=$obj instanceof WP_Post && $obj->post_status!=='publish'?get_preview_post_link($obj):dn_object_url($obj);
    ?>
    <div class="wrap dn-screen"><h1>Bố cục · <?=esc_html($obj->name??$obj->post_title)?></h1>
    <?php if (!empty($_GET['updated'])): ?><div class="notice notice-success is-dismissible"><p>Đã lưu bố cục. Trạng thái xuất bản được giữ nguyên.</p></div><?php endif; ?>
    <form method="post" action="<?=esc_url(dn_layout_url($obj))?>">
    <div class="dn-tools"><button class="button button-primary" type="submit">Lưu bố cục</button>
    <a href="<?=esc_url($url)?>" target="_blank" rel="noopener">Xem trang ↗</a>
    <a href="<?=esc_url($edit)?>">Sửa nội dung gốc</a></div>
    <?php dn_edit_panel($obj); ?>
    </form></div>
    <?php
}
add_action('admin_menu',function(){
    $hook=add_submenu_page('index.php','Bố cục trang chủ','Bố cục trang chủ','edit_posts','dn-layout-editor','dn_layout_screen');
    add_action('load-'.$hook,function(){
        $obj=dn_layout_target();
        if ($_SERVER['REQUEST_METHOD']==='POST') {
            check_admin_referer('dn_layout_'.($obj->term_id??$obj->ID),'dn_layout_token');
            if (!isset($_POST['dn_layout'])) wp_die('Thiếu dữ liệu bố cục.');
            dn_save_layout($obj);
            wp_safe_redirect(add_query_arg('updated','1',dn_layout_url($obj)),303);
            exit;
        }
    });
});
function dn_layout_action($actions,$obj) {
    if ($obj instanceof WP_Term) {
        if (!current_user_can('edit_term',$obj->term_id)) return $actions;
    } elseif (!in_array($obj->post_type,['post','page','product'],true) || !current_user_can('edit_post',$obj->ID)) return $actions;
    $actions['dn_layout']='<a href="'.esc_url(dn_layout_url($obj)).'">Bố cục</a>';
    return $actions;
}
foreach(['page_row_actions','post_row_actions','category_row_actions','product_cat_row_actions'] as $hook) add_filter($hook,'dn_layout_action',20,2);
