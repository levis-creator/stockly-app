# Stockly Backend - Troubleshooting Guide

## 🚨 PostgreSQL Connection Error

If you're getting this error:
```
SQLSTATE[08006] [7] connection to server at "127.0.0.1", port 5432 failed: Connection refused
```

This means PostgreSQL is not running on your local machine. Here are your options:

## ✅ **Option 1: Use SQLite (Recommended for Local Development)**

The system is already configured to work with SQLite. Simply run:

**Windows:**
```cmd
setup-local.bat
```

**Linux/Mac:**
```bash
chmod +x setup-local.sh
./setup-local.sh
```

**Manual Setup:**
```bash
# 1. Ensure .env is configured for SQLite
DB_CONNECTION=sqlite
DB_DATABASE=database/database.sqlite

# 2. Create database file
touch database/database.sqlite

# 3. Run setup
composer install
php artisan key:generate
php artisan migrate
php artisan db:seed
php artisan storage:link
```

## 🐘 **Option 2: Install and Configure PostgreSQL**

If you prefer to use PostgreSQL locally:

### Install PostgreSQL

**Windows:**
1. Download from https://www.postgresql.org/download/windows/
2. Install with default settings
3. Remember the password you set for the `postgres` user

**macOS:**
```bash
brew install postgresql
brew services start postgresql
```

**Ubuntu/Debian:**
```bash
sudo apt update
sudo apt install postgresql postgresql-contrib
sudo systemctl start postgresql
sudo systemctl enable postgresql
```

### Configure PostgreSQL

```sql
-- Connect to PostgreSQL
sudo -u postgres psql

-- Create database
CREATE DATABASE stockly;

-- Create user (optional)
CREATE USER stockly_user WITH PASSWORD 'your_password';
GRANT ALL PRIVILEGES ON DATABASE stockly TO stockly_user;

-- Exit
\q
```

### Update .env for PostgreSQL

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=stockly
DB_USERNAME=postgres
DB_PASSWORD=your_postgres_password
```

### Run Setup

```bash
composer install
php artisan key:generate
php artisan migrate
php artisan db:seed
php artisan storage:link
```

## 🔧 **Common Issues & Solutions**

### 1. "Class not found" errors
```bash
composer install
composer dump-autoload
```

### 2. "Key not set" error
```bash
php artisan key:generate
```

### 3. "Storage link not found" error
```bash
php artisan storage:link
```

### 4. "Permission denied" errors
```bash
# Linux/Mac
chmod -R 755 storage
chmod -R 755 bootstrap/cache

# Windows - Run as Administrator
```

### 5. "Migration failed" errors
```bash
# Reset and re-run
php artisan migrate:reset
php artisan migrate
```

### 6. "Seeder failed" errors
```bash
# Check if admin credentials are set in .env
ADMIN_EMAIL=admin@example.com
ADMIN_PASSWORD=SuperSecure123

# Re-run seeders
php artisan db:seed
```

## 🎯 **Quick Verification**

After setup, verify everything is working:

1. **Check database connection:**
   ```bash
   php artisan tinker
   >>> DB::connection()->getPdo();
   ```

2. **Verify tables exist:**
   ```bash
   php artisan migrate:status
   ```

3. **Test admin login:**
   - Go to http://localhost:8000/admin
   - Login with: admin@example.com / SuperSecure123

4. **Test API:**
   ```bash
   curl -X POST http://localhost:8000/api/v1/auth/login \
     -H "Content-Type: application/json" \
     -d '{"email":"admin@example.com","password":"SuperSecure123"}'
   ```

## 📊 **Database Comparison**

| Feature | SQLite | PostgreSQL |
|---------|--------|------------|
| **Setup** | ✅ Zero config | ❌ Requires installation |
| **Performance** | ✅ Fast for development | ✅ Better for production |
| **Features** | ✅ Sufficient for dev | ✅ Full SQL features |
| **Backup** | ✅ Copy file | ❌ Requires pg_dump |
| **Production** | ❌ Not recommended | ✅ Recommended |

## 🚀 **Recommendation**

For local development, **use SQLite**:
- ✅ No installation required
- ✅ Fast and reliable
- ✅ Easy to reset/backup
- ✅ Perfect for development

For production, **use PostgreSQL**:
- ✅ Better performance
- ✅ Advanced features
- ✅ Better concurrency
- ✅ Production-ready

---

## 🎉 **You're All Set!**

Choose the option that works best for you and run the appropriate setup script. The system will work perfectly with either database! 🚀
