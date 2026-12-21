# Dunnio Tailor · Nhà may Duy Nguyễn

[Website trên GitHub Pages](https://tahieu98.github.io/vestonduynguyen-redesign-homepage/)

Bản tĩnh gồm 104 trang HTML, trong đó có 37 mẫu trang phục, 32 mẫu vải, các bài viết, trang dịch vụ và trang 404. GitHub Pages xuất bản trực tiếp từ thư mục gốc của nhánh `main`. Không cần cài đặt gói hoặc chạy bước biên dịch.

## Các tệp chính

- `index.html` và `home.js` chứa trang chủ, trình chiếu, bộ sưu tập, mẫu vải và thư viện ảnh.
- Các thư mục theo đường dẫn chứa trang `index.html` tương ứng. `styles.css` và `app.js` dùng chung cho toàn bộ trang.
- `products.js` cung cấp dữ liệu cho tìm kiếm, danh sách đã lưu và bản xem trước lịch hẹn. `search-index.js` chứa chỉ mục bài viết, dịch vụ và danh mục. Đường dẫn trong hai tệp này được tính từ các trang con sử dụng chúng.
- `assets/` chứa hình ảnh, video và phông chữ Afacad. `assets/media/` chứa ảnh nội dung và các kích thước ảnh cho màn hình khác nhau.
- `sitemap.xml` liệt kê các trang công khai. `semantic-sitemap.json` mô tả liên kết giữa các nội dung.

## Cách hoạt động

Trình duyệt lọc và sắp xếp mẫu ngay trong từng danh mục. Trang [tìm kiếm](https://tahieu98.github.io/vestonduynguyen-redesign-homepage/tim-kiem/) hỗ trợ từ khóa tiếng Việt có dấu hoặc không dấu và mã mẫu. Danh sách yêu thích lưu mã mẫu trong `localStorage` của trình duyệt dưới khóa `dunnio.saved`.

**Đặt lịch chỉ là bản dùng thử.** Biểu mẫu kiểm tra dữ liệu và hiển thị bản xem trước trên thiết bị. Trang không gửi thông tin cho nhà may, không tạo lịch hẹn và không ghi thông tin liên hệ vào bộ nhớ lưu trữ của trang. Khách hàng có thể gọi số điện thoại hiển thị để đặt lịch thực tế.

Khi đổi địa chỉ xuất bản, cập nhật các URL trong siêu dữ liệu HTML, hai bản đồ nội dung và đường dẫn gốc của `404.html`. Khi đổi sản phẩm, cập nhật cả trang chi tiết, các danh mục liên quan và `products.js`, giữ nguyên mã định danh cho các mẫu đã lưu.
