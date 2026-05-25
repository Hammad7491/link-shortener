# LinkShort — URL Shortener

A PHP Laravel micro-app for shortening URLs with basic analytics. Built with Laravel 13, SQLite, and Blade templates.

---

## Requirements

- PHP 8.3+
- Composer

---

## Local Setup

### 1. Extract the project

```bash
cd /your/folder
```

### 2. Install dependencies

```bash
composer install
```

### 3. Copy environment file

```bash
cp .env.example .env
```

### 4. Configure .env

Open `.env` and make sure these lines exist:

```env
DB_CONNECTION=sqlite
QUEUE_CONNECTION=sync
SESSION_DRIVER=file
CACHE_STORE=file
APP_URL=http://localhost:8000
```

### 5. Create SQLite database file

```bash
touch database/database.sqlite
```

### 6. Generate app key

```bash
php artisan key:generate
```

### 7. Run migrations

```bash
php artisan migrate
```

### 8. Seed demo data (optional)

```bash
php artisan db:seed
```

### 9. Start the development server

```bash
php artisan serve
```

Visit: **http://localhost:8000**

---

## Pages

| Page | URL |
|------|-----|
| Home | `http://localhost:8000` |
| Redirect | `http://localhost:8000/{short_code}` |
| Stats | `http://localhost:8000/stats/{short_code}` |
| Expired | Auto-shown when link is past expiry date |

---

## Features

- Shorten any valid URL instantly
- Optional expiration date on links
- Fast 302 redirect with instant click logging
- Stats page with 14-day bar chart (pure HTML/CSS — no JS library)
- Rate limiter: max 10 link creations per IP per hour
- 6 PHPUnit tests — all passing
- Database seeder with 5 sample links and ~50 click logs

---

## Running Tests

```bash
php artisan test
```

Expected output:

```
PASS  Tests\Feature\LinkShortenerTest
✓ can create short link
✓ duplicate url creates new short code
✓ redirect dispatches job and redirects
✓ expired link shows expired page
✓ rate limiter blocks after 10 requests
✓ stats page shows correct data

Tests: 8 passed (17 assertions)
```

---

## Demo Short Codes (after seeding)

| Short Code | Destination | Status |
|------------|-------------|--------|
| `yt1234` | YouTube | Active |
| `gh5678` | GitHub | Active (expires in 30 days) |
| `lv9012` | Laravel Docs | Active (expires in 7 days) |
| `tw3456` | Tailwind CSS | Expired |
| `so7890` | Stack Overflow | Active |

Test expired page: `http://localhost:8000/tw3456`

Test stats page: `http://localhost:8000/stats/yt1234`

---

## Tech Stack

| Technology | Purpose |
|------------|---------|
| Laravel 13 | PHP framework |
| SQLite | Lightweight database |
| Blade Templates | Server-side views |
| PHPUnit | Automated testing |
| Pure HTML/CSS | Bar chart on stats page |

---

## Project Structure

```
app/
├── Http/Controllers/
│   ├── LinkController.php       # Home page + link creation
│   ├── RedirectController.php   # Short link redirect
│   └── StatsController.php      # Analytics page
├── Jobs/
│   └── LogClickJob.php          # Click logging job
└── Models/
    ├── Link.php                  # Link model
    └── ClickLog.php              # Click log model

database/
├── migrations/                   # Database schema
├── seeders/                      # Demo data seeder
└── database.sqlite               # SQLite database file

resources/views/
├── layout.blade.php              # Main layout
├── home.blade.php                # Home page
├── stats.blade.php               # Analytics page
└── expired.blade.php             # Expired link page

routes/
└── web.php                       # All routes

tests/Feature/
└── LinkShortenerTest.php         # 6 PHPUnit tests
```

---

## Routes

| Method | URL | Description |
|--------|-----|-------------|
| GET | `/` | Home page |
| POST | `/` | Create short link (throttled) |
| GET | `/stats/{shortCode}` | Analytics page |
| GET | `/{shortCode}` | Redirect to original URL |

---

