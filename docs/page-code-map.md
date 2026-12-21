# Từ màn hình đến mã nguồn

T là `wordpress/wp-content/themes/dunnio`, P là `wordpress/wp-content/plugins/dunnio-studio`, R là thư mục gốc. Bảng này là nguồn cho chỉ mục JSON. Phân tách tệp bằng dấu phẩy. Mỗi hàng có một chức năng chính.

| ID | Giao diện và đường dẫn | Nơi chỉnh sửa | Dữ liệu và hành vi | Tệp | Kiểm tra |
|---|---|---|---|---|---|
| shell | Header, menu, footer, mobile | Appearance → Menus, Pages | primary, footer theo bốn nhóm, kênh liên hệ và biểu tượng mạng xã hội, link chính sách đã xuất bản, nút theo màu nền, tìm kiếm | T/header.php, T/footer.php, T/functions.php, T/symbols.php, T/base.css, T/studio.css, T/studio.js | tools/check.py |
| editor | Dashboard → Bố cục trang chủ, Bố cục trong danh sách | Trang, bài, sản phẩm, term | _dn_layout, _dn_topics, nonce, quyền, ngày giờ và Media Library | P/layout-screen.php, P/sections.php, P/editor.js, P/editor.css, P/defaults.php | tools/check-cms.php |
| campaign | / banner, bộ sưu tập, quy trình, vải, video, thư viện ảnh | Trang chủ ID 12 | dn_public_rows, hẹn lịch, vòng lặp 6,5 giây, nút dừng/phát, giảm chuyển động | T/front-page.php, T/home-section.php, T/content-sections.php, T/home.js, T/base.css, T/studio.css, P/defaults.php | tools/check.py |
| landing | /bo-suu-tap/, dịch vụ, chính sách, trang mới | Pages → Bố cục và nội dung | _dn_layout, ảnh đại diện, khối mặc định theo slug | T/page.php, T/content-sections.php, P/defaults.php, R/tools/prepare-editor.php | tools/check-cms.php |
| catalog | /san-pham-may-do/, /vest-nam/, /tuytsi-wool/ | Products → Categories, Pages cho hai trang gốc | product_cat, thumbnail_id, lọc màu, danh sách công khai | T/catalog.php, T/functions.php, T/studio.js, P/seo.php, P/routes.php | tools/check-discovery.py |
| product | /vest-hai-hang-khuy-mau-caramel-bno1m14/ | Products → Edit, Bố cục | WooCommerce SKU, Màu sắc, ảnh, giá, danh mục chính | T/single-product.php, T/functions.php, P/dunnio-studio.php, P/routes.php | tools/check.py |
| journal | /mac-dep/, /tin-tuc/, bài chi tiết | Posts → Categories và Posts | category, H2, mục lục, bài nổi bật, liên kết sản phẩm | T/category.php, T/single.php, T/studio.js, P/graph.php | tools/check.py |
| search | /?s=132505 và /da-luu/ | Products, Posts, Pages | _sku, localStorage dunnio.saved, danh sách ID | T/search.php, T/page.php, T/studio.js, T/functions.php | tools/check.py |
| booking | /dat-lich/ | Lịch tư vấn | dn_visit private, nonce dn_visit, kiểm tra form | T/visit.php, T/studio.js, P/dunnio-studio.php | tools/check.py |
| locations | /he-thong-cua-hang/, /khach-hang-danh-gia/ | Showroom, Đánh giá khách hàng | dn_studio, dn_review, menu_order, ảnh, trích dẫn, đặt lịch theo showroom và Google Maps | T/studios.php, T/page.php, T/home-section.php, T/home.js, T/studio.css, P/dunnio-studio.php | tools/check.py |
| urls | Đường dẫn cũ, URL chuẩn và breadcrumb | Sửa slug, danh mục cha, danh mục chính | dn_routes, dn_primary_term, dn_trail | P/routes.php, P/seo.php, T/functions.php | tools/check-discovery.py |
| structured | /wp-sitemap.xml, /sitemap.xml, mã nguồn HTML | CMS của từng đối tượng | WebSite, WebPage, Organization, Product, BlogPosting, ItemList, BreadcrumbList | P/seo.php, P/routes.php | tools/check-discovery.py |
| semantic | /semantic-sitemap.json và Khám phá thêm | Dashboard → Bản đồ nội dung, Bố cục → SEO | _dn_topics, dn_embedding_snapshot, topics.sqlite3 | P/graph.php, P/index-screen.php, T/content-sections.php, R/tools/semantic.py, R/tools/download_model.py, R/tools/wordpress-cli.php | tools/check-discovery.py |
| operations | Laragon www và kiểm tra local | Cấu hình Windows | Junction, Apache, MySQL, bản sao lưu | R/WORDPRESS.md, R/tools/laragon.py, R/tools/docs-index.py | tools/docs-index.py |
