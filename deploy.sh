#!/usr/bin/env bash

# ==============================================================================
# DoxaOS Enterprise Production Deployment & Setup Script
# Target OS: Ubuntu 22.04 / 24.04 LTS (PHP 8.2+, MySQL 8+, Nginx)
# ==============================================================================

set -e

PROJECT_DIR="/var/www/doxaos"

echo "🚀 [1/8] Navigating to project directory: $PROJECT_DIR"
cd "$PROJECT_DIR"

echo "📦 [2/8] Installing production Composer dependencies..."
composer install --no-dev --optimize-autoloader --no-interaction

echo "🗄️ [3/8] Running database migrations..."
php artisan migrate --force

echo "⚡ [4/8] Optimizing Laravel framework caching..."
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache

echo "🔗 [5/8] Creating public storage symlink..."
php artisan storage:link || true

echo "🔒 [6/8] Setting proper Linux file permissions..."
chown -R www-data:www-data "$PROJECT_DIR"
find "$PROJECT_DIR" -type f -exec chmod 664 {} \;
find "$PROJECT_DIR" -type d -exec chmod 775 {} \;
chmod -R 775 "$PROJECT_DIR/storage" "$PROJECT_DIR/bootstrap/cache"

echo "⚙️ [7/8] Configuring and restarting Supervisor Queue Worker..."
if [ -f "/etc/supervisor/conf.d/doxaos-worker.conf" ]; then
    supervisorctl reread
    supervisorctl update
    supervisorctl restart doxaos-worker:*
    echo "  ✓ Supervisor worker restarted."
else
    cp "$PROJECT_DIR/doxaos-worker.conf" /etc/supervisor/conf.d/
    supervisorctl reread
    supervisorctl update
    supervisorctl start doxaos-worker:*
    echo "  ✓ Supervisor worker installed and started."
fi

echo "⏰ [8/8] Installing Crontab scheduler..."
(crontab -l 2>/dev/null | grep -F "doxaos" || cat "$PROJECT_DIR/doxaos-cron") | crontab -
echo "  ✓ Crontab scheduler verified."

echo "=============================================================================="
echo "🎉 DoxaOS Production Deployment Completed Successfully!"
echo "=============================================================================="
