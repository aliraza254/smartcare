# Smartcare WordPress Theme - Project Guidelines & Context

## Project Overview
- **Theme Name**: Smartcare
- **Theme Directory**: `D:\My Work\Applicode\2026\10\178smartcare\themes\smartcare`
- **HTML Templates Source**: `D:\My Work\Applicode\2026\10\178smartcare\themes\smartcare\html`
- **Deployment**: Direct FTP upload to server. No Astra child theme or Elementor dependencies.

## Absolute Rules & Principles

### 1. Zero-Fallback / Strict Conditional Rendering Policy
- **Never** render fallback/default text, placeholder images, or dummy links if an ACF field is empty.
- Every section and sub-element must be wrapped in `if ( ! empty(...) )` or `if ( have_rows(...) )`.
- If the admin has not entered content for a section or element in WP Admin, that section or element **must be completely hidden/omitted** from the frontend output.

### 2. ACF PRO Architecture
- All content is editable via **Advanced Custom Fields (ACF) PRO**.
- Global elements (Header, Footer, Company Contact, Default Schema) are managed via an **ACF Options Page** (`Theme Settings` / `smartcare-theme-settings`).
- Template-specific content (Hero, Highlights, Story, Spec Numerals, New Models, Finishes Look, Features, FAQs, Showroom, CTA, Newsletter) is managed via ACF field groups attached to their respective templates.
- ACF field groups are maintained via Local JSON in `acf-json/` (`group_*.json`).
- `inc/admin.php` automatically syncs Local JSON files into the database on `admin_init`, so they appear immediately in **Custom Fields > Field Groups (All)**.
- `inc/admin.php` unifies all ACF tabs into a single top bar and controls field visibility so only the active tab's fields are visible without splitting or orphan tab bars down the page.

### 3. 1:1 Design, CSS & JS Parity
- Keep visual styling, scoped CSS, animations, and JS behaviors 100% identical to the source HTML templates in `html/`.
- Scoped CSS classes:
  - Header: `.svh`, `.svh-marquee`, `.svh-barwrap`, `.svh-bar`, `.svh-drawer`, `.svh-pre`
  - Footer: `.svf`, `.svf-contact`, `.svf-main`, `.svf-grid`, `.svf-bottom`
  - Homepage: `.svp`, `.svp-hero`, `.svp-hl`, `.svp-story`, `.svp-nums`, `.svp-new`, `.svp-look`, `.svp-feature`, `.svp-smart`, `.svp-reviews`, `.svp-faq`, `.svp-showroom`, `.svp-cta`, `.svnl`
- Dynamic interactivity:
  - Sticky shrinking header & drawer toggle
  - 3D Logo Preloader
  - Dynamic WooCommerce cart counter fragment
  - Sticky story scroll-synced image swap
  - Spec numerals animated count-up (`data-count`)
  - Finish swatch selector (`data-target`, `data-look`)
  - FAQ accordion toggle
  - IntersectionObserver scroll reveal (`.rv`, `.rv.in`)

### 4. SEO & Schema Architecture (Yoast SEO Integrated)
- Standard SEO & Schema (`Organization`, `WebSite`, `WebPage`, `BreadcrumbList`, Open Graph, Meta tags) are natively managed by **Yoast SEO** to prevent duplicate schema validation errors in Google Search Console.
- The theme provides a clean **"Custom Extra JSON-LD Schema / Meta"** textarea on pages (Homepage, FAQs, Delivery Policy, etc.) and global head scripts in Theme Settings for any client-specific custom JSON-LD structured data or tracking scripts.
- Schema output is handled in `wp_head` via `inc/schema.php`.

### 5. Reorganized Theme Architecture & Directory Structure
- **Theme Root**: Kept minimal with core files only (`style.css`, `functions.php`, `index.php`, `page.php`, `header.php`, `footer.php`, `front-page.php`).
- **Templates Directory (`templates/`)**: All custom page templates (`page-articles.php`, `page-faqs.php`, `page-installation.php`, etc.) live inside `templates/`.
- **Automatic Template Router (`inc/setup.php`)**: An automatic `template_include` hook matches `templates/page-{$slug}.php` based on page slug or template dropdown.
- **Reusable Template Parts (`template-parts/`)**:
  - `template-parts/showroom-map.php`: Shared showroom & map section (Home, Story, Installation, Measurement) with automatic global fallbacks.
  - `template-parts/virtual-assessment.php`: Shared 4-step WhatsApp virtual assessment cards.
  - `template-parts/faq-accordion.php`: Shared FAQ accordion.
