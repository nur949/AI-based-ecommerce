<div align="center">

# CareMi

### Korean skincare, chosen with care.

A premium K-beauty storefront and admin for Bangladesh: shoppable beauty reels, discovery by skin concern and ingredient, a calm checkout with cash on delivery and mobile banking, and an admin the CareMi team runs without a developer.

[![Laravel](https://img.shields.io/badge/Laravel-13-244C3B?style=flat-square&logo=laravel&logoColor=white)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.3-244C3B?style=flat-square&logo=php&logoColor=white)](https://www.php.net)
[![Alpine.js](https://img.shields.io/badge/Alpine.js-CSP%20build-244C3B?style=flat-square&logo=alpinedotjs&logoColor=white)](https://alpinejs.dev)
[![Admin](https://img.shields.io/badge/Admin-Tabler-244C3B?style=flat-square)](https://tabler.io)
[![Build step](https://img.shields.io/badge/build%20step-none-C9AA78?style=flat-square)](#frontend)

[Live site](https://caremi.marketleadbd.com) &nbsp;&middot;&nbsp; [Features](#features) &nbsp;&middot;&nbsp; [Screenshots](#screenshots) &nbsp;&middot;&nbsp; [Getting started](#getting-started) &nbsp;&middot;&nbsp; [Admin](#admin-panel)

<br>

<img src="docs/screenshots/home-hero.jpg" alt="CareMi home page" width="100%">

</div>

<br>

## Why CareMi

Most K-beauty shops in Bangladesh are a product grid and a phone number. CareMi is built around how people actually pick skincare: they start from a problem ("my skin is dry", "I keep breaking out"), they want to see a product on real skin before they buy, and they want to trust that the bottle is genuine.

So the store leads with **skin concerns, ingredients and short videos**, keeps every claim honest (no invented reviews or ratings), and makes paying with cash on delivery, bKash or Nagad feel as normal as a card.

<br>

## Features

<table>
<tr>
<td width="50%" valign="top">

### Shopping
- Product cards with brand, size, sale price, stock warnings and add to cart in place
- Size variants with their own price, live price switch on the product page
- Product gallery with zoom, key ingredients, how-to-use steps, skin type fit
- "Buy together" and "More from this brand" on every product
- Shop the look: numbered pins on a photo, the whole set to the cart at once
- Wishlist and recently viewed, saved on the device

</td>
<td width="50%" valign="top">

### Discovery
- **Beauty Reels**: tall shoppable clips that play muted while on screen, open in a popup beside the product, and add to the cart from the card
- Shop by skin concern, with plain guidance on every concern page
- Ingredient guide (centella, heartleaf, rice, snail mucin and more)
- Brands A to Z, routine builder by skin type and concern
- Beauty Journal with products linked under each article
- Instant search across products, brands, concerns and ingredients

</td>
</tr>
<tr>
<td valign="top">

### Checkout and orders
- Guest checkout or customer account, saved address
- Cash on delivery, bKash and Nagad with transaction ID check
- Inside and outside Dhaka delivery fees, free delivery threshold
- Coupons, bundle pricing, order tracking by number and phone
- Unfinished checkouts captured so the team can follow up

</td>
<td valign="top">

### Built for the team
- Every home section, banner, reel, page and heading editable in the admin
- Courier booking with Steadfast, Pathao and Carrybee
- SMS templates and logs, call center assignment, fraud check
- SEO fields per page, sitemap, robots.txt, JSON-LD
- Roles and permissions, activity and login history

</td>
</tr>
</table>

<br>

## Screenshots

<table>
<tr>
<td colspan="2"><img src="docs/screenshots/home-reels.jpg" alt="Shoppable beauty reels on the home page"><p align="center"><sub>Beauty Reels: tall clips, product on every card, popup with the product beside the video</sub></p></td>
</tr>
<tr>
<td colspan="2"><img src="docs/screenshots/home-concerns.jpg" alt="Shop by skin concern carousel"><p align="center"><sub>Shop by concern: two large slides per view, photo and copy side by side</sub></p></td>
</tr>
<tr>
<td width="68%"><img src="docs/screenshots/product.jpg" alt="Product page"><p align="center"><sub>Product page</sub></p></td>
<td width="32%"><img src="docs/screenshots/mobile-home.jpg" alt="Home page on a phone"><p align="center"><sub>Designed for phones first</sub></p></td>
</tr>
<tr>
<td colspan="2"><img src="docs/screenshots/shop.jpg" alt="Shop page with filters"><p align="center"><sub>Listing with brand, concern, skin type, ingredient and price filters</sub></p></td>
</tr>
</table>

<br>

## Design

| | |
|---|---|
| **Palette** | Forest green `#244C3B` for actions, warm ivory `#FAF8F3` backgrounds, soft sage `#E8EFE7` panels, champagne `#C9AA78` for small details only |
| **Type** | One sans family for the whole UI, Hind Siliguri as the Bangla fallback |
| **Shape** | Small radii, 1px borders, soft shadows; no gradients, glass or pills for decoration |
| **Motion** | Transform and opacity only, 150 to 300ms, every animation respects `prefers-reduced-motion` |
| **Layout** | Mobile first from 320px, grid tracks on `minmax(0, 1fr)` so long text never widens a phone screen |

<br>

## Tech stack

| Layer | Choice |
|---|---|
| Framework | Laravel 13, PHP 8.3 |
| Database | MySQL / MariaDB (utf8mb4), SQLite also works |
| Storefront | Blade, Alpine.js CSP build, hand-written CSS in `public/assets/site` |
| Admin | Tabler, generic CRUD driven by `config/admin.php`, settings tabs from `config/settings.php` |
| Security | Strict Content Security Policy with per-request nonces, CSRF on every form, rate-limited auth and checkout, uploads stored with random names and no script execution |
| Tests | PHPUnit feature tests in `tests/Feature` |

<a id="frontend"></a>
There is **no build step**. CSS and JavaScript are plain files served as they are, so a change is live the moment the file is uploaded, and the project runs on shared cPanel hosting.

<br>

## Getting started

**Requirements:** PHP 8.3 with `pdo_mysql`, `gd`, `intl`, `mbstring`, `fileinfo`, `zip`; Composer 2; MySQL 8 or MariaDB 10.4+.

```bash
git clone https://github.com/nur949/AI-based-ecommerce.git caremi
cd caremi

composer install
cp .env.example .env
php artisan key:generate
```

Create a database and set it in `.env`:

```env
APP_URL=http://127.0.0.1:8180
DB_DATABASE=caremi
DB_USERNAME=root
DB_PASSWORD=
SEED_ADMIN_PASSWORD="choose-a-strong-password"
```

Then build the tables, load the demo catalogue and start the server:

```bash
php artisan migrate --seed
php artisan serve --port=8180
```

| | |
|---|---|
| Storefront | http://127.0.0.1:8180 |
| Admin | http://127.0.0.1:8180/admin |
| Admin login | `admin@caremi.com.bd` and the `SEED_ADMIN_PASSWORD` you set |

Run the tests with `php artisan test`.

<br>

## Admin panel

| Area | What the team manages |
|---|---|
| Catalogue | Products, variants, stock, categories, brands, skin concerns, ingredients, coupons |
| Orders | Order list and status, invoices, courier booking, call center, unfinished checkouts, product buyers |
| Content | Home sections, hero slides, banners, Beauty Reels, Shop the look, journal, pages, FAQs |
| Marketing | SMS templates and logs, tracking pixels, SEO fields and sitemap |
| Customers | Accounts and order history, reviews, restock alerts, returns, subscribers |
| Settings | Branding, contact, delivery fees, payments, couriers, roles and permissions, IP block |

<br>

## Project structure

```text
app/
  Http/Controllers/        Storefront: Shop, Discover, Cart, Checkout, Account, Page
  Http/Controllers/Admin/  Orders, couriers, SMS, SEO, content, appearance, reports
  Models/                  Product, Brand, Concern, Ingredient, Reel, Look, HomeSection, Order...
  Support/                 Cart, courier clients, icons, uploader, sanitizer
config/
  admin.php                Admin resources: list columns and form fields
  settings.php             Settings tabs and fields
database/
  migrations/  seeders/    Schema and the demo K-beauty catalogue
public/assets/site/        caremi.css and ui.js (the whole storefront front end)
resources/views/site/      Storefront Blade views and partials
resources/views/admin/     Tabler admin views
docs/screenshots/          Images used in this README
```

<br>

## Notes

- Demo photos and reel videos in `public/uploads/seed` are free-licence stock placeholders until CareMi's own photography replaces them.
- Secrets live only in `.env`, which is not in this repository. Payment and courier keys are entered in the admin and never echoed back.
- Product claims, ratings and reviews come from real data only; nothing is seeded to look like customer feedback.

<br>

<div align="center">

<sub>Developed by <a href="https://faraitltd.com">Fara IT Fusion Ltd.</a></sub>

</div>
