# Stockly Backend - Docker Setup Guide

## Overview

This guide covers setting up and running the Stockly Laravel backend using Docker. Docker provides a consistent development environment, automatic network access, and easy deployment.

## Prerequisites

- Docker Desktop installed and running
- Docker Compose (included with Docker Desktop)
- At least 4GB of available RAM
- Ports 8000, 5432, and 6379 available

## Quick Start

### First-Time Setup

**Windows:**
```cmd
docker-setup.bat
```

**Linux/Mac:**
```bash
chmod +x docker-setup.sh
./docker-setup.sh
```

This script will:
- Create `.env` file from `.env.docker.example`
- Build Docker images
- Start all services (app, PostgreSQL, Redis, queue)
- Run migrations and seeders
- Set up storage symlinks
- Configure permissions

### Running the Application

**Development Mode:**
```bash
docker-compose up -d
```

**View Logs:**
```bash
docker-compose logs -f app
```

**Stop Services:**
```bash
docker-compose down
```

**Restart Services:**
```bash
docker-compose restart
```

## Accessing the Application

### Local Access

Once the services are running, access the application at:

- **API Base URL:** `http://localhost:8000/api/v1/`
- **Admin Panel:** `http://localhost:8000/admin`
- **Web Application:** `http://localhost:8000`

### Network Access (Access from Other Devices)

The Docker setup automatically binds to `0.0.0.0`, making the application accessible on your local network.

#### Step 1: Find Your Machine's IP Address

**Windows:**
```cmd
ipconfig
```
Look for `IPv4 Address` under your active network adapter (usually starts with `192.168.x.x` or `10.x.x.x`).

**Linux/Mac:**
```bash
ip addr show
# or
ifconfig
# or
hostname -I
```

#### Step 2: Update APP_URL (Optional)

Edit your `.env` file and update `APP_URL`:

```env
APP_URL=http://192.168.1.100:8000
```

Replace `192.168.1.100` with your actual IP address.

#### Step 3: Access from Other Devices

From any device on the same network, access:

- **API Base URL:** `http://YOUR_IP:8000/api/v1/`
- **Admin Panel:** `http://YOUR_IP:8000/admin`
- **Web Application:** `http://YOUR_IP:8000`

**Example:**
If your IP is `192.168.1.100`, access at `http://192.168.1.100:8000`

#### Step 4: Firewall Configuration

**Windows:**
1. Open Windows Defender Firewall
2. Click "Allow an app through firewall"
3. Allow Docker Desktop or add port 8000 as an exception

**Linux:**
```bash
# UFW
sudo ufw allow 8000/tcp

# Firewalld
sudo firewall-cmd --add-port=8000/tcp --permanent
sudo firewall-cmd --reload
```

**Mac:**
- System Preferences > Security & Privacy > Firewall
- Add Docker Desktop to allowed applications

#### Troubleshooting Network Access

1. **Cannot access from network:**
   - Verify both devices are on the same network
   - Check firewall settings
   - Ensure Docker is binding to `0.0.0.0` (default in Docker)
   - Try accessing from your machine first: `http://YOUR_IP:8000`

2. **Connection refused:**
   - Verify services are running: `docker-compose ps`
   - Check logs: `docker-compose logs app`
   - Ensure port 8000 is not in use by another application

3. **CORS errors:**
   - Update `APP_URL` in `.env` to match the URL you're accessing from
   - Clear config cache: `docker-compose exec app php artisan config:clear`

## Common Commands

### Service Management

```bash
# Start all services
docker-compose up -d

# Stop all services
docker-compose down

# Restart a specific service
docker-compose restart app

# View service status
docker-compose ps

# View logs
docker-compose logs -f app
docker-compose logs -f queue
docker-compose logs -f postgres
```

### Laravel Artisan Commands

```bash
# Run migrations
docker-compose exec app php artisan migrate

# Run seeders
docker-compose exec app php artisan db:seed

# Generate application key
docker-compose exec app php artisan key:generate

# Clear caches
docker-compose exec app php artisan config:clear
docker-compose exec app php artisan route:clear
docker-compose exec app php artisan view:clear
docker-compose exec app php artisan cache:clear

# Create storage symlink
docker-compose exec app php artisan storage:link

# List routes
docker-compose exec app php artisan route:list

# Tinker
docker-compose exec app php artisan tinker
```

### Composer Commands

```bash
# Install dependencies
docker-compose exec app composer install

# Update dependencies
docker-compose exec app composer update

# Run composer scripts
docker-compose exec app composer run dev
docker-compose exec app composer test
```

### Database Commands

```bash
# Access PostgreSQL shell
docker-compose exec postgres psql -U postgres -d stockly

# Backup database
docker-compose exec postgres pg_dump -U postgres stockly > backup.sql

# Restore database
docker-compose exec -T postgres psql -U postgres stockly < backup.sql
```

### Redis Commands

```bash
# Access Redis CLI
docker-compose exec redis redis-cli

# Flush Redis cache
docker-compose exec redis redis-cli FLUSHALL
```

## Development Workflow

### Running in Development Mode

