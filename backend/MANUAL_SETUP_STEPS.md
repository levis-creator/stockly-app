# 🚀 Manual Setup Steps - Stockly Backend

## ❌ **Current Issue**
The admin user `admin@example.com` doesn't exist because the database hasn't been set up yet.

## ✅ **Solution: Run These Commands**

Open a **new terminal/command prompt** where PHP is available (or use Herd's terminal) and run these commands in order:

### **Step 1: Navigate to Project Directory**
```bash
cd C:\Users\User\Herd\stockly
```

### **Step 2: Install Dependencies**
```bash
composer install
```

### **Step 3: Generate Application Key**
```bash
php artisan key:generate
```

### **Step 4: Run Database Migrations**
```bash
php artisan migrate
```

### **Step 5: Seed Database (Creates Admin Users)**
```bash
php artisan db:seed
```

### **Step 6: Create Storage Symlink**
```bash
php artisan storage:link
```

### **Step 7: Clear Caches**
```bash
php artisan config:clear
php artisan route:clear
php artisan cache:clear
```

## 🔐 **After Setup - Admin Credentials**

Once the setup is complete, you can login with:

- **Email:** `admin@example.com`
- **Password:** `SuperSecure123`

## 🎯 **What Each Command Does**

1. **`composer install`** - Installs all required packages
2. **`php artisan key:generate`** - Creates application encryption key
3. **`php artisan migrate`** - Creates all 18 database tables with UUID primary keys
4. **`php artisan db:seed`** - Creates admin users and roles
5. **`php artisan storage:link`** - Creates symlink for file uploads
6. **Cache clearing** - Ensures fresh configuration

## 🗄️ **Database Tables Created**

The migration creates these 18 tables:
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

## 🎛️ **Access Points After Setup**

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
# Windows - Run as Administrator
# Linux/Mac
chmod -R 755 storage
chmod -R 755 bootstrap/cache
```

## 🎉 **Success!**

After running all commands successfully, you should be able to:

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
4. **Check database file:** `database/database.sqlite` should exist after migration
5. **Run commands one by one** to identify which step fails

The admin user will be created automatically during the seeding process! 🚀
