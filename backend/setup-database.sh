#!/bin/bash

echo "🚀 Setting up Stockly database with SQLite..."

# Check if PHP is available
if ! command -v php &> /dev/null; then
    echo "❌ PHP is not installed or not in PATH"
    echo "Please install PHP 8.2+ and try again"
    exit 1
fi

echo "✅ PHP is available"

# Check if Composer is available
if ! command -v composer &> /dev/null; then
    echo "❌ Composer is not installed or not in PATH"
    echo "Please install Composer and try again"
    exit 1
fi

echo "✅ Composer is available"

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
composer install --no-interaction

# Generate application key if not set
if ! grep -q "APP_KEY=base64:" .env; then
    echo "🔑 Generating application key..."
    php artisan key:generate --no-interaction
else
    echo "✅ Application key already set"
fi

# Clear configuration cache
echo "🧹 Clearing configuration cache..."
php artisan config:clear

# Run migrations
echo "🗄️ Running database migrations..."
php artisan migrate --force

# Run seeders
echo "🌱 Running database seeders..."
php artisan db:seed --force

# Create storage symlink
echo "🔗 Creating storage symlink..."
php artisan storage:link

# Clear all caches
echo "🧹 Clearing all caches..."
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan cache:clear

echo ""
echo "🎉 Database setup complete! Your Stockly backend is ready."
echo ""
echo "📋 Admin credentials created:"
echo "   Email: admin@example.com"
echo "   Password: SuperSecure123"
echo ""
echo "📋 Additional admin accounts:"
echo "   Email: support@stockly.com"
echo "   Password: Support123!"
echo ""
echo "   Email: company@stockly.com"
echo "   Password: Company123!"
echo ""
echo "🎛️ Access the admin panel: http://localhost:8000/admin"
echo "📱 API Base URL: http://localhost:8000/api/v1/"
echo ""
echo "🚀 Start the development server: php artisan serve"
