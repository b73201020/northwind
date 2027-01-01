# NorthWind Shop

A PHP e-commerce web application built with the **MVP pattern**, using the classic Northwind dataset. Features product browsing by category, a session-based shopping cart, checkout with customer and shipper selection, customer CRUD, and order lookup.

## Tech Stack

- **Backend**: PHP 8.1+, PDO (MariaDB/MySQL)
- **Frontend**: Bootstrap 5.3.2, Bootstrap Icons 1.11.3
- **Server**: Apache via XAMPP (no build step, no package manager)
- **Database**: SmallNorthWind (MariaDB/MySQL, utf8mb4)

## Features

- Browse products by category with search and pagination
- Session-based shopping cart (add, update, remove)
- Checkout: select an existing customer or create a new one, choose employee and shipper
- Customer management (list, search, create, edit, delete)
- Order lookup by customer

## Prerequisites

- [XAMPP](https://www.apachefriends.org/) with Apache and MySQL running
- PHP 8.1+

## Setup

1. Clone into your XAMPP web root:
   ```bash
   git clone https://github.com/b73201020/northwind.git C:/xampp/htdocs/northwind
   ```

2. Import the database via phpMyAdmin:
   - Open `http://localhost/phpmyadmin`
   - From the phpMyAdmin home page (no database selected), open the **Import** tab
   - Import `SmallNorthWindDBM(MySQLok).sql`
   - Do not create the database first: the SQL file creates `SmallNorthWind` itself, and the import fails if it already exists

3. Open in browser:
   ```
   http://localhost/northwind/
   ```

> If your MySQL user/password differs from the XAMPP defaults (`root` / empty), edit `config/db.php`.

## Architecture

```
index.php          ← Front controller (routing + SPL autoloader)
config/db.php      ← PDO singleton connection
models/            ← Data access only (PDO queries, no HTML)
presenters/        ← Request handling, calls models, requires views
views/             ← Pure PHP templates (Bootstrap UI)
public/css/        ← Custom stylesheet
public/js/         ← Minimal JS (alert auto-dismiss)
```

Routing is query-parameter based (`?page=products&action=show&id=3`). No URL rewriting required. All requests go through `index.php`, which dispatches to the matching Presenter class.

## Project Structure

```
northwind/
├── config/db.php
├── index.php
├── models/
│   ├── CartModel.php
│   ├── CategoryModel.php
│   ├── CustomerModel.php
│   ├── EmployeeModel.php
│   ├── OrderModel.php
│   └── ProductModel.php
├── presenters/
│   ├── CartPresenter.php
│   ├── CheckoutPresenter.php
│   ├── CustomerPresenter.php
│   ├── HomePresenter.php
│   ├── OrderPresenter.php
│   └── ProductPresenter.php
├── views/
│   ├── layouts/        ← header.php + footer.php
│   ├── home/
│   ├── products/
│   ├── cart/
│   ├── checkout/
│   ├── customers/
│   └── orders/
└── public/
    ├── css/style.css
    └── js/app.js
```
