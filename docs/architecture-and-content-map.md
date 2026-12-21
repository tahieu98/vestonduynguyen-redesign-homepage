# Kiến trúc và luồng dữ liệu

## Môi trường

Laragon chạy Apache 2.4.54, PHP 8.1.10, MySQL 8.0.30. WordPress 7.1.4 và WooCommerce 11.3.2 dùng database `vestonduynguyen_redesign_web`, tiền tố `dn_`. Kiểm tra lại phiên bản trước khi nâng cấp. Trang chủ tĩnh có ID 12. Giờ biên tập là Asia/Ho_Chi_Minh. Chế độ local giữ `blog_public=0`, email thử nghiệm và WP-Cron tắt. Gốc phục vụ là `wordpress`. Tài nguyên riêng ở thư mục ngang cấp.

```mermaid
flowchart LR
  Guest[Khách] --> Apache --> WP[WordPress]
  WP --> Routes[Plugin routes.php]
  Routes --> Theme[Theme dunnio]
  Theme --> Woo[WooCommerce và taxonomy]
  Theme --> Sections[Khối đang hiển thị]
  Editor[Biên tập viên] --> CMS[WordPress admin]
  CMS --> Meta[postmeta và termmeta]
  Meta --> Sections
  CMS --> Woo
  Guest --> Saved[localStorage]
  Saved --> Visit[Form tư vấn]
  Visit --> Private[dn_visit riêng tư]
  Woo --> Feed[Đối tượng công khai]
  Meta --> Feed
  Feed --> CLI[PHP CLI và Python]
  CLI --> Vec[sqlite-vec]
  Vec --> Snapshot[Điểm tương đồng trong options]
  Snapshot --> Links[Liên kết và JSON-LD]
  Feed --> Links
  Feed --> XML[WordPress sitemap]
```

## Trách nhiệm

- WordPress phân giải request. Plugin `dunnio-studio.php` đăng ký loại nội dung, nạp các mô-đun và xử lý form. Theme `functions.php` chọn template WooCommerce và nạp CSS, JS theo thời điểm sửa tệp. Cả plugin và WooCommerce phải hoạt động.
- Khách tra cứu tên hoặc SKU, lọc trên trình duyệt và lưu ID mẫu vào `dunnio.saved`. Form chuyển qua `admin-post.php`, kiểm tra nonce và các trường cần thiết, lưu `dn_visit` riêng tư. Không đồng bộ đơn hàng hay lịch hẹn thật. Shop, cart, checkout và tài khoản được điều hướng sang các màn hình tư vấn tương ứng.
- Biên tập viên dùng trình sửa riêng hoặc metabox theo quyền đối tượng. `_dn_layout` lưu mảng có thứ tự trên bài/trang/sản phẩm hoặc term. Khi chưa có meta, `defaults.php` trả nội dung ban đầu. Mảng đã lưu rỗng có nghĩa là chủ động xóa toàn bộ. Lưu riêng dùng nonce, quyền edit_post/edit_term và phiên bản bố cục. Không mở hai cửa sổ để cùng sửa một nội dung.
- Mỗi hàng có type, title, body, tag, label, url, media, alt, layout, ratio và có thể có items. Trường chỉ dùng khi template tương ứng hỗ trợ. Media dùng ID tệp. Asset mặc định nằm trong theme. Giờ bắt đầu và kết thúc áp dụng độc lập cho hàng cha và con. Server lọc tại mỗi lượt tải, không đưa hàng bị ẩn vào HTML. Không có tiến trình nền thay đổi trang đã mở.
- `_dn_topics` lưu intent, terms, products và primary. `graph.php` đọc đối tượng công khai và đối chiếu bản băm với `dn_embedding_snapshot`. Python chỉ chạy khi lập chỉ mục hoặc truy vấn. Web vẫn hoạt động khi không có Python. Xem [quy trình SEO](seo-knowledge-graph.md).
- `dn_review` và `dn_studio` có màn hình riêng. Trang lấy tên, trích dẫn, ảnh đại diện và thứ tự từ CMS. `dn_visit` không tham gia sitemap hoặc mô hình. Không lưu yêu cầu tư vấn trong tài liệu, ảnh minh họa hoặc bộ dữ liệu thử.
