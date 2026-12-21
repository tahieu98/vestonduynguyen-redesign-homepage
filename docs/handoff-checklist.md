# Bàn giao cho phiên phát triển tiếp theo

## Khi bắt đầu

1. Đọc [mục lục](README.md), [cây làm việc](repository-layout.md), [kết quả](acceptance-status.md) và hàng chức năng trong [bản đồ mã](page-code-map.md). Kiểm tra `git status --short`, `git worktree list`, `git log -5 --oneline`. Mã tùy biến có thể chưa theo dõi. Git diff không liệt kê đầy đủ tệp untracked.
2. Xác nhận `Get-Item -LiteralPath 'G:\laragon\www\vestonduynguyen-redesign-web-local' | Select-Object LinkType,Target` chỉ tới wordpress trong dự án. Mở trang .test, kiểm tra tài khoản có quyền cho đúng màn hình. Không chạy lại cài đặt hay seed để sửa giao diện.
3. Tìm tính năng bằng `python -I tools/docs-index.py --find _dn_layout`. Tìm định nghĩa cụ thể bằng `rg -n "dn_trail|dn_related" wordpress/wp-content/plugins/dunnio-studio wordpress/wp-content/themes/dunnio`. Đối chiếu với nội dung trong CMS trước khi sửa mặc định.
4. Sao lưu cơ sở dữ liệu và mã hiện tại trước thay đổi có tác động tới dữ liệu. Giữ riêng các cấu hình máy, tệp tải lên, ảnh chụp quản trị và mật khẩu. Chỉ dùng dữ liệu thử cho lịch tư vấn.

## Kiểm tra

Từ gốc dự án, khi Laragon đã chạy, dùng PowerShell.

```powershell
$php = 'G:\laragon\bin\php\php-8.1.10-Win32-vs16-x64\php.exe'
$theme = 'wordpress/wp-content/themes/dunnio'
$plugin = 'wordpress/wp-content/plugins/dunnio-studio'
Get-ChildItem $theme,$plugin -Filter *.php | ForEach-Object { & $php -l $_.FullName }
node --check "$theme/home.js"
node --check "$theme/studio.js"
node --check "$plugin/editor.js"
& $php tools/check-cms.php
python -I tools/check.py
python -I tools/semantic.py
python -I tools/check-discovery.py
python -I tools/docs-index.py --check
```

Các bài kiểm tra nhằm vào bộ dữ liệu demo hiện tại. Khi thay SKU, bài nổi bật, cấu trúc liên kết hoặc xuất bản chính sách, cập nhật fixture tương ứng. Không bỏ kiểm tra chỉ để có kết quả xanh. Kiểm tra tay bằng bản nháp có ảnh, tỷ lệ, giờ hiển thị, danh sách liên kết. Lưu, tải lại, xem trước và hoàn tác phần thử nghiệm. Kiểm tra chuyển slide với chuyển động bình thường và giảm chuyển động. Thử bàn phím, lọc, ảnh, video và màn hình di động.

## Khi kết thúc

- Sửa hàng tương ứng trong page-code-map.md rồi chạy `python -I tools/docs-index.py` và `python -I tools/docs-index.py --check`. Không chỉnh JSON bằng tay. Bổ sung luồng dữ liệu nếu thay điểm lưu, quyền hoặc hook.
- Cập nhật [trạng thái](acceptance-status.md) bằng kết quả đo được, ghi nguyên nhân và quyết định còn hiệu lực vào [lịch sử](change-history.md). Hợp nhất mục trùng theo chức năng. Bỏ diễn biến thử sai đã hết giá trị, nội dung yêu cầu thô, bí mật và thông tin khách.
- Ghi chú ảnh hưởng tới nội dung đã lưu, đường chuyển hướng, bước lập chỉ mục và hoàn tác. Kiểm tra diff cả file mới trước khi chia sẻ.
- Bản sao trước lần chuyển sang bố cục CMS nằm tại `.dunnio-local/before-sections-20261220-165642/`, gồm database.sql, dunnio, dunnio-studio và tools. Để xử lý sự cố, tạo bản sao hiện tại trước, thử phục hồi mã và database trên bản local tách biệt. Khôi phục SQL sẽ thay dữ liệu biên tập phát sinh sau thời điểm sao lưu. Không nhập đè database đang dùng khi chưa được chấp thuận. Nếu chỉ lỗi chỉ mục, chạy lại `--full` và đối chiếu Dashboard.

## Phát hiện thay đổi chưa ghi nhận

Chạy `python -I tools/docs-index.py --check` trước khi sửa và sau khi bàn giao. Trường `sha256_lf` ghi dấu vân tay SHA-256 sau chuẩn hóa xuống dòng của tệp PHP, CSS, JS trực tiếp trong theme và plugin, tài liệu Markdown trong docs và các tệp tham chiếu trong bảng chức năng. Nếu lệch, đọc danh sách Changed để cập nhật tài liệu đúng chỗ rồi tạo lại chỉ mục. Trường `features` ánh xạ màn hình và tệp. Công cụ không ghi thông tin CMS, database, ảnh và cấu hình máy. Với dữ liệu đó cần kiểm tra WordPress, bản sao lưu và Dashboard riêng.
