# 🚀 Quick Setup Guide - Stockly Backend

## ❌ **Current Issue: Admin User Not Found**

The error "These credentials do not match our records" occurs because the database hasn't been set up yet. The admin user needs to be created through database migrations and seeders.

## ✅ **Solution: Run Database Setup**

### **Option 1: Automated Setup (Recommended)**

**Windows:**
```cmd
setup-database.bat
```

**Linux/Mac:**
```bash
chmod +x setup-database.sh
./setup-database.sh
```

### **Option 2: Manual Setup**

If the automated script doesn't work, run these commands manually:

```bash
# 1. Install dependencies
composer install

# 2. Generate application key
php artisan key:generate

# 3. Run migrations (creates all tables)
php artisan migrate

# 4. Run seeders (creates admin users)
php artisan db:seed

# 5. Create storage symlink
php artisan storage:link

# 6. Clear caches
php artisan config:clear
php artisan route:clear
php artisan cache:clear
```

## 🔐 **Admin Credentials (After Setup)**

Once the setup is complete, you can login with:

### **Super Admin (from .env)**
- **Email:** `admin@example.com`
- **Password:** `SuperSecure123`

### **Additional Admin Accounts**
- **Email:** `support@stockly.com`
- **Password:** `Support123!`
- **Email:** `company@stockly.com`
- **Password:** `Company123!`

## 🎯 **What the Setup Does**

1. **Creates SQLite Database** - `database/database.sqlite`
2. **Runs 18 Migrations** - Creates all required tables with UUID primary keys
3. **Seeds Admin Users** - Creates 3 admin accounts with roles
4. **Sets Up Storage** - Creates symlink for file uploads
5. **Configures Caches** - Clears all Laravel caches

## 🗄️ **Database Tables Created**

The setup creates these 18 tables:
- `admins` - Admin users for Filament panel
- `roles` - Admin roles (super_admin, support_admin, company_admin)
- `admin_role` - Pivot table for admin roles
- `companies` - Company information
- `branches` - Branch locations
- `users` - Shop staff users
- `products` - Product catalog
- `product_images` - Product images
- `product_tax_categories` - Tax rates
- `product_branch_prices` - Branch-specific pricing
- `branch_stocks` - Inventory tracking
- `supplies` - Supply management
- `supply_categories` - Supply categories
- `sales` - POS sales transactions
- `sale_items` - Sale line items
- `stock_movements` - Inventory audit trail
- `activity_logs` - System audit log
- `notifications` - User notifications

## 🎛️ **Access Points**

After setup, you can access:

- **Admin Panel:** http://localhost:8000/admin
- **API Base:** http://localhost:8000/api/v1/
- **Start Server:** `php artisan serve`

## 🚨 **Troubleshooting**

### **"Class not found" errors**
```bash
composer install
composer dump-autoload
```

### **"Key not set" error**
```bash
php artisan key:generate
```

### **"Migration failed" errors**
```bash
# Reset and re-run
php artisan migrate:reset
php artisan migrate
php artisan db:seed
```

### **"Permission denied" errors**
```bash
# Linux/Mac
chmod -R 755 storage
chmod -R 755 bootstrap/cache
```

## 🎉 **Success!**

Once the setup is complete, you should be able to:

1. ✅ Login to admin panel with `admin@example.com` / `SuperSecure123`
2. ✅ See the Filament dashboard
3. ✅ Access all admin resources
4. ✅ Test API endpoints
5. ✅ Upload images and manage data

---

## 📞 **Need Help?**

If you encounter any issues:

1. **Check PHP version:** `php --version` (should be 8.2+)
2. **Check Composer:** `composer --version`
3. **Check .env file:** Make sure `DB_CONNECTION=sqlite`
4. **Check database file:** `database/database.sqlite` should exist
5. **Run setup script:** `setup-database.bat` or `./setup-database.sh`

The admin user will be created automatically during the seeding process! 🚀
