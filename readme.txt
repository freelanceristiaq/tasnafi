TASNAFI Complete WordPress Theme
Version: 1.7.1

INSTALLATION
1. In WordPress, go to Appearance > Themes > Add New > Upload Theme.
2. Upload tasnafi-complete.zip and click Install Now.
3. Activate TASNAFI Complete.
4. Confirm WooCommerce is installed and active.
5. Go to Appearance > Customize > TASNAFI Homepage to edit homepage copy and upload a hero image.
6. Go to Appearance > Menus and assign menus to Primary Menu and Footer Menu.
7. Create the pages you need (Our Story, Contact, Shipping Information, Returns & Refunds, Privacy Policy).

WOOCOMMERCE
- Declares WooCommerce support and product gallery features.
- Homepage featured products use real WooCommerce products.
- Shop/category archives use WooCommerce's product loop.
- Cart, checkout, account, and product pages are rendered by WooCommerce.
- Product/category sections require products and categories to be created in WooCommerce.
- This theme does not provide payment gateways, supplier APIs, currency conversion, shipping rates, tax rules, email marketing subscriptions, or dropshipping automation. Configure those separately.

HOMEPAGE
The design follows the TASNAFI reference screenshot: announcement bar, centered header, pastel hero, benefits, category tiles, featured products, dark story banner, newsletter area, and footer.

IMPORTANT
This theme is a custom theme package and has not been tested on your hosting environment. Back up your website before installing. Test on a staging site first. Theme activation does not configure payment, shipping, taxes, legal policies, or product compliance.


PREMIUM PRODUCT PAGE UPDATE
- Preserves WooCommerce native product gallery, variation selection, price, stock, cart and reviews.
- Styles Color and Size variation buttons using the existing TASNAFI swatch script.
- Adds a browser-local wishlist toggle (not synced to customer accounts).
- Shows real WooCommerce rating data only when genuine reviews exist.
- Renames the Additional information tab to Specifications.
- Keeps the existing related-products carousel and card styling scoped separately.
- Product dimensions, care instructions, supplier details and review data must be entered/verified in WooCommerce; no demo claims are generated.


TASNAFI PREMIUM PRODUCT PAGE v1.2.0
- Reworks the product detail page to match the supplied premium reference layout.
- Adds full-width category navigation with search, account, wishlist and cart icons.
- Arranges the WooCommerce product gallery with vertical thumbnails on desktop and compact thumbnails on mobile.
- Keeps native WooCommerce variations, variation images, dynamic price, stock, add-to-cart and reviews.
- Adds demo-only Features, Dimensions and Care Instructions tabs. Replace all demo text with supplier-confirmed information before launch.
- Adds demo dispatch estimates and trust indicators; replace these with verified delivery and returns terms before launch.
- Shows a clearly labelled demo rating only when the product has no genuine reviews. Do not present demo content as real customer feedback.
- Existing wishlist toggle remains browser-local and is not synced across devices or customer accounts.

GITHUB DEPLOYMENT
- This package is arranged at repository root for the existing GitHub Actions workflow.
- Commit the files to the main branch. The workflow deploys to the configured active theme directory.
- Do not upload the repository ZIP in WordPress when using the existing GitHub Actions deployment.


PHASE 1 & PRODUCT DATA CLEANUP — 1.3.1
- Deployment workflow now detects the theme root at repository root or inside tasnafi-main/.
- Existing live deployment path is preserved by default; optional CPANEL_THEME_DIR secret can override it.
- Removed the enqueue attempt for a missing variation-swatches.js file; native WooCommerce variation script and swatches in main.js are used.
- Product detail CSS/JS and cart/checkout CSS/JS are loaded with filemtime cache-busting when their relevant pages are viewed.
- Homepage hero image now uses the Customizer media/URL setting with a bundled image fallback.
- Newsletter anchor now targets the footer newsletter widget area.
- Removed sample/demo ratings, demo dispatch claims, sample feature lists, and placeholder specifications from product detail output.
- Added supplier-verified product information fields in the WooCommerce product editor: Features, Dimensions/Specifications, Material, Care Instructions, and optional Dispatch Note.
- Product tabs appear only when corresponding verified information is entered.
- Native WooCommerce price, stock, attributes, variations, gallery, add-to-cart, reviews, and related products remain the source of truth.

IMPORTANT DEPLOYMENT NOTE
- The workflow keeps the existing default target directory for compatibility. Confirm the active theme folder on the server before deploying. If it is not tasnafi-complete, set the GitHub Actions secret CPANEL_THEME_DIR to the exact active theme path.
- Payment gateways, shipping zones, taxes and merchant eligibility must be configured in WooCommerce separately.


