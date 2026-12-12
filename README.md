# سیکو — Siko Stationery Shop (Laravel 11/12)

Persian RTL e-commerce for fantasy stationery: retail + wholesale (B2B) customers, Zarinpal payment, full admin panel.

## Install

```bash
composer create-project laravel/laravel siko
cd siko
# copy every folder from this package into the project root (overwrite when asked)
```

Files that **replace** Laravel defaults: `bootstrap/app.php`, `routes/web.php`,
`app/Models/User.php`, `app/Providers/AppServiceProvider.php`,
`database/migrations/0001_01_01_000000_create_users_table.php`,
`database/seeders/DatabaseSeeder.php`, `database/factories/UserFactory.php`.

Edit `.env`:

```env
APP_NAME=Siko
APP_LOCALE=fa
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_DATABASE=siko
DB_USERNAME=root
DB_PASSWORD=

ZARINPAL_MERCHANT_ID=your-merchant-uuid
ZARINPAL_SANDBOX=true
```

```bash
php artisan migrate:fresh --seed
php artisan storage:link        # product images
php artisan serve
```

Admin: http://localhost:8000/admin — mobile `09120000000`, password `password` (change it immediately).

PHP needs the `intl` extension for Jalali dates (falls back to Gregorian without it).

## Features

Storefront: home (brand story, categories, featured, new arrivals), shop with category/search/sort/in-stock filters,
product page with gallery, session cart, coupons, checkout, Zarinpal online payment with retry, customer account
(orders, profile, saved address).

B2B: register as a shop → admin approves → customer sees wholesale prices, per-product minimum quantity,
minimum order total, bank-transfer payment and printable invoice.

Admin: dashboard, products (main image + gallery, retail/sale/wholesale price, stock, SEO), categories with parents,
orders (status, payment confirmation, post tracking code, invoice, cancel restores stock), customers & wholesale
approvals, coupons, store settings (shipping, free-shipping threshold, bank account, brand texts).

## Before going live

- Download Bootstrap, Bootstrap Icons, Vazirmatn and Lalezar into `public/` and replace the CDN links.
- Set `ZARINPAL_SANDBOX=false` with your real merchant id.
- Add eNamad code in `layouts/front.blade.php` footer.

## Pink edition update: IPPanel SMS + new features

New `.env` keys (optional — the same values can be entered in Admin › تنظیمات فروشگاه):

```env
IPPANEL_API_KEY=
IPPANEL_SENDER=+983000505
```

After copying the new files run `php artisan migrate` (adds `sms_logs`, `wishlists`, `reviews`, `stock_alerts`).

### IPPanel setup (pattern / dynamic SMS)
1. IPPanel panel › Developers › Access Keys → create an API key.
2. Create one pattern per message with these variable names, then paste each pattern code in Admin › Settings:

| Message | Variables |
|---|---|
| Login code (OTP) | `code` |
| Order placed (bank transfer) | `name`, `order`, `amount` |
| Payment successful | `order`, `amount` |
| Order shipped | `order`, `tracking` |
| Wholesale approved | `name` |
| New order → admin | `order`, `amount`, `name` |
| Back in stock | `product` |

3. Turn on "ارسال پیامک فعال باشد", save, then use "ارسال آزمایشی". Every send is listed in Admin › گزارش پیامک‌ها with IPPanel's response.

When `APP_ENV=local`, login codes are also written to `storage/logs/laravel.log`, so you can test OTP login without SMS credit.

### Added features
- SMS one-time-code login / sign-up (also the "forgot password" path); password login still works.
- Automatic SMS: order placed, payment success, shipped with tracking code, wholesale approval, new-order alert to admin.
- Wishlist (heart on every product), product reviews with star rating + admin moderation.
- "موجود شد خبرم کن" — SMS to customers when an out-of-stock product gets stock again.
- Province dropdown (all 31 provinces), `/sitemap.xml` for Google.
- Pink redesign of the storefront and admin panel.

## Update 3: dynamic payment gateways + UX pack

Run `php artisan migrate` (adds `orders.gateway` and the `banners` table).

