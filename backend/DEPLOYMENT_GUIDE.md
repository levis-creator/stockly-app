# Stockly Backend - Deployment Guide

## 🚀 Production Deployment Checklist

### 1. Environment Setup

#### Database Configuration
```bash
# Set up PostgreSQL database
createdb stockly_production

# Update .env file with production database credentials
DB_CONNECTION=pgsql
DB_HOST=your_postgres_host
DB_PORT=5432
DB_DATABASE=stockly_production
DB_USERNAME=your_username
DB_PASSWORD=your_secure_password
```

#### Application Configuration
```bash
# Generate application key
php artisan key:generate

# Set production environment
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-domain.com

# Configure admin credentials
ADMIN_EMAIL=admin@yourdomain.com
ADMIN_PASSWORD=YourSecureAdminPassword123!
```

### 2. Database Migration & Seeding

```bash
# Run migrations
php artisan migrate --force

# Seed admin users and roles
php artisan db:seed

# Optional: Seed demo data for testing
php artisan db:seed --class=DemoDataSeeder
```

### 3. File Storage Setup

```bash
# Create storage symlink
php artisan storage:link

# Set proper permissions
chmod -R 755 storage
chmod -R 755 bootstrap/cache
```

### 4. Cache Optimization

```bash
# Clear and cache configuration
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Optimize autoloader
composer install --optimize-autoloader --no-dev
```

### 5. Web Server Configuration

#### Nginx Configuration Example
```nginx
server {
    listen 80;
    server_name your-domain.com;
    root /path/to/stockly/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    index index.php;

    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

### 6. SSL Certificate (Recommended)
```bash
# Using Let's Encrypt
sudo certbot --nginx -d your-domain.com
```

## 🔧 Development Setup

### Local Development
```bash
# Clone repository
git clone <your-repo-url> stockly
cd stockly

# Install dependencies
composer install
npm install

# Copy environment file
cp .env.example .env

# Generate key
php artisan key:generate

# Set up database (SQLite for local development)
touch database/database.sqlite

# Run migrations and seeders
php artisan migrate
php artisan db:seed

# Start development server
php artisan serve
```

### Access Points
- **API Base URL**: `http://localhost:8000/api/v1/`
- **Admin Panel**: `http://localhost:8000/admin`
- **Default Admin Login**: 
  - Email: `admin@stockly.com` (or from .env ADMIN_EMAIL)
  - Password: `SuperSecure123` (or from .env ADMIN_PASSWORD)

## 📱 API Endpoints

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

## 🔐 Security Features

### Multi-Tenancy
- All data is automatically filtered by company_id
- Users can only access their company's data
- Branch-level isolation when applicable

### Authentication
- Sanctum API tokens for mobile app
- Separate admin authentication for web panel
- Role-based access control

### Data Protection
- UUID primary keys for all entities
- Soft deletes for data recovery
- Comprehensive audit logging
- Activity tracking for all operations

## 📊 Admin Panel Features

### Management Resources
1. **Admins** - Manage admin users and roles
2. **Companies** - Company management with logo upload
3. **Branches** - Branch management per company
4. **Products** - Product catalog with images and pricing
5. **Supplies** - Supply inventory management
6. **Sales** - View sales transactions (read-only)
7. **Stock Movements** - Inventory audit trail
8. **Activity Logs** - System audit log

### Key Features
- File upload for product images and company logos
- Advanced filtering and search
- Bulk operations
- Export capabilities
- Real-time notifications

## 🧪 Testing

### API Testing
```bash
# Test authentication
curl -X POST http://localhost:8000/api/v1/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email":"manager@demostore.com","password":"Manager123!"}'

# Test product creation (with token)
curl -X POST http://localhost:8000/api/v1/products \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{"name":"Test Product","sku":"TEST-001","unit":"piece"}'
```

### Database Verification
```sql
-- Check if all tables exist
SELECT table_name FROM information_schema.tables 
WHERE table_schema = 'public' 
ORDER BY table_name;

-- Verify admin user exists
SELECT * FROM admins WHERE email = 'admin@stockly.com';

-- Check seeded data
SELECT COUNT(*) FROM companies;
SELECT COUNT(*) FROM products;
```

## 🚨 Troubleshooting

### Common Issues

1. **Migration Errors**
   ```bash
   # Reset migrations
   php artisan migrate:reset
   php artisan migrate
   ```

2. **Permission Issues**
   ```bash
   # Fix storage permissions
   sudo chown -R www-data:www-data storage
   sudo chmod -R 755 storage
   ```

3. **Cache Issues**
   ```bash
   # Clear all caches
   php artisan cache:clear
   php artisan config:clear
   php artisan route:clear
   php artisan view:clear
   ```

4. **File Upload Issues**
   ```bash
   # Check storage link
   php artisan storage:link
   
   # Verify upload limits in php.ini
   upload_max_filesize = 10M
   post_max_size = 10M
   ```

## 📈 Performance Optimization

### Production Optimizations
```bash
# Enable OPcache in php.ini
opcache.enable=1
opcache.memory_consumption=128
opcache.max_accelerated_files=4000

# Use Redis for caching
CACHE_DRIVER=redis
SESSION_DRIVER=redis
QUEUE_CONNECTION=redis
```

### Database Optimization
```sql
-- Add indexes for better performance
CREATE INDEX idx_products_company_id ON products(company_id);
CREATE INDEX idx_sales_company_id ON sales(company_id);
CREATE INDEX idx_stock_movements_product_id ON stock_movements(product_id);
```

## 📝 Maintenance

### Regular Tasks
- Monitor application logs
- Backup database regularly
- Update dependencies monthly
- Review activity logs for security
- Clean up old notifications

### Monitoring
- Set up application monitoring (Laravel Telescope recommended)
- Monitor API response times
- Track error rates
- Monitor storage usage

## 🎯 Next Steps

1. **Set up monitoring and logging**
2. **Implement backup strategy**
3. **Configure CI/CD pipeline**
4. **Add comprehensive test suite**
5. **Set up staging environment**
6. **Document API for Flutter team**

---

**🎉 Your Stockly backend is now ready for production deployment!**
