# Homepage redesign proposal

**Dunnio Tailor by Duy Nguyễn** · 18 December 2026

## Design objective

Present the Vietnamese tailoring house as a destination for personal style and consultation. The homepage should help visitors understand made-to-measure clothing, find inspiration for an occasion, explore fabrics and identify the appropriate showroom. An appointment is the primary conversion and the existing catalogue, 3D configurator, quotations and contact channels remain accessible.

The current website identifies the business as Dunnio Tailor, formerly Veston Duy Nguyễn. Its homepage features a showroom banner, style categories, 3D tailoring, customer reviews, collections, garment and fabric catalogues, a booking form, articles and store information. The client photos, showroom information, fabric samples, 3D video and reviews come from that website. The new campaign and cutting-table photos are AI-generated concepts. [Veston Duy Nguyễn homepage](https://www.vestonduynguyen.com/)

## Research and design decisions

| Reference | Observed approach | Application to Duy Nguyễn |
| --- | --- | --- |
| [Brioni, The Light of Rome](https://www.brioni.com/en/is/adv-fw-26) | A campaign unfolds through photographs with direct collection links. | Three full-screen photographs lead to the complete collection, wedding looks or linen swatches. Each chapter is selected manually. |
| [ZEGNA Su Misura](https://www.zegna.com/us-en/services/mens-tailoring/made-to-measure/) | Personal tailoring is presented alongside an appointment path. | Keep a calendar in the header and connect the selected showroom to the fitting request. |
| [Loro Piana menswear lookbook](https://de.loropiana.com/en/menswear-spring-summer-2026-7341LOOK02791.html) | A complete look connects individual garments and materials. | Filtering by occasion reveals a portrait, styling notes and the corresponding product category. |
| [Huntsman Savile Row](https://www.huntsmansavilerow.com/) · [Bespoke tailoring](https://www.huntsmansavilerow.com/pages/bespoke-tailoring) | Service categories, a direct appointment path, education on the tailoring service and prominent atelier locations. | Make consultation the primary action, explain the tailoring journey in three interactive steps and provide location-specific booking. |
| [Anderson & Sheppard](https://www.anderson-sheppard.co.uk/) | A concise brand story and clear entry points for bespoke tailoring and complementary clothing. House style, process and cloth are easy to discover. | Introduce Duy Nguyễn with a portrait-led opening, editorial typography and a clear structure around personal style, garments and cloth. |
| [The Armoury](https://www.thearmoury.com/) | Contemporary seasonal lookbooks, a custom and bespoke navigation section, artisan stories and editorial publications. Locations include Hong Kong and New York. | Use the customer gallery and style journal to show the tailoring in everyday settings. |

These references inform service hierarchy, editorial storytelling and client journeys. The visual composition, interface and localized copy are original to the proposed concept.

## Visual direction

- Ivory (`#FAF9F6`), ink (`#211D19`) and espresso (`#2B211B`) complement the warm light and brown pinstripes of the opening image.
- The homepage follows [Dunnio Tailor’s typography](https://dunniotailor.com/) with locally hosted Afacad. At the default browser text size, body copy is 18px and most controls are 17–18px. Upright headings leave room for Vietnamese tone marks. The opening line, “Vest may đo cho quý ông Việt,” identifies both the service and the audience.
- Seven concept photographs cover the three campaign slides, three collection portraits and the cutting table. They illustrate styling ideas. Customer portraits, reviews, fabric reference numbers and showrooms use the brand’s own material. The journal includes the [Triệu Việt Vương article photograph](https://www.vestonduynguyen.com/tin-tuc/kham-pha-dien-mao-cua-chi-nhanh-moi-104-trieu-viet-vuong).
- The header overlays the opening photograph and switches to ivory while scrolling. Visitors can use arrows, direct slide controls or a swipe. The campaign stays on the chosen image and respects reduced-motion preferences.

## Proposed homepage and interaction model

| Section | Purpose and interaction |
| --- | --- |
| Header and hero | Clear navigation, locally searchable service suggestions, shopping-bag shortcut to the existing cart and appointment calls to action. |
| Style discovery | Filter looks by work, wedding or daily wear. Each look opens its corresponding catalogue category. |
| Tailoring experience | Three expandable steps explain consultation, measurements and fitting. The accompanying photo changes as visitors explore. |
| Fabric explorer | Five selectable fabric families show actual sample images, descriptions, sample codes and links to the live catalogue. Linen and shirt cloth give a starting point for warmer weather. |
| Design studio | The existing 3D demonstration video and a direct entry to the live garment configurator. |
| Collections and testimonials | Three gallery photographs lead into six [Duy Nguyễn customer reviews](https://www.vestonduynguyen.com/khach-hang-danh-gia). Each 9:16 portrait opens the full photo. The side-by-side photo and review layout draws on [Hoàng Hà Mobile](https://hoanghamobile.com/). Visitors can swipe, use arrow keys or select a position directly. |
| Showrooms | Choose Hà Nội or TP. Hồ Chí Minh, select one of the six addresses from the original homepage, see opening hours and map directions, and start a prefilled appointment request. |
| Style journal | Selected original articles connect fashion education with real-life occasions and purchasing considerations. |
| Appointment and footer | Booking details, telephone, Zalo, social channels, existing product/service links and privacy terms. A mobile action bar makes calling and booking accessible during browsing. |

## Responsive behavior and conversion

The full-width campaign includes the brand wordmark, a navigation drawer, search, store locator and appointment access. On phones, the text moves below the model’s face, the cart moves into the drawer, and a call and booking bar appears after the campaign. The three-column lookbook becomes a single column. A selected occasion expands into an outfit guide.

The prototype can be evaluated using appointment-button clicks, completion of the appointment preparation form, use of the occasion and fabric controls, 3D configurator launches, showroom direction clicks and mobile contact taps. Analytics instrumentation can be connected during implementation using the brand's approved setup.

## Implementation and handoff

The project is standard HTML, CSS and JavaScript with its own local assets. Open `index.html` using a static HTTP server. The live catalogue, pricing, cart, search results, 3D configurator and articles use original site destinations. The booking prototype validates input, prepares a user-controlled email draft and links back to the official site. Production appointment submission requires the brand's server-side form integration.

The proposed design language and journey are ready for review. The service-process wording, showroom details, booking workflow and brand identity should be confirmed by the business before publication.
