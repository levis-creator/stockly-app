# Stockly Backend - SQLite Local Development Setup

## 🚀 Quick Setup

### Option 1: Automated Setup (Recommended)

**For Linux/Mac:**
```bash
chmod +x setup-sqlite.sh
./setup-sqlite.sh
```

**For Windows:**
```cmd
setup-sqlite.bat
```

### Option 2: Manual Setup

If you prefer to run the commands manually:

```bash
# 1. Create SQLite database file
touch database/database.sqlite

# 2. Install dependencies
composer install

# 3. Generate application key (if not already set)
php artisan key:generate

# 4. Run migrations
php artisan migrate

# 5. Run seeders
php artisan db:seed

# 6. Create storage symlink
php artisan storage:link

# 7. Clear caches
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

## 📋 Configuration Details

### Database Configuration

The system is already configured to use SQLite for local development:

**config/database.php:**
```php
'default' => env('DB_CONNECTION', 'sqlite'),
```

**.env file:**
```env
DB_CONNECTION=sqlite
DB_DATABASE=database/database.sqlite
```

### Key Benefits of SQLite for Local Development

- ✅ **No database server required** - SQLite is file-based
- ✅ **Zero configuration** - Works out of the box
- ✅ **Fast performance** for development
- ✅ **Easy backup** - Just copy the database file
- ✅ **Cross-platform** - Works on Windows, Mac, Linux

## 🗄️ Database Structure

After running migrations, your SQLite database will contain these tables:

1. **admins** - Admin users for Filament panel
2. **roles** - Admin roles (super_admin, support_admin, company_admin)
3. **admin_role** - Pivot table for admin roles
4. **companies** - Company information
5. **branches** - Branch locations
6. **users** - Shop staff users
7. **products** - Product catalog
8. **product_images** - Product images
9. **product_tax_categories** - Tax rates
10. **product_branch_prices** - Branch-specific pricing
11. **branch_stocks** - Inventory tracking
12. **supplies** - Supply management
13. **supply_categories** - Supply categories
14. **sales** - POS sales transactions
15. **sale_items** - Sale line items
16. **stock_movements** - Inventory audit trail
17. **activity_logs** - System audit log
18. **notifications** - User notifications

## 🔐 Default Credentials

After running the seeders, you'll have these admin accounts:

### Super Admin
- **Email:** `admin@stockly.com`
- **Password:** `SuperSecure123`
- **Role:** Super Administrator

### Support Admin
- **Email:** `support@stockly.com`
- **Password:** `Support123!`
- **Role:** Support Administrator

### Company Admin
- **Email:** `company@stockly.com`
- **Password:** `Company123!`
- **Role:** Company Administrator

## 🚀 Starting the Application

### Development Server
```bash
php artisan serve
```

The application will be available at:
- **Main App:** http://localhost:8000
- **Admin Panel:** http://localhost:8000/admin
- **API Base:** http://localhost:8000/api/v1/

### Testing the Setup

1. **Access Admin Panel:**
   - Go to http://localhost:8000/admin
   - Login with admin credentials
   - Verify all resources are accessible

2. **Test API Endpoints:**
   ```bash
   # Test authentication
   curl -X POST http://localhost:8000/api/v1/auth/login \
     -H "Content-Type: application/json" \
     -d '{"email":"manager@demostore.com","password":"Manager123!"}'
   
   # Test products endpoint (with token)
   curl -X GET http://localhost:8000/api/v1/products \
     -H "Authorization: Bearer YOUR_TOKEN"
   ```

## 📱 API Endpoints Available

### Authentication
- `POST /api/v1/auth/login` - User login
- `POST /api/v1/auth/logout` - User logout
- `GET /api/v1/auth/me` - Get current user

### Products
- `GET /api/v1/products` - List products
- `POST /api/v1/products` - Create product
- `GET /api/v1/products/{id}` - Get product
- `PUT /api/v1/products/{id}` - Update product
- `DELETE /api/v1/products/{id}` - Delete product
- `POST /api/v1/products/{id}/images` - Upload product image
- `GET /api/v1/products/search` - Search products
- `GET /api/v1/products/barcode/find` - Find by barcode

### Sales
- `GET /api/v1/sales` - List sales
- `POST /api/v1/sales` - Create sale
- `GET /api/v1/sales/{id}` - Get sale
- `POST /api/v1/sales/{id}/cancel` - Cancel sale

### Supplies
- `GET /api/v1/supplies` - List supplies
- `POST /api/v1/supplies` - Create supply
- `GET /api/v1/supplies/{id}` - Get supply
- `PUT /api/v1/supplies/{id}` - Update supply
- `DELETE /api/v1/supplies/{id}` - Delete supply

### Branches
- `GET /api/v1/branches` - List branches

### Notifications
- `GET /api/v1/notifications` - List notifications
- `PUT /api/v1/notifications/{id}/read` - Mark as read

## 🎛️ Admin Panel Features

Access the admin panel at `/admin` to manage:

1. **Admins** - Manage admin users and roles
2. **Companies** - Company management with logo upload
3. **Branches** - Branch management per company
4. **Products** - Product catalog with images and pricing
5. **Supplies** - Supply inventory management
6. **Sales** - View sales transactions (read-only)
7. **Stock Movements** - Inventory audit trail
8. **Activity Logs** - System audit log

## 🔧 Troubleshooting

### Common Issues

1. **"Database does not exist" error:**
   ```bash
   touch database/database.sqlite
   php artisan migrate
   ```

2. **Permission errors on storage:**
   ```bash
   chmod -R 755 storage
   chmod -R 755 bootstrap/cache
   ```

3. **Storage symlink issues:**
   ```bash
   php artisan storage:link
   ```

4. **Cache issues:**
   ```bash
   php artisan config:clear
   php artisan route:clear
   php artisan view:clear
   ```

### Database Reset

If you need to reset the database:

```bash
# Delete the database file
rm database/database.sqlite

# Recreate and migrate
touch database/database.sqlite
php artisan migrate
php artisan db:seed
```

## 📊 Demo Data

The `DemoDataSeeder` creates sample data including:

- **Demo Company:** "Demo Store Ltd"
- **2 Branches:** Main Branch, Westlands Branch
- **Sample Products:** Coca Cola, Bread, Milk, Rice
- **Sample Supplies:** A4 Paper, Cleaning Detergent
- **Demo Users:** Store Manager, Store Cashier
- **Tax Categories:** Standard VAT (16%), Zero VAT (0%)

To seed demo data:
```bash
php artisan db:seed --class=DemoDataSeeder
```

## 🚀 Production Deployment

When ready for production, you can easily switch to PostgreSQL:

1. Update `.env`:
   ```env
   DB_CONNECTION=pgsql
   DB_HOST=your_postgres_host
   DB_PORT=5432
   DB_DATABASE=stockly_production
   DB_USERNAME=your_username
   DB_PASSWORD=your_password
   ```

2. Run migrations:
   ```bash
   php artisan migrate
   php artisan db:seed
   ```

The system is designed to work seamlessly with both SQLite (development) and PostgreSQL (production).

---

## 🎉 You're All Set!

Your Stockly backend is now ready for local development with SQLite. The system provides:

- ✅ **Complete multi-tenant architecture**
- ✅ **28 API endpoints** for Flutter integration
- ✅ **10 Filament admin resources** for web management
- ✅ **Full POS functionality** with stock tracking
- ✅ **Image and barcode management**
- ✅ **Comprehensive audit logging**
- ✅ **Role-based security**

Happy coding! 🚀
