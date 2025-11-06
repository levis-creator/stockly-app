Backend README

This document covers backend-specific setup and workflows. For the overall project overview, see ../README.md.

1. Overview

Laravel 12 backend for Stockly, following Clean Architecture / DDD. Provides REST APIs for the Flutter client and Filament admin panel.

2. Prerequisites

**Option A: Local Setup (Traditional)**
- PHP 8.2+
- Composer 2.x
- Node.js 18+ and npm (for asset builds if required)
- PostgreSQL 14+ (or SQLite for local)

**Option B: Docker Setup (Recommended)**
- Docker Desktop
- Docker Compose (included with Docker Desktop)

3. Setup

**Option A: Local Setup**

```bash
cp .env.example .env
composer install
php artisan key:generate
npm ci
php artisan migrate --seed
```

SQLite quick start (optional):

```bash
./setup-sqlite.sh
# or
./setup-sqlite.bat
```

**Option B: Docker Setup**

```bash
# Windows
docker-setup.bat

# Linux/Mac
chmod +x docker-setup.sh
./docker-setup.sh
```

See [DOCKER_SETUP.md](./DOCKER_SETUP.md) for detailed Docker documentation.

4. Database

**Local Setup:**
Configure DB credentials in .env, then run migrations and seeders:

```bash
php artisan migrate --seed
```

**Docker Setup:**
Database is automatically configured. Run migrations:

```bash
docker-compose exec app php artisan migrate --seed
```

5. Running Locally

**Local Setup:**
```bash
php artisan serve
```

If using Vite/asset pipeline:

```bash
npm run dev
```

**Docker Setup:**
```bash
# Start all services
docker-compose up -d

# Access at http://localhost:8000
# For network access, see DOCKER_SETUP.md
```

See [DOCKER_SETUP.md](./DOCKER_SETUP.md) for network access instructions.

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

10. Docker

For Docker setup, deployment, and network access instructions, see:

- [DOCKER_SETUP.md](./DOCKER_SETUP.md) - Complete Docker guide
- Network access instructions included
- Production deployment guide
- Troubleshooting Docker issues

11. References

- Project overview: ../README.md
- API docs: ./openapi.yaml (or ./resources/docs)
- Troubleshooting: ./TROUBLESHOOTING.md
- Docker setup: ./DOCKER_SETUP.md

This README covers all the backend features, database schema, Filament integration, API, and permissions/features system.