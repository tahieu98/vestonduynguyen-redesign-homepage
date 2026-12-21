# Cây làm việc và phạm vi

Laragon dùng worktree hiện tại. Nhánh `codex/order-7-brand-footer` dành cho đợt chỉnh màu, banner và footer. Thư mục gốc là `G:\Marketing\Dunnio tailor\homepage-vestonduynguyen`. Đường dẫn Laragon `G:\laragon\www\vestonduynguyen-redesign-web-local` là junction tới `wordpress` tại đây. Cả hai đường dẫn cùng sửa một tệp. Không đồng bộ bằng sao chép, không xóa đệ quy junction. Không tạo checkout trống cho web đang chạy vì còn có mã cục bộ chưa được Git theo dõi.

| Khu vực | Trách nhiệm | Kiểm tra |
|---|---|---|
| wordpress/wp-content/plugins/dunnio-studio | CMS, lịch hiển thị, đường dẫn, dữ liệu SEO, lịch hẹn | Quyền, lưu/đọc lại, chuyển hướng, dữ liệu riêng tư |
| wordpress/wp-content/themes/dunnio | Template, hiển thị khối, giao diện, tương tác | Trang chủ, danh mục, bài, mẫu, trang thông tin, di động |
| tools | Bài kiểm tra, cập nhật chỉ mục, công cụ phát triển | Chạy từ gốc trên Laragon |
| docs | Bản đồ chức năng, vận hành, bàn giao và lịch sử | Đối chiếu tệp và trang sau mỗi thay đổi |
| .dunnio-local | Cấu hình riêng, bản sao lưu, dữ liệu dẫn xuất | Giữ ngoài Git và webroot |

HTML độc lập ở gốc và trình cài đặt ban đầu là luồng riêng. Tránh chạy lại seed, installer, local.py hoặc di chuyển cơ sở dữ liệu Laragon. WordPress core, WooCommerce, uploads và assets hiện không nằm trong phạm vi Git. Giữ bản sao riêng khi chuyển máy.

Các tệp theme, bài kiểm tra và tài liệu trước đợt chỉnh giao diện được lưu tại `.dunnio-local/before-order-7-20261221-160944/`. Dùng bản này để đối chiếu thay đổi trong những tệp chưa được Git theo dõi.

## Trình tự thay đổi

1. Xác nhận junction, nhánh, trạng thái Git và tài liệu. Sao lưu mã tùy biến và cơ sở dữ liệu trước thay đổi dữ liệu.
2. Lần từ màn hình → template → hook → dữ liệu. Giữ giao diện mặc định nếu chưa có cấu hình.
3. Kiểm tra cả quản trị và khách, desktop và mobile, liên kết chuẩn, dữ liệu máy đọc. Tạo lại chỉ mục khi nội dung thay đổi.
4. Cập nhật bản đồ, kết quả kiểm tra, rủi ro và cách hoàn tác. Chỉ ghi kết luận còn hiệu lực.
