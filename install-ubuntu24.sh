#!/usr/bin/env bash
set -Eeuo pipefail
DOMAIN=""; ADMIN_PHONE="09120000000"; INSTALL_DIR="/var/www/tenants"; DB_NAME="tenants_landlord"; DB_USER="tenants"; DB_PASS=""; APP_ENV="staging"
while [[ $# -gt 0 ]]; do case "$1" in --domain) DOMAIN="$2";shift 2;; --admin-phone) ADMIN_PHONE="$2";shift 2;; --install-dir) INSTALL_DIR="$2";shift 2;; --db-name) DB_NAME="$2";shift 2;; --db-user) DB_USER="$2";shift 2;; --db-password) DB_PASS="$2";shift 2;; --mode) APP_ENV="$2";shift 2;; *) echo "Unknown option: $1";exit 2;; esac; done
[[ $EUID -eq 0 ]] || { echo "Run with sudo/root"; exit 1; }
[[ -n "$DOMAIN" ]] || { echo "Usage: sudo bash install-ubuntu24.sh --domain tenants.example.com [--admin-phone 0912...] [--mode staging|production]"; exit 2; }
[[ "$APP_ENV" == "staging" || "$APP_ENV" == "production" ]] || { echo "--mode must be staging or production"; exit 2; }
DB_PASS="${DB_PASS:-$(openssl rand -hex 24)}"
export DEBIAN_FRONTEND=noninteractive
apt-get update
apt-get install -y nginx mysql-server redis-server unzip curl git ca-certificates software-properties-common php8.3-fpm php8.3-cli php8.3-mysql php8.3-curl php8.3-mbstring php8.3-xml php8.3-zip php8.3-bcmath php8.3-intl php8.3-gd php8.3-redis
if ! command -v composer >/dev/null; then EXPECTED_CHECKSUM="$(curl -fsSL https://composer.github.io/installer.sig)"; php -r "copy('https://getcomposer.org/installer','/tmp/composer-setup.php');"; ACTUAL_CHECKSUM="$(php -r "echo hash_file('sha384','/tmp/composer-setup.php');")"; [[ "$EXPECTED_CHECKSUM" == "$ACTUAL_CHECKSUM" ]] || { echo 'Composer installer checksum failed'; exit 1; }; php /tmp/composer-setup.php --quiet --install-dir=/usr/local/bin --filename=composer; rm /tmp/composer-setup.php; fi
mkdir -p "$INSTALL_DIR/releases"
RELEASE="$INSTALL_DIR/releases/$(date +%Y%m%d%H%M%S)"
mkdir -p "$RELEASE"
SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
cp -a "$SCRIPT_DIR/." "$RELEASE/"
cd "$RELEASE"
composer install --no-dev --prefer-dist --optimize-autoloader --no-interaction
cp .env.example .env
APP_URL_SCHEME="http"; TEST_OTP="true"
if [[ "$APP_ENV" == "production" ]]; then APP_URL_SCHEME="https"; TEST_OTP="false"; fi
sed -i "s|APP_ENV=local|APP_ENV=$APP_ENV|; s|APP_DEBUG=true|APP_DEBUG=false|; s|APP_URL=http://localhost|APP_URL=$APP_URL_SCHEME://$DOMAIN|; s|DB_DATABASE=tenants_landlord|DB_DATABASE=$DB_NAME|; s|DB_USERNAME=tenants|DB_USERNAME=$DB_USER|; s|DB_PASSWORD=change-me|DB_PASSWORD=$DB_PASS|g; s|TENANCY_BASE_DOMAIN=localhost|TENANCY_BASE_DOMAIN=$DOMAIN|; s|TEST_OTP_ENABLED=true|TEST_OTP_ENABLED=$TEST_OTP|" .env
cat >> .env <<ENV
PLATFORM_ADMIN_PHONE=$ADMIN_PHONE
SESSION_SECURE_COOKIE=true
ENV
mysql -uroot <<SQL
CREATE DATABASE IF NOT EXISTS \`$DB_NAME\` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER IF NOT EXISTS '$DB_USER'@'127.0.0.1' IDENTIFIED BY '$DB_PASS';
CREATE USER IF NOT EXISTS '$DB_USER'@'localhost' IDENTIFIED BY '$DB_PASS';
GRANT ALL PRIVILEGES ON \`$DB_NAME\`.* TO '$DB_USER'@'127.0.0.1';
GRANT ALL PRIVILEGES ON \`$DB_NAME\`.* TO '$DB_USER'@'localhost';
GRANT CREATE ON *.* TO '$DB_USER'@'127.0.0.1';
GRANT ALL PRIVILEGES ON \`tenant\\_%\`.* TO '$DB_USER'@'127.0.0.1';
GRANT CREATE ON *.* TO '$DB_USER'@'localhost';
GRANT ALL PRIVILEGES ON \`tenant\\_%\`.* TO '$DB_USER'@'localhost';
FLUSH PRIVILEGES;
SQL
php artisan key:generate --force
php artisan migrate --force
php scripts/bootstrap-platform.php
php artisan config:cache
php artisan route:cache
php artisan view:cache
mkdir -p storage/framework/{cache,sessions,views} bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
chmod -R 770 storage bootstrap/cache
ln -sfn "$RELEASE" "$INSTALL_DIR/current"
cat >/etc/nginx/sites-available/tenants.conf <<NGINX
server {
 listen 80;
 listen [::]:80;
 server_name $DOMAIN *.$DOMAIN;
 root $INSTALL_DIR/current/public;
 index index.php;
 client_max_body_size 20m;
 add_header X-Content-Type-Options nosniff always;
 add_header X-Frame-Options SAMEORIGIN always;
 location / { try_files \$uri \$uri/ /index.php?\$query_string; }
 location ~ \.php$ { include snippets/fastcgi-php.conf; fastcgi_pass unix:/run/php/php8.3-fpm.sock; fastcgi_param SCRIPT_FILENAME \$realpath_root\$fastcgi_script_name; fastcgi_param DOCUMENT_ROOT \$realpath_root; }
 location ~ /\. { deny all; }
}
NGINX
ln -sfn /etc/nginx/sites-available/tenants.conf /etc/nginx/sites-enabled/tenants.conf
nginx -t
systemctl reload nginx
cat >/etc/systemd/system/tenants-queue.service <<SERVICE
[Unit]
Description=CharityOS Laravel Queue
After=network.target mysql.service redis-server.service
[Service]
Type=simple
User=www-data
Group=www-data
Restart=always
RestartSec=5
WorkingDirectory=$INSTALL_DIR/current
ExecStart=/usr/bin/php artisan queue:work --sleep=2 --tries=3 --timeout=120 --max-time=3600
[Install]
WantedBy=multi-user.target
SERVICE
systemctl daemon-reload
systemctl enable --now tenants-queue.service
cat >/etc/cron.d/tenants-scheduler <<CRON
* * * * * www-data cd $INSTALL_DIR/current && /usr/bin/php artisan schedule:run >> /dev/null 2>&1
CRON
chmod 644 /etc/cron.d/tenants-scheduler
cat >"$INSTALL_DIR/INSTALL-SECRETS.txt" <<INFO
URL=$APP_URL_SCHEME://$DOMAIN
Admin phone=$ADMIN_PHONE
Database=$DB_NAME
Database user=$DB_USER
Database password=$DB_PASS
Mode=$APP_ENV
Test OTP enabled=$TEST_OTP
IMPORTANT: OTP 12345 is allowed only in staging. Production forces it off.
INFO
chmod 600 "$INSTALL_DIR/INSTALL-SECRETS.txt"
echo "Installed CharityOS Wave 1 at $APP_URL_SCHEME://$DOMAIN ($APP_ENV)"
echo "Secrets: $INSTALL_DIR/INSTALL-SECRETS.txt"
