# Zeracode — Premium Digital Marketplace

**Build Faster With Zeracode** — A production-ready source-code marketplace built with native PHP, MySQL, and Bootstrap 5.

## Features

- Premium dark SaaS UI with animations, counters, and skeleton loading
- Project marketplace with search, filters, sorting, and pagination
- Manual mobile money payments (EVC Plus, Zaad, Sahal, eDahab, Bank)
- Secure ZIP downloads (files stored outside public web root)
- WhatsApp integration (admin-configurable number)
- User dashboard (purchases, downloads, reviews, profile)
- Modern admin panel (projects, orders, users, settings, reports)

## Requirements

- PHP 8.0+
- MySQL 5.7+ / MariaDB
- Apache with `mod_rewrite` (XAMPP recommended)
- Extensions: PDO, pdo_mysql, fileinfo

## Quick Install (XAMPP)

1. Place project in `C:\xampp\htdocs\zera`
2. Start **Apache** and **MySQL** in XAMPP Control Panel
3. Open: `http://localhost/zera/install.php`
4. Submit the form (default DB: `zeracode`, user: `root`, no password)
5. **Delete `install.php`** after installation

### Manual Install

```bash
mysql -u root -p < database.sql
```

Edit `config/database.php` and `config/config.php` (`BASE_URL`) if needed.

## Default Admin Login

| Field    | Value                 |
|----------|-----------------------|
| Email    | `admin@zeracode.com`  |
| Password | `admin123`            |

Change the password immediately after first login.

## Folder Structure

```
zera/
├── admin/          Admin panel
├── assets/         CSS, JS, images
├── config/         Database & helpers
├── includes/       Header, footer, navbar
├── storage/        Protected ZIP files (not web-accessible)
├── uploads/        Public images & payment screenshots
├── user/           User dashboard pages
├── database.sql    Full schema + seed data
├── download.php    Secure download handler
└── index.php       Homepage
```

## Configuration

Update via **Admin → Settings**:

- WhatsApp number
- Payment numbers (EVC, Zaad, Sahal, eDahab)
- Social links, contact info, currency

## Payment Flow

1. User clicks **Buy Now** → pending order created
2. User sends mobile money manually
3. User submits transaction ID, phone, screenshot
4. Admin approves/rejects in **Admin → Orders**
5. Approved users download via **My Downloads**

## Security

- PDO prepared statements
- CSRF tokens on forms
- Password hashing (`password_hash`)
- ZIP files in `/storage` with `.htaccess` deny
- Download ownership verification
- Upload type/size validation

## URLs

| Page        | URL                              |
|-------------|----------------------------------|
| Homepage    | `/zera/`                         |
| Browse      | `/zera/browse.php`               |
| Admin       | `/zera/admin/`                   |
| User Dashboard | `/zera/user/dashboard.php`   |

## Support

Configure WhatsApp in admin settings for customer support links across the site.

---

© 2026 Zeracode. Code That Builds Businesses.
