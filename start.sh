#!/usr/bin/env bash
# START: start.sh - Boots Python FastAPI Gemini SDK + Laravel 13 inside one container
set -e

cd /var/www/html

# Ensure writable Laravel directories
mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views storage/logs bootstrap/cache
chmod -R 775 storage bootstrap/cache || true
rm -f public/hot

# Clear stale caches, link storage, migrate DB (safe if TiDB/MySQL is configured)
php artisan storage:link || true
php artisan config:clear || true
php artisan migrate --force || echo "[warn] migrate skipped or DB not reachable yet"
php artisan config:cache || true
php artisan view:cache || true

# Start Python AI microservice (FastAPI + google-genai SDK) on localhost:8001
if [ -d "/var/www/html/python-ai" ]; then
    echo "[boot] Starting Python AI microservice on 127.0.0.1:8001..."
    (cd /var/www/html/python-ai && /opt/venv/bin/uvicorn main:app --host 127.0.0.1 --port 8001 --workers 1) &
fi

# Start Laravel web server on Render's assigned $PORT
echo "[boot] Starting Laravel server on 0.0.0.0:${PORT:-10000}..."
exec php artisan serve --host=0.0.0.0 --port="${PORT:-10000}"
# END: start.sh
