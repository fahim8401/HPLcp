#!/bin/bash

# HPLpanel Installer

set -e

# Colors
GREEN='\033[0;32m'
NC='\033[0m'

echo -e "${GREEN}Installing HPLpanel...${NC}"

# Ensure we are root
if [ "$EUID" -ne 0 ]; then 
  echo "Please run as root"
  exit 1
fi

# Locate Source Directories
PANELD_DIR="./paneld"
UI_DIR="./panel-ui"

if [ ! -d "$PANELD_DIR" ]; then
    PANELD_DIR="../paneld"
fi
if [ ! -d "$UI_DIR" ]; then
    UI_DIR="../panel-ui"
fi

if [ ! -d "$PANELD_DIR" ] || [ ! -d "$UI_DIR" ]; then
    echo "Error: Source directories (paneld, panel-ui) not found!"
    exit 1
fi

echo "Found source files in: $PANELD_DIR and $UI_DIR"

# 1. Install System Deps
echo -e "${GREEN}Installing System Dependencies...${NC}"
export DEBIAN_FRONTEND=noninteractive
apt-get update
apt-get install -y nginx php8.1-fpm php8.1-cli php8.1-common php8.1-mysql php8.1-zip php8.1-gd php8.1-mbstring php8.1-curl php8.1-xml php8.1-bcmath unzip composer golang-go mariadb-server certbot python3-certbot-nginx acl

# 2. Build Daemon
echo -e "${GREEN}Building Panel Daemon...${NC}"
cd "$PANELD_DIR"
go mod tidy
go build -o paneld main.go

# Setup Systemd
cat <<EOF > /etc/systemd/system/paneld.service
[Unit]
Description=HPLpanel Daemon
After=network.target

[Service]
ExecStart=$(pwd)/paneld
Restart=always
User=root
Group=root

[Install]
WantedBy=multi-user.target
EOF
systemctl daemon-reload
systemctl enable --now paneld
cd - > /dev/null

# 3. Setup UI
echo -e "${GREEN}Setting up Panel UI...${NC}"
cd "$UI_DIR"

# Install Deps
composer install --no-dev --optimize-autoloader

# Env Setup
if [ ! -f .env ]; then
    cp .env.example .env
    php artisan key:generate
fi

# Permissions
chown -R www-data:www-data storage bootstrap/cache
chmod -R 775 storage bootstrap/cache

# Database (SQLite default for easy install)
sed -i 's/DB_CONNECTION=mysql/DB_CONNECTION=sqlite/' .env
# Remove DB_DATABASE if it exists to avoid conflict, then append correct path
sed -i '/DB_DATABASE/d' .env
echo "DB_DATABASE=$(pwd)/database/database.sqlite" >> .env
touch database/database.sqlite

php artisan migrate --force

# Seeders (Admin) - Now handled via Web Setup, but we can seed if requested
# php artisan db:seed --force

cd - > /dev/null

# 4. Configure Nginx
echo -e "${GREEN}Configuring Nginx...${NC}"
cat <<EOF > /etc/nginx/sites-available/hplpanel
server {
    listen 80;
    server_name localhost;
    root $(realpath "$UI_DIR")/public;

    index index.php;

    location / {
        try_files \$uri \$uri/ /index.php?\$query_string;
    }

    location ~ \.php$ {
        include snippets/fastcgi-php.conf;
        fastcgi_pass unix:/run/php/php8.1-fpm.sock;
    }
}
EOF
ln -sf /etc/nginx/sites-available/hplpanel /etc/nginx/sites-enabled/
rm -f /etc/nginx/sites-enabled/default
service nginx reload

echo -e "${GREEN}Installation Complete!${NC}"
echo -e "Access your panel at http://localhost"
echo -e "First time setup: Visit http://localhost/setup to create your admin account."
