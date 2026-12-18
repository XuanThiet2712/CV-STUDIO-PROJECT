#!/usr/bin/env bash
# Cap nhat CV Studio da cai bang setup-server.sh.
# Dung: sudo bash update-server.sh   (can cvstudio-release.zip moi cung thu muc)
set -euo pipefail
APP=/var/www/cvstudio

[ "$(id -u)" -eq 0 ] || { echo "Hay chay bang sudo."; exit 1; }
[ -f cvstudio-release.zip ] || { echo "Thieu file cvstudio-release.zip."; exit 1; }
[ -f "$APP/.env" ] || { echo "Chua cai dat. Dung setup-server.sh."; exit 1; }

cd "$APP"
php artisan down || true
unzip -oq "$OLDPWD/cvstudio-release.zip" -d "$APP"
COMPOSER_ALLOW_SUPERUSER=1 composer install --no-dev --optimize-autoloader --no-interaction
php artisan migrate --force
chown -R www-data:www-data storage bootstrap/cache
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan up
echo "Da cap nhat."
