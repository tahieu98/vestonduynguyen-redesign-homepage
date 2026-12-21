# Quyết định đang áp dụng

## Cơ sở phát triển

- Giữ HTML gốc để tham khảo. Bản WordPress trong thư mục wordpress chạy qua Laragon và junction. Cơ sở dữ liệu MySQL cục bộ là nguồn nội dung hiện hành. Sao lưu code và dữ liệu riêng.
- Dùng WooCommerce làm danh mục tư vấn, tên và SKU hỗ trợ tìm kiếm, giỏ mẫu dùng localStorage. Tư vấn ghi riêng tại WordPress. Không tự thực hiện bán hàng hay gửi thông báo thật.

## Bố cục, điều hướng và nội dung liên quan · 20/12/2026

- Theme độc lập sử dụng metabox và màn hình WordPress riêng. Khi metabox bị thu gọn, mở trực tiếp từ Dashboard hoặc từ danh sách đối tượng. Bố cục lưu trên đúng trang hoặc term, giữ dữ liệu mặc định đến lần lưu đầu tiên. Khung media có tỷ lệ, từng khối và từng mục có khoảng hiển thị.
- Banner tự chạy với nút dừng/phát và hỗ trợ giảm chuyển động. Giao diện đã bỏ thanh chọn slide, số đếm, phím chuyển slide, thao tác vuốt banner và liên kết cuộn. Tìm kiếm, lưu mẫu, thu phóng và chọn đánh giá vẫn có điều khiển riêng.
- URL ngắn và breadcrumb cùng dùng taxonomy WooCommerce. Giữ hai màn hình gốc, dùng redirect từ cấu trúc cũ, bảo toàn query lọc. Breadcrumb trong HTML và JSON-LD dùng chung một hàm.
- Một nguồn JSON-LD theo template. Sitemap WordPress chạy ở chế độ xem trước local. Chỉ mục đa ngôn ngữ cục bộ kết nối chủ đề bài với sản phẩm trong phạm vi đã chọn. Liên kết biên tập có ưu tiên, bản ghi thay đổi không dùng điểm cũ.
- Hướng dẫn cho biên tập, vận hành và SEO có chỉ mục tự sinh. Ghi trạng thái cuối cùng theo từng chức năng. Nếu thay quyết định cũ, cập nhật các màn hình liên quan và bài kiểm tra cùng lúc.

## Màu thương hiệu và footer · 21/12/2026

- `base.css` dùng đỏ burgundy #6c1212 cho nền thương hiệu và nút trên nền sáng. Nút trong các vùng burgundy dùng nền trắng, chữ đỏ. Mũi tên chéo được bỏ khỏi nút và ảnh đánh giá. Hai mũi tên trong hộp xem ảnh thể hiện thao tác lùi và tiến.
- Footer có lối đặt lịch, bốn nhóm thông tin, các kênh mạng xã hội công khai và hàng chính sách. Desktop có bốn cột. Tablet có hai cột. Điện thoại dùng hàng riêng cho liên hệ và showroom, giữ hai nhóm liên kết cạnh nhau. Trang showroom chứa địa chỉ, giờ mở cửa và đường dẫn Google Maps theo từng cơ sở. Footer dùng luồng đặt lịch đã có của WordPress.
- Hàng mạng xã hội dùng biểu tượng Facebook, TikTok, YouTube và Instagram từ [Font Awesome Free 6.7.2](https://github.com/FortAwesome/Font-Awesome/tree/6.7.2/svgs/brands). Nút vuông bo 4 px, nền #0b1f3a và biểu tượng trắng. Khi rê chuột hoặc focus bằng bàn phím, nút có nền trắng và biểu tượng #6c1212.
