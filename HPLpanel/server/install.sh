#!/bin/bash
set -e

# HPLpanel Production Installer
GREEN='\033[0;32m'
NC='\033[0m'

echo -e "${GREEN}Installing HPLpanel...${NC}"

if [ "$EUID" -ne 0 ]; then 
  echo "Please run as root"
  exit 1
fi

INSTALL_DIR="/HPLpanel/server"
BACKUP_DIR="/HPLpanel/backups/hplpanel_install_$(date +%s)"

# 1. Prepare Directory
# if [ -d "$INSTALL_DIR" ]; then
#     echo "Backing up existing installation..."
#     mkdir -p "$BACKUP_DIR"
#     mv "$INSTALL_DIR" "$BACKUP_DIR/"
# fi
mkdir -p "$INSTALL_DIR"

# 2. Copy Files
echo "Copying files to $INSTALL_DIR..."
tar cf - . | tar xf - -C "$INSTALL_DIR/"

# 3. Install System Dependencies
echo -e "${GREEN}Installing System Dependencies...${NC}"
export DEBIAN_FRONTEND=noninteractive
apt-get update
# php8.1 is the default on Ubuntu 22.04
apt-get install -y nginx php8.1-fpm php8.1-cli php8.1-common php8.1-mysql php8.1-zip php8.1-gd php8.1-mbstring php8.1-curl php8.1-xml php8.1-bcmath unzip mariadb-server certbot python3-certbot-nginx acl

# 4. Setup Backend (paneld)
echo -e "${GREEN}Configuring paneld service...${NC}"
chmod +x "$INSTALL_DIR/paneld"

cat <<SERVICE > /etc/systemd/system/paneld.service
[Unit]
Description=HPLpanel Daemon
After=network.target

[Service]
ExecStart=$INSTALL_DIR/paneld
WorkingDirectory=$INSTALL_DIR
Restart=always
User=root
Group=root

[Install]
WantedBy=multi-user.target
SERVICE

systemctl daemon-reload
systemctl enable --now paneld

# 5. Setup Frontend (panel-ui)
echo -e "${GREEN}Configuring panel-ui...${NC}"
cd "$INSTALL_DIR/panel-ui"

# Permissions
chown -R www-data:www-data storage bootstrap/cache
chmod -R 775 storage bootstrap/cache

# Environment
if [ ! -f .env ]; then
    cp .env.example .env
    php artisan key:generate
fi

# Database Setup (MariaDB)
# We should ideally ask for DB credentials or generate them.
# For automated "production ready" install, let's create a database if not exists.
DB_NAME="hplpanel"
DB_USER="hplpanel"
DB_PASS=$(openssl rand -hex 12)

echo "Setting up Database..."
mysql -e "CREATE DATABASE IF NOT EXISTS ${DB_NAME};"
mysql -e "CREATE USER IF NOT EXISTS '${DB_USER}'@'localhost' IDENTIFIED BY '${DB_PASS}';"
mysql -e "ALTER USER '${DB_USER}'@'localhost' IDENTIFIED BY '${DB_PASS}';"
mysql -e "GRANT ALL PRIVILEGES ON ${DB_NAME}.* TO '${DB_USER}'@'localhost';"
mysql -e "FLUSH PRIVILEGES;"

# Update .env
# Remove existing lines to avoid duplicates/comments issues
sed -i '/DB_CONNECTION/d' .env
sed -i '/DB_HOST/d' .env
sed -i '/DB_PORT/d' .env
sed -i '/DB_DATABASE/d' .env
sed -i '/DB_USERNAME/d' .env
sed -i '/DB_PASSWORD/d' .env

# Append new config
cat <<CONFIG >> .env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=${DB_NAME}
DB_USERNAME=${DB_USER}
DB_PASSWORD="${DB_PASS}"
CONFIG

# Clear config cache
php artisan config:clear

# Run Migrations
php artisan migrate --force

# 6. Configure Nginx
echo -e "${GREEN}Configuring Nginx...${NC}"
cat <<NGINX > /etc/nginx/sites-available/hplpanel
server {
    listen 80;
    server_name _; # Catch all for now, user should configure domain later
    root $INSTALL_DIR/panel-ui/public;

    index index.php;

    location / {
        try_files \$uri \$uri/ /index.php?\$query_string;
    }

    location ~ \.php$ {
        include snippets/fastcgi-php.conf;
        fastcgi_pass unix:/run/php/php8.1-fpm.sock;
    }

    location ~ /\.ht {
        deny all;
    }
}
NGINX

ln -sf /etc/nginx/sites-available/hplpanel /etc/nginx/sites-enabled/
rm -f /etc/nginx/sites-enabled/default
systemctl reload nginx

echo -e "${GREEN}Installation Complete!${NC}"
echo "Panel is running at http://<your-server-ip>"
echo "Database Password: $DB_PASS"
