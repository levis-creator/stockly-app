@echo off
echo 🔧 Fixing Filament assets for ngrok...

REM Get ngrok URL
for /f "delims=" %%i in ('powershell -Command "(Invoke-RestMethod http://localhost:4040/api/tunnels).tunnels[0].public_url"') do set NGROK_URL=%%i

if "%NGROK_URL%"=="" (
    echo ❌ Could not get ngrok URL
    echo Make sure ngrok is running
    pause
    exit /b 1
)

echo 📋 Found ngrok URL: %NGROK_URL%

REM Update APP_URL
powershell -Command "(Get-Content .env) -replace '^APP_URL=.*', 'APP_URL=%NGROK_URL%' | Set-Content .env"

REM Fix ASSET_URL (remove duplicates and set correctly)
powershell -Command "$content = Get-Content .env; $content = $content | Where-Object { $_ -notmatch '^ASSET_URL=' }; $content += 'ASSET_URL=%NGROK_URL%'; $content | Set-Content .env"

REM Clear all caches
echo 🧹 Clearing all caches...
docker-compose exec -T app php artisan config:clear
docker-compose exec -T app php artisan view:clear
docker-compose exec -T app php artisan cache:clear
docker-compose exec -T app php artisan route:clear
docker-compose exec -T app php artisan optimize:clear

REM Republish Filament assets
echo 📦 Republishing Filament assets...
docker-compose exec -T app php artisan filament:assets

REM Verify asset URLs
echo 🔍 Verifying asset URLs...
docker-compose exec app php artisan tinker --execute="echo 'APP_URL: ' . config('app.url') . PHP_EOL; echo 'ASSET_URL: ' . (config('app.asset_url') ?? 'null') . PHP_EOL; echo 'Filament CSS URL: ' . asset('css/filament/filament/app.css') . PHP_EOL;"

echo.
echo ✅ Fix complete!
echo.
echo 📋 Configuration:
echo    APP_URL=%NGROK_URL%
echo    ASSET_URL=%NGROK_URL%
echo.
echo 💡 Now refresh your browser and check if styles load
echo.
pause

