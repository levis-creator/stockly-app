@echo off
echo 🔐 Setting up ngrok configuration...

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
    echo Get your token from: https://dashboard.ngrok.com/get-started/your-authtoken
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

REM Create ngrok.yml from template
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

echo ✅ ngrok.yml created successfully
echo.
echo 🔒 Security: ngrok.yml is in .gitignore and will not be committed
echo.
pause

