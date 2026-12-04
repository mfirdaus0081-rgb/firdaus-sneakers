# AGENTS.md

## Project

- **FIRDAUS-SNEAKERS**: men's sneaker storefront with a public catalog, session cart, and WhatsApp checkout, plus an admin panel for catalog/stock/store settings.
- CodeIgniter **3.1.13** (not CI4), PHP 8.2-compatible code (locally verified on PHP 8.1.10). App code lives in `application/`; `system/` is framework core — do not edit it.
- Tailwind CSS is loaded via CDN in the layouts. No Node/npm build step.
- MySQL database is created and seeded by `database.sql`; CI Migrations stay disabled (`migration_enabled = FALSE`).
- No `.git` directory in this checkout; don't rely on git history or diffs.

## Run & verify

- Laragon project: repo root is the web root, served through `index.php` + root `.htaccess` rewrite.
- Current `base_url` is `http://localhost/firdaus-sneakers/` (no `.test` vhost is configured on this machine). Change it in `application/config/config.php` when deploying to another host.
- PHP is not on PATH. Use Laragon's binary:
  `C:/laragon/bin/php/php-8.1.10-Win32-vs16-x64/php.exe -l <file>` (confirm the version directory first).
- Lint the app:
  `find application -name "*.php" -print0 | xargs -0 -n1 "C:/laragon/bin/php/php-8.1.10-Win32-vs16-x64/php.exe" -l`
- MySQL client: `C:/laragon/bin/mysql/mysql-8.0.30-winx64/bin/mysql.exe -u root`.
- Re-import database: `"C:/laragon/bin/mysql/mysql-8.0.30-winx64/bin/mysql.exe" -u root < database.sql` (idempotent).
- No build, test, lint, or codegen scripts and no automated test suite. Do not invent npm/composer scripts.
- `composer.json` is the upstream CodeIgniter framework manifest, not app dependencies; there is no `vendor/`.

## Database

- DB `firdaus_sneakers`, user `root`, empty password, `utf8mb4` / `utf8mb4_unicode_ci` (see `application/config/database.php`).
- Tables:
  - `admins` — single seeded admin; `password_hash` uses `password_hash()`.
  - `categories` — `slug` unique; soft visibility via `is_active`.
  - `products` — `category_id` FK `ON DELETE SET NULL`; `price` is an integer rupiah amount; `image` stores only the file name in `uploads/products/`.
  - `product_variants` — size-only variants, unique `(product_id, size)`, `stock` per size; FK cascade delete.
  - `store_settings` — single row `id = 1` (store name, WhatsApp, contact, about text).
  - `page_views` — analytics; `visitor_key` is a SHA-256 hash of a random per-session token.
  - `login_attempts` — admin login throttling log.
- `database.sql` is the source of truth. Do not add CI migrations. Seed admin: `admin@firdaussneakers.test` / `Firdaus#2026` (change before production).

## Architecture

- Routes (`application/config/routes.php`): public Indonesian URLs (`/`, `/produk`, `/produk/{slug}`, `/tentang-kami`, `/keranjang`, `/keranjang/{tambah,update,hapus,checkout}`) and admin URLs (`/admin`, `/admin/login`, `/admin/logout`, `/admin/kategori|produk|pengaturan`).
- Controllers: PascalCase in `application/controllers/`, admin ones under `application/controllers/admin/`. Methods are camelCase.
- Models: `Category_model`, `Product_model`, `Admin_model`, `Setting_model`, `Analytics_model`. Query Builder only; no raw SQL with interpolated input.
- Base controllers (`application/core/MY_Controller.php`):
  - `MY_Controller` loads store settings and analytics, creates `visitorKey`, and provides `renderPublic()`.
  - `Admin_Controller` extends it, redirects unauthenticated users to `/admin/login`, and provides `renderAdmin()`.
- Views: `layouts/public_header|public_footer|admin_header|admin_footer|flash`, plus `home/`, `products/`, `about/`, `cart/`, `admin/` (including `admin/auth/login` which is standalone).
- `application/helpers/app_helper.php` (autoloaded): `rupiah()`, `normalize_phone()`, `wa_link()`, `cart_count()`, `nav_is_active()`, `excerpt()`, `product_image_url()`.
- Cart lives entirely in the CI session under key `cart`, as `"{product_id}:{size}" => ['product_id','size','qty']`. `Cart::cartData()` re-validates against current product/stock on every view.

## Behavior notes

- Checkout does not persist orders and does not decrement stock. It validates buyer data, builds a WhatsApp message, clears the cart, and redirects to `wa.me`.
- Admin mutations are POST-only (`show_404()` on GET). Delete buttons embed confirmation via inline `onsubmit`.
- Login throttling: 5 failed attempts per email/IP within 15 minutes blocks login; old attempts are trimmed after 24 hours.
- Analytics records public page views (`home`, `products`, `product`, `cart`, `about`) with a hashed session visitor token; dashboard shows 30-day unique visitors, page views, and top products.
- Uploads: `uploads/products/`, JPG/PNG/WEBP, max 2 MB, encrypted file names. `uploads/products/.htaccess` blocks PHP execution.

## Conventions & gotchas

- Match `.editorconfig`: tabs, LF, UTF-8, final newline.
- Escape output with `html_escape()` / `set_value()`; use `nl2br(html_escape(...))` for multi-line text.
- Use `form_open()` / `form_open_multipart()` so the CSRF token is injected automatically. `csrf_protection` and `csrf_regenerate` are TRUE — a token is single-use, so avoid multiple parallel submissions with the same form token.
- Sessions use the files driver at `application/cache/sessions/`; cookie is HttpOnly.
- Root `.htaccess` blocks dotfiles and static `.md`, `.json`, `.sql`, `.log`, `.yml`, `.lock`, etc. `TASKS.md`/`AGENTS.md` and `database.sql` are therefore not web-readable.
- `application/.htaccess` denies all direct HTTP access — keep app code there.
- Environment comes from `CI_ENV` in `index.php` (default `development`); set `CI_ENV=production` on live servers.
- Encryption key was changed from the upstream template (`4339bc65b38752a1b9aeabc8e3bf6f98`); replace it again per deployment.
- The old `Welcome` controller and template welcome view were removed; `/` is routed to `Home`.
- Disabled unless deliberately enabled: hooks, Composer autoload.
