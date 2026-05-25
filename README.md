# LinkShort — URL Shortener

A PHP Laravel micro-app for shortening URLs with basic analytics.

## Requirements

- PHP 8.2+
- Composer
- Laravel 13

## Setup

### 1. Clone or extract the project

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

### 4. Set SQLite in .env

Open `.env` and make sure this line exists:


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

### 9. Start the queue worker (in a separate terminal)

```bash
php artisan queue:work
```

### 10. Start the development server

```bash
php artisan serve
```

Visit: http://localhost:8000

## Features

- Shorten any valid URL instantly
- Optional expiration date on links
- Fast 302 redirect with background click logging
- Stats page with 14-day bar chart
- Rate limiter: max 10 links per IP per hour
- 6 PHPUnit tests — all passing

## Running Tests

```bash
php artisan test
```

## Pages

| Page | URL |
|------|-----|
| Home | http://localhost:8000 |
| Stats | http://localhost:8000/stats/{short_code} |
| Redirect | http://localhost:8000/{short_code} |

## Tech Stack

- Laravel 13
- SQLite
- Laravel Queues (database driver)
- Blade Templates
- PHPUnit