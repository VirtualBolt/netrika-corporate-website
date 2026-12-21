@echo off
title Netrika Consulting Website
cd /d "%~dp0"

where php >nul 2>nul
if errorlevel 1 (
    echo [ERROR] PHP is not installed or not in PATH.
    echo Please install PHP 8.2+ (XAMPP / Laragon) and try again.
    pause
    exit /b 1
)

if not exist ".env" (
    if exist ".env.example" (
        copy /Y ".env.example" ".env" >nul
        echo [INFO] Created .env from .env.example
    )
)

findstr /R "^APP_KEY=base64:." ".env" >nul 2>nul
if errorlevel 1 (
    echo [INFO] Generating Laravel APP_KEY...
    php artisan key:generate --force
)

if not exist "public\storage" (
    php artisan storage:link >nul 2>nul
)

php artisan config:clear >nul 2>nul
php artisan view:clear >nul 2>nul

echo ================================================
echo  Netrika Consulting Website is starting...
echo  Website : http://127.0.0.1:8000
echo  Admin   : http://127.0.0.1:8000/admin
echo  Login   : admin / Admin@12345
echo  (Keep this window open while using the site)
echo ================================================

start "" "http://127.0.0.1:8000"
php -S 127.0.0.1:8000 -t public router.php
pause
