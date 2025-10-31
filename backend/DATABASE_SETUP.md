# Stockly Backend - Database Setup Guide

## 🗄️ Database Configuration

The Stockly backend supports both **PostgreSQL** (production) and **SQLite** (local development) as specified in your requirements.

## 🚀 PostgreSQL Setup (Production)

### 1. Install PostgreSQL
```bash
# Ubuntu/Debian
sudo apt update
sudo apt install postgresql postgresql-contrib

# macOS with Homebrew
brew install postgresql
brew services start postgresql

# Windows
# Download and install from https://www.postgresql.org/download/windows/
```

### 2. Create Database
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

### 3. Configure Environment
```bash
# Copy environment file
cp .env.example .env

# Update database configuration
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=stockly
DB_USERNAME=postgres
DB_PASSWORD=your_password
```

### 4. Run Setup
```bash
# Install dependencies
composer install

# Generate application key
php artisan key:generate

# Run migrations (includes pgcrypto extension)
php artisan migrate

# Run seeders
php artisan db:seed

# Create storage symlink
php artisan storage:link
```

## 💾 SQLite Setup (Local Development)

### 1. Configure Environment
```bash
# Copy environment file
cp .env.example .env

# Update database configuration for SQLite
DB_CONNECTION=sqlite
DB_DATABASE=database/database.sqlite

# Comment out PostgreSQL settings
# DB_HOST=127.0.0.1
# DB_PORT=5432
# DB_USERNAME=postgres
# DB_PASSWORD=
```

### 2. Run Setup
```bash
# Create SQLite database file
touch database/database.sqlite

# Install dependencies
composer install

# Generate application key
php artisan key:generate

# Run migrations
php artisan migrate

# Run seeders
php artisan db:seed

# Create storage symlink
php artisan storage:link
```

## 🔧 Quick Setup Scripts

### PostgreSQL Setup Script
```bash
#!/bin/bash
echo "🚀 Setting up Stockly with PostgreSQL..."

# Check if PostgreSQL is running
if ! pg_isready -q; then
    echo "❌ PostgreSQL is not running. Please start PostgreSQL first."
    exit 1
fi

# Create database if it doesn't exist
createdb stockly 2>/dev/null || echo "Database 'stockly' already exists"

# Run Laravel setup
composer install
php artisan key:generate
php artisan migrate
php artisan db:seed
php artisan storage:link

echo "✅ PostgreSQL setup complete!"
```

### SQLite Setup Script
```bash
#!/bin/bash
echo "🚀 Setting up Stockly with SQLite..."

# Create SQLite database file
touch database/database.sqlite

# Run Laravel setup
composer install
php artisan key:generate
php artisan migrate
php artisan db:seed
php artisan storage:link

echo "✅ SQLite setup complete!"
```

## 🔐 Admin Credentials

After running the seeders, you'll have these admin accounts:

### Super Admin (from .env)
- **Email:** `admin@example.com` (or your ADMIN_EMAIL)
- **Password:** `SuperSecure123` (or your ADMIN_PASSWORD)
- **Role:** Super Administrator

### Additional Admin Users
- **Support Admin:** `support@stockly.com` / `Support123!`
- **Company Admin:** `company@stockly.com` / `Company123!`

## 🎯 Key Features

### Multi-Tenancy
- All data is automatically filtered by `company_id`
- Users can only access their company's data
- Branch-level isolation when applicable

### UUID Primary Keys
- All tables use UUID primary keys
- pgcrypto extension enabled for PostgreSQL
- Automatic UUID generation for SQLite

### Database Tables (18 total)
1. `admins` - Admin users for Filament panel
2. `roles` - Admin roles
3. `admin_role` - Pivot table
4. `companies` - Company information
5. `branches` - Branch locations
6. `users` - Shop staff users
7. `products` - Product catalog
8. `product_images` - Product images
9. `product_tax_categories` - Tax rates
10. `product_branch_prices` - Branch-specific pricing
11. `branch_stocks` - Inventory tracking
12. `supplies` - Supply management
13. `supply_categories` - Supply categories
14. `sales` - POS sales transactions
15. `sale_items` - Sale line items
16. `stock_movements` - Inventory audit trail
17. `activity_logs` - System audit log
18. `notifications` - User notifications

## 🚨 Troubleshooting

### PostgreSQL Issues
```bash
# Check if PostgreSQL is running
sudo systemctl status postgresql

# Start PostgreSQL
sudo systemctl start postgresql

# Check connection
psql -h localhost -U postgres -d stockly
```

### SQLite Issues
```bash
# Check if database file exists
ls -la database/database.sqlite

# Check permissions
chmod 664 database/database.sqlite
```

### Migration Issues
```bash
# Reset migrations
php artisan migrate:reset
php artisan migrate

# Fresh migration with seeders
php artisan migrate:fresh --seed
```

## 📊 Verification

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
   - Go to `/admin`
   - Login with admin credentials

4. **Test API endpoints:**
   ```bash
   curl -X POST http://localhost:8000/api/v1/auth/login \
     -H "Content-Type: application/json" \
     -d '{"email":"admin@example.com","password":"SuperSecure123"}'
   ```

---

## 🎉 You're Ready!

Your Stockly backend is now configured with the database of your choice and ready for development or production use!
