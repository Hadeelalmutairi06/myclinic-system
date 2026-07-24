# BluePeak Appointments

A complete, production-ready **Appointment Booking System** built with PHP 8+, MySQL, vanilla JavaScript, and Bootstrap 5 — featuring a custom-designed, premium SaaS-style admin dashboard (not a generic Bootstrap template).

---

## ✨ Features

- Secure authentication (bcrypt password hashing, session management, CSRF protection, role-based access — Admin / Staff)
- Dashboard with live stats (total, today, upcoming, completed, cancelled) + Chart.js trend & status charts
- Full CRUD: Appointments, Services, Staff, Customers
- Search (name, phone, email, service, date, status) and quick filters (Today / This Week / This Month / status)
- Interactive monthly calendar view
- Daily / Weekly / Monthly reports with revenue breakdown by service
- Export appointments to CSV, Excel (.xls), and print-ready PDF
- Settings page: clinic name, logo upload, time zone, business hours
- Dark mode, toast notifications, confirmation modals, loading spinner, pagination, sortable columns, fully responsive tables
- Clean MVC-ish structure, prepared statements (PDO) everywhere, output escaping, input validation on both client and server

---

## 📁 Folder Structure

```
appointment-system/
├── assets/
│   ├── css/style.css        # Custom design system (tokens, components, dark mode)
│   ├── js/                  # main.js, validation.js, charts.js
│   └── images/
├── uploads/                 # Uploaded logos etc. (script execution blocked via .htaccess)
├── config/
│   └── config.php           # DB credentials, session bootstrap, autoloader
├── includes/
│   ├── functions.php        # Helpers: e(), clean(), flash messages, pagination…
│   ├── csrf.php              # CSRF token helpers
│   ├── header.php / sidebar.php / footer.php
├── classes/                 # Model / data-access layer (PDO, prepared statements)
│   ├── Database.php  Auth.php  Appointment.php  Service.php  Staff.php  Customer.php  Report.php
├── pages/
│   ├── dashboard.php  calendar.php  reports.php  export.php  settings.php
│   ├── appointments/  services/  staff/  customers/   (index/add/edit/view/delete each)
├── database/
│   └── database.sql         # Full schema + seed data
├── index.php  login.php  logout.php
└── README.md
```

---

## 🔧 Requirements

- PHP 8.0+
- MySQL 8+ / MariaDB 10.4+
- Apache (with `mod_rewrite`/`mod_headers`) or Nginx
- `pdo_mysql`, `fileinfo` PHP extensions enabled

---

## 🚀 Installation (XAMPP / local)

1. **Copy the project** into `htdocs`:
   ```
   C:\xampp\htdocs\appointment-system   (Windows)
   /Applications/XAMPP/htdocs/appointment-system  (Mac)
   ```
2. **Start Apache and MySQL** from the XAMPP control panel.
3. **Create the database** — open phpMyAdmin (`http://localhost/phpmyadmin`), create nothing manually; instead go to the **Import** tab and import `database/database.sql` directly (it creates the `appointment_system` database itself).
4. **Configure credentials** — edit `config/config.php`:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_NAME', 'appointment_system');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   define('APP_URL', 'http://localhost/appointment-system'); // no trailing slash
   ```
5. Visit `http://localhost/appointment-system` in your browser.
6. Log in with the **default admin account** (see below) and change the password immediately via a new admin user or direct DB update.

### Default Admin Login
```
Username: admin
Password: Admin@123
```
> ⚠️ Change this password immediately after first login in production.

---

## ☁️ Deploying to Shared Hosting (cPanel etc.)

1. Zip the project locally and upload it via **File Manager** or FTP to `public_html/` (or a subfolder, e.g. `public_html/appointments`).
2. Extract the zip on the server.
3. In **cPanel → MySQL Databases**, create a new database and a database user with all privileges on it, then note the generated names (hosts often prefix them, e.g. `cpaneluser_appointment_system`).
4. Go to **phpMyAdmin**, select your new database, and use **Import** to load `database/database.sql`. If the host doesn't allow `CREATE DATABASE` from the SQL file, open the file, remove the first `CREATE DATABASE`/`USE` lines, and import directly into the database you created.
5. Edit `config/config.php` with your host's DB credentials and set:
   ```php
   define('APP_URL', 'https://yourdomain.com');            // or https://yourdomain.com/appointments
   ```
6. Ensure the `uploads/` folder is writable (`chmod 755` or `775` depending on host).
7. Turn **off** `display_errors` in `config/config.php` (already disabled by default) and confirm PHP 8+ is selected in **MultiPHP Manager**.
8. Force HTTPS and uncomment the `'secure' => true` cookie flag in `config/config.php` once SSL is active.
9. Visit your domain and log in with the default admin account, then change the password.

---

## 🔐 Security Notes

- All database queries use **PDO prepared statements** — no raw SQL concatenation.
- All output is passed through `e()` (an `htmlspecialchars` wrapper) to prevent XSS.
- Every state-changing form/link includes a **CSRF token**, verified server-side with `verify_csrf()`.
- Passwords are hashed with PHP's `password_hash()` (bcrypt) and checked with `password_verify()`.
- Sessions are `httponly`, regenerate their ID on login, and are configured for `SameSite=Lax`.
- `config/`, `classes/`, `includes/`, and `database/` are blocked from direct web access via `.htaccess`.
- The `uploads/` folder blocks script execution to prevent malicious file uploads from being run as PHP.
- Admin-only pages (Settings) call `Auth::requireAdmin()`.

---

## 🖨️ Upgrading PDF Export

The built-in PDF export (`pages/export.php?type=pdf`) opens a print-ready page and triggers the browser's print dialog so the user can "Save as PDF" with no server dependencies. For a true server-generated binary PDF, install a library via Composer:

```bash
composer require mpdf/mpdf
```

Then replace the `pdf` branch in `pages/export.php` with:

```php
require __DIR__ . '/../vendor/autoload.php';
$mpdf = new \Mpdf\Mpdf();
$mpdf->WriteHTML($htmlYouAlreadyBuild);
$mpdf->Output('appointments.pdf', 'D');
```

---

## 🎨 Design System

- **Typography:** Sora (headings), Inter (body), IBM Plex Mono (stat numerals)
- **Palette:** Cobalt `#2451D6` → Navy `#16337F` gradient primary, Coral `#FF8A5B` accent, soft neutral canvas `#F4F6FB`
- **Signature elements:** gradient sidebar rail with animated active-link indicator, mono-spaced stat numerals, soft-glow status pills
- Full dark mode via `data-theme="dark"` (see `assets/css/style.css`)

---

## 🧪 Default Seed Data

The SQL file seeds 4 services, 3 staff members, 2 customers, and 5 sample appointments (including today's date) so the dashboard and calendar aren't empty on first login.

---

## License

Provided as a custom-built deliverable for your use — adapt freely for your own project or clients.
