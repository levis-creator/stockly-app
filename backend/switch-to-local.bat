@echo off
echo 🔄 Switching to local configuration...

REM Get network IP address
for /f "tokens=2 delims=:" %%a in ('ipconfig ^| findstr /C:"IPv4 Address"') do (
    set LOCAL_IP=%%a
    goto :found_ip
)
:found_ip
set LOCAL_IP=%LOCAL_IP: =%

REM Ask user which URL to use
echo.
echo Select access method:
echo 1. Localhost (http://localhost:8000)
echo 2. Network IP (%LOCAL_IP%:8000)
echo.
set /p CHOICE="Enter choice (1 or 2): "

if "%CHOICE%"=="2" (
    set APP_URL=http://%LOCAL_IP%:8000
    echo Using network IP: %APP_URL%
) else (
    set APP_URL=http://localhost:8000
    echo Using localhost: %APP_URL%
)

REM Update .env file
powershell -Command "(Get-Content .env) -replace '^APP_URL=.*', 'APP_URL=%APP_URL%' | Set-Content .env"

REM Remove ASSET_URL or set it to match APP_URL
powershell -Command "$content = Get-Content .env; if ($content -match '^ASSET_URL=') { (Get-Content .env) -replace '^ASSET_URL=.*', 'ASSET_URL=%APP_URL%' | Set-Content .env }"

REM Clear config cache
docker-compose exec -T app php artisan config:clear

REM Start Vite dev server for local development
echo 🚀 Starting Vite dev server...
docker-compose up -d vite

REM Wait for Vite to start and create hot file
echo ⏳ Waiting for Vite dev server to start...
timeout /t 5 /nobreak >nul

REM Create public/hot file with correct Vite dev server URL
if "%CHOICE%"=="2" (
    REM Network IP access - use network IP for Vite dev server
    set VITE_URL=http://%LOCAL_IP%:5173
    echo Creating public/hot file with network IP: %VITE_URL%
    docker-compose exec -T app echo %VITE_URL% > public/hot
) else (
    REM Localhost access - use localhost for Vite dev server
    set VITE_URL=http://localhost:5173
    echo Creating public/hot file with localhost: %VITE_URL%
    docker-compose exec -T app echo %VITE_URL% > public/hot
)

REM Clear all caches
docker-compose exec -T app php artisan config:clear
docker-compose exec -T app php artisan view:clear

echo.
echo ✅ Switched to local configuration
echo    APP_URL=%APP_URL%
echo    Vite dev server started on port 5173
echo.
echo 📋 Access Information:
echo    Local: http://localhost:8000
if "%CHOICE%"=="2" (
    echo    Network: %APP_URL%
)
echo.
echo 💡 To switch to ngrok: run switch-to-ngrok.bat
echo.
pause

