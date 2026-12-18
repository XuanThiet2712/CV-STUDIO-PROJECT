#!/usr/bin/env bash
# Cai dat CV Studio len Ubuntu 24.04 moi.
# Dung: sudo bash setup-server.sh ten-mien.com email@cua-ban.com
# Can file cvstudio-release.zip nam cung thu muc voi script.
set -euo pipefail

DOMAIN="${1:?Thieu ten mien. Vi du: sudo bash setup-server.sh example.com ban@example.com}"
EMAIL="${2:?Thieu email (dung cho chung chi HTTPS)}"
APP=/var/www/cvstudio

[ "$(id -u)" -eq 0 ] || { echo "Hay chay bang sudo."; exit 1; }
[ -f cvstudio-release.zip ] || { echo "Thieu file cvstudio-release.zip trong thu muc hien tai."; exit 1; }
[ ! -f "$APP/.env" ] || { echo "Da cai dat roi. Dung update-server.sh de cap nhat."; exit 1; }

export DEBIAN_FRONTEND=noninteractive
apt-get update
apt-get install -y nginx mariadb-server unzip curl openssl composer certbot python3-certbot-nginx \
    php-fpm php-cli php-mysql php-mbstring php-xml php-curl php-zip php-sqlite3 php-bcmath

php -r 'exit(PHP_VERSION_ID >= 80300 ? 0 : 1);' || { echo "Can PHP 8.3 tro len. Hay dung Ubuntu 24.04."; exit 1; }

DBPASS="$(openssl rand -hex 16)"
mysql -e "CREATE DATABASE IF NOT EXISTS cvstudio CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER IF NOT EXISTS 'cvstudio'@'localhost' IDENTIFIED BY '${DBPASS}';
ALTER USER 'cvstudio'@'localhost' IDENTIFIED BY '${DBPASS}';
GRANT ALL PRIVILEGES ON cvstudio.* TO 'cvstudio'@'localhost'; FLUSH PRIVILEGES;"

mkdir -p "$APP"
unzip -oq cvstudio-release.zip -d "$APP"
cd "$APP"
COMPOSER_ALLOW_SUPERUSER=1 composer install --no-dev --optimize-autoloader --no-interaction

cp .env.example .env
set_env() {
    if grep -qE "^#?[[:space:]]*$1=" .env; then
        sed -i -E "s|^#?[[:space:]]*$1=.*|$1=$2|" .env
    else
        echo "$1=$2" >> .env
    fi
}
set_env APP_NAME '"CV Studio"'
set_env APP_ENV production
set_env APP_DEBUG false
set_env APP_URL "https://${DOMAIN}"
set_env DB_CONNECTION mysql
set_env DB_HOST 127.0.0.1
set_env DB_PORT 3306
set_env DB_DATABASE cvstudio
set_env DB_USERNAME cvstudio
set_env DB_PASSWORD "$DBPASS"
set_env SESSION_SECURE_COOKIE true

php artisan key:generate --force
php artisan migrate --force
chown -R www-data:www-data storage bootstrap/cache
chmod -R ug+rwX storage bootstrap/cache
php artisan config:cache
php artisan route:cache
php artisan view:cache

PHPSOCK="$(ls /run/php/php*-fpm.sock | head -1)"
cat > /etc/nginx/sites-available/cvstudio <<NGINX
server {
    listen 80;
    server_name ${DOMAIN};
    root ${APP}/public;
    index index.php;
    client_max_body_size 5M;

    location / { try_files \$uri \$uri/ /index.php?\$query_string; }
    location ~ \.php\$ {
        include snippets/fastcgi-php.conf;
        fastcgi_pass unix:${PHPSOCK};
    }
    location ~ /\.(?!well-known) { deny all; }
}
NGINX
ln -sf /etc/nginx/sites-available/cvstudio /etc/nginx/sites-enabled/cvstudio
rm -f /etc/nginx/sites-enabled/default
nginx -t
systemctl reload nginx

ufw allow OpenSSH >/dev/null 2>&1 || true
ufw allow 'Nginx Full' >/dev/null 2>&1 || true
ufw --force enable >/dev/null 2>&1 || true

certbot --nginx -d "$DOMAIN" --non-interactive --agree-tos -m "$EMAIL" --redirect \
    || echo "Chua lay duoc HTTPS. Kiem tra ban ghi DNS cua ${DOMAIN} da tro ve server chua, roi chay: sudo certbot --nginx -d ${DOMAIN}"

echo
echo "Xong. Mo https://${DOMAIN}"
echo "Buoc tiep: dang ky tai khoan tren web, roi chay:"
echo "  cd ${APP} && sudo php artisan admin:make email_cua_ban@example.com"
echo "Sua cau hinh mail / GEMINI_API_KEY / PAYMENT_* trong ${APP}/.env, sau do chay: sudo php artisan config:cache"
