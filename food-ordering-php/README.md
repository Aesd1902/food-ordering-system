# Food Ordering - Full Stack (PHP + MySQL)
## Overview
A simple, professional-looking Food Ordering web application built with PHP and MySQL.
Features:
- User authentication (register, login, logout, forgot password)
- Products (menu) listing with search, filter, pagination
- Cart, place order, order history
- Admin panel: manage products, view orders, manage users, simple analytics
- Responsive, modern CSS for a professional look


## Quick Setup (local)
1. Install PHP, MySQL and a web server (XAMPP, WAMP, MAMP, LAMP).
2. Copy the project folder to your web root (e.g., `htdocs` or `www`). Or run with built-in PHP server:
   `php -S localhost:8000 -t public`
3. Create a database e.g. `food_ordering` and import `db.sql` using phpMyAdmin or MySQL CLI.
4. Update `config.php` with your DB credentials.
5. Open `http://localhost/food-ordering-php/public` (or port 8000 as above).


## Admin credentials (after importing SQL)
- Admin email: admin@example.com
- Password: Admin@123 (hashed in DB)