- **Modular Includes (`inc/`)**:
  - `inc/setup.php`: Core theme setup, nav menus, cart count fragment, template router.
  - `inc/enqueue.php`: Clean, declarative asset mapping table.
  - `inc/admin.php`: Tab styling and Local JSON auto-sync.
  - `inc/acf-options.php`: Options page registration.
  - `inc/schema.php`: Yoast-safe JSON-LD schema output.

## Template Conversion Tracker
- [x] Header (`html/header.html` -> `header.php`, `assets/css/header-footer.css`, `assets/js/header-footer.js`)
- [x] Footer (`html/footer.html` -> `footer.php`, `assets/css/header-footer.css`, `assets/js/header-footer.js`)
- [x] Homepage (`html/home.html` -> `front-page.php`, `assets/css/home.css`, `assets/js/home.js`)
- [x] FAQs (`html/faqs.html` -> `templates/page-faqs.php`, `assets/css/faqs.css`, `assets/js/faqs.js`, `acf-json/group_smartcare_faqs_content.json`)
- [x] Delivery & Installation Policy (`html/delivery-policy.html` -> `templates/page-delivery-policy.php`, `assets/css/delivery-policy.css`, `acf-json/group_smartcare_delivery_policy_content.json`)
- [x] Articles / Blog Index (`html/article.html` -> `templates/page-articles.php`, `assets/css/article.css`, `assets/js/article.js`, `acf-json/group_smartcare_articles_content.json`)
- [x] Free On-Site Measurement (`html/free-on-site-measurement.html` -> `templates/page-free-measurement.php`, `assets/css/measurement.css`, `assets/js/measurement.js`, `acf-json/group_smartcare_measurement_content.json`)
- [x] Group Buy & Estate Deals (`html/group-buy-discounts.html` -> `templates/page-group-buy.php`, `assets/css/group-buy.css`, `assets/js/group-buy.js`, `acf-json/group_smartcare_group_buy_content.json`)
- [x] Installation (`html/installation.html` -> `templates/page-installation.php`, `assets/css/installation.css`, `assets/js/installation.js`, `acf-json/group_smartcare_installation_content.json`)
- [x] Our Story (`html/our-story.html` -> `templates/page-our-story.php`, `assets/css/our-story.css`, `assets/js/our-story.js`, `acf-json/group_smartcare_story_content.json`)
- [x] Our Technology (`html/our-technology.html` -> `templates/page-our-technology.php`, `assets/css/our-technology.css`, `assets/js/our-technology.js`, `acf-json/group_smartcare_technology_content.json`)
- [x] Warranty Registration (`html/warranty-registration.html` -> `templates/page-warranty-registration.php`, `assets/css/warranty-registration.css`, `assets/js/warranty-registration.js`, `acf-json/group_smartcare_warranty_content.json`)
- [x] Refund & Returns (`html/refund-returns.html` -> `templates/page-refund-returns.php`, `assets/css/refund-returns.css`, `acf-json/group_smartcare_refund_returns_content.json`)
- [x] Terms & Conditions (`html/terms-conditions.html` -> `templates/page-terms-conditions.php`, `assets/css/terms-conditions.css`, `acf-json/group_smartcare_terms_conditions_content.json`)
- [x] Privacy Policy (`html/privacy-policy.html` -> `templates/page-privacy-policy.php`, `assets/css/privacy-policy.css`, `acf-json/group_smartcare_privacy_policy_content.json`)
- [x] Warranty Terms & Coverage (`html/warranty.html` -> `templates/page-warranty.php`, `assets/css/warranty.css`, `assets/js/warranty.js`, `acf-json/group_smartcare_warranty_info_content.json`)
- [x] Get In Touch With Us (`html/get-in-touch-with-us.html` -> `templates/page-get-in-touch-with-us.php`, `assets/css/get-in-touch.css`, `assets/js/get-in-touch.js`, `acf-json/group_smartcare_contact_content.json`)
- [x] Smartvard vs Other Brands (`html/smartvard-vs-other-brands.html` -> `templates/page-smartvard-vs-other-brands.php`, `assets/css/smartvard-vs-other-brands.css`, `assets/js/smartvard-vs-other-brands.js`, `acf-json/group_smartcare_comparison_content.json`)
- [x] Shop / Comparison (`html/shop.html` -> `templates/page-shop.php`, `templates/page-comparison.php`, `woocommerce/archive-product.php`, `assets/css/shop.css`, `assets/js/shop.js`, `acf-json/group_smartcare_shop_content.json`)
- [x] Single Product (`html/single-product.html` -> `woocommerce/single-product.php`, `woocommerce/content-single-product.php`, `templates/page-single-product.php`, `assets/css/single-product.css`, `assets/js/single-product.js`, `acf-json/group_smartcare_product_specs.json`)
- [x] Cart (`templates/page-cart.php`, `woocommerce/cart/cart.php`, `woocommerce/cart/cart-empty.php`, `assets/css/woocommerce-pages.css`, `assets/js/woocommerce-pages.js`)
- [x] Checkout (`templates/page-checkout.php`, `woocommerce/checkout/form-checkout.php`, `woocommerce/checkout/review-order.php`, `woocommerce/checkout/thankyou.php`, `assets/css/woocommerce-pages.css`, `assets/js/woocommerce-pages.js`)
- [x] My Account (`templates/page-my-account.php`, `woocommerce/myaccount/my-account.php`, `woocommerce/myaccount/navigation.php`, `woocommerce/myaccount/dashboard.php`, `woocommerce/myaccount/form-login.php`, `woocommerce/myaccount/orders.php`, `assets/css/woocommerce-pages.css`, `assets/js/woocommerce-pages.js`)
- [x] Single Post (`single.php`, `assets/css/single-post.css`, `assets/js/single-post.js`, 6 authoritative blog posts imported on staging with high-res images and categories)

