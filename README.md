# EDIT. — Fashion E-Commerce & Admin Dashboard

A complete ASOS-inspired fashion storefront and professional admin dashboard built with **Laravel 13.49**, PHP 8.3, MySQL (WAMP), Blade, Tailwind CSS v4 and vanilla JavaScript.

## Features

### Storefront
- ASOS-style visual system: lime promo bar, charcoal navigation, secondary sub-nav, mega menu, zero-radius dense product grids, green Add to Bag buttons, sale red badges, `£` pricing.
- Editorial split hero banners, category tiles, brand strip, New In / Trending / Sale product rails.
- Full catalog with gender, category, brand, search, size, colour, price, sale/new filters and sorting.
- Live search autocomplete (`/api/search/suggest`), hover image swap, quick-add size bar, quick-view modal, size guide.
- Product detail page with image gallery, size/stock availability, delivery & returns accordions, related and recently viewed items.
- Persistent cart (guest session + user merge on login), slide-out cart drawer, promo codes (`EDIT20`, `SAVE10`, `STUDENT15`), free-delivery progress bar.
- Checkout with address, standard/express delivery, card/COD demo payment, stock decrement and order confirmation.
- Wishlist (guest session + database for signed-in users), customer account, saved addresses and order history.
- Stock-aware add-to-bag and quantity updates, plus a Help & Info page (`/info`) covering delivery, returns, size guide and FAQs.

### Admin Dashboard (`/admin`)
- Protected by `IsAdmin` middleware, with dedicated login at `/admin/login`.
- Analytics dashboard: revenue/orders KPIs, 30-day revenue & orders canvas chart, status breakdown, best sellers, low-stock alerts, sales by category, recent orders.
- Full CRUD for products (multi-image upload, primary image selection, size/stock variants, pricing, publishing flags), categories, brands, banners and promo codes.
- Order management with status timeline, tracking number, internal notes and printable invoice.
- Customer profiles with addresses and order history; editable store settings (promo bar, shipping thresholds, contact details).

## Local Setup

1. Start MySQL (WAMP) and ensure database `edit_fashion` exists.
2. Configure `.env` (already set for local WAMP: `DB_HOST=127.0.0.1`, `DB_DATABASE=edit_fashion`, `DB_USERNAME=root`, empty password).
3. Install dependencies and seed:
   ```bash
   composer install
   npm install
   php artisan key:generate
   php artisan migrate:fresh --seed
   npm run build
   php artisan serve
   ```
4. Visit `http://127.0.0.1:8000`.

### Demo Credentials
| Role | Email | Password |
| --- | --- | --- |
| Admin | `admin@editfashion.com` | `password` |
| Customer | `customer@example.com` | `password` |

Demo promo codes: `EDIT20` (20% off £30+), `SAVE10` (£10 off £50+), `STUDENT15` (15% off).

## Project Structure
- `app/Models/` — Eloquent models for catalog, commerce and content.
- `app/Services/CartService.php` — cart, coupon, totals and guest-to-user merge logic.
- `app/Http/Controllers/Store/` — storefront controllers.
- `app/Http/Controllers/Admin/` — dashboard CRUD controllers.
- `database/seeders/` — catalog (58 products, 324 variants), banners, coupons, settings, demo users and 46 demo orders.
- `public/images/catalog/`, `public/images/banners/` — locally stored fashion photography so the site runs offline.
- `resources/views/store/` and `resources/views/admin/` — Blade templates.
- `resources/css/app.css` — Tailwind v4 theme tokens and shared utilities.
- `resources/js/app.js` — interactive storefront and admin behaviours.
