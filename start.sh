#!/usr/bin/env bash
set -e
cd "$(dirname "$0")"

if ! command -v php >/dev/null 2>&1; then
    echo "[ERROR] PHP is not installed. Please install PHP 8.2+ first."
    exit 1
fi

if [ -L "public/storage" ] && [ ! -e "public/storage" ]; then
    rm -f "public/storage"
fi

if [ ! -e "public/storage" ]; then
    php artisan storage:link >/dev/null 2>&1 || true
fi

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

exec php artisan serve --host=127.0.0.1 --port=8000
