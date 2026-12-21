# Quy tắc địa chỉ và breadcrumb

Duy Nguyễn giữ hai trang tổng quan. Các danh mục có slug riêng và sản phẩm đã xuất bản dùng một đoạn đường dẫn. Mô hình SOBI dùng slug cha, có thể kèm slug con và tiền tố sản phẩm. Tại đây bỏ thêm phần tiền tố chung để rút gọn cả danh mục con và mẫu. Giữ cây đầy đủ ở breadcrumb và sitemap ngữ nghĩa.

| Trước | URL chuẩn | Breadcrumb sau Trang chủ |
|---|---|---|
| /san-pham-may-do/vest-nam/ | /vest-nam/ | Sản phẩm may đo → Vest nam |
| /vai-phu-kien-vai/tuytsi-wool/ | /tuytsi-wool/ | Vải & phụ kiện vải → Tuytsi / Wool |
| /mau/vest-hai-hang-khuy-mau-caramel-bno1m14/ | /vest-hai-hang-khuy-mau-caramel-bno1m14/ | Sản phẩm may đo → Vest nam → Vest hai hàng khuy màu caramel |

- `routes.php` lập bảng chính xác trong mỗi request theo phiên bản cache posts và terms. Ưu tiên tên hệ thống, trang, bài, tệp đính kèm và chuyên mục. Danh mục được xét trước mẫu. Slug trùng hoặc thuần số giữ permalink WooCommerce. Không tạo quy tắc bắt toàn bộ URL. Hai term gốc chia sẻ URL với Page cùng slug. Giữ hai Page đó.
- `term_link` và `post_type_link` cấp URL nội bộ. `parse_request` giải đúng thực thể. `template_redirect` chuyển 301 tới URL chuẩn cho GET và HEAD, giữ thông số lọc và loại biến định tuyến. Đường cũ theo cây hiện tại và các đường WooCommerce còn hiệu lực. Kiểm tra URL cũ đã phát hành khi đổi slug hay cha. Hệ thống không duy trì lịch sử vô hạn của mọi slug. Lưu danh sách và bổ sung chuyển hướng tường minh khi đổi.
- `dn_primary_term` ưu tiên danh mục chính đã chọn nếu mẫu còn được gán vào đó, sau đó chọn cấp sâu nhất và ưu tiên ID nhỏ khi bằng cấp. `dn_trail` là nguồn chung cho `dn_crumb` và BreadcrumbList. Bài viết dùng chuyên mục và tên thực. Tên có dấu & được giải mã trước khi đưa vào JSON.
- Liên kết mẫu, thẻ và menu nhập tay cần kiểm tra khi đổi slug. Không rút gọn bằng thay chuỗi hàng loạt trong database. Sau chỉnh sửa, thử URL trực tiếp, URL cũ có `?q=navy&sap=az&color=N%C3%A2u&color=Xanh`, bộ lọc trên mobile và liên kết trong cả hai sitemap.
- Chạy `python -I tools/check-discovery.py` với bộ dữ liệu demo. Nếu thêm cấp phân loại, kiểm tra thêm cha/ông và đường dự phòng của slug trùng. Không tạo URL riêng cho từng tổ hợp lọc.
