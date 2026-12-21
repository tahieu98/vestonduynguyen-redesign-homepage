# SEO, liên kết nội dung và chỉ mục vector

## Ba lớp công bố

| Lớp | Công dụng |
|---|---|
| [Sitemap WordPress](http://vestonduynguyen-redesign-web-local.test/wp-sitemap.xml) | Danh sách URL chuẩn. /sitemap.xml chuyển 301 đến chỉ mục WordPress gồm năm tệp con. Chỉ bật xem trước trên local khi blog_public bằng 0. |
| JSON-LD trong HTML | Một đồ thị có Organization, WebSite, WebPage hoặc CollectionPage, BreadcrumbList, ItemList, Product hay BlogPosting tùy template. Dữ liệu lấy từ tiêu đề, mô tả, ảnh, SKU, phân loại và bài hiện tại. |
| [Bản đồ ngữ nghĩa](http://vestonduynguyen-redesign-web-local.test/semantic-sitemap.json) | application/ld+json. Dataset chứa @graph, URL, @id, mục đích, quan hệ phân loại, liên kết do biên tập chọn và điểm tương đồng. Có link alternate trong head. Dùng cho hệ thống tích hợp chủ động đọc đồ thị. |

Không gửi JSON tùy biến vào ô sitemap XML của Search Console. Công cụ tìm kiếm có thể dùng XML, liên kết HTML và schema theo hỗ trợ riêng. Không có bảo đảm bot đọc thuộc tính tùy biến, tăng hạng hoặc công nhận thẩm quyền. Máy .test chỉ phục vụ phát triển. `noindex` được giữ nguyên. Chưa gửi dữ liệu đến Google hay nền tảng AI.

## Quy trình cho SEO và Marcom

1. Mở [Dashboard → Bản đồ nội dung](http://vestonduynguyen-redesign-web-local.test/wp-admin/admin.php?page=dn-discovery). Chọn bài hoặc chuyên mục. Mở **SEO · Mục đích tìm kiếm và liên kết**.
2. Chọn giai đoạn chính. `learn` giải thích khái niệm, `compare` so sánh kiểu/vải, `shop` tìm mẫu để mua, `care` chăm sóc và `visit` chuẩn bị đến showroom. Chọn danh mục sản phẩm thật sự liên quan và mẫu minh họa còn công khai. Bài không có lựa chọn riêng kế thừa liên kết của chuyên mục chính. Mẫu có nhiều danh mục nên chọn danh mục chính trong Bố cục của sản phẩm.
3. Ví dụ bài phối vest chú rể chọn Vest cưới và mẫu vest cưới đen cài hoa. Bài linen gắn danh mục linen và vải Medici. Các liên kết mẫu hiện ở **Khám phá thêm**. Các mẫu và danh mục có thể trỏ ngược đến bài. Kiểm tra đoạn văn có ích với người đọc trước khi mở rộng liên kết.
4. Sau khi lưu tiêu đề, mô tả, thân bài, SKU, slug, trạng thái, quan hệ hoặc phân loại, cập nhật chỉ mục bằng lệnh bên dưới. Chạy lại khi thêm hoặc gỡ sản phẩm. Các khối quảng bá có lịch độc lập không đưa vào embedding. Kiểm tra trạng thái ở Dashboard. Tên và URL trên web được đọc trực tiếp từ CMS. Gợi ý cũ có đầu mút đã đổi bị gỡ ngay, cho tới lần chạy tiếp theo.
5. Chọn các truy vấn đại diện cho từng giai đoạn. Kiểm tra 5 kết quả đầu, ghi số kết quả đúng chủ đề, số URL hỏng và ví dụ sai. Chấm theo nhu cầu người tìm, tránh điều chỉnh ngưỡng theo một truy vấn. Xem lại gợi ý trước khi dùng làm liên kết do biên tập lựa chọn. Gợi ý đủ điều kiện được hiển thị tự động.

## Lập chỉ mục từ PowerShell tại thư mục dự án

```powershell
python -I tools/semantic.py
python -I tools/semantic.py --query "Chọn áo vest cho chú rể ngày cưới"
python -I tools/check-discovery.py
```

Chạy đầu tiên cập nhật gia tăng. Dùng `python -I tools/semantic.py --full` khi thay mô hình hoặc quy tắc. Truy vấn chỉ đọc chỉ mục hiện có, trả tối đa tám kết quả còn khớp. Trang tìm kiếm chính tiếp tục hỗ trợ tên và SKU. Việc cập nhật embedding được thực hiện bằng lệnh, không có tác vụ nền được cài vào Windows.

### Cài lại trên môi trường tương thích

Đã kiểm tra Python 3.11, torch 2.11.0 CPU, transformers 4.57.6, requests 2.31.0, sqlite-vec 0.1.6, Playwright 1.58.0, beautifulsoup4 4.14.3. Dùng môi trường Python riêng khi chuyển máy và cài các thư viện trên. Python cần hỗ trợ load_extension. Chạy từ gốc dự án.

```powershell
python -I -m pip install --target .dunnio-local/vector-packages sqlite-vec==0.1.6
python -I tools/download_model.py
python -I tools/semantic.py --full
```

Trình tải lấy mô hình công khai từ Hugging Face theo revision cố định và kiểm tra kích thước, SHA-256 của tệp LFS. Sau khi có tệp, vector hóa chạy cục bộ với local_files_only và safetensors. Không gửi văn bản trang đến dịch vụ embedding. PHP CLI tại đường dẫn ghi trong `tools/semantic.py`. Bootstrap `tools/wordpress-cli.php` từ chối môi trường khác, chỉ chạy CLI. Không chạy `prepare` để cập nhật chỉ mục. Lệnh đó chỉ dành cho khởi tạo dữ liệu ví dụ trên bản local này.

### Hợp đồng kỹ thuật

- `dn_graph_feed()` lấy post/product publish không mật khẩu, loại mẫu exclude-from-catalog, thu thập term và tổ tiên của chúng. Không đọc lịch tư vấn, người dùng, bản nháp, trang đã lưu, tệp, bình luận hay ghi chú riêng. Dữ liệu đưa vào gồm tên, nhãn danh mục, SKU, intent, tối đa 1.200 ký tự văn bản đã bỏ thẻ/shortcode. Không đưa mẫu lịch hẹn hay thông tin khách vào nội dung công khai.
- `sentence-transformers/paraphrase-multilingual-MiniLM-L12-v2`, revision `e8f8c211226b894fcb81acc59f3b34ba3efd5f42`, cắt tại 128 token, mean pooling có attention mask, chuẩn hóa L2. SQLite tại `.dunnio-local/topics.sqlite3` lưu docs với khóa loại:ID và băm bản ghi, vec0 với 384 số float và khoảng cách cosine. SQLite có thể xóa bản ghi cũ trong lần cập nhật khi đối tượng bị rút. Giữ tệp ngoài webroot, cùng chế độ bảo vệ với dữ liệu nội bộ.
- Truy vấn KNN chọn tối đa hai mẫu bổ sung cho mỗi bài/chuyên mục, cosine ≥ 0,36, chỉ trong danh mục được chọn trực tiếp và loại mẫu đã gắn. Điểm là độ tương đồng, không phải xác suất. Cặp tự động có chiều ngược. Không dùng gợi ý để đổi phân loại hay gán giá. Bản demo có quy mô nhỏ nên quét các ứng viên rồi lọc. Đánh giá lại chi phí trước khi mở rộng lên hàng nghìn mẫu.
- Bản chụp điểm, mã mô hình, thời gian UTC và hash nằm ở option `dn_embedding_snapshot` với autoload tắt. Trước khi ghi, PHP so lại hash của toàn bộ tập công khai. Nếu đang chỉnh sửa, chạy lại. Mỗi lần đọc kiểm tra lại hai đầu liên kết. `dn:needsRefresh` báo tập đã thay đổi. `@id` dùng canonical + #entity. isPartOf và category mô tả quan hệ cha. about là lựa chọn biên tập. dn:intent, dn:similar, dn:target và dn:cosine thuộc không gian tên riêng. Khi nhập đồ thị, tra @id để hợp nhất, giữ ID nội bộ và thời điểm lập chỉ mục, gỡ nút biến mất ở lần nhập đủ tiếp theo.
- Trang sản phẩm không giá chỉ có thông tin thật của mẫu. Không tự tạo giá, Offer, review hay sao để đạt điều kiện hiển thị nâng cao. Hiện tại mẫu không có giá nên có thể không đủ điều kiện Product rich results. Trang dùng một nguồn schema, tắt đầu ra trùng của WooCommerce trên template tương ứng. Nếu thêm plugin SEO, chỉ định lại một bên chịu trách nhiệm cho canonical, schema và sitemap.
- Trước go-live cần chuyển URL sang domain thật, xem lại điều khoản và nguồn ảnh, tạo lại chỉ mục theo môi trường được phê duyệt, kiểm tra robots, trạng thái HTTP, Schema.org Validator và Google Rich Results Test trên trang có thể truy cập. Chỉ bật lập chỉ mục khi được phép. Theo dõi báo cáo Search Console và số chuyển đổi thực tế sau phát hành.
