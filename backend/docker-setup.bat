@echo off
setlocal enabledelayedexpansion
echo 🐳 Setting up Stockly backend with Docker...

REM Check if Docker is installed
docker --version >nul 2>&1
if %errorlevel% neq 0 (
    echo ❌ Docker is not installed or not in PATH
    echo Please install Docker and try again
    pause
    exit /b 1
)

REM Check if Docker Compose is installed
docker compose version >nul 2>&1
if %errorlevel% neq 0 (
    docker-compose version >nul 2>&1
    if %errorlevel% neq 0 (
        echo ❌ Docker Compose is not installed or not in PATH
        echo Please install Docker Compose and try again
        pause
        exit /b 1
    )
)

echo ✅ Docker is available

REM Copy .env file if it doesn't exist
if not exist ".env" (
    echo 📋 Creating .env file from .env.example...
    if exist ".env.docker.example" (
        copy .env.docker.example .env
    ) else if exist ".env.example" (
        copy .env.example .env
        REM Update database host to use Docker service name
        powershell -Command "(Get-Content .env) -replace 'DB_HOST=127.0.0.1', 'DB_HOST=postgres' | Set-Content .env"
        powershell -Command "(Get-Content .env) -replace '^DB_CONNECTION=sqlite', '# DB_CONNECTION=sqlite' | Set-Content .env"
        powershell -Command "(Get-Content .env) -replace '^# DB_CONNECTION=pgsql', 'DB_CONNECTION=pgsql' | Set-Content .env"
    ) else (
        echo ❌ No .env.example file found
        pause
        exit /b 1
    )
    echo ✅ .env file created
) else (
    echo ✅ .env file already exists
)

REM Build Docker images
echo 🔨 Building Docker images...
docker-compose build

REM Start services
echo 🚀 Starting Docker services...
docker-compose up -d

REM Wait for PostgreSQL to be ready
echo ⏳ Waiting for PostgreSQL to be ready...
timeout /t 10 /nobreak >nul

REM Generate application key if not set
findstr /C:"APP_KEY=base64:" .env >nul 2>&1
if %errorlevel% neq 0 (
    echo 🔑 Generating application key...
    docker-compose exec -T app php artisan key:generate
) else (
    echo ✅ Application key already set
)

REM Run migrations
echo 🗄️ Running database migrations...
docker-compose exec -T app php artisan migrate --force

REM Check if this is the first run (no users or permissions exist)
echo 🔍 Checking if database needs seeding...
docker-compose exec -T app php artisan tinker --execute="\$userCount = DB::table('users')->count(); \$permCount = DB::table('permissions')->count(); if (\$userCount == 0 || \$permCount == 0) { echo 'true'; } else { echo 'false'; }" > temp_seed_check.txt 2>&1
set NEEDS_SEED=
for /f "tokens=*" %%i in (temp_seed_check.txt) do (
    echo %%i | findstr /C:"true" >nul 2>&1
    if !errorlevel! equ 0 set NEEDS_SEED=true
    echo %%i | findstr /C:"false" >nul 2>&1
    if !errorlevel! equ 0 set NEEDS_SEED=false
)
del temp_seed_check.txt

if "!NEEDS_SEED!"=="true" (
    echo 🌱 First run detected - Running database seeders...
    docker-compose exec -T app php artisan db:seed
    echo ✅ Seeders completed successfully!
) else if "!NEEDS_SEED!"=="false" (
    echo ✅ Database already seeded - Skipping seeders
    echo 💡 To re-seed, run: docker-compose exec app php artisan db:seed
) else (
    echo ⚠️ Could not determine seeding status - Running seeders anyway...
    docker-compose exec -T app php artisan db:seed
    echo ✅ Seeders completed!
)

REM Create storage symlink
echo 🔗 Creating storage symlink...
docker-compose exec -T app php artisan storage:link

REM Set permissions
echo 🔐 Setting permissions...
docker-compose exec -T app chown -R www-data:www-data /var/www/html/storage
docker-compose exec -T app chmod -R 755 /var/www/html/storage
docker-compose exec -T app chmod -R 755 /var/www/html/bootstrap/cache

REM Clear caches
echo 🧹 Clearing caches...
docker-compose exec -T app php artisan config:clear
docker-compose exec -T app php artisan route:clear
docker-compose exec -T app php artisan view:clear
docker-compose exec -T app php artisan cache:clear

echo.
echo 🎉 Setup complete! Your Stockly backend is running in Docker.
echo.
echo 📋 Access Information:
echo    Local: http://localhost:8000
for /f "tokens=2 delims=:" %%a in ('ipconfig ^| findstr /c:"IPv4"') do (
    set IP=%%a
    goto :found
)
:found
if defined IP (
    echo    Network: http://%IP: =%:8000
)
echo.
echo 🔐 Default admin credentials:
echo    Email: superadmin@stockly.com
echo    Password: SuperSecure123
echo.
echo 📱 API Base URL: http://localhost:8000/api/v1/
echo 🎛️ Admin Panel: http://localhost:8000/admin
echo.
echo 💡 Useful commands:
echo    View logs: docker-compose logs -f
echo    Stop services: docker-compose down
echo    Restart services: docker-compose restart
echo.
pause


