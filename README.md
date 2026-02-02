# MFS (training project)

مشروع تدريبي (كمتدربة) لتجهيز واجهة موقع لنظام محاسبي (Landing + Login/Register + صفحة خطط/أسعار) مع تبديل لغة عربي/إنجليزي.

## What’s included

- Landing page: `/`
- Plans & pricing page: `/pricing`
- Login: `/login`
- Register: `/register`
- Language toggle: `/lang/ar` و `/lang/en`

## Run locally (team setup)

> Requirements: PHP + Composer

```bash
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve --port=8005
```

Open:
- `http://127.0.0.1:8005/`
- `http://127.0.0.1:8005/pricing`

## Notes (for the team)

- `.env` is **not** committed.
- `vendor/` is **not** committed (run `composer install` if needed).
- `database/database.sqlite` is ignored (local dev only).

