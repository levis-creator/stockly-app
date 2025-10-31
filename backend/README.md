Backend README

This document covers backend-specific setup and workflows. For the overall project overview, see ../README.md.

1. Overview

Laravel 12 backend for Stockly, following Clean Architecture / DDD. Provides REST APIs for the Flutter client and Filament admin panel.

2. Prerequisites

- PHP 8.2+
- Composer 2.x
- Node.js 18+ and npm (for asset builds if required)
- PostgreSQL 14+ (or SQLite for local)

3. Setup

cp .env.example .env
composer install
php artisan key:generate

Optionally install JS dependencies:

npm ci

4. Database

Configure DB credentials in .env, then run migrations and seeders:

php artisan migrate --seed

SQLite quick start (optional):

./setup-sqlite.sh
./setup-sqlite.bat

5. Running Locally

php artisan serve

If using Vite/asset pipeline:

npm run dev

6. Testing

composer test

or with Pest/coverage as configured in phpunit.xml.

7. Linting & Static Analysis

composer run-script lint
composer run-script analyse

8. Common Tasks

- Run seeders: php artisan db:seed
- Fresh DB: php artisan migrate:fresh --seed
- Storage link: php artisan storage:link

9. Deployment (summary)

- Ensure APP_ENV=production, APP_KEY set
- Run composer install --no-dev --optimize-autoloader
- php artisan config:cache route:cache view:cache
- Run migrations

10. References

- Project overview: ../README.md
- API docs: ./openapi.yaml (or ./resources/docs)
- Troubleshooting: ./TROUBLESHOOTING.md

This README covers all the backend features, database schema, Filament integration, API, and permissions/features system.