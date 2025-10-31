# 🚨 STEP-BY-STEP SETUP - Fix Admin Login Issue

## ❌ **Current Problem**
You're getting "These credentials do not match our records" because **the admin user hasn't been created yet**. The database setup needs to be completed.

## ✅ **SOLUTION: Run These Commands**

### **Step 1: Open Herd Terminal**
1. Open **Herd** application
2. Click on your project "stockly"
3. Click **"Open Terminal"** or **"Terminal"** button
4. This will open a terminal where PHP and Composer are available

### **Step 2: Run Database Setup Commands**
In the Herd terminal, run these commands **one by one**:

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

### **Step 3: Verify Setup**
After running all commands, you should see:
- ✅ "Migration table created successfully"
- ✅ "Seeding: RoleSeeder"
- ✅ "Seeding: AdminSeeder"
- ✅ "Storage link created"

## 🔐 **After Setup - Login Credentials**

Once the setup completes, you can login with:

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

**The admin user doesn't exist yet because the database hasn't been set up.** Run the setup commands in Herd's terminal and the admin user will be created automatically! 🚀
