# MFS 

## What’s included

- Landing page: `/`
- Plans & pricing page: `/pricing`
- Login: `/login`
- Register: `/register`
- Language toggle: `/lang/ar` و `/lang/en`

## Project structure (high level)

```
MFS/
  app/                    # Controllers, middleware, models
  bootstrap/              # Laravel bootstrap
  config/                 # Laravel config
  database/               # Migrations + local sqlite (ignored)
  lang/                   # Translations (AR/EN)
  public/                 # Public assets (logo, entrypoint)
  resources/views/        # Blade UI (Landing/Auth/Pricing)
  routes/                 # Web routes
  storage/                # Logs, cache, sessions (ignored/temporary)
  tests/                  # Basic tests
  .env.example            # Example environment file
  .gitignore              # Git ignore rules
  artisan                 # Laravel CLI entrypoint
  composer.json           # PHP dependencies
  package.json            # Frontend tooling (optional)
```

## Key files (what to edit)

### Routes
- `routes/web.php`
  - Main pages: `/`, `/pricing`, `/login`, `/register`, `/lang/{locale}`, `/logout`.

### Views (UI)
- `resources/views/landing.blade.php` — landing page UI.
- `resources/views/pricing.blade.php` — pricing page UI + monthly/yearly toggle.
- `resources/views/auth/login.blade.php` — login form.
- `resources/views/auth/register.blade.php` — register form (all fields).
- `resources/views/layouts/auth.blade.php` — shared auth layout (header + styles).

### Controllers
- `app/Http/Controllers/AuthController.php`
  - Handles login, register, logout.

### Language (AR/EN)
- `app/Http/Middleware/SetLocale.php` — reads locale from session.
- `lang/ar/ui.php` — Arabic UI strings.
- `lang/en/ui.php` — English UI strings.

### Database (register fields)
- `database/migrations/2026_01_29_000003_add_profile_fields_to_users_table.php`
  - Adds: `phone`, `company_name`, `cr_number`, `vat_number`, `account_type`.
- `app/Models/User.php`
  - Fillable fields for user creation.

### Public assets
- `public/assets/logo.svg` — project logo.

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

## Common edit points (quick)

- **Pricing content**: `resources/views/pricing.blade.php` + `lang/*/ui.php`
- **Landing sections**: `resources/views/landing.blade.php` + `lang/*/ui.php`
- **Register fields**: `resources/views/auth/register.blade.php` (+ migration/model if needed)

.. 