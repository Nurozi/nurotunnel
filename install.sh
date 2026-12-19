#!/usr/bin/env bash
set -euo pipefail

root=/srv/rivex
source_dir=$(cd -- "$(dirname -- "${BASH_SOURCE[0]}")" && pwd)
config_dir=/etc/nurotunnel
config_file=$config_dir/credentials.php
site=/etc/apache2/sites-available/nurotunnel.conf

if [[ $EUID -ne 0 ]]; then
    echo 'Run with sudo on the new Ubuntu 24.04 server.' >&2
    exit 1
fi
if [[ -e "$root" || -e "$config_dir" || -e "$site" ]]; then
    echo 'A deployment or its configuration already exists. This installer is for a fresh server.' >&2
    exit 1
fi

read -rp 'Domain (example.com): ' domain
read -rp 'Telegram bot username (without @): ' username
read -rp 'Telegram admin numeric ID: ' admin
read -rp 'Email for TLS certificate: ' email
read -rsp 'Telegram bot token: ' token
printf '\n'
if [[ ! $domain =~ ^[[:alnum:]]([[:alnum:].-]*[[:alnum:]])?\.[[:alpha:]]{2,}$ ||
      $domain == *..* || ! $username =~ ^[A-Za-z0-9_]{5,32}$ ||
      ! $admin =~ ^[0-9]{1,20}$ || ! $email =~ ^[^[:space:]@]+@[^[:space:]@]+\.[^[:space:]@]+$ ||
      ! $token =~ ^[0-9]+:[A-Za-z0-9_-]+$ ]]; then
    echo 'Invalid domain, bot information or email.' >&2
    exit 1
fi

apt-get update
DEBIAN_FRONTEND=noninteractive apt-get install -y apache2 libapache2-mod-php php-cli php-mysql php-curl php-mbstring php-xml php-zip php-gd php-bcmath php-intl mariadb-server composer unzip cron certbot python3-certbot-apache
systemctl enable --now mariadb cron apache2
a2enmod rewrite headers ssl

stage=$(mktemp -d /srv/.nuro-install.XXXXXXXX)
trap 'rm -rf -- "$stage"' EXIT
tar -C "$source_dir" --exclude='./.git' --exclude='./.github' --exclude='./vendor' --exclude='./config.php' --exclude='./.env' -cf - . | tar -C "$stage" -xf -
chmod 755 "$stage"
find "$stage" -type d -exec chmod 755 {} +
find "$stage" -type f -exec chmod 644 {} +
stage_account=$(stat -c '%U' "$source_dir")
if [[ "$stage_account" == root ]]; then stage_account=www-data; fi
chown "$stage_account" "$stage"
runuser -u "$stage_account" -- env COMPOSER_HOME="$stage/.composer" composer install --working-dir="$stage" --no-dev --no-interaction --no-progress --optimize-autoloader
rm -rf -- "$stage/.composer"
chown -R root:root "$stage"
test -f "$stage/vendor/autoload.php"

dbpass=$(od -An -N24 -tx1 /dev/urandom | tr -d ' \n')
mariadb <<SQL
CREATE DATABASE nurotunnel CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'nurotunnel'@'localhost' IDENTIFIED BY '$dbpass';
GRANT ALL PRIVILEGES ON nurotunnel.* TO 'nurotunnel'@'localhost';
SQL
install -d -o root -g www-data -m 750 "$config_dir"
(
    umask 077
    printf "<?php\nreturn ['database'=>'nurotunnel','dbuser'=>'nurotunnel','dbpass'=>'%s','token'=>'%s','domain'=>'%s','admin'=>'%s','username'=>'%s'];\n" \
        "$dbpass" "$token" "$domain" "$admin" "$username" > "$config_file"
)
unset token dbpass
chown root:www-data "$config_file"
chmod 640 "$config_file"
install -o root -g root -m 644 "$stage/deploy/config-loader.php" "$stage/config.php"
mv -- "$stage" "$root"
install -d -o www-data -g www-data -m 750 "$root/storage" "$root/storage/cache"
chown root:www-data "$root/cronbot" "$root/vpnbot"
chmod 775 "$root/cronbot" "$root/vpnbot"

(
    cd "$root"
    runuser -u www-data -- php -r 'require "db/bootstrap.php"; $pdo->query("SELECT 1 FROM nuro_miniapp_orders LIMIT 1");'
)

cat > "$site" <<APACHE
<VirtualHost *:80>
    ServerName $domain
    DocumentRoot $root
    <Directory "$root">
        AllowOverride All
        Options -Indexes +FollowSymLinks
        Require all granted
    </Directory>
    <Files "config.php">
        Require all denied
    </Files>
    <Files "config.template.php">
        Require all denied
    </Files>
    <Directory "$root/deploy">
        Require all denied
    </Directory>
    <Directory "$root/storage">
        Require all denied
    </Directory>
    ErrorLog \${APACHE_LOG_DIR}/nurotunnel-error.log
    CustomLog \${APACHE_LOG_DIR}/nurotunnel-access.log "%h %t \"%m %U %H\" %>s %b"
</VirtualHost>
APACHE
a2ensite nurotunnel.conf
apache2ctl configtest
systemctl reload apache2
certbot --apache --non-interactive --agree-tos --email "$email" --redirect -d "$domain"
printf 'Installed at https://%s/app/\n' "$domain"
printf 'To move the bot webhook here and start cron, run:\n  sudo -u www-data php /srv/rivex/deploy/activate.php\n'
