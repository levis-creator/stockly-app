@echo off
echo 🚀 Setting up Stockly database with SQLite...

REM Check if PHP is available
php --version >nul 2>&1
if %errorlevel% neq 0 (
    echo ❌ PHP is not installed or not in PATH
    echo Please install PHP 8.2+ and try again
    echo.
    echo 💡 If you're using Herd, try opening a new terminal from Herd
    echo 💡 Or run this from Herd's terminal
    pause
    exit /b 1
)

echo ✅ PHP is available

REM Check if Composer is available
composer --version >nul 2>&1
if %errorlevel% neq 0 (
    echo ❌ Composer is not installed or not in PATH
    echo Please install Composer and try again
    pause
    exit /b 1
)

echo ✅ Composer is available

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
composer install --no-interaction

REM Generate application key if not set
findstr /C:"APP_KEY=base64:" .env >nul 2>&1
if %errorlevel% neq 0 (
    echo 🔑 Generating application key...
    php artisan key:generate --no-interaction
) else (
    echo ✅ Application key already set
)

REM Clear configuration cache
echo 🧹 Clearing configuration cache...
php artisan config:clear

REM Run migrations
echo 🗄️ Running database migrations...
php artisan migrate --force

REM Run seeders
echo 🌱 Running database seeders...
php artisan db:seed --force

REM Create storage symlink
echo 🔗 Creating storage symlink...
php artisan storage:link

REM Clear all caches
echo 🧹 Clearing all caches...
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan cache:clear

echo.
echo 🎉 Database setup complete! Your Stockly backend is ready.
echo.
echo 📋 Admin credentials created:
echo    Email: admin@example.com
echo    Password: SuperSecure123
echo.
echo 📋 Additional admin accounts:
echo    Email: support@stockly.com
echo    Password: Support123!
echo.
echo    Email: company@stockly.com
echo    Password: Company123!
echo.
echo 🎛️ Access the admin panel: http://localhost:8000/admin
echo 📱 API Base URL: http://localhost:8000/api/v1/
echo.
echo 🚀 Start the development server: php artisan serve
echo.
pause
