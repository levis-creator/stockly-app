#!/bin/bash

# Stockly Backend - SQLite Setup Script
echo "🚀 Setting up Stockly backend with SQLite database..."

# Check if PHP is available
if ! command -v php &> /dev/null; then
    echo "❌ PHP is not installed or not in PATH"
    echo "Please install PHP 8.2+ and try again"
    exit 1
fi

# Check if Composer is available
if ! command -v composer &> /dev/null; then
    echo "❌ Composer is not installed or not in PATH"
    echo "Please install Composer and try again"
    exit 1
fi

echo "✅ PHP and Composer are available"

# Create SQLite database file if it doesn't exist
if [ ! -f "database/database.sqlite" ]; then
    echo "📁 Creating SQLite database file..."
    touch database/database.sqlite
    echo "✅ SQLite database file created"
else
    echo "✅ SQLite database file already exists"
fi

# Install dependencies
echo "📦 Installing Composer dependencies..."
composer install

# Generate application key if not set
if ! grep -q "APP_KEY=base64:" .env; then
    echo "🔑 Generating application key..."
    php artisan key:generate
else
    echo "✅ Application key already set"
fi

# Run migrations
echo "🗄️ Running database migrations..."
php artisan migrate

# Run seeders
echo "🌱 Running database seeders..."
php artisan db:seed

# Create storage symlink
echo "🔗 Creating storage symlink..."
php artisan storage:link

# Clear caches
echo "🧹 Clearing caches..."
php artisan config:clear
php artisan route:clear
php artisan view:clear

echo ""
echo "🎉 Setup complete! Your Stockly backend is ready with SQLite database."
echo ""
echo "📋 Next steps:"
echo "1. Start the development server: php artisan serve"
echo "2. Access the admin panel: http://localhost:8000/admin"
echo "3. Test API endpoints: http://localhost:8000/api/v1/"
echo ""
echo "🔐 Default admin credentials:"
echo "   Email: admin@stockly.com"
echo "   Password: SuperSecure123"
echo ""
echo "📱 API Base URL: http://localhost:8000/api/v1/"
echo "🎛️ Admin Panel: http://localhost:8000/admin"
