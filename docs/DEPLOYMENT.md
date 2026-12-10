# UniRide Pakistan — Deployment Guide

## 1. Production Environment Configuration

Set the following values in `.env` (or container environment variables):

```dotenv
APP_NAME=UniRide
APP_ENV=production
APP_KEY=base64:... # generate with: php artisan key:generate --show
APP_DEBUG=false
APP_URL=https://your-domain.example
APP_TIMEZONE=Asia/Karachi

DB_CONNECTION=mysql
DB_HOST=your-mysql-host
DB_PORT=3306
DB_DATABASE=uniride
DB_USERNAME=uniride_user
DB_PASSWORD=strong-random-password

CACHE_STORE=database
SESSION_DRIVER=database
SESSION_LIFETIME=120
SESSION_ENCRYPT=true
SESSION_SECURE_COOKIE=true
QUEUE_CONNECTION=sync
BCRYPT_ROUNDS=12
LOG_CHANNEL=daily
LOG_LEVEL=info

MAIL_MAILER=smtp
MAIL_SCHEME=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-account@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_FROM_ADDRESS=your-account@gmail.com
MAIL_FROM_NAME=UniRide

ALLOWED_EMAIL_DOMAINS=edu.pk
ADMIN_NAME=Admin
ADMIN_EMAIL=admin@your-domain.example
ADMIN_PASSWORD=minimum-12-character-strong-password

TRUSTED_PROXIES=*
```

> **Production Safety Checks:**
> - `AdminSeeder` aborts in production if `ADMIN_PASSWORD` is missing or shorter than 12 characters.
> - `DemoSeeder` never runs outside `APP_ENV=local`.
> - In production (`APP_ENV=production`), `URL::forceScheme('https')` is enabled and `Strict-Transport-Security` (`max-age=31536000; includeSubDomains`) is added to all web responses.
> - Set `TRUSTED_PROXIES` to your reverse proxy IP/CIDR (or `*` behind managed PaaS load balancers like Render).

---

## 2. Standard VPS / Bare-Metal Deployment

```bash
composer install --no-dev --optimize-autoloader --no-interaction
npm ci
npm run build
php artisan migrate --force --no-interaction
php artisan db:seed --force --no-interaction
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache
```

Configure Apache DocumentRoot to `/var/www/html/public` with `mod_rewrite`, `mod_deflate` (gzip), `mod_headers`, and long-lived cache headers on `/build/` (see `docker/000-default.conf`).

---

## 3. Docker Deployment

The included multi-stage `Dockerfile`:
1. Stage 1 (`node:22-alpine`) builds fingerprinted Tailwind + JS assets via `npm ci && npm run build`.
2. Stage 2 (`php:8.3-apache`) installs `pdo_mysql`, `zip`, `intl`, and `bcmath`, enables `mod_rewrite`, `mod_deflate`, and `mod_headers`, installs production Composer packages, configures Apache on `$PORT` (default `80`), optionally runs `php artisan migrate --force` when `RUN_MIGRATIONS=true`, caches config/routes/views/events, and starts Apache.

Build and run locally:

```bash
docker build -t uniride .
docker run -p 8080:80 \
  -e APP_KEY="base64:..." \
  -e APP_ENV=production \
  -e APP_DEBUG=false \
  -e DB_HOST=host.docker.internal \
  -e DB_DATABASE=uniride \
  -e DB_USERNAME=root \
  -e DB_PASSWORD=secret \
  -e RUN_MIGRATIONS=true \
  uniride
```

After the first boot, run the initial seeder once against your production database:

```bash
php artisan db:seed --force
```

---

## 4. Free Hosting Notes

- **Local Laptop (XAMPP / Laragon):** Always free and reliable for university project demonstrations.
- **Render (Free Web Service):** Can deploy directly from `Dockerfile`. Note that free Render services spin down after 15 minutes of inactivity and take roughly a minute to wake on the next request.
- **Wasmer:** Offers a hobby tier with managed MySQL without requiring a credit card; verify current free-tier limits before relying on it.
- Free hosting tiers are suitable for demos and coursework, not sustained production traffic.
