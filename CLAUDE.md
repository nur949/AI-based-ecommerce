# CareMi storefront

Korean skincare (K-beauty) e-commerce for Bangladesh. Built 2026-10-26 from the Shahi Bazaar codebase (cart, checkout, coupons, couriers, call center, landing pages, RBAC Tabler admin unchanged); storefront, catalogue model and branding are new.
Client resources: `C:\Users\Nur\Desktop\caremi` (developer brief PDF, agreement draft, homepage and admin mockups).

## Run locally
- Laravel 13, PHP 8.3, MySQL db `caremi`, port 8180: `php artisan serve --port=8180`.
- Admin `/admin`: `admin@caremi.com.bd`, password from `SEED_ADMIN_PASSWORD` (config `app.seed_admin_password`).
- Seed: `php artisan migrate --seed` on an empty db. Seed data lives in `database/seeders/data/caremi.php`.
- Demo media: `php database/seeders/fetch-caremi-media.php` downloads Pexels photos and 6 portrait videos into `public/uploads/seed/{photos,reels}` (already present). Placeholders until the client sends real product photos and reels.
- Tests: `php artisan test` (sqlite in memory), `tests/Feature/KBeautyCatalogueTest.php`.

## Brand
- Palette from the brief: forest green `#244C3B`, ivory `#FAF8F3`, sage `#E8EFE7`, champagne `#C9AA78` (details only), charcoal `#252A27`. Sale colour `#A9402A`.
- Fonts: Fraunces (headings), Manrope (body), Hind Siliguri (Bangla fallback). Radii 4/6/10px, 1px borders.
- No logo file yet: `site/partials/logo.blade.php` typesets the wordmark until Settings > Branding has a logo. Favicon `public/favicon.svg`, `apple-touch-icon.png`.
- Public site is light only.

## Catalogue model
- `brands` (products.brand_id; products.brand mirrors the name for search), `concerns` and `ingredients` (pivot tables to products), `products.skin_types` JSON (keys in `Product::SKIN_TYPES`, "all" matches every skin filter), `how_to_use` (one step per line), `key_ingredients` ("Name: text" per line), `full_ingredients`, `texture`, `origin`, `is_bestseller`.
- Flags: is_bestseller = Bestsellers tab and badge, is_featured = Trending tab, is_hot = Special offers, is_new = New badge.
- `reels` (mp4 + poster + product, play count once per session), `articles` (Beauty Journal, products mentioned via `article_product`).
- Admin generic CRUD field types added: `many` (belongsToMany checkboxes, sync after save), `checks` (array of fixed options), `video` (mp4/webm upload). Nav menus are cached as `nav_menu`, cleared on every resource save.

## Storefront
- One stylesheet `public/assets/site/caremi.css` (mobile first, breakpoints 600/1024) and `ui.js` (Alpine CSP build). Old Shahi site.css/theme.css are gone.
- Every product list (shop, category, brand, concern, ingredient, offers) goes through `ShopController::listing()` with facet filters (category, brand, concern, ingredient, skin, price, stock, sale) and AJAX load more. Filtered URLs get `noindex, follow`.
- Pages: home, `/brands`, `/concerns`, `/ingredients`, `/reels`, `/journal`, `/routine-builder` (`DiscoverController`), product page with JSON-LD Product and BreadcrumbList.
- Wholesale feature and photo credits were removed. Order numbers start with `CM`.
- Reviews and ratings are real only: nothing is seeded (brief forbids fabricated reviews).

## Not done yet
- Real product photos, logo, contact details (hotline/email/bKash numbers in settings are placeholders), prices to confirm.
- Brief Phase 2: Skin Finder quiz, bundles, landing page builder, loyalty. Card gateway (SSLCommerz) not wired; checkout has COD, bKash, Nagad manual.
- Models inherited from Shahi still use `$guarded`; the new models use `$fillable`.
- Not deployed.
