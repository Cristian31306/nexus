#!/bin/bash
set -e

# User Variables
PASS="Cristian_5732988$"
PROJECT_DIR="/home/cristian/apps/nexus"
DOMAIN="nexus.algorah.bond"

echo "=== Navegando al proyecto ==="
cd $PROJECT_DIR

echo "=== Configurando Entorno ==="
cp .env.example .env
sed -i 's/APP_ENV=local/APP_ENV=production/' .env
sed -i 's/APP_DEBUG=true/APP_DEBUG=false/' .env
sed -i "s|APP_URL=http://localhost|APP_URL=https://$DOMAIN|" .env
sed -i 's/DB_CONNECTION=mysql/DB_CONNECTION=sqlite/' .env
sed -i '/DB_HOST/d' .env
sed -i '/DB_PORT/d' .env
sed -i '/DB_DATABASE/d' .env
sed -i '/DB_USERNAME/d' .env
sed -i '/DB_PASSWORD/d' .env

echo "=== Inicializando Base de Datos ==="
touch database/database.sqlite

echo "=== Configurando Permisos (Sudo) ==="
echo "$PASS" | sudo -S chown -R $USER:www-data storage bootstrap/cache
echo "$PASS" | sudo -S chmod -R 775 storage bootstrap/cache
# Fix SQLite permission
echo "$PASS" | sudo -S chown $USER:www-data database
echo "$PASS" | sudo -S chown $USER:www-data database/database.sqlite
echo "$PASS" | sudo -S chmod 775 database
echo "$PASS" | sudo -S chmod 664 database/database.sqlite

echo "=== Instalando Backend ==="
composer install --optimize-autoloader --no-dev
php artisan key:generate --force
php artisan migrate --force
php artisan storage:link || true
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo "=== Instalando Frontend ==="
npm install
npm run build

echo "=== Configurando Nginx ==="
echo "$PASS" | sudo -S bash -c "cat > /etc/nginx/sites-available/$DOMAIN << 'EOF'
server {
    listen 80;
    server_name $DOMAIN;
    root $PROJECT_DIR/public;

    add_header X-Frame-Options \"SAMEORIGIN\";
    add_header X-Content-Type-Options \"nosniff\";

    index index.php;

    charset utf-8;

    location / {
        try_files \$uri \$uri/ /index.php?\$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.4-fpm.sock;
        fastcgi_param SCRIPT_FILENAME \$realpath_root\$fastcgi_script_name;
        include fastcgi_params;
        fastcgi_hide_header X-Powered-By;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
EOF"

echo "$PASS" | sudo -S ln -sf /etc/nginx/sites-available/$DOMAIN /etc/nginx/sites-enabled/
echo "$PASS" | sudo -S nginx -t
echo "$PASS" | sudo -S systemctl reload nginx

echo "=== Configurando SSL (Certbot) ==="
# Attempt to run certbot. If it fails, the script will exit.
echo "$PASS" | sudo -S certbot --nginx -d $DOMAIN --non-interactive --agree-tos -m contacto@algorah.bond --redirect

echo "=== Despliegue Completado ==="
