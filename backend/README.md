# Natna Habesha Store — Inventory System

QR-driven inventory management for the cosmetics store. Track products, suppliers, sales, restocks, and employee activity.

## Quick Start

```bash
cd backend
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
npm install && npm run build
php artisan serve
```

- **App:** http://localhost:8000  
- **Admin:** http://localhost:8000/admin  
- **Scan:** http://localhost:8000/scan  

## Login

| Role     | Email                         | Password |
|----------|-------------------------------|----------|
| Admin    | admin@natanahabesha.com       | password |
| Employee | employee@natanahabesha.com    | password |

## Features

- **Products** — CRUD, QR codes, CSV import/export
- **Suppliers** — Manage suppliers, link to products
- **Scan** — Mobile-friendly QR scan for Sell / Restock
- **Transactions** — Audit trail for all stock changes
- **Dashboard** — Stats, low-stock alerts, recent activity, top sold

## Import Products

```bash
php artisan products:import storage/app/proms-invoice-26119.csv
php artisan products:import storage/app/your-file.csv --update --supplier="Supplier Name"
php artisan products:import storage/app/your-file.csv --queue  # Large files (500+ rows)
```

Or use **Import CSV** in the Products admin panel. CSV template: `storage/app/product-import-template.csv`  
Required columns: `sku`, `name`, `cost_price`. Optional: `quantity`, `ean`.

## Admin Guide

- **Products:** Add products, assign supplier, generate QR codes, export CSV
- **Scan:** Employees scan QR → choose Sell or Restock → enter quantity
- **Admin override:** Admins can record a sale when quantity exceeds stock (recorded as adjustment)
- **Reports:** Dashboard shows totals, low stock, recent transactions, top sold

## Tech Stack

- Laravel 12, Filament v4, PostgreSQL (SQLite for local dev)
- QR: endroid/qr-code
- Scan: html5-qrcode (camera)

## Tests

```bash
php artisan test
./vendor/bin/phpstan analyse
./vendor/bin/pint
```
