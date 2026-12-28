# Dokploy VPS Deployment Guide

This project is pre-configured for **Dokploy** using the included `Dockerfile` and `docker-entrypoint.sh`.

## 1. Create the Database in Dokploy
In your Dokploy project:
1. Add a **PostgreSQL** (recommended, `DB_CONNECTION=pgsql`, port `5432`) or **MySQL** (`DB_CONNECTION=mysql`, port `3306`) service.
2. Note the internal service hostname, database name, username, and password.

## 2. Create the Application in Dokploy
1. Connect your Git repository.
2. Set **Build Type** to **Dockerfile** (Build Path: `.`, Dockerfile: `Dockerfile` — or the subfolder if your repo root is one level up).
3. Set **Container Port** to `80`.
4. Add a **Domain** with HTTPS enabled (Dokploy Traefik proxy is already trusted via `trustProxies(at: '*')` in `bootstrap/app.php`).

## 3. Configure Persistent Storage (Volume)
To preserve uploaded student photos, logos, and files across redeploys, add a **Volume Mount** in Dokploy:
- **Mount Path (Container):** `/var/www/html/storage/app/public`

`docker-entrypoint.sh` automatically recreates `public/storage` and `public/uploads` symlinks on every container start.

## 4. Required Environment Variables
Set these in Dokploy's **Environment** tab:

```env
APP_NAME="Your School Name"
APP_ENV=production
APP_DEBUG=false
APP_KEY=base64:YOUR_GENERATED_32_BYTE_KEY
APP_URL=https://your-domain.com
APP_DOMAIN=your-domain.com

DB_CONNECTION=pgsql
DB_HOST=your-postgres-service-name
DB_PORT=5432
DB_DATABASE=your_db
DB_USERNAME=your_user
DB_PASSWORD=your_password

SESSION_DRIVER=database
CACHE_DRIVER=database
FILESYSTEM_DISK=local

# First-time initial admin & owner provisioning (optional, idempotent)
INITIAL_SUPER_ADMIN_NAME="Admin"
INITIAL_SUPER_ADMIN_EMAIL="admin@yourschool.com"
INITIAL_SUPER_ADMIN_PASSWORD="ChangeMe123!"
```

Generate an `APP_KEY` locally with:
```bash
php artisan key:generate --show
```

## 5. Healthcheck & Boot Behavior
- `Dockerfile` exposes port `80` and checks `/up` for container health.
- On every boot, `docker-entrypoint.sh` waits for the database, runs `php artisan migrate --force`, seeds default settings/initial accounts (idempotently), caches config/routes/views, and starts Apache.
