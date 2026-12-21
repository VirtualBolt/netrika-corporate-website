#!/usr/bin/env bash
set -e
cd "$(dirname "$0")"

if ! command -v php >/dev/null 2>&1; then
    echo "[ERROR] PHP is not installed. Please install PHP 8.2+ first."
    read -r -p "Press Enter to exit..." _ || true
    exit 1
fi

if [ ! -f ".env" ] && [ -f ".env.example" ]; then
    cp ".env.example" ".env"
    echo "[INFO] Created .env from .env.example"
fi

if ! grep -q "^APP_KEY=base64:." ".env" 2>/dev/null; then
    echo "[INFO] Generating Laravel APP_KEY..."
    php artisan key:generate --force
fi

if [ -L "public/storage" ] && [ ! -e "public/storage" ]; then
    rm -f "public/storage"
fi

if [ ! -e "public/storage" ]; then
    php artisan storage:link >/dev/null 2>&1 || true
fi

php artisan config:clear >/dev/null 2>&1 || true
php artisan view:clear >/dev/null 2>&1 || true

echo "================================================"
echo " Netrika Consulting Website is starting..."
echo " Website : http://127.0.0.1:8000"
echo " Admin   : http://127.0.0.1:8000/admin"
echo " Login   : admin / Admin@12345"
echo " (Press Ctrl+C to stop)"
echo "================================================"

if command -v xdg-open >/dev/null 2>&1; then
    (sleep 1 && xdg-open "http://127.0.0.1:8000" >/dev/null 2>&1) &
elif command -v open >/dev/null 2>&1; then
    (sleep 1 && open "http://127.0.0.1:8000" >/dev/null 2>&1) &
fi

exec php -S 127.0.0.1:8000 -t public router.php
