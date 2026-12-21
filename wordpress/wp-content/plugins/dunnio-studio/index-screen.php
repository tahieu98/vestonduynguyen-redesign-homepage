<?php
defined('ABSPATH') || exit;

add_action('admin_menu',function(){
    add_submenu_page('index.php','Bản đồ nội dung','Bản đồ nội dung','edit_posts','dn-discovery','dn_index_screen');
});
function dn_index_screen() {
    $rows=dn_graph_feed();
    $index=get_option('dn_embedding_snapshot',[]);
    $hashes=array_column($rows,'hash','key');
    $pending=count(array_diff_assoc($hashes,$index['hashes']??[]))+count(array_diff_key($index['hashes']??[],$hashes));
    $labels=['learn'=>'Tìm hiểu','compare'=>'So sánh','shop'=>'Tìm mua','care'=>'Bảo quản','visit'=>'Đến showroom'];
    ?>
    <div class="wrap"><h1>Bản đồ nội dung</h1>
    <p><?=count($rows)?> thực thể công khai · <?=esc_html(!empty($index['created'])?wp_date('d/m/Y H:i',strtotime($index['created'])):'Chưa có chỉ mục')?> · <?=esc_html(wp_timezone_string())?></p>
    <?php if ($pending): ?><div class="notice notice-warning inline"><p><?=$pending?> thay đổi cần cập nhật. Chạy <code>python -I tools/semantic.py</code> từ thư mục dự án.</p></div>
    <?php else: ?><div class="notice notice-success inline"><p>Chỉ mục khớp với nội dung hiện tại.</p></div><?php endif; ?>
    <p><a href="<?=esc_url(home_url('/wp-sitemap.xml'))?>">Sitemap WordPress</a> · <a href="<?=esc_url(home_url('/semantic-sitemap.json'))?>">Đồ thị JSON-LD</a></p>
    <p>Chọn tên để sửa chủ đề. Điểm gợi ý là độ tương đồng cosine. Kiểm tra bằng mắt trước khi chọn làm liên kết chính.</p>
    <table class="widefat striped"><thead><tr><th>Bài viết / chuyên mục</th><th>Mục đích</th><th>Liên kết biên tập</th><th>Gợi ý tự động</th></tr></thead><tbody>
    <?php foreach ($rows as $key=>$row):
        if (!in_array($row['type'],['post','category'],true)) continue;
        $object=dn_entity_lookup($key);
        $can_edit=$object instanceof WP_Term?current_user_can('edit_term',$object->term_id):current_user_can('edit_post',$object->ID);
        ?>
        <tr><td><a href="<?=esc_url($can_edit?dn_layout_url($object):$row['url'])?>"><?=esc_html($row['name'])?></a></td><td><?=esc_html($labels[$row['intent']])?></td>
        <td><?php foreach($row['links'] as $link): ?><a href="<?=esc_url($rows[$link]['url'])?>"><?=esc_html($rows[$link]['name'])?></a><br><?php endforeach; ?></td>
        <td><?php foreach(dn_matches($row,$rows) as $link=>$score): ?><a href="<?=esc_url($rows[$link]['url'])?>"><?=esc_html($rows[$link]['name'])?></a> (<?=esc_html(number_format($score,3))?>)<br><?php endforeach; ?></td></tr>
    <?php endforeach; ?></tbody></table></div>
    <?php
}
