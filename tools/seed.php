<?php
if (PHP_SAPI!=='cli' || !defined('ABSPATH')) exit;
require_once ABSPATH.'wp-admin/includes/image.php';
add_filter('intermediate_image_sizes_advanced',fn($sizes)=>array_intersect_key($sizes,array_flip(['thumbnail','medium','medium_large'])));
function demo_image($path,$alt){
    $name=basename($path);
    $slug='dn-media-'.sanitize_title(pathinfo($name,PATHINFO_FILENAME));
    $existing=get_page_by_path($slug,OBJECT,'attachment');
    if ($existing) return $existing->ID;
    $file=wp_upload_bits($name,null,file_get_contents($path));
    if ($file['error']) throw new Exception($file['error']);
    $id=dn_checked(wp_insert_attachment(['post_title'=>$alt,'post_name'=>$slug,'post_mime_type'=>'image/webp','post_status'=>'inherit'],$file['file'],0,true));
    wp_update_attachment_metadata($id,wp_generate_attachment_metadata($id,$file['file']));
    update_post_meta($id,'_wp_attachment_image_alt',$alt);
    return $id;
}
function demo_post($slug,$type,$title,$excerpt,$content,$image='',$args=[]){
    $existing=get_page_by_path($slug,OBJECT,$type);
    if($existing) return $existing->ID;
    $id=dn_checked(wp_insert_post(array_merge(['post_type'=>$type,'post_status'=>'publish','post_title'=>$title,'post_name'=>$slug,
       'post_content'=>$content,'post_excerpt'=>$excerpt,'post_author'=>1],$args),true));
    if ($image) set_post_thumbnail($id,demo_image(__DIR__.'/../assets/'.$image.'.webp',$title));
    return $id;
}
function demo_term($taxonomy,$slug,$name,$parent=0,$desc=''){
    $term=get_term_by('slug',$slug,$taxonomy);
    return $term?$term->term_id:dn_checked(wp_insert_term($name,$taxonomy,['slug'=>$slug,'parent'=>$parent,'description'=>$desc]))['term_id'];
}
$cats=[
 'vest-nam'=>['Vest nam','Từ những ngày làm việc đến buổi tiệc tối, tìm phom vest vừa vặn với dáng người và nhịp sống của bạn.','Khi thử áo, hãy cài khuy trên và thả lỏng vai. Ve áo nên nằm phẳng trên ngực, đường vai kết thúc ngay đầu vai.'],
 'vest-cuoi'=>['Vest cưới','Tuxedo và vest chú rể cho lễ thành hôn, từ tiệc ngoài trời đến sảnh cưới trang trọng.','Mang theo một ảnh váy cưới và bảng màu của buổi lễ. Thử dưới ánh sáng gần với địa điểm tổ chức để chọn sắc độ phù hợp.'],
 'so-mi-nam'=>['Sơ mi nam','Cổ áo, cổ tay và khoảng cử động được cân chỉnh theo thói quen của người mặc.','Hãy thử cài khuy cổ và đưa tay về phía trước. Bạn nên cử động thoải mái mà lưng áo không kéo căng.'],
 'quan-nam'=>['Quần âu nam','Những đường ly gọn gàng và độ dài ống cân đối cho trang phục thường ngày.','Mang đôi giày thường đi đến buổi thử. Độ cao của gót và mu giày ảnh hưởng đến nếp gãy ở gấu quần.'],
 'ao-khoac-ngoai'=>['Áo khoác ngoài','Các dáng măng tô và áo khoác có đủ khoảng rộng để mặc nhiều lớp.','Hãy thử cùng áo len hoặc vest bạn thường mặc. Kiểm tra độ rộng của nách và lưng khi khoanh tay.'],
 'ao-polothun'=>['Polo & áo thun','Những lựa chọn nhẹ nhàng cho ngày cuối tuần và những chuyến đi.','Đường vai nên ở ngay đầu vai. Chọn độ dài thân áo dựa trên cách bạn thường sơ vin.'],
 'tuytsi-wool'=>['Tuytsi / Wool','Khám phá những mẫu vải wool blend từ sắc xanh đêm đến xám khói, với bề mặt trơn hoặc kẻ ô tinh tế.','Đặt mẫu cạnh sơ mi trắng dưới ánh sáng tự nhiên. Gấp nhẹ và thả vải để cảm nhận độ rủ, sau đó so sánh với mẫu liền kề.'],
 'linen'=>['Linen','Chất vải nhẹ và bề mặt mộc dành cho ngày ấm, tiệc sân vườn và những chuyến đi.','Xem màu ngoài trời và thử vò nhẹ một góc. Nếp nhăn tự nhiên là một phần của vẻ đẹp linen.'],
 'vai-so-mi'=>['Vải sơ mi','Vải sợi tre với nhiều sắc độ cho chiếc sơ mi tiếp xúc trực tiếp với da.','Đặt vải lên mu bàn tay và kiểm tra độ xuyên sáng. Thử cạnh màu áo khoác bạn thường dùng.'],
 'kaki-denim'=>['Kaki / Denim','Bảng màu trầm cho quần dài và những chiếc áo khoác mặc hằng ngày.','Cầm vải theo chiều dọc để cảm nhận độ đứng phom. Hỏi về độ co sau giặt trước khi quyết định chiều dài.'],
 'datweed'=>['Dạ / Tweed','Dệt xương cá và các bề mặt giàu kết cấu cho áo khoác mùa lạnh.','Thử đặt cạnh một chiếc áo len trơn. Kiểm tra độ dày và trọng lượng của vải trước khi chọn kiểu lót.']
];
$garment=demo_term('product_cat','san-pham-may-do','Sản phẩm may đo');
$cloth=demo_term('product_cat','vai-phu-kien-vai','Vải & phụ kiện vải');
foreach (array_keys($cats) as $i=>$slug) {
    $terms[$slug]=demo_term('product_cat',$slug,$cats[$slug][0],$i<6?$garment:$cloth,$cats[$slug][1]);
}
update_option('woocommerce_coming_soon','no');
update_option('woocommerce_store_pages_only','no');
$home=demo_post('trang-chu','page','Vest may đo cho quý ông Việt','','Từ công sở đến lễ cưới, Duy Nguyễn may từng bộ vest theo số đo và phong cách của bạn.','tailoring');
update_option('show_on_front','page'); update_option('page_on_front',$home);
foreach ([
 ['san-pham-may-do','Sản phẩm may đo','Tìm chiếc áo, bộ vest hay chiếc quần âu phù hợp với dịp mặc của bạn.','work'],
 ['vai-phu-kien-vai','Thư viện chất liệu','Tìm hiểu bề mặt, độ rủ và sắc độ của từng loại vải trước khi đến nhà may.','cutting'],
 ['he-thong-cua-hang','Hệ thống showroom','Chọn địa chỉ thuận tiện để xem vải, lấy số đo và thử trang phục.','studio'],
 ['dat-lich','Đặt lịch tư vấn','Chọn showroom và ngày bạn muốn ghé. Nhà may sẽ cùng bạn xem vải, chọn phom và trao đổi về dịp mặc.','consult'],
 ['da-luu','Mẫu đã lưu','Giữ những thiết kế và mẫu vải yêu thích trên trình duyệt này để trao đổi cùng nhà may.','work'],
 ['dich-vu-may-do','Dịch vụ may đo','Một bộ suit bắt đầu từ cách bạn đứng, ngồi và di chuyển trong ngày.','cutting'],
 ['dong-phuc','May đo đồng phục','Cùng xây dựng một bộ trang phục thống nhất với hình ảnh của đội ngũ.','finish'],
 ['bao-gia-dich-vu-may-do','Báo giá may đo','Chi phí tùy thuộc vào chất liệu, kiểu dựng áo, số lượng và yêu cầu hoàn thiện.','measure'],
 ['bo-suu-tap','Bộ sưu tập','Ba cách mặc cho ba khoảnh khắc trong ngày.','collection'],
 ['khach-hang-danh-gia','Khách hàng Duy Nguyễn','Những trải nghiệm được chia sẻ sau buổi thử và nhận trang phục.','finish'],
 ['chinh-sach-quyen-rieng-tu','Quyền riêng tư','Bản thử nghiệm cục bộ dành cho việc duyệt giao diện và quy trình đặt lịch.','studio'],
] as [$slug,$title,$desc,$image]) demo_post($slug,'page',$title,$desc,$desc,$image);
foreach ([
 ['483 Nguyễn Khang','Cầu Giấy, Hà Nội','09:00 – 19:00','studio'],['224A Lê Duẩn','Văn Miếu, Hà Nội','11:00 – 19:00','studio-le-duan'],
 ['488 Nguyễn Trãi','Thanh Xuân, Hà Nội','10:00 – 20:00','studio-nguyen-trai'],['161 Trần Đăng Ninh','Cầu Giấy, Hà Nội','10:00 – 20:00','studio-tran-dang-ninh'],
 ['139 Nghi Tàm','Tây Hồ, Hà Nội','10:00 – 20:00','studio-nghi-tam'],['236 Hồ Văn Huê','Phú Nhuận, TP. Hồ Chí Minh','10:00 – 20:00 (nghỉ thứ Ba)','studio-hcm']
] as $i=>[$title,$address,$hours,$img]) demo_post('showroom-'.($i+1),'dn_studio',$title,$address,$hours,$img,['menu_order'=>$i]);
foreach(json_decode(file_get_contents(__DIR__.'/reviews.json'),true) as $i=>[$name,$context,$quote,$image]) {
    demo_post('danh-gia-'.($i+1),'dn_review',$name,$context,$quote,$image,['menu_order'=>$i]);
}
$style=demo_term('category','mac-dep','Mặc đẹp');
$news=demo_term('category','tin-tuc','Tin tức');
require __DIR__.'/journal.php';
if (!wp_get_nav_menu_object('Dunnio')) {
    $menu=dn_checked(wp_create_nav_menu('Dunnio'));
    foreach (['May đo'=>'san-pham-may-do','Chất liệu'=>'vai-phu-kien-vai','Bộ sưu tập'=>'bo-suu-tap','Mặc đẹp'=>'mac-dep','Showroom'=>'he-thong-cua-hang'] as $title=>$slug) {
        wp_update_nav_menu_item($menu,0,['menu-item-title'=>$title,'menu-item-url'=>home_url('/'.$slug.'/'),'menu-item-type'=>'custom','menu-item-status'=>'publish']);
    }
    set_theme_mod('nav_menu_locations',['primary'=>$menu]);
}
echo "Pages and stories ready\n";
foreach(json_decode(file_get_contents(__DIR__.'/products.json'),true) as $n=>$row) {
    if(wc_get_product_id_by_sku($row['sku'])) continue;
    $cat=$row['cat'];
    $product=new WC_Product_Simple();
    $product->set_name($row['title']);
    $product->set_slug(sanitize_title($row['title'].'-'.$row['sku']));
    $product->set_sku($row['sku']);
    $product->set_category_ids([$terms[$cat]]);
    $product->set_short_description($cats[$cat][1]);
    $product->set_description($cats[$cat][2]);
    $product->set_menu_order($n);
    $product->set_status('publish');
    $product->set_image_id(demo_image(__DIR__.'/catalog/'.$row['image'],$row['title']));
    $product->update_meta_data('Màu sắc',$row['color']);
    $product->update_meta_data('_dn_reference',$row['source']);
    $product->save();
}
flush_rewrite_rules(false);
echo 'Products published: '.wp_count_posts('product')->publish.PHP_EOL;
