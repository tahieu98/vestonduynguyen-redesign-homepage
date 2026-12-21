# Dunnio Tailor on Windows

In **Laragon**, click **Start All**, then choose **www → vestonduynguyen-redesign-web-local**. You can also open [the site](http://vestonduynguyen-redesign-web-local.test/) or [WordPress admin](http://vestonduynguyen-redesign-web-local.test/wp-admin/) directly.

The optional **Start-WordPress.cmd** shortcut checks the site and opens it in your browser. If needed, it opens Laragon and waits for you to click **Start All**. **Stop-WordPress.cmd** leaves shared services running. **Stop All** in Laragon stops shared services for every project. The original standalone HTML preview retains its separate launcher and port 5173.

## Edit content

[Open the section editor](http://vestonduynguyen-redesign-web-local.test/wp-admin/admin.php?page=dn-layout-editor&object=12) for the homepage or choose **Bố cục** beside the corresponding page, article, product or category. See the [editor guide](docs/editor-guide.md), [technical map](docs/page-code-map.md) and [SEO and vector index workflow](docs/seo-knowledge-graph.md).

The initial administrator is **dunnio_editor**. Read the generated password in [.dunnio-local/Admin.txt](.dunnio-local/Admin.txt). Keep this file private. Change the password from the WordPress user profile if needed. The file records only the initial value.

| Dashboard | Content |
| --- | --- |
| [Products](http://vestonduynguyen-redesign-web-local.test/wp-admin/edit.php?post_type=product) | Titles, SKU, Màu sắc, short description, fitting notes, photos and gallery. Leave price empty to show the consultation option. |
| [Product categories](http://vestonduynguyen-redesign-web-local.test/wp-admin/edit-tags.php?taxonomy=product_cat&post_type=product) | Assign one child category beneath Sản phẩm may đo or Vải & phụ kiện vải. The description and optional category image supply the banner. |
| [Posts](http://vestonduynguyen-redesign-web-local.test/wp-admin/edit.php) | Use Mặc đẹp or Tin tức, an excerpt, featured photo and H2 headings for the contents list. The newest post leads its section. |
| [Pages](http://vestonduynguyen-redesign-web-local.test/wp-admin/edit.php?post_type=page) | Page introductions and the homepage title, introduction and first campaign photograph. Retain the demo page slugs. |
| [Showroom](http://vestonduynguyen-redesign-web-local.test/wp-admin/edit.php?post_type=dn_studio) | Use title for street address, excerpt for district and city, body for opening hours and featured image for the location. |
| [Đánh giá khách hàng](http://vestonduynguyen-redesign-web-local.test/wp-admin/edit.php?post_type=dn_review) | Customer name, service in excerpt, quotation in body and portrait as featured image. |
| [Lịch tư vấn](http://vestonduynguyen-redesign-web-local.test/wp-admin/edit.php?post_type=dn_visit) | Private demo requests. The record marked Kiểm thử Dunnio WP 8090 is synthetic test data. |
| [Menus](http://vestonduynguyen-redesign-web-local.test/wp-admin/nav-menus.php) | The Dunnio menu controls the main header and mobile navigation. |

## Page templates

The [classic theme](wordpress/wp-content/themes/dunnio/) uses front-page.php for the campaign, occasion selector, gallery and fabric explorer. Editors manage these sections, campaign content and service steps through WordPress. The plugin supplies initial defaults until the first layout save. The previous static index.html stays independent.

- [Vest nam](http://vestonduynguyen-redesign-web-local.test/vest-nam/) and [Tuytsi / Wool](http://vestonduynguyen-redesign-web-local.test/tuytsi-wool/) use catalog.php. Product pages use single-product.php.
- [Mặc đẹp](http://vestonduynguyen-redesign-web-local.test/mac-dep/) uses category.php. [The bespoke guide](http://vestonduynguyen-redesign-web-local.test/mac-dep/suit-bespoke-la-gi-giai-ma-suc-hut-cua-bieu-tuong-thoi-trang-nam-cao-cap/) uses single.php.
- [Saved items](http://vestonduynguyen-redesign-web-local.test/da-luu/) stay in the browser. Visitors can request a consultation for selected items. Shop, cart and checkout routes point to the catalogue, saved items and booking.
- [Showrooms](http://vestonduynguyen-redesign-web-local.test/he-thong-cua-hang/) and [appointments](http://vestonduynguyen-redesign-web-local.test/dat-lich/) use page.php, studios.php and visit.php.
- The [Dunnio Studio plugin](wordpress/wp-content/plugins/dunnio-studio/dunnio-studio.php) owns local post types, booking submissions, product colors and URL rules. Keep it and WooCommerce active.

## Laragon configuration

| Setting | Local value |
| --- | --- |
| Website | http://vestonduynguyen-redesign-web-local.test/ |
| Project under www | G:\laragon\www\vestonduynguyen-redesign-web-local |
| Junction target | G:\Marketing\Dunnio tailor\homepage-vestonduynguyen\wordpress |
| Apache virtual host | G:\laragon\etc\apache2\sites-enabled\vestonduynguyen-redesign-web-local.test.conf |
| Windows hosts entry | 127.0.0.1 vestonduynguyen-redesign-web-local.test |
| MySQL database | vestonduynguyen_redesign_web on 127.0.0.1 port 3306 |
| WordPress | 7.1.4 with WooCommerce 11.3.2, Apache 2.4.54 and PHP 8.1.10 |

The www entry is a Windows directory junction. Editing a file through either path changes the same file. Keep the junction pointed at the wordpress subfolder. The project root also contains private settings and backups. Apache accepts local requests to the demo on port 80. WordPress permalinks and the localhost folder redirect are in wordpress/.htaccess.

Run **Laragon → Apache → Reload** after changing virtual hosts. To check the site in Chrome, run **python -I -X utf8 tools/check.py** from the project root with Playwright installed. The tests use temporary profiles and do not submit appointments.

## Backups and recovery

The active CMS stores new edits in Laragon MySQL. The old standalone PHP and MySQL processes on ports 8090 and 3318 have been stopped. The previous database files remain in .dunnio-local/data for rollback and do not receive new edits. A pre-migration database export, previous configuration, hosts file snapshot and initial administrator details are in the directory recorded by .dunnio-local/laragon-backup-path.txt. The new SQL export is in .dunnio-local/backups.

For future backups, export vestonduynguyen_redesign_web and save wordpress/wp-content/uploads, the custom theme including assets and the Dunnio Studio plugin. Keep wordpress/wp-config.php and .dunnio-local private. The WordPress files, database, Windows hosts entry and Laragon settings are machine-specific. The original tools/prepare.py and tools/local.py scripts support the standalone demo workflow on a fresh checkout. Do not use them to recreate the active Laragon database.

## Scope and sources

Product photographs and reference names come from the public Veston Duy Nguyễn catalogue. [products.json](tools/products.json) records source URLs, edited display names, visual color classifications and demo SKUs where no code was supplied. Articles are original sample copy based on the requested topics. Review quotes, showroom details and campaign imagery came from the original homepage repository. Confirm rights, addresses, descriptions, inventory, codes and service terms before public use.

This is a local development environment. Use fictional contact details. Email and scheduled jobs are disabled, the 3D designer and map directions remain external, and orders, payments and live reservations are outside this demo. Production deployment needs a supported hosting stack, privacy and consent review, form abuse controls, notifications, backups and a review of all sample content.
