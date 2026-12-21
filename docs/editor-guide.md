# Hướng dẫn biên tập trong WordPress

## Chỉnh trang chủ

1. Đăng nhập và mở [Dashboard → Bố cục trang chủ](http://vestonduynguyen-redesign-web-local.test/wp-admin/admin.php?page=dn-layout-editor&object=12). Có chín nhóm mặc định. Bấm tên nhóm, sau đó bấm từng ảnh, mẫu vải hoặc bước để mở nội dung con.
2. Ở banner đầu tiên, giá trị trống kế thừa tiêu đề, thân bài và ảnh đại diện của [trang chủ](http://vestonduynguyen-redesign-web-local.test/wp-admin/post.php?post=12&action=edit). Dùng xuống dòng ngắn để chủ động chia tiêu đề. Chọn **Chọn ảnh / video**, lấy tệp trong Media Library, điền mô tả. Ảnh nền phủ màn hình nên giữ chủ thể ở vùng giữa hoặc hơi lệch phải. Kiểm tra lại bản điện thoại.
3. Chọn **+ Thêm mục** để thêm slide, mẫu vải, ảnh, thẻ hoặc bước. Đặt chữ và đường dẫn cùng nhau. Ví dụ `/vest-cuoi/` hoặc `#collections`. Liên kết mặc định tới bộ sưu tập sẽ mở trang bộ sưu tập khi khối đang tắt.
4. Dùng ↑ ↓ để đổi thứ tự, **Tạm ẩn** để giữ nội dung hoặc × để bỏ. Banner luôn đứng trước các nhóm còn lại khi được bật. Nhóm trang chủ bị xóa có thể thêm lại từ mẫu mặc định. Việc này không khôi phục nội dung tùy chỉnh đã xóa.
5. **Lưu bố cục** cập nhật ngay phần bố cục, giữ nguyên trạng thái xuất bản. **Xem trang** mở trang thật hoặc bản xem trước cho bản nháp. Muốn đổi tiêu đề trang, nội dung trình soạn thảo hay trạng thái xuất bản, chọn **Sửa nội dung gốc**. Khi chuyển giữa các cửa sổ, tải lại để tránh lưu bản cũ. Nếu nhận thông báo xung đột, sao chép phần đang soạn rồi tải lại để so sánh.
6. Sửa thông tin riêng từng địa điểm tại **Showroom** và lời nhận xét tại **Đánh giá khách hàng**. Thứ tự lấy theo Order. Trang chủ lấy ba showroom và ba bài mới nhất. Đổi nội dung bài ở **Posts**.

Banner tự chuyển sau 6,5 giây. Nút dừng/phát ở góc dưới cho phép dừng hoạt ảnh. Chế độ giảm chuyển động mở trang ở trạng thái dừng. Khi liên kết banner nhận focus, trình chiếu dừng cho đến khi người dùng bấm phát. Rời màn hình hoặc ẩn tab tạm dừng. Banner gồm một ảnh tĩnh không cần nút dừng/phát. Video nền tắt tiếng. Với video cần âm thanh hoặc điều khiển phát, dùng khối văn bản và media.

## Thêm khối trên trang khác

- Vào danh sách [Pages](http://vestonduynguyen-redesign-web-local.test/wp-admin/edit.php?post_type=page), [Posts](http://vestonduynguyen-redesign-web-local.test/wp-admin/edit.php), [Products](http://vestonduynguyen-redesign-web-local.test/wp-admin/edit.php?post_type=product), [chuyên mục](http://vestonduynguyen-redesign-web-local.test/wp-admin/edit-tags.php?taxonomy=category) hoặc [danh mục sản phẩm](http://vestonduynguyen-redesign-web-local.test/wp-admin/edit-tags.php?taxonomy=product_cat&post_type=product). Di chuột lên dòng và chọn **Bố cục**. Trên màn hình sửa thường có cùng nhóm **Duy Nguyễn · Bố cục & lịch hiển thị**. Trong Gutenberg có thể phải kéo mở **Meta Boxes** dưới cùng. Với nội dung mới, lưu nháp hoặc tạo term trước.
- Chọn **Văn bản và media** cho tiêu đề, đoạn văn bản thuần, ảnh/video và nút. Có sáu tỷ lệ 1:1, 3:2, 4:5, 16:9, 9:16, 21:9. Chọn trái, phải hoặc toàn chiều ngang. Tệp được cắt phủ khung. Dùng tệp cùng tỷ lệ để tránh mất chi tiết. Bố cục xếp dọc trên điện thoại. Chọn **Nhóm thẻ** cho ảnh dọc 4:5 và liên kết. Chọn **Các bước** cho quy trình kèm một ảnh. Khối có thể lặp lại.
- Trên trang thông tin, khối nằm sau phần nội dung chính. Trên danh mục, khối nằm trước danh sách sản phẩm hoặc bài viết. Hai trang danh mục gốc nhận khối từ Page trước rồi đến term. Trong bài viết và sản phẩm, khối nằm sau nội dung chính và trước liên kết gợi ý. Trình sửa không can thiệp menu, form hẹn hay logic bộ lọc.
- Quyền theo WordPress. Người có quyền sửa bài có thể sửa bố cục bài đó. WooCommerce quản lý quyền sửa sản phẩm và danh mục riêng. Dùng tài khoản được cấp quyền tương ứng. Không có thay đổi quyền tự động.

## Hẹn lịch chiến dịch

Dùng giờ Việt Nam, định dạng của ô ngày phụ thuộc trình duyệt. Với chiến dịch từ 08:00 ngày 01/03 đến hết ngày 07/03, đặt kết thúc 00:00 ngày 08/03. Bắt đầu được tính, kết thúc không tính. Trống một đầu nghĩa là không giới hạn đầu đó. Điều kiện khối cha và từng mục đều phải đúng. Giữ một slide thường trực để luôn có ảnh khi hết lịch. Mốc thời gian được xét khi tải lại trang. Nếu sau này bật cache HTML, đặt thời gian hết hạn phù hợp và xóa cache vào giờ chuyển chiến dịch.

## Chính sách chờ duyệt

[Mua hàng](http://vestonduynguyen-redesign-web-local.test/wp-admin/admin.php?page=dn-layout-editor&object=212) · [Giao hàng](http://vestonduynguyen-redesign-web-local.test/wp-admin/admin.php?page=dn-layout-editor&object=213) · [Bảo hành và đổi trả](http://vestonduynguyen-redesign-web-local.test/wp-admin/admin.php?page=dn-layout-editor&object=214) · [Thanh toán](http://vestonduynguyen-redesign-web-local.test/wp-admin/admin.php?page=dn-layout-editor&object=215)

Đây là bản nháp có gợi ý biên tập. Thay lời nhắc ở cả thân trang và khối, xác nhận điều khoản với người phụ trách rồi xuất bản. Footer chỉ hiện trang đã xuất bản và không đặt mật khẩu. Giữ slug gốc. Không tự điền chi phí, thời hạn hoặc cam kết khi chưa được xác nhận.
