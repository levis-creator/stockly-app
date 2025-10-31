# PowerShell script to set up Stockly database
Write-Host "🚀 Setting up Stockly database with SQLite..." -ForegroundColor Green

# Check if PHP is available
try {
    $phpVersion = php --version 2>$null
    if ($LASTEXITCODE -eq 0) {
        Write-Host "✅ PHP is available" -ForegroundColor Green
    } else {
        throw "PHP not found"
    }
} catch {
    Write-Host "❌ PHP is not installed or not in PATH" -ForegroundColor Red
    Write-Host "Please install PHP 8.2+ and try again" -ForegroundColor Yellow
    Read-Host "Press Enter to exit"
    exit 1
}

# Check if Composer is available
try {
    $composerVersion = composer --version 2>$null
    if ($LASTEXITCODE -eq 0) {
        Write-Host "✅ Composer is available" -ForegroundColor Green
    } else {
        throw "Composer not found"
    }
} catch {
    Write-Host "❌ Composer is not installed or not in PATH" -ForegroundColor Red
    Write-Host "Please install Composer and try again" -ForegroundColor Yellow
    Read-Host "Press Enter to exit"
    exit 1
}

# Create SQLite database file if it doesn't exist
if (-not (Test-Path "database\database.sqlite")) {
    Write-Host "📁 Creating SQLite database file..." -ForegroundColor Blue
    New-Item -Path "database\database.sqlite" -ItemType File -Force | Out-Null
    Write-Host "✅ SQLite database file created" -ForegroundColor Green
} else {
    Write-Host "✅ SQLite database file already exists" -ForegroundColor Green
}

# Install dependencies
Write-Host "📦 Installing Composer dependencies..." -ForegroundColor Blue
composer install --no-interaction

# Generate application key if not set
$envContent = Get-Content ".env" -Raw
if ($envContent -notmatch "APP_KEY=base64:") {
    Write-Host "🔑 Generating application key..." -ForegroundColor Blue
    php artisan key:generate --no-interaction
} else {
    Write-Host "✅ Application key already set" -ForegroundColor Green
}

# Clear configuration cache
Write-Host "🧹 Clearing configuration cache..." -ForegroundColor Blue
php artisan config:clear

# Run migrations
Write-Host "🗄️ Running database migrations..." -ForegroundColor Blue
php artisan migrate --force

# Run seeders
Write-Host "🌱 Running database seeders..." -ForegroundColor Blue
php artisan db:seed --force

# Create storage symlink
Write-Host "🔗 Creating storage symlink..." -ForegroundColor Blue
php artisan storage:link

# Clear all caches
Write-Host "🧹 Clearing all caches..." -ForegroundColor Blue
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan cache:clear

Write-Host ""
Write-Host "🎉 Database setup complete! Your Stockly backend is ready." -ForegroundColor Green
Write-Host ""
Write-Host "📋 Admin credentials created:" -ForegroundColor Yellow
Write-Host "   Email: admin@example.com" -ForegroundColor White
Write-Host "   Password: SuperSecure123" -ForegroundColor White
Write-Host ""
Write-Host "📋 Additional admin accounts:" -ForegroundColor Yellow
Write-Host "   Email: support@stockly.com" -ForegroundColor White
Write-Host "   Password: Support123!" -ForegroundColor White
Write-Host ""
Write-Host "   Email: company@stockly.com" -ForegroundColor White
Write-Host "   Password: Company123!" -ForegroundColor White
Write-Host ""
Write-Host "🎛️ Access the admin panel: http://localhost:8000/admin" -ForegroundColor Cyan
Write-Host "📱 API Base URL: http://localhost:8000/api/v1/" -ForegroundColor Cyan
Write-Host ""
Write-Host "🚀 Start the development server: php artisan serve" -ForegroundColor Magenta
Write-Host ""
Read-Host "Press Enter to exit"
