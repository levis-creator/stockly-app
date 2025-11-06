@echo off
echo 🔄 Switching to local configuration...

REM Update .env file
powershell -Command "(Get-Content .env) -replace '^APP_URL=.*', 'APP_URL=http://localhost:8000' | Set-Content .env"

REM Clear config cache
docker-compose exec -T app php artisan config:clear

REM Start Vite dev server for local development
echo 🚀 Starting Vite dev server...
docker-compose up -d vite

echo.
echo ✅ Switched to local configuration
echo    APP_URL=http://localhost:8000
echo    Vite dev server started
echo.
echo 💡 To switch to ngrok: run switch-to-ngrok.bat
echo.
pause

