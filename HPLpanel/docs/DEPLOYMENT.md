# Deployment Guide for HPLpanel

## Prerequisites

- **Operating System**: Linux (Ubuntu 22.04 LTS recommended)
- **Web Server**: Nginx or Apache
- **PHP**: 8.1 or higher (with extensions: bcmath, ctype, fileinfo, json, mbstring, openssl, pdo, tokenizer, xml)
- **Database**: MySQL 8.0+ or MariaDB 10.6+
- **System**: Go 1.20+ (for paneld daemon)

## Installation Steps

### 1. Backend Daemon (paneld)

The `paneld` daemon runs with high privileges to execute system tasks.

1. Navigate to the daemon directory:
   ```bash
   cd paneld
   ```
2. Build the binary:
   ```bash
   go build -o paneld .
   ```
3. Run the daemon (use systemd for production):
   ```bash
   sudo ./paneld
   ```

### 2. Frontend (panel-ui)

The frontend is a standard Laravel application.

1. Navigate to the UI directory:
   ```bash
   cd panel-ui
   ```
2. Install dependencies:
   ```bash
   composer install --optimize-autoloader --no-dev
   npm install && npm run build
   ```
3. Configure environment:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Edit `.env` to configure your database connection.

4. Run migrations:
   ```bash
   php artisan migrate --seed
   ```

5. Set up permissions:
   ```bash
   chown -R www-data:www-data storage bootstrap/cache
   ```

## Configuration

- **Module Loading**: Modules are loaded automatically via `ModuleServiceProvider`.
- **Daemon Communication**: Configure the daemon socket/port in `.env` (default: local socket or internal API).

## Security

- Ensure `paneld` is not exposed to the public internet.
- Use a firewall (UFW) to restrict access to ports.
- Change the default admin password immediately after installation.
