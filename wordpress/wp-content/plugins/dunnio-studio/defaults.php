<?php
defined('ABSPATH') || exit;

// The first campaign inherits the page until the editor supplies overrides.
function dn_layout_defaults($post) {
    if (!$post instanceof WP_Post || $post->post_type !== 'page') return [];
    $looks = [
        ['key'=>'business','title'=>'Vest công sở','tag'=>'Công sở','asset'=>'work.webp','alt'=>'Vest hai hàng khuy xám than phối cùng cà vạt xanh','body'=>'Hai hàng khuy và ve áo bản rộng tạo đường vai rõ nét. Sơ mi xanh nhạt cùng cà vạt xanh đậm làm dịu sắc xám than của bộ vest.','label'=>'Xem vest nam','url'=>'/vest-nam/'],
        ['key'=>'wedding','title'=>'Vest cưới & tuxedo','tag'=>'Lễ cưới','asset'=>'wedding-lapel.webp','alt'=>'Chi tiết ve satin và hoa lan trên áo tuxedo','body'=>'Ve satin bắt sáng trên nền tuxedo đen. Một đóa lan trắng cài trên ve áo tạo điểm nhấn đồng điệu với hoa cưới.','label'=>'Xem vest cưới','url'=>'/vest-cuoi/'],
        ['key'=>'casual','title'=>'Sơ mi thường ngày','tag'=>'Thường ngày','asset'=>'off-duty.webp','alt'=>'Sơ mi cổ mở và quần âu xếp ly','body'=>'Sơ mi linen cổ mở và quần âu xếp ly cho những ngày nắng. Tay áo xắn nhẹ để lộ phần vải mềm, thoáng và tự nhiên.','label'=>'Xem sơ mi nam','url'=>'/so-mi-nam/'],
    ];
    if ($post->ID === (int)get_option('page_on_front')) {
        $fabrics = [];
        foreach ([
            ['wool','Wool','Tuytsi / Wool','ICONIC · 132505','Bề mặt thanh lịch, giữ phom tốt, thích hợp cho bộ vest công sở và những dịp trang trọng.','Công sở, Trang trọng','tuytsi-wool'],
            ['linen','Linen','Wool / Linen','MEDICI · 6102101','Những bề mặt mộc mạc và sắc màu nhẹ nhàng gợi cảm giác thoáng đãng cho trang phục mùa hè.','Mùa hè, Thường ngày','linen'],
            ['bamboo','Sợi tre','Vải sợi tre','SP3004-2','Chất liệu sơ mi mang cảm giác nhẹ nhàng, phù hợp với những ngày làm việc.','Sơ mi, Mặc hàng ngày','vai-so-mi'],
            ['denim','Denim','Kaki / Denim','NHC32','Bề mặt chắc chắn, dễ kết hợp với những lựa chọn may đo mang tinh thần smart casual.','Smart casual, Quần nam','kaki-denim'],
            ['tweed','Dạ / Tweed','Dạ / Tweed','NHD71','Kết cấu nổi bật và sắc độ cổ điển, tạo điểm nhấn cho áo khoác vào những ngày se lạnh.','Mùa lạnh, Áo khoác','datweed']
        ] as [$key,$tag,$title,$code,$body,$tags,$path]) {
            $fabrics[]=compact('key','tag','title','code','body','tags')+['asset'=>$key.'.webp','url'=>'/'.$path.'/','alt'=>'Mẫu vải '.$title.' '.$code];
        }
        return [
            ['type'=>'hero','title'=>'Dunnio Tailor','items'=>[
                ['inherit'=>true,'asset'=>'tailoring.webp','alt'=>'Vest nâu kẻ sọc hai hàng khuy và sơ mi trắng','label'=>'Khám phá bộ sưu tập','url'=>'#collections'],
                ['title'=>"Dấu ấn\nngày cưới",'body'=>'Chọn phom vest, màu vải và kiểu ve áo hài hòa với váy cưới và không gian buổi lễ.','asset'=>'formal.webp','alt'=>'Chú rể trong bộ tuxedo đen với hoa lan trắng','label'=>'Khám phá vest cưới','url'=>'/vest-cuoi/'],
                ['title'=>"Linen\nmùa hạ",'body'=>'Khám phá chất linen nhẹ, thoáng và cách phối sơ mi với quần âu cho những ngày nắng.','asset'=>'linen-suit.webp','alt'=>'Bộ suit linen dưới ánh nắng miền biển','label'=>'Khám phá chất liệu','url'=>'/linen/']
            ]],
            ['type'=>'looks','title'=>'Bộ sưu tập','label'=>'Tất cả sản phẩm','url'=>'/san-pham-may-do/','items'=>$looks],
            ['type'=>'process','tag'=>'Quy trình may đo','title'=>"Từ thước vải\nđến dáng áo",'label'=>'Đặt lịch may đo','url'=>'/dat-lich/','items'=>[
                ['title'=>'Tư vấn & chọn chất vải','asset'=>'cutting.webp','alt'=>'Người thợ cắt vải theo đường phấn','body'=>'Bạn mặc vest mỗi ngày hay trong một dịp đặc biệt? Người thợ sẽ cùng bạn chọn độ dày, màu sắc và độ rủ của vải theo hoàn cảnh sử dụng.'],
                ['title'=>'Lấy số đo & tạo phom','asset'=>'measure.webp','alt'=>'Thử độ vừa vặn của tay áo vest','body'=>'Người thợ ghi lại số đo, độ xuôi của vai và tư thế tự nhiên để xác định chiều dài áo, độ ôm ở eo và khoảng cử động ở lưng.'],
                ['title'=>'Thử đồ & hoàn thiện','asset'=>'finish.webp','alt'=>'Những bộ vest đã hoàn thiện','body'=>'Trong buổi thử, bạn hãy ngồi xuống, bước đi và cử động tay. Người thợ sẽ chỉnh lại những chỗ còn căng hoặc thừa vải trước khi hoàn thiện.']
            ]],
            ['type'=>'fabrics','title'=>'Thư viện chất liệu','label'=>'Tất cả mẫu vải','url'=>'/vai-phu-kien-vai/','items'=>$fabrics],
            ['type'=>'feature','tag'=>'Thiết kế 3D','title'=>'Chiếc vest của bạn','body'=>'Thử các kiểu ve áo, cách cài khuy và màu vải trên cùng một phom vest. Xem trước từng thay đổi trong công cụ thiết kế 3D.','label'=>'Thiết kế vest','url'=>'https://www.vestonduynguyen.com/man/custom-suits/configure/style','asset'=>'design-3d.mp4','alt'=>'Video minh họa công cụ thiết kế 3D','ratio'=>'21/9','layout'=>'right'],
            ['type'=>'gallery','title'=>'Khách hàng Duy Nguyễn','items'=>[
                ['asset'=>'hero.webp','alt'=>'Quý ông trong bộ vest xám và cà vạt đỏ'],
                ['asset'=>'collection.webp','alt'=>'Hai quý ông trong trang phục thường ngày ở khu vườn'],
                ['asset'=>'wedding.webp','alt'=>'Chú rể trong bộ vest xanh cùng cô dâu']
            ]],
            ['type'=>'reviews','title'=>'Khách hàng chia sẻ','label'=>'Tất cả đánh giá','url'=>'/khach-hang-danh-gia/'],
            ['type'=>'showrooms','title'=>'Ghé thăm showroom','label'=>'Hệ thống showroom','url'=>'/he-thong-cua-hang/'],
            ['type'=>'journal','title'=>'Cẩm nang phong cách','label'=>'Mặc đẹp','url'=>'/mac-dep/']
        ];
    }
    if ($post->post_name==='bo-suu-tap') return [['type'=>'cards','title'=>'','items'=>$looks]];
    if ($post->post_name==='chinh-sach-quyen-rieng-tu') return [['type'=>'feature','body'=>"Danh sách mẫu yêu thích được lưu trên trình duyệt. Bạn có thể bỏ từng mẫu bằng nút trái tim. Dữ liệu thử nghiệm từ biểu mẫu được lưu trong WordPress trên máy này. Quản trị viên có thể xóa lịch tư vấn từ trang quản trị.\n\nVui lòng chỉ nhập dữ liệu giả khi thử nghiệm. Google Maps và trình thiết kế 3D mở trên các trang bên ngoài."]];
    $guides=[
'dich-vu-may-do'=>['Tư vấn và chọn vải'=>'Chia sẻ dịp mặc và phong cách mong muốn. Cùng xem chất liệu, màu và kiểu ve áo dưới ánh sáng tự nhiên.','Lấy số đo'=>'Người thợ quan sát dáng đứng, độ xuôi vai và chuyển động để cân chỉnh phom.','Thử và hoàn thiện'=>'Mang theo sơ mi, giày thường dùng. Thử đứng, ngồi và di chuyển trước khi chốt độ dài.'],
'bao-gia-dich-vu-may-do'=>['Chọn trang phục'=>'Xác định số lượng áo, quần và các chi tiết như ghi lê hoặc quần thứ hai.','Lưu mã vải'=>'Chọn biểu tượng trái tim cạnh mẫu yêu thích. Đem danh sách đã lưu đến buổi tư vấn để đối chiếu.','Trao đổi với nhà may'=>'Đề nghị báo giá cho từng hạng mục, gồm vải, phụ liệu, công may và các lần thử.'],
'dong-phuc'=>['Tìm hiểu công việc'=>'Chia sẻ môi trường làm việc, màu thương hiệu, số lượng nhân sự và thời gian dự kiến nhận đồ.','Duyệt mẫu'=>'Thử phom trên một nhóm đại diện, đối chiếu màu sắc và kiểm tra độ thoải mái khi vận động.','Lấy số đo và bàn giao'=>'Thống nhất lịch đo theo nhóm và ghi nhận những điều chỉnh cần thiết sau khi thử.']];

    if (isset($guides[$post->post_name])) {
        $steps=[];
        foreach($guides[$post->post_name] as $title=>$body) $steps[]=compact('title','body');
        return [['type'=>'service','inherit'=>true,'items'=>$steps]];
    }
    return [];
}
