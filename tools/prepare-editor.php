<?php
defined('ABSPATH') || exit;
$policies=[
    'chinh-sach-mua-hang'=>['Chính sách mua hàng','Hướng dẫn đặt may','Kiểm tra quy trình xác nhận mẫu, vải, số đo và thông tin đặt hàng.'],
    'chinh-sach-giao-hang'=>['Chính sách giao hàng','Nhận sản phẩm','Xác nhận phạm vi giao, cách nhận, chi phí và thời gian với nhà may.'],
    'chinh-sach-bao-hanh-doi-tra'=>['Chính sách bảo hành và đổi trả','Hỗ trợ sau khi nhận đồ','Xác nhận điều kiện chỉnh sửa, bảo hành, đổi trả và kênh tiếp nhận.'],
    'chinh-sach-thanh-toan'=>['Chính sách thanh toán','Phương thức thanh toán','Kiểm tra phương thức được chấp nhận, đặt cọc và chứng từ thanh toán.']
];
foreach ($policies as $slug=>[$title,$heading,$body]) {
    if (get_page_by_path($slug,OBJECT,['page'])) continue;
    $id=wp_insert_post(['post_type'=>'page','post_title'=>$title,'post_status'=>'draft','post_name'=>$slug,'post_author'=>1,
        'post_content'=>'Bản nháp chờ nhà may xác nhận thông tin trước khi công bố.'],true);
    if (is_wp_error($id)) throw new RuntimeException($id->get_error_message());
    update_post_meta($id,'_dn_layout',[['type'=>'feature','title'=>$heading,'body'=>$body,'ratio'=>'4/5','layout'=>'right']]);
    echo $slug.' '.$id.PHP_EOL;
}
$links=[
    'suit-bespoke-la-gi-giai-ma-suc-hut-cua-bieu-tuong-thoi-trang-nam-cao-cap'=>['learn','vest-nam','vest-hai-hang-khuy-mau-caramel-bno1m14'],
    'cach-phoi-vest-chu-re-vay-co-dau-su-ket-hop-hoan-hao'=>['compare','vest-cuoi','vest-cuoi-den-cai-hoa-bst22dp6-0'],
    'chon-vest-cong-so'=>['compare','vest-nam','vest-xanh-than-co-ve-k-vc23m3-r01m82'],
    'linen-cho-ngay-he'=>['learn','linen','vai-wool-linen-blend-medici-mau-xanh-la-61021-01'],
    'chon-ve-ao-vest'=>['compare','vest-cuoi','tuxedo-den-ve-sam-bst22vc5-0'],
    'cach-bao-quan-vest'=>['care','vest-nam','bo-vest-xanh-co-dien-dn-012'],
    'ghe-tham-showroom'=>['visit','tuytsi-wool','wool-blend-iconic-132505-132505'],
    'chuan-bi-buoi-thu'=>['visit','so-mi-nam','so-mi-trang-co-tru-dn-022']
];
foreach($links as $slug=>[$intent,$term,$product]) {
    $post=get_page_by_path($slug,OBJECT,['post']);
    $cat=get_term_by('slug',$term,'product_cat');
    $item=get_page_by_path($product,OBJECT,['product']);
    if (!$post || !$cat || !$item || !has_term($cat->term_id,'product_cat',$item)) throw new RuntimeException('Check mapping '.$slug);
    add_post_meta($post->ID,'_dn_topics',['intent'=>$intent,'terms'=>[$cat->term_id],'products'=>[$item->ID]],true);
}
foreach (['mac-dep'=>['learn','vest-nam'],'tin-tuc'=>['visit','tuytsi-wool']] as $slug=>[$intent,$term]) {
    $cat=get_term_by('slug',$slug,'category');
    $target=get_term_by('slug',$term,'product_cat');
    if ($cat && $target) add_term_meta($cat->term_id,'_dn_topics',['intent'=>$intent,'terms'=>[$target->term_id]],true);
}
flush_rewrite_rules(false);
echo "Prepared editor defaults and routes\n";
