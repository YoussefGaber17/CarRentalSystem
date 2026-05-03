# Car Rental System

A simple PHP + MySQL web application for managing car rentals, customer reservations, payments, and admin reporting.

## Features

- Customer sign up / sign in
- Browse available cars and rent by date range
- Customer-side car search and payment flow
- Admin login
- Admin car management (add, update, delete, search)
- Admin reports for reservations, car status, and daily payments

## Tech Stack

- PHP (procedural + PDO/MySQLi)
- MySQL
- HTML, CSS, JavaScript

## Project Structure

- `html/` - landing and navigation pages
- `php/` - core backend pages (auth, cars, rent, payment, reports, admin tools)
- `css/` - styling files
- `js/` - frontend scripts
- `ddl.sql` - database/table creation
- `dml.sql` - sample seed data

## Setup (Local)

1. Install **XAMPP** (or any Apache + PHP + MySQL stack).
2. Copy this project into your web root (for XAMPP: `htdocs`).
3. Start **Apache** and **MySQL**.
4. Create database schema:
   - Run `ddl.sql` in phpMyAdmin / MySQL client.
5. Insert sample data (optional):
   - Run `dml.sql`.
6. Confirm DB connection values in `connect.php` (and `php/connect.php`):
   - host: `localhost`
   - db: `car_rental_system`
   - user: `root`
   - password: `` (empty by default)
7. Open in browser:
   - `http://localhost/finalproject/html/index.html`

## Default Admin Login

- Email: `admin@mail.com`
- Password: `123`

## Notes

- This is a course-style project and currently uses plain-text password storage.
- Update credentials and harden security before production use.