**Payments (Admin › تنظیمات فروشگاه › درگاه‌های پرداخت)**
- Zarinpal: on/off, merchant id, sandbox switch — no more editing `.env` (the `.env` values still work as a fallback).
- Zibal: on/off and merchant (`zibal` = test mode). Callback URL is shown in the settings page.
- If several gateways are on, the customer picks one at checkout and can switch gateway when retrying payment.
- Optional card-to-card / bank transfer for all customers (before: wholesale only).
- Adding another bank later = one class implementing `App\Contracts\PaymentGateway` + one line in `PaymentManager`.

**UX**
- Add to cart without page reload (toast + live cart badge); still works without JavaScript.
- Live search suggestions with image and price under the header search box.
- Home page banner slider managed in Admin › بنرهای صفحه‌ی اول.
- Free-shipping progress bar in the cart.
- Order status timeline on the customer's order page.
- Quantity stepper (+/−), share button (native share on phones), "recently viewed" products.
- Announcement bar and floating Telegram / WhatsApp support buttons, all set from the admin settings.

## Update 4: variants, tiered wholesale pricing, customer club

Run `php artisan migrate` (adds `product_variants`, `product_price_tiers`, `point_transactions`, and new columns on `products`, `order_items`, `orders`, `users`).
Optional demo data: `php artisan db:seed` (pencil case gets 3 colours, gel pens get 50+/100+ wholesale tiers).

**Variants (colour / design)** — Admin › Products › edit › «تنوع‌ها»: name, colour swatch, own stock, optional extra price, SKU and photo.
Customers must pick one; sold-out options are disabled; product stock = sum of active variant stock; each variant's stock is
reserved at checkout and returned on cancel. Orders and invoices show the chosen variant.

**Tiered wholesale pricing** — «قیمت پلکانی همکاران» on the product form: e.g. 50+ → 58,000, 100+ → 54,000 per unit.
Only approved wholesale customers get it; quantities of all variants of a product are added together. The cart shows
"N more units → cheaper price" hints; the product page shows the tier table.

**Customer club** — Admin › Settings › «باشگاه مشتریان»: earn rate, point value, minimum balance, max % of the cart.
Points are earned when an order is paid (online, or when you confirm a bank transfer), can be used at checkout,
and are returned/revoked if the order is cancelled. Customers see balance + history at /account/club;
admins can add/remove points from the customers page.

## Update 5: operations and customer support

Run `php artisan migrate` after pulling this update. It adds support tickets, abandoned-cart preferences,
supplier purchasing, and delivery methods. No new Composer package is required.

**Sales reports** — Admin › گزارش فروش provides paid-order revenue by day, retail/wholesale summaries, top sellers,
date filtering, and an Excel-friendly UTF-8 CSV export.

**Customer support** — Customers can open order-linked tickets and reply from their account. Admins can search,
respond, and update ticket status. Ticket access is scoped to the signed-in customer.

**About, contact, and online chat** — `/about` uses the store's editable brand story; `/contact` displays the contact
details from Admin › Settings and saves visitor messages in the admin inbox. The floating chat accepts guest visitors,
keeps the conversation in the browser session, and polls for replies while open. Admins answer from Admin › گفتگوهای آنلاین;
unread chat and new-contact badges appear in the sidebar. Apply the migration with `php artisan migrate`. Chat messages
are escaped in both interfaces, and chat/contact submission routes are rate-limited.

**Supplier purchasing** — Add suppliers, create purchase orders, and receive all or part of each line. Product and
variant stock increases only when received quantities are recorded; received amounts are retained if the remainder
of a purchase order is cancelled.

**Delivery methods** — Admin › روش‌های ارسال manages active methods, per-province fees, free-shipping thresholds,
estimated delivery time, and display order. Checkout shows a live price preview and recalculates the fee on the
server. Orders save the method name as a historical snapshot.

**Opt-in abandoned-cart reminders** — Customers can enable reminders in their profile. Admin › Settings must also
enable cart reminders and provide an IPPanel pattern with `name`, `count`, and `cart_url` variables. Set the delay
in hours (1–168). Then run Laravel's scheduler continuously in development with `php artisan schedule:work`, or
configure the production scheduler to run `php artisan schedule:run` every minute. Reminders use a signed,
three-day cart-restore link; opting out forgets the saved cart. Reminders are disabled by default.

The support-ticket migration retains its original name, `2026_12_14_000001_create_support_tickets`, for databases that already recorded it. The remaining migrations are `2026_12_13_000003` through `2026_12_13_000006`; existing installations should use
`php artisan migrate` rather than `migrate:fresh` so their data is preserved.