PHASE 2 — HOMEPAGE CMS DASHBOARD (1.4.0)
- Added Appearance > TASNAFI Homepage CMS.
- Editable hero copy, CTA labels/links, hero media and benefit points.
- Editable ticker messages and story copy.
- Four configurable product category cards with category slug, title, description, optional image, optional custom URL and visual tone.
- Editable promise panel, WooCommerce featured product category and product count.
- Four shopping confidence steps.
- Editable marquee banner, review heading/count, social profile and up to six social gallery images.
- Editable newsletter callout, header shop button label, footer brand copy and payment logo visibility.
- Settings are stored using WordPress options and sanitized on save.
- Homepage layout and existing design classes are retained.
- Phase 1 enqueue/deployment and product-data fixes are included in this package.


= Version 1.4.1 — Phase 3 Product Data =
* Added an optional Brand field to the WooCommerce product editor.
* Brand, product features, specifications, material, care instructions and dispatch notes are displayed only when entered for that product.
* Product stock messaging now distinguishes backorders from ordinary in-stock products.
* Product title, pricing, sale pricing, images, gallery, attributes, SKU, ratings, reviews and related products continue to use native WooCommerce product data.
* No fabricated ratings, review counts, product claims or delivery promises are added by the theme.


/* TASNAFI v1.5.3: align topbar with the full-width header container */
.tasnafi-topbar-inner.container{width:min(1328px,calc(100% - 64px));}
.tasnafi-market-form{gap:9px;}
.tasnafi-market-flag{display:inline-flex;width:18px;height:12px;flex:0 0 18px;overflow:hidden;border-radius:2px;box-shadow:0 0 0 1px rgba(255,255,255,.22);}
.tasnafi-market-flag svg{display:block;width:100%;height:100%;}
.tasnafi-market-form select{max-width:190px;}
.tasnafi-premium-footer .tasnafi-footer-social .tasnafi-social-icon svg{display:block;width:17px;height:17px;fill:currentColor;}
.tasnafi-premium-footer .tasnafi-footer-social .tasnafi-social-icon{font-size:0;}
@media(max-width:650px){
 .tasnafi-topbar-inner.container{width:calc(100% - 32px);}
 .tasnafi-market-form{gap:6px;}
 .tasnafi-market-flag{width:16px;height:11px;flex-basis:16px;}
 .tasnafi-market-form select{max-width:142px;}
}


PHASE 1 — CORE BRAND PAGES (v1.6.0)
- Adds dedicated Our Story, FAQ and Contact pages with responsive styling consistent with the existing TASNAFI palette.
- Creates the three pages automatically on an administrator's next wp-admin visit if they do not already exist. Existing pages and content are preserved.
- Contact form uses WordPress nonce validation and sends enquiries to the WordPress Administration Email (Settings > General). Configure reliable SMTP delivery before launch.
- FAQ content is general store guidance. Shipping, returns, payment, taxes, privacy and legal details must be completed and verified by the store owner before launch.
- Adds Our Story, FAQs and Contact to the fallback primary navigation and adds FAQ to the footer support links.
- Does not modify the approved homepage layout or country homepage routing.
\n= 1.7.0 =\n* Added WordPress Dashboard CMS for Our Story, FAQ and Contact pages.\n* Added FAQ custom post type and FAQ categories.\n* Added editable contact form recipient and message settings.\n* Preserved existing TASNAFI homepage and country routing.\n

CHANGELOG 1.7.1 - AUDIT, BUG FIXES AND HARDENING
- Fixed: Delivery Information and Returns & Refunds panels are now registered on the product page (they were removed instead of added).
- Fixed: product trust row links to the real /shipping-information/ and /returns-refunds/ pages; links are omitted if a page is missing or unpublished.
- Fixed: the theme no longer fatals when WooCommerce is inactive (safe fallbacks for is_product(), is_shop(), etc.).
- Cleaned: cart/checkout CSS and JS are registered once (inc/setup/enqueue.php); cart JS loads on the cart page only.
- Cleaned: policy, Our Story/FAQ/Contact and dashboard CSS load only on their own pages; policy CSS depends on tasnafi-main.
- Hardened: mini-cart quantity respects stock/maximum purchase quantity and WooCommerce validation; wishlist failures return real error responses.
- Country routing: crawlers are never redirected by IP; geolocation no longer falls back to the web server's own IP (filter: tasnafi_country_geolocation_fallback).
- Accessibility: skip-to-content link; main landmark ids on search and 404 pages.
- Performance: removed ~140 KB of exact-duplicate rules from main.css (cascade-neutral), preconnect hints for Google Fonts, working asset cache-busting.
- Removed unreferenced placeholder files and dead homepage prototype assets.
- Deployment: GitHub Actions workflow now validates, backs up, stages, health-checks and can roll back.
