@echo off
title E-Library Hosting (Laravel + Cloudflare Tunnel)
cd /d "%~dp0"

echo ===============================================================
echo   E-Library Hosting Launcher (Local + Cloudflare Public URL)
echo ===============================================================
echo.
echo [1/2] Starting Laravel Server on http://127.0.0.1:8000 ...
start "E-Library Laravel Server (Port 8000)" cmd /k "cd /d "%~dp0" && php artisan serve --host=0.0.0.0 --port=8000"

timeout /t 2 /nobreak >nul

echo [2/2] Starting Cloudflare Tunnel...
echo Copy the "https://....trycloudflare.com" link below to share!
echo (Keep both windows open while hosting. Press Ctrl+C to stop.)
echo.
cloudflared tunnel --url http://127.0.0.1:8000
pause
