# Steelwork (G-TechX)

Steel trading and inventory management for Pakistani steel shops, built on the G-TechX platform.

## Features (this fork)

- Sidebar tuned for quotations, sales, purchases, products, and warehouse stock
- Product **size** and **weight** fields for steel lines
- Multi-warehouse sales and POS
- Default **PKR** currency and **Asia/Karachi** timezone in `.env.example`
- **G-TechX** branding on the login page and copyright; shop logo upload in **Settings → Appearance** or **System Settings**

## Requirements

- PHP 8.2+
- MySQL / MariaDB
- Composer, Node.js (for admin SPA build)

## Quick start

```bash
cp .env.example .env
composer install
php artisan key:generate
php artisan migrate --seed
npm install
npm run build:admin
php artisan serve
```

Default admin (after seed): `admin@example.com` / `123456`

## Branding

| Area | What shows |
|------|------------|
| Login page title, logo, copyright | **G-TechX** (`config/branding.php`) |
| Admin sidebar, POS, invoices | Your **company logo** and **Company Name** (settings) |

## License

Proprietary — G-TechX. Contact the vendor for redistribution terms.