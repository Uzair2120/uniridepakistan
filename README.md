# UniRide Pakistan

UniRide Pakistan is a student-only carpooling web application for universities across Pakistan. Verified students can offer local or intercity rides (including recurring weekly schedules and women-only rides), search Today's Rides, request and manage seat bookings, coordinate via ride chat, and submit post-ride ratings and user reports.

- **Stack:** PHP 8.3+, Laravel 13, Laravel Fortify, Blade, Tailwind CSS v4 + Vite, vanilla JS, MySQL 8 / MariaDB 10.6+
- **Currency:** PKR (whole rupees)
- **Timezone:** `Asia/Karachi`

---

## Prerequisites

- **PHP 8.3 or newer** with extensions: `pdo_mysql`, `mbstring`, `openssl`, `curl`, `intl`, `zip`, `bcmath`, `fileinfo`, `sqlite3`, `pdo_sqlite`
- **Composer 2.x**
- **Node.js LTS (20/22+)** and **npm**
- **MySQL 8.0+** or **MariaDB 10.6+**

> **Windows XAMPP Note:** Older XAMPP installers bundle PHP 8.2, which is incompatible with Laravel 13 (`^8.3`). Use **Laragon** with PHP 8.3+, or install PHP 8.3+ separately (e.g. `winget install PHP.PHP.8.3`) while using XAMPP/Laragon for MySQL/MariaDB.

---

## Local Setup

### Windows (XAMPP or Laragon)

1. Start MySQL/MariaDB from XAMPP Control Panel or Laragon and create an empty database named `uniride`.
2. Copy `.env.example` to `.env` and configure your database, admin credentials, and demo password:
   ```powershell
   copy .env.example .env
   php artisan key:generate
   ```
   Set strong values in `.env` for:
   - `DB_DATABASE=uniride`, `DB_USERNAME=root`, `DB_PASSWORD=...`
   - `ADMIN_EMAIL`, `ADMIN_PASSWORD` (at least 12 characters for production)
   - `DEMO_PASSWORD` (used only when `APP_ENV=local`)
3. Install PHP and JavaScript dependencies and build assets:
   ```powershell
   composer install
   npm install
   npm run build
   ```
4. Run migrations and seeders (seeds cities, universities, admin account, and local demo data):
   ```powershell
   php artisan migrate:fresh --seed
   ```
5. Start the local server:
   ```powershell
   php artisan serve
   ```
   Open `http://localhost:8000`. Verification and password-reset emails are written to `storage/logs/laravel-*.log` when `MAIL_MAILER=log`.

### Linux / macOS

```bash
cp .env.example .env
php artisan key:generate
# Configure DB_*, ADMIN_PASSWORD, and DEMO_PASSWORD in .env
composer install
npm ci
npm run build
php artisan migrate:fresh --seed
php artisan serve
```

---

## Demo Accounts (Local Only)

When `APP_ENV=local`, `DemoSeeder` creates 6 verified student accounts using the `DEMO_PASSWORD` value from `.env` (no hardcoded passwords exist in code):

| Role | Name | Email | University |
| --- | --- | --- | --- |
| Driver | Hamza Tariq | `driver1@lums.edu.pk` | LUMS (Lahore) |
| Driver (Women-only) | Ayesha Siddiqui | `driver2@nust.edu.pk` | NUST (Islamabad) |
| Driver | Bilal Ahmed | `driver3@ku.edu.pk` | University of Karachi |
| Passenger | Zainab Fatima | `passenger1@lums.edu.pk` | LUMS (Lahore) |
| Passenger | Usman Raza | `passenger2@nust.edu.pk` | NUST (Islamabad) |
| Passenger | Hira Khan | `passenger3@ku.edu.pk` | University of Karachi |

The administrator account is seeded from `ADMIN_NAME`, `ADMIN_EMAIL`, and `ADMIN_PASSWORD` in `.env`.

---

## Testing & Code Quality

```bash
php artisan test
./vendor/bin/pint --test
composer audit
npm audit --audit-level=high
```

---

## Maintenance

- **Backups:** Run weekly database backups with `mysqldump`:
  ```bash
  mysqldump -u root -p uniride > uniride-backup-$(date +%F).sql
  ```
- **Logs:** Review `storage/logs/laravel-*.log` (daily channel, 14-day retention) for warnings or errors.
- **Security Audits:** Run `composer audit` and `npm audit` monthly and apply dependency updates carefully.
- **Universities & Cities:** Add or update cities and universities through the `/admin` panel (`Cities` and `Universities` tabs) rather than editing seeders in production.

---

## Assumptions

1. **Project root layout:** Created the Laravel 13 application directly in the repository root so `artisan`, `Dockerfile`, `.env.example`, `README.md`, and `docs/DEPLOYMENT.md` live at the top level.
2. **Database-agnostic `ride_date` and `LIKE` escaping:** Stored `ride_date` as `Y-m-d` and `ride_time` as `H:i:s` via model attribute mutators and used ANSI `LIKE ? ESCAPE '!'` so date filters, sorting, and literal `%`/`_` searches behave identically across MySQL/MariaDB and SQLite in-memory tests.
3. **Cache serialization safety (`serializable_classes => false`):** Laravel 13 disables PHP object unserialization in cache stores by default. All cached entries (`directory:cities`, `directory:universities:{id}`, `rides:search:{version}:{hash}`, `stats:landing`, `user:{id}:rating`, `admin:stats`) store plain associative arrays rather than serialized model objects.
4. **Admin scope:** Administrators moderate users, cities, universities, rides, and reports and can browse `/rides` and `/rides/{ride}`, while student-only actions (offering rides, requesting seats, ride chat, rating, and reporting) are restricted to verified non-blocked student accounts (`EnsureStudent` middleware and policies).
5. **Ride completion and 48-hour chat window:** Because the `rides` schema has no separate `completed_at` column, `updated_at` when `status` is `completed` determines the 48-hour post-completion chat window.
6. **No hardcoded passwords:** `AdminSeeder` and `DemoSeeder` require `ADMIN_PASSWORD` and `DEMO_PASSWORD` in `.env` and raise a `RuntimeException` if omitted, avoiding default passwords in source control.
7. **Profile updates & password changes:** Both profile editing and password updates use `PUT /profile` (distinguished by `update_type`) so updating name, phone, or vehicle details does not require re-entering the current password, while changing the password verifies `current_password`.
8. **Women-only visibility on `/rides`:** Admin accounts have nullable gender and are treated as non-female on the public `/rides` search feed (filtering out women-only rides from the shared search cache), while admins can still inspect all rides from `/admin/rides`.
