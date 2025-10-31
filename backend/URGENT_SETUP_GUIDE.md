# 🚨 URGENT: Admin Login Issue - Setup Required

## ❌ **Current Problem**
You're getting "These credentials do not match our records" because **the admin user hasn't been created yet**. The database setup needs to be completed.

## ✅ **IMMEDIATE SOLUTION**

### **Option 1: Use Herd Terminal (Recommended)**

Since you're using Herd, open a **new terminal from Herd** and run:

```bash
# Navigate to your project
cd C:\Users\User\Herd\stockly

# Run the setup script
setup-database.bat
```

### **Option 2: PowerShell (Alternative)**

Right-click in your project folder and select "Open PowerShell window here", then run:

```powershell
# Run the PowerShell script
.\setup-database.ps1
```

### **Option 3: Manual Commands**

If scripts don't work, run these commands one by one in a terminal where PHP is available:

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

## 🔐 **After Setup - Login Credentials**

Once the setup completes, you can login with:

- **Email:** `admin@example.com`
- **Password:** `SuperSecure123`

## 🎯 **What the Setup Does**

1. ✅ **Creates SQLite database** (`database/database.sqlite`)
2. ✅ **Runs 18 migrations** (creates all tables with UUID primary keys)
3. ✅ **Seeds admin users** (creates 3 admin accounts with roles)
4. ✅ **Sets up storage** (creates symlink for file uploads)
5. ✅ **Configures caches** (clears all Laravel caches)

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

## 🚨 **Troubleshooting**

### **"PHP is not installed or not in PATH"**
- **Solution:** Use Herd's terminal or open a new terminal from Herd
- **Alternative:** Install PHP 8.2+ and add it to your PATH

### **"Composer is not installed"**
- **Solution:** Install Composer from https://getcomposer.org/
- **Alternative:** Use Herd's built-in Composer

### **"Migration failed" errors**
```bash
# Reset and re-run
php artisan migrate:reset
php artisan migrate
php artisan db:seed
```

### **"Permission denied" errors**
- **Windows:** Run as Administrator
- **Linux/Mac:** `chmod -R 755 storage bootstrap/cache`

## 🎛️ **Access Points After Setup**

- **Admin Panel:** http://localhost:8000/admin
- **API Base:** http://localhost:8000/api/v1/
- **Start Server:** `php artisan serve`

## 🎉 **Success Indicators**

After successful setup, you should see:
1. ✅ "Database setup complete!" message
2. ✅ Admin credentials displayed
3. ✅ No error messages
4. ✅ `database/database.sqlite` file exists
5. ✅ Can login to admin panel

## 📞 **Still Having Issues?**

If you're still having problems:

1. **Check PHP version:** `php --version` (should be 8.2+)
2. **Check Composer:** `composer --version`
3. **Check .env file:** Make sure `DB_CONNECTION=sqlite`
4. **Check database file:** `database/database.sqlite` should exist after migration
5. **Run commands one by one** to identify which step fails

## 🚀 **Quick Test**

After setup, test the admin login:

1. Go to http://localhost:8000/admin
2. Enter: `admin@example.com` / `SuperSecure123`
3. You should see the Filament dashboard

---

## 🎯 **The Bottom Line**

**The admin user doesn't exist yet because the database hasn't been set up.** Run the setup script and the admin user will be created automatically! 🚀
