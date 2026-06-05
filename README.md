# Laravel Application

A Laravel application built with the Laravel framework.

## Requirements

- PHP >= 8.2
- Composer
- Node.js & NPM (for frontend assets)

## Installation

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
```

## Development

```bash
php artisan serve
npm run dev
```

## Production

```bash
composer install --optimize-autoloader --no-dev
php artisan config:cache
php artisan route:cache
php artisan view:cache
npm run build
```
