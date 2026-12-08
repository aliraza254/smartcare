# smartcare

Custom WordPress & WooCommerce theme for **178 Smartcare Singapore**, built for **Smartvard Automated Laundry Systems** (`https://178smartcare.sg`).

## Requirements

- WordPress (tested up to 6.7)
- PHP 7.4+
- **Advanced Custom Fields (ACF) PRO** (Local JSON field groups in `acf-json/`)
- **WooCommerce**
- **Yoast SEO**
- **Fluent Forms** (form exports backed up in `fluentform-json/`)

## Architecture

- **Theme Root**: Core WordPress templates (`style.css`, `functions.php`, `index.php`, `page.php`, `archive.php`, `home.php`, `single.php`, `header.php`, `footer.php`, `front-page.php`).
- **`inc/`**: Modular theme setup (`setup.php`, `enqueue.php`, `admin.php`, `acf-options.php`, `acf-home-fields.php`, `schema.php`, `woocommerce.php`).
- **`templates/`**: Custom page templates routed automatically by page slug or template selection.
- **`template-parts/` & `components/`**: Reusable UI partials (showroom map, virtual assessment, FAQ accordion, etc.).
- **`woocommerce/`**: Custom WooCommerce archive, single product, cart, checkout, and my-account templates.
- **`acf-json/`**: ACF PRO Local JSON field groups auto-synced via `inc/admin.php`.
- **`assets/`**: Scoped CSS, JavaScript, and static theme assets.
- **`html/`**: Source HTML templates for 1:1 design and behavior parity.
- **`compressed-glb/`**: Compressed 3D `.glb` product models.
- **`fluentform-json/`**: Export backup of Fluent Forms configurations.

## Key Conventions

- **Strict Conditional Rendering**: Sections and sub-elements only render when their corresponding ACF fields are populated—no fallback placeholder content is output.
- **Yoast-Safe Schema**: Standard schema is handled by Yoast SEO, with optional extra JSON-LD output via `inc/schema.php`.