## Forms Inventory Across the Theme (Fully Built & Integrated in Fluent Forms)
1. **Warranty Registration Form (`/warranty-registration/`)**:
   - Template: `templates/page-warranty-registration.php`
   - Active Shortcode: `[fluentform id="3"]` (configured in ACF `wr_form_shortcode`)
   - Fields: Full Name (`name`), Phone/WhatsApp (`phone`), Email (`email`), Smartvard Model (`model` dropdown with Helios, HexaGale, X7 Premium, X6 Pro, X5 Advance, X7 Basic), Serial Number (`serial`), Order Number (`order`), Installation Date (`install_date`), Installation Address (`address`), Consent Checkbox with links to `/warranty/` and `/privacy-policy/`.
   - Submit Button: "Register warranty" with pill styling and animated rainbow border aura.
2. **Contact Us Form (`/get-in-touch-with-us/`)**:
   - Template: `templates/page-get-in-touch-with-us.php`
   - Active Shortcode: `[fluentform id="1"]` (configured in ACF `ct_form_shortcode`)
   - Fields: Name (`name`), Email (`email`), Phone/WhatsApp (`phone`), Message (`message`), Consent Checkbox with link to `/privacy-policy/`.
   - Submit Button: "Send message" with pill styling and animated rainbow border aura.
3. **Newsletter Subscription Forms**:
   - Templates: `front-page.php` (ACF `field_nl_shortcode`) & `templates/page-articles.php` (ACF `field_art_news_shortcode`)
   - Active Shortcode: `[fluentform id="2"]`
   - Fields: Email Address, Subscribe Button, Consent Checkbox.
   - Styling: Centered pill layouts with 1:1 dark theme styling.
4. **Group Buy & Estate Deals Eligibility Form (`/group-buy-deal/`)**:
   - Template: `templates/page-group-buy.php`
   - Active Shortcode: `[fluentform id="4"]` (configured in ACF `gb_form_shortcode`)
   - Fields: Singapore Postal Code (`postal_code`, required), Mobile Number (`phone`, required).
   - Submit Button: "Check my eligibility" with pill styling and animated rainbow border aura.
   - Automation: Automated email notification sent immediately to admin (`{wp.admin_email}`) with submitted postal code and phone.
- Local JSON Backup: `fluentform-json/smartcare-fluent-forms.json` contains full export definitions of all 4 forms.
