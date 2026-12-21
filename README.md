# Duy Nguyễn / Dunnio Tailor — proposed homepage

## WordPress demo for Windows

Open Laragon, click **Start All**, and choose **www → vestonduynguyen-redesign-web-local** or [open the WordPress site](http://vestonduynguyen-redesign-web-local.test/). See the [Windows guide](WORDPRESS.md) for admin access, editing and recovery.

Open the [WordPress section editor](http://vestonduynguyen-redesign-web-local.test/wp-admin/admin.php?page=dn-layout-editor&object=12) or the [content graph dashboard](http://vestonduynguyen-redesign-web-local.test/wp-admin/admin.php?page=dn-discovery). Start with the [development and editorial guides](docs/README.md) for the local worktree, file map, SEO and tests.

## Original standalone prototype

An independent, Vietnamese-first homepage prototype using standard HTML, CSS and vanilla JavaScript. It pairs original customer, fabric and showroom photography with seven AI-generated concept images for the campaign, lookbook and cutting table.

## Run

Open XAMPP Manager (manager-osx), select **Manage Servers**, and start Apache Web Server (or **Start All**). Then open [http://vestonduynguyen-redesign-homepage.test/](http://vestonduynguyen-redesign-homepage.test/) in your browser. The domain is configured permanently in the Mac hosts file and XAMPP Apache virtual hosts. The prototype has no build command, external frontend package dependency or connection to the backup folder.

## Project files

- `index.html` — complete semantic homepage, mobile and desktop navigation and dialogs.
- `styles.css` — visual system, responsive layout and reduced-motion support.
- `app.js` — a three-slide campaign, menu drawer, occasion filters, tailoring steps, swatches, swipeable gallery, reviews, location selection, local search suggestions and appointment flow.
- `assets/` — local WebP images, logo, demo video and fonts. The homepage uses [Afacad](https://github.com/google/fonts/tree/main/ofl/afacad), served locally as a variable WOFF2 font with its license in `assets/afacad/OFL.txt`.
- `DESIGN-PROPOSAL.md` — luxury tailoring website research, design decisions and implementation notes.

## Preview behavior

The interactive sections work locally. Links to the existing catalogue, cart, quotations, articles, search and 3D configurator use the official website. Map links open Google Maps. The appointment form prepares a draft email for review and provides an option to open the official website; it requires server integration to accept online appointment submissions in production.
