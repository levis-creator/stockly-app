@echo off
echo 🚀 Starting Stockly with ngrok for cross-network access...

REM Check if .env exists
if not exist ".env" (
    echo ❌ .env file not found
    echo Please create .env file first
    pause
    exit /b 1
)

REM Check if NGROK_AUTHTOKEN is set in .env
findstr /C:"NGROK_AUTHTOKEN=" .env >nul 2>&1
if errorlevel 1 (
    echo ❌ NGROK_AUTHTOKEN not found in .env
    echo Please add NGROK_AUTHTOKEN=your_token_here to your .env file
    echo Or run setup-ngrok.bat to set it up
    pause
    exit /b 1
)

REM Get NGROK_AUTHTOKEN from .env
for /f "tokens=2 delims==" %%i in ('findstr /C:"NGROK_AUTHTOKEN=" .env') do set NGROK_TOKEN=%%i

REM Check if token is placeholder
echo %NGROK_TOKEN% | findstr /C:"YOUR_NGROK" >nul 2>&1
if not errorlevel 1 (
    echo ❌ Please set your actual ngrok authtoken in .env
    echo Get your token from: https://dashboard.ngrok.com/get-started/your-authtoken
    pause
    exit /b 1
)

REM Create ngrok.yml from environment variable if it doesn't exist or is outdated
if not exist "ngrok.yml" (
    echo Creating ngrok.yml from environment variable...
    (
        echo version: "2"
        echo authtoken: %NGROK_TOKEN%
        echo tunnels:
        echo   stockly-backend:
        echo     proto: http
        echo     addr: app:8000
        echo     inspect: true
    ) > ngrok.yml
) else (
    REM Check if ngrok.yml has the correct token
    findstr /C:"%NGROK_TOKEN%" ngrok.yml >nul 2>&1
    if errorlevel 1 (
        echo Updating ngrok.yml with token from .env...
        (
            echo version: "2"
            echo authtoken: %NGROK_TOKEN%
            echo tunnels:
            echo   stockly-backend:
            echo     proto: http
            echo     addr: app:8000
            echo     inspect: true
        ) > ngrok.yml
    )
)

REM Start Docker services
echo 🔨 Starting Docker services...
docker-compose up -d

REM Wait for app to be ready
echo ⏳ Waiting for app to be ready...
timeout /t 5 /nobreak >nul

REM Start ngrok
echo 🌐 Starting ngrok tunnel...
docker-compose -f docker-compose.yml -f docker-compose.ngrok.yml up -d ngrok

REM Wait for ngrok to start
timeout /t 3 /nobreak >nul

REM Get ngrok URL and switch configuration
echo 📋 Getting ngrok URL and updating configuration...
call switch-to-ngrok.bat

echo.
echo ✅ Setup complete!
echo.
echo 📋 Access Information:
echo    Local: http://localhost:8000
echo    ngrok: Check the URL above
echo    ngrok Web Interface: http://localhost:4040
echo.
echo 💡 To switch back to local development:
echo    Run: switch-to-local.bat
echo.
echo 💡 To view ngrok logs:
echo    docker-compose -f docker-compose.yml -f docker-compose.ngrok.yml logs -f ngrok
echo.
pause


