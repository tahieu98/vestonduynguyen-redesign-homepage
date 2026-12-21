# Trạng thái đối chiếu trên Laragon

Kiểm tra CMS, đường dẫn và SEO ngày 20/12/2026. Kiểm tra đợt màu thương hiệu, banner và footer ngày 21/12/2026. Các con số là mốc của dữ liệu mẫu. Xem [cách kiểm tra lại](handoff-checklist.md).

| Khu vực | Bằng chứng trên máy local |
|---|---|
| Đường dẫn | Junction chỉ tới thư mục wordpress. 101 URL trong năm sitemap con trả HTTP 200, canonical trùng URL. 69 đường sản phẩm và 11 đường danh mục cũ chuyển 301 kèm tham số lọc. Đường sai không có danh mục trả 404. |
| Dữ liệu máy đọc | 92 nút gồm 69 mẫu, 13 danh mục sản phẩm tính cả hai gốc, tám bài, hai chuyên mục. Kiểm tra đầu mút, schema, BreadcrumbList và danh sách so với HTML. Mã hóa dấu & đã được xử lý. |
| Vector | Lần chạy lại không đổi nội dung ghi nhận 0 bản cần vector hóa. Có 28 liên kết tự động tính cả chiều ngược. Truy vấn “Chọn áo vest cho chú rể ngày cưới” trả Vest cưới đầu tiên. Cần đánh giá nhiều truy vấn khi nội dung thay đổi. |
| Trình sửa | Đã mở chín nhóm trang chủ, danh mục, sản phẩm, bài và bản nháp. Trên bản nháp 212 đã chọn ảnh thật từ thư viện, thêm khối 4:5 với giờ bắt đầu và kết thúc, đổi thứ tự, lưu, xem trước rồi xóa phần thử và so khớp bản ban đầu. Kiểm tra trang Dashboard đồ thị có đủ mười dòng bài và chuyên mục. |
| Lịch và quyền | Đã thử biên thời gian, ngày sai, cờ ẩn, mặc định, quyền khách, loại bản nháp và bảo vệ bằng mật khẩu, bỏ liên kết cũ. Chưa kiểm thử ma trận tài khoản của mọi vai trò tùy biến. |
| Giao diện | Chrome 1440 và 390 px. Kiểm tra banner tự chạy, dừng/phát, focus và giảm chuyển động, màu nút, quy trình, vải, bộ lọc, đánh giá, ảnh phóng to, tìm SKU, mẫu lưu, chuyển sang form và mục lục. Footer không tràn ngang ở chín chiều rộng từ 320 đến 1440 px. Đã xem ảnh desktop, tablet và điện thoại. |

## Giới hạn còn lại

- Bốn chính sách đang chờ duyệt. Dữ liệu demo và ảnh cần chủ thương hiệu xác nhận trước khi công bố. Chưa mô phỏng mọi codec video, mọi thiết bị hay các plugin cache.
- Chỉ mục cập nhật theo lệnh. Điểm cosine và liên kết tự động là gợi ý. Kiểm tra timeout và chi phí khi quy mô tăng. Không có cam kết về thứ hạng, lập chỉ mục bên ngoài hay rich result.
- Domain .test, mail thử nghiệm, WP-Cron tắt, không có thanh toán hay đồng bộ cửa hàng thật. Chưa triển khai production, chưa kiểm thử Search Console trực tiếp.
- WordPress lưu bố cục bằng meta. Lịch sử phiên bản mặc định của thân bài không phục hồi toàn bộ meta. Dùng sao lưu định kỳ. Đổi slug thủ công cần đối chiếu link nhập tay và redirect cũ.