The development setup includes:
- Hot reload for code changes (volume mounts)
- Vite dev server for frontend assets
- Queue worker for background jobs
- Redis for caching

**Start development environment:**
```bash
docker-compose up -d
```

**Run with logs visible:**
```bash
docker-compose up
```

**Run development script (if using composer dev):**
```bash
docker-compose exec app composer run dev
```

### Making Code Changes

Code changes are automatically reflected because the application code is mounted as a volume. After making changes:

1. PHP files: Changes are immediate (no restart needed)
2. Config files: Clear config cache: `docker-compose exec app php artisan config:clear`
3. Routes: Clear route cache: `docker-compose exec app php artisan route:clear`
4. Views: Clear view cache: `docker-compose exec app php artisan view:clear`

### Adding Dependencies

**PHP Dependencies:**
```bash
docker-compose exec app composer require package/name
```

**Node Dependencies:**
```bash
docker-compose exec app npm install package-name
```

**Rebuild image after Dockerfile changes:**
```bash
docker-compose build app
docker-compose up -d
```

## Production Deployment

### Using Production Compose File

**Build and start production services:**
```bash
docker-compose -f docker-compose.prod.yml build
docker-compose -f docker-compose.prod.yml up -d
```

### Production Environment Variables

Create a `.env` file with production settings:

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-domain.com

DB_CONNECTION=pgsql
DB_HOST=postgres
DB_PORT=5432
DB_DATABASE=stockly_production
DB_USERNAME=postgres
DB_PASSWORD=your_secure_password

CACHE_STORE=redis
QUEUE_CONNECTION=redis
```

### Production Optimizations

Before starting production services:

```bash
# Optimize autoloader
docker-compose exec app composer install --no-dev --optimize-autoloader

# Cache configurations
docker-compose exec app php artisan config:cache
docker-compose exec app php artisan route:cache
docker-compose exec app php artisan view:cache
```

## Docker Services

### App Service

- **Image:** Custom build from `Dockerfile`
- **Port:** 8000
- **Volumes:** Application code, storage, bootstrap/cache
- **Environment:** Loaded from `.env` file

### PostgreSQL Service

- **Image:** `postgres:15-alpine`
- **Port:** 5432
- **Volume:** `postgres_data` (persistent)
- **Health Check:** Enabled

### Redis Service

- **Image:** `redis:7-alpine`
- **Port:** 6379
- **Volume:** `redis_data` (persistent)
- **Health Check:** Enabled

### Queue Service

- **Image:** Same as app service
- **Command:** `php artisan queue:work`
- **Restart:** Automatically restarts on failure

## Troubleshooting

### Services Won't Start

1. **Check Docker is running:**
   ```bash
   docker info
   ```

2. **Check port conflicts:**
   ```bash
   # Windows
   netstat -ano | findstr :8000
   
   # Linux/Mac
   lsof -i :8000
   ```

3. **View detailed logs:**
   ```bash
   docker-compose logs app
   ```

### Database Connection Issues

1. **Verify PostgreSQL is running:**
   ```bash
   docker-compose ps postgres
   ```

2. **Check database credentials in `.env`:**
   - `DB_HOST=postgres` (service name, not localhost)
   - `DB_PORT=5432`
   - `DB_DATABASE=stockly`
   - `DB_USERNAME=postgres`
   - `DB_PASSWORD=postgres`

3. **Wait for database to be ready:**
   ```bash
   docker-compose exec postgres pg_isready -U postgres
   ```

### Permission Issues

```bash
# Fix storage permissions
docker-compose exec app chown -R www-data:www-data /var/www/html/storage
docker-compose exec app chmod -R 755 /var/www/html/storage
docker-compose exec app chmod -R 755 /var/www/html/bootstrap/cache
```

### Container Rebuild

If you need to rebuild containers:

```bash
# Rebuild without cache
docker-compose build --no-cache

# Rebuild and restart
docker-compose up -d --build
```

### Clean Start

To start fresh (removes all containers and volumes):

```bash
# Stop and remove containers
docker-compose down

# Remove volumes (WARNING: deletes database data)
docker-compose down -v

# Rebuild and start
docker-compose build
docker-compose up -d
```

## Default Credentials

After running seeders:

- **Admin Email:** `admin@example.com`
- **Admin Password:** `SuperSecure123`

**⚠️ Change these in production!**

## Environment Variables

Key environment variables for Docker:

- `APP_URL`: Application URL (use your IP for network access)
- `DB_HOST`: Must be `postgres` (Docker service name)
- `DB_DATABASE`: Database name (default: `stockly`)
- `DB_USERNAME`: Database user (default: `postgres`)
- `DB_PASSWORD`: Database password (default: `postgres`)
- `REDIS_HOST`: Must be `redis` (Docker service name)

See `.env.docker.example` for a complete list.

## Additional Resources

- [Docker Documentation](https://docs.docker.com/)
- [Docker Compose Documentation](https://docs.docker.com/compose/)
- [Laravel Documentation](https://laravel.com/docs)
- Project README: `../README.md`
- Backend README: `./README.md`


