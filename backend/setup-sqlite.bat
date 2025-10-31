@echo off
REM Stockly Backend - SQLite Setup Script for Windows

echo 🚀 Setting up Stockly backend with SQLite database...

REM Check if PHP is available
php --version >nul 2>&1
if %errorlevel% neq 0 (
    echo ❌ PHP is not installed or not in PATH
    echo Please install PHP 8.2+ and try again
    pause
    exit /b 1
)

REM Check if Composer is available
composer --version >nul 2>&1
if %errorlevel% neq 0 (
    echo ❌ Composer is not installed or not in PATH
    echo Please install Composer and try again
    pause
    exit /b 1
)

echo ✅ PHP and Composer are available

REM Create SQLite database file if it doesn't exist
if not exist "database\database.sqlite" (
    echo 📁 Creating SQLite database file...
    type nul > database\database.sqlite
    echo ✅ SQLite database file created
) else (
    echo ✅ SQLite database file already exists
)

REM Install dependencies
echo 📦 Installing Composer dependencies...
composer install

REM Generate application key if not set
findstr /C:"APP_KEY=base64:" .env >nul 2>&1
if %errorlevel% neq 0 (
    echo 🔑 Generating application key...
    php artisan key:generate
) else (
    echo ✅ Application key already set
)

REM Run migrations
echo 🗄️ Running database migrations...
php artisan migrate

REM Run seeders
echo 🌱 Running database seeders...
php artisan db:seed

REM Create storage symlink
echo 🔗 Creating storage symlink...
php artisan storage:link

REM Clear caches
echo 🧹 Clearing caches...
php artisan config:clear
php artisan route:clear
php artisan view:clear

echo.
echo 🎉 Setup complete! Your Stockly backend is ready with SQLite database.
echo.
echo 📋 Next steps:
echo 1. Start the development server: php artisan serve
echo 2. Access the admin panel: http://localhost:8000/admin
echo 3. Test API endpoints: http://localhost:8000/api/v1/
echo.
echo 🔐 Default admin credentials:
echo    Email: admin@stockly.com
echo    Password: SuperSecure123
echo.
echo 📱 API Base URL: http://localhost:8000/api/v1/
echo 🎛️ Admin Panel: http://localhost:8000/admin
echo.
pause
