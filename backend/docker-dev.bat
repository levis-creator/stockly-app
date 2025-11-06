@echo off
echo 🚀 Starting Stockly development environment with Docker...

REM Check if Docker is running
docker info >nul 2>&1
if %errorlevel% neq 0 (
    echo ❌ Docker is not running
    echo Please start Docker and try again
    pause
    exit /b 1
)

REM Check if services are already running
docker-compose ps | findstr "Up" >nul
if %errorlevel% equ 0 (
    echo ✅ Services are already running
    echo 📋 Access the app at:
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
    echo 💡 To view logs: docker-compose logs -f app
    echo 💡 To stop: docker-compose down
    pause
    exit /b 0
)

REM Start services
echo 🔨 Starting Docker services...
docker-compose up -d postgres redis

REM Wait for services to be ready
echo ⏳ Waiting for services to be ready...
timeout /t 5 /nobreak >nul

REM Start the app with dev command
echo 🚀 Starting Laravel development server...
docker-compose run --rm --service-ports app php artisan serve --host=0.0.0.0 --port=8000


