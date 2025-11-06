@echo off
echo 🔄 Switching to ngrok configuration...

REM Get ngrok URL
for /f "delims=" %%i in ('powershell -Command "(Invoke-RestMethod http://localhost:4040/api/tunnels).tunnels[0].public_url"') do set NGROK_URL=%%i

if "%NGROK_URL%"=="" (
    echo ❌ Could not get ngrok URL
    echo Make sure ngrok is running: docker-compose -f docker-compose.yml -f docker-compose.ngrok.yml up -d ngrok
    pause
    exit /b 1
)

echo 📋 Found ngrok URL: %NGROK_URL%

REM Ensure ngrok URL uses HTTPS (ngrok always provides HTTPS)
echo %NGROK_URL% | findstr /C:"https://" >nul 2>&1
if errorlevel 1 (
    echo %NGROK_URL% | findstr /C:"http://" >nul 2>&1
    if not errorlevel 1 (
        REM Replace http:// with https://
        set NGROK_URL=%NGROK_URL:http://=https://%
    ) else (
        REM Add https:// if no protocol
        set NGROK_URL=https://%NGROK_URL%
    )
)

REM Update .env file FIRST (before building assets)
powershell -Command "(Get-Content .env) -replace '^APP_URL=.*', 'APP_URL=%NGROK_URL%' | Set-Content .env"

REM Set ASSET_URL to match APP_URL for correct asset URLs (ensure HTTPS)
powershell -Command "$content = Get-Content .env; if ($content -notmatch '^ASSET_URL=') { Add-Content .env \"ASSET_URL=%NGROK_URL%\" } else { (Get-Content .env) -replace '^ASSET_URL=.*', 'ASSET_URL=%NGROK_URL%' | Set-Content .env }"

REM Clear config cache to pick up new APP_URL and ASSET_URL
docker-compose exec -T app php artisan config:clear

REM Stop Vite dev server (we'll use built assets for ngrok)
echo 🛑 Stopping Vite dev server...
docker-compose stop vite 2>nul

REM Publish Filament assets (needed for admin pages)
echo 📦 Publishing Filament assets...
docker-compose exec -T app php artisan filament:assets

REM Build assets for production (needed for ngrok since Vite dev server isn't accessible)
echo 🔨 Building assets for production...
docker-compose exec -T app npm run build

REM Copy manifest.json to correct location (Vite 7 outputs to .vite/manifest.json)
docker-compose exec app cp public/build/.vite/manifest.json public/build/manifest.json 2>nul || echo "Manifest already in correct location"

REM Remove public/hot file if it exists (forces Laravel to use built assets)
docker-compose exec -T app rm -f public/hot

REM Clear all caches again after building
docker-compose exec -T app php artisan config:clear
docker-compose exec -T app php artisan view:clear

echo.
echo ✅ Switched to ngrok configuration
echo    APP_URL=%NGROK_URL%
echo    Using built assets (no Vite dev server needed)
echo.
echo 💡 To switch back to local: run switch-to-local.bat
echo.
pause

