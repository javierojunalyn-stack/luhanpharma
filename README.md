# LuhanPharma Management System

A web-based pharmacy management system for managing medicines, suppliers, inventory, and sales. Built with Laravel and MySQL.

> *Your Health, Our Priority*


## Features

- **User Management**: add, edit, and delete accounts (admin only)
- **Medicine Management**: CRUD with search, price, stock, expiry date, and supplier
- **Inventory (Stock-In)**: record deliveries, which automatically increase stock
- **Supplier Management**: CRUD for supplier details
- **Sales / POS**: multi-item sales, automatic stock deduction, and printable receipts
- **Dashboard**: sales overview chart, stock status, expiring medicines, low-stock alerts, and recent transactions

Sales are blocked when stock is not enough or when a medicine is expired.

## Tech Stack

- PHP and Laravel
- MySQL
- Blade templates with Tailwind CSS (CDN)
- Chart.js and Font Awesome (CDN)

## Requirements

- PHP 8.2 or higher (check `composer.json` for the exact version)
- Composer
- MySQL or MariaDB (for example through XAMPP)
- Internet connection (for the CDN styles, fonts, and charts)

## Installation

```bash
git clone https://github.com/javierojunalyn-stack/luhanpharma.git
cd luhanpharma
composer install
copy .env.example .env
php artisan key:generate
```

Create an empty database named `pharmacy_db`, then set your database details in `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=pharmacy_db
DB_USERNAME=root
DB_PASSWORD=
```

Create the tables and add the admin account:

```bash
php artisan migrate
php artisan db:seed --class=AdminSeeder
```

Optional: add sample data (run each only once, in this order):

```bash
php artisan db:seed --class=SupplierSeeder
php artisan db:seed --class=MedicineSeeder
php artisan db:seed --class=DemoDataSeeder
```

Start the server:

```bash
php artisan serve
```

Open `http://127.0.0.1:8000`.

## Default Login (for demo only)

| Email | Password | Role |
|---|---|---|
| admin@pharmacy.test | password123 | Admin |

Change this password before using the system for real.

## User Roles

| Role | Access |
|---|---|
| Admin | Everything, including User Management |
| Pharmacist | Dashboard, Medicines, Inventory, Suppliers, and Sales |

## Author

Junalyn Javiero