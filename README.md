# E-Kantin — Campus Cafeteria Wallet

A cashless cafeteria system for campus. Students top up a balance through **Midtrans Snap** (QRIS, e-wallets, bank transfer), buy food with one click, and get a digital receipt. Admins manage the menu, users, and see daily sales.

## Features

**Students**
- Wallet balance with top-up via Midtrans Snap
- Menu with quantity picker; the balance is charged instantly
- Purchase history and printable receipts
- Top-up history with live status check

**Admins**
- Daily sales, student count, total student balance, successful top-ups
- Menu CRUD with image upload (JPG/PNG/WebP, max 2 MB)
- User CRUD (admin / mahasiswa)
- Latest transactions

## Security and correctness

- Passwords hashed with `password_hash()`; accounts from the old version (plain text) are re-hashed automatically on their next login
- Login and role filters on every route (`auth`, `role:admin`, `role:mahasiswa`); students can only open their own receipts
- CSRF protection on every form; destructive actions use POST
- Balance changes run in a database transaction with a conditional `UPDATE`, so the balance can never go negative and a top-up is credited **exactly once**, even if the status page is reloaded or Midtrans sends the notification twice
- Midtrans HTTP notifications are verified with their `signature_key` (SHA-512) and the paid amount is checked against the order
- Midtrans keys and database credentials live in `.env`, not in the code

## Tech stack

PHP 8.2+ · CodeIgniter 4.7 · MySQL/MariaDB · Midtrans PHP SDK · plain CSS (no framework)

## Running locally

```bash
git clone https://github.com/aybs13/E-kantintopup.git
cd E-kantintopup
composer install
cp env .env
```

Edit `.env`:

```ini
CI_ENVIRONMENT = development
app.baseURL = 'http://localhost:8080/'

database.default.hostname = localhost
database.default.database = ekantin
database.default.username = root
database.default.password =
database.default.DBDriver = MySQLi

midtrans.serverKey = SB-Mid-server-xxxx
midtrans.clientKey = SB-Mid-client-xxxx
midtrans.isProduction = false
```

Then create the tables, load demo data, and start the server:

```bash
php spark migrate
php spark db:seed DemoSeeder   # admin / admin123, mahasiswa / mahasiswa123
php spark serve
```

Migrations only create tables that do not exist yet, so an existing E-Kantin database keeps its data.

For automatic balance updates, set the **Payment Notification URL** in the Midtrans dashboard to `https://<your-domain>/topup/notify`.

## Project structure

```
app/
├─ Controllers/        Auth, Student, Topup, Admin/{Overview,Products,Users}
├─ Filters/            AuthFilter, RoleFilter
├─ Libraries/Wallet.php   all balance changes (purchase, top-up credit)
├─ Database/           migration + DemoSeeder
└─ Views/              layout, student, topup, admin
public/assets/app.css  design system
```

## Author

**Ayub Rantesalu** — [GitHub](https://github.com/aybs13) · ayubrantesalu7@gmail.com
