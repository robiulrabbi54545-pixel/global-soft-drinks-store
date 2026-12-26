# Local Setup Guide — `soif` Global Craft Soft Drinks Store (Laravel 11+)

> **Note:** The AI Studio preview container runs Node.js/Vite only (PHP 8.3 and Composer are not installed inside the preview sandbox). Follow the steps below on your local computer or PHP server to run this full Laravel 11+ e-commerce store.

## Prerequisites
- **PHP 8.3+** (with `pdo_sqlite` or `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `gd`)
- **Composer 2+**
- **Node.js 20+** and **npm**
- **SQLite** (default for quick local testing) or **MySQL 8+**

## 1. Install Dependencies
```bash
cd laravel
composer install
npm install
```

## 2. Configure Environment
```bash
cp .env.example .env
php artisan key:generate
```

Open `.env` and set your **initial Admin credentials** (required before seeding an admin account):
```env
ADMIN_NAME="Store Admin"
ADMIN_EMAIL="admin@yourdomain.com"
ADMIN_PASSWORD="choose-a-strong-password-here"
```

You can also customize storefront branding and pricing in `.env`:
```env
STORE_NAME="soif"
STORE_CURRENCY_CODE="USD"
STORE_CURRENCY_SYMBOL="$"
STORE_DELIVERY_FEE="4.99"
STORE_FREE_DELIVERY_THRESHOLD="40.00"
STORE_LOW_STOCK_THRESHOLD="10"
```

### Optional: Switch to MySQL 8+
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=soif_drinks
DB_USERNAME=root
DB_PASSWORD=your_mysql_password
```

## 3. Database Migration & 25-Drink Seeder
For SQLite (default):
```bash
touch database/database.sqlite
```

Run migrations and seed all 6 categories, 25 iconic global soft drinks, and your admin user:
```bash
php artisan migrate --seed
```

Link the public storage disk so Admin product image uploads resolve cleanly:
```bash
php artisan storage:link
```

## 4. Build Frontend Assets & Start Server
Run these in two terminal windows during local development:

```bash
# Terminal 1 — Vite (Tailwind v4 + Alpine.js)
npm run dev

# Terminal 2 — Laravel PHP server
php artisan serve
```

For production builds:
```bash
npm run build
```

Visit `http://localhost:8000` for the storefront and `http://localhost:8000/admin` for the protected Admin Panel.

## 5. Adding Studio Product Photography
1. Open `IMAGE_PROMPTS.md` for all 25 cohesive studio photography prompts matching the `accentboissons.com` aesthetic.
2. Save generated PNGs to:
   ```text
   public/images/drinks/{slug}.png
   ```
   *(Or upload custom images directly from `/admin/products` — uploaded images take precedence over static PNGs, and any drink without a photo automatically displays its bespoke color-themed SVG bottle/can illustration.)*

## 6. Project Routes Quick Reference
- `/` — Editorial homepage hero + featured drinks + region atlas
- `/shop` — Filterable 25-drink catalog (Search, Category, Region, Sort)
- `/drinks/{slug}` — Dynamic flavor-themed product detail page
- `/cart` — Server-priced shopping bag
- `/checkout` — Atomic transactional checkout (`DB::transaction` + `lockForUpdate`) & Cash on Delivery
- `/track-order` — Dual-field order tracking (Order Number + Email)
- `/login` & `/register` — Customer & Admin auth
- `/account/orders` — Customer order history
- `/admin` — Protected Admin Dashboard, Product CRUD, Category CRUD, Order Fulfillment & Stock Restoration
