# Tarot

Minimal Laravel 12 app with a Hungarian and English UI, role-based users, question-matched tarot spreads, and Swiss Ephemeris positions.

The application-specific map is in `docs/alkalmazas.md`.

> Laravel 13 needs PHP 8.3+. This machine has PHP 8.2 (XAMPP), so the project uses Laravel 12.

## Requirements

- PHP 8.2+
- MySQL (database: `tarot`, user: `root`, empty password)
- Python 3.11+ with project venv (`.venv`)
- Fixed-star catalog at `python/ephe/sefstars.txt` (already included)

## Setup

```bash
composer install
copy .env.example .env
php artisan key:generate
python -m venv .venv
.\.venv\Scripts\python.exe -m pip install -r requirements.txt
php artisan migrate --seed
php artisan serve
```

Default admin is imported from Astro (`horoscope.users` where `is_admin=1`) when available — same email/password as AstroMotto.

## Admin

- `/admin/ephemeris` – object positions (sign, degree, fixed-star conjunction)
- `/admin/users` – users and roles (`user`, `pro`, `expert`, `admin`)
- `/admin/templates` – template selector

## Tests

```bash
php artisan test
```
