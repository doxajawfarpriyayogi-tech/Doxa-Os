@echo off
title Doxa OS - Cloudflare Tunnel Launcher
cd /d "%~dp0"

echo ===================================================
echo           DOXA OS - CLOUDFLARE TUNNEL
echo ===================================================
echo.

set PATH=C:\xampp\php85;%PATH%
set CLOUDFLARED="C:\Program Files (x86)\cloudflared\cloudflared.exe"

if not exist %CLOUDFLARED% (
    echo [ERROR] cloudflared.exe not found at %CLOUDFLARED%!
    pause
    exit /b 1
)

:: Check if port 8000 is already running
netstat -ano | findstr :8000 | findstr LISTENING >nul
if %errorlevel% equ 0 (
    echo [*] DoxaOS Artisan Server is already running on http://127.0.0.1:8000.
) else (
    echo [*] Starting DoxaOS Artisan Server on http://127.0.0.1:8000...
    start "DoxaOS - Artisan Server" /min "C:\xampp\php85\php.exe" artisan serve --host=127.0.0.1 --port=8000
    timeout /t 2 /nobreak >nul
)

echo [*] Starting Cloudflare Tunnel...
echo [*] Your public HTTPS URL will appear below:
echo ===================================================
echo.

%CLOUDFLARED% tunnel --url http://127.0.0.1:8000
pause
