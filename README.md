# D4 Professional Unisex Salon - Appointment Booking System

A complete, beginner-friendly salon appointment booking system built with
HTML5, CSS3, Vanilla JavaScript, PHP, and MySQL. No frameworks used.

## Features

- Modern black, white & gold premium salon website
- Home, About, Services, Booking, My Bookings, and Contact pages
- 17 salon services displayed in attractive cards
- Full appointment booking form with client + server-side validation
- Customers can look up their bookings using their mobile number
- Secure Admin Login (hashed password)
- Admin Dashboard with quick stats
- Admin can manage Bookings (search, update status, cancel)
- Admin can manage Services (add / edit / delete)
- Admin can manage Staff (add / edit / delete)
- Fully responsive (mobile, tablet, desktop)

## Requirements

- PHP 7.4 or higher (PHP 8+ recommended)
- MySQL 5.7+ / MariaDB
- A local server such as XAMPP, WAMP, MAMP, or LAMP

## Setup Instructions

1. **Copy the project folder**
   Place the `D4-Professional-Salon` folder inside your server's web root:
   - XAMPP: `htdocs/D4-Professional-Salon`
   - WAMP: `www/D4-Professional-Salon`

2. **Create the database**
   - Open phpMyAdmin (or your MySQL client).
   - Create a new database (or let the SQL file do it for you).
   - Import `database/salon.sql`. This will:
     - Create the `d4_salon` database
     - Create all 5 tables (`admin`, `customers`, `services`, `staff`, `bookings`)
     - Insert the default admin account and all 17 services + 5 staff members

3. **Configure the database connection**
   Open `database/connection.php` and update if needed:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   define('DB_NAME', 'd4_salon');
   ```

4. **Run the project**
   Visit: `http://localhost/D4-Professional-Salon/index.php`

5. **Admin Login**
   Visit: `http://localhost/D4-Professional-Salon/admin/login.php`
   - Username: `admin`
   - Password: `admin123`

   ⚠️ Change this password in production by generating a new hash with
   PHP's `password_hash('yourNewPassword', PASSWORD_DEFAULT)` and updating
   the `admin` table.

## Folder Structure

```
D4-Professional-Salon/
├── index.php              Home page
├── services.php            Services page
├── booking.php              Appointment booking page
├── my-bookings.php         Customer booking lookup
├── contact.php               Contact page
├── about.php                 About page
├── admin/                    Admin panel
│   ├── login.php
│   ├── dashboard.php
│   ├── bookings.php
│   ├── services.php
│   ├── staff.php
│   └── logout.php
├── css/                       Stylesheets
├── js/                        JavaScript files
├── database/                  DB connection + SQL schema
├── includes/                  Shared header/footer/navbar
├── images/                    (empty - add your own images)
└── uploads/                   (empty - reserved for future uploads)
```

## Notes for Beginners

- All PHP files use MySQLi with **prepared statements** to prevent SQL
  injection - always use `?` placeholders like the examples in this project.
- The admin password is stored as a **bcrypt hash**, never in plain text.
- Every form has both **client-side JS validation** (fast feedback) and
  **server-side PHP validation** (real security - never trust the browser).
- Feel free to replace icon placeholders in `images/` with real salon photos.
