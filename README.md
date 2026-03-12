# Habesha Natan — Cosmetics Store Inventory

QR-driven inventory management system for a cosmetics retail store.

## Project Structure

```
natanahabesha store/
├── backend/           # Laravel application
├── Cosmetics-Store-Inventory-*.mdc   # PRD & requirements docs
├── MVP-Sprint-Plan.mdc
└── README.md
```

## Tech Stack

- Laravel 12
- Filament v4 (to be installed)
- PostgreSQL
- html5-qrcode (scanning)
- Laravel Boost (MCP for AI-assisted development)

## Setup

1. **Laravel app:** `cd backend && composer install && cp .env.example .env && php artisan key:generate`
2. **Database:** Uses SQLite by default. For PostgreSQL, set `DB_CONNECTION=pgsql` and credentials in `backend/.env`, create the database, then `php artisan migrate`
3. **Admin panel:** `http://localhost/admin` — Admin: `admin@natanahabesha.com` / `password` — Employee: `employee@natanahabesha.com` / `password` (employees are redirected to `/scan`)
4. **Laravel Boost MCP:** Enable in Cursor → MCP Settings → laravel-boost

See project documentation in the PRD files.
