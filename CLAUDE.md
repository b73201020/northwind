# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Prerequisites

- XAMPP with Apache and MySQL running
- Database `SmallNorthWind` imported from `SmallNorthWindDBM(MySQLok).sql` via phpMyAdmin. Do not create the database first: the SQL file runs `CREATE DATABASE` without `IF NOT EXISTS`
- PHP 8.1+ (uses `match`, union types, `array|false` return types)

## Running the Application

Open in browser: `http://localhost/northwind/`

No build step, no package manager, no CLI commands — PHP files are served directly by Apache.

To check PHP syntax on a file:
```bash
php -l path/to/file.php
```

To check all PHP files at once:
```bash
find . -name "*.php" -print0 | xargs -0 -n1 php -l
```

## Architecture

Single front controller in `index.php` routes all requests via `?page=` and `?action=` query parameters. Static assets (CSS/JS) are also served through `index.php` via `?asset=css` and `?asset=js` (reads from `public/css/style.css` and `public/js/app.js`).

**MVP pattern:**
- **Model** (`models/`) — PDO queries only, no HTML. Each model calls `getDB()` from `config/db.php`, which returns a singleton PDO connection.
- **Presenter** (`presenters/`) — Reads `$_GET`/`$_POST`/`$_SESSION`, calls models, sets local variables, then `require`s the matching view. No echo/HTML in presenters.
- **View** (`views/`) — Pure PHP templates. Variables arrive as locals set by the presenter. All views `require` `views/layouts/header.php` and `views/layouts/footer.php`. The `$categories` and `$cartCount` variables must be set by every presenter so the navbar renders correctly.

**Class autoloading** — `index.php` registers a `spl_autoload_register` that searches `presenters/` then `models/` by class name. No namespaces; class name must match filename exactly (e.g., `ProductPresenter` → `presenters/ProductPresenter.php`).

## Database

Database: `SmallNorthWind` (MariaDB/MySQL, utf8mb4)  
Connection config: `config/db.php` — edit `DB_USER`/`DB_PASS` there if not using XAMPP defaults.

Key schema relationships:
```
Products     → Categories (CategoryID)
Products     → Suppliers  (SupplierID)
Orders       → Customers  (CustomerID)
Orders       → Employees  (EmployeeID)
Orders       → Shippers   (ShipperID)
OrderDetails → Orders + Products
```

**Checkout flow** lets the user choose an existing customer from a dropdown or fill in a new customer form. If new, a `Customers` row is created and its ID is used for the order. There is no user authentication — the `Orders` query page uses a customer dropdown to look up orders by `CustomerID`.

## Cart

Cart state lives entirely in `$_SESSION['northwind_cart']` as `[productId => quantity]`. `CartModel::getItems()` performs a live DB lookup to hydrate product details; it uses an inline `IN (...)` with intval-cast keys (safe against injection). Flash messages for cart actions are stored in `$_SESSION['cart_message']` and consumed on the next render.

## Session Flash & Validation Pattern

Presenters that do form validation (CustomerPresenter, CheckoutPresenter) follow a redirect-after-POST pattern using session keys:

- Errors and old input are written to session, then the user is redirected back to the form.
- The form presenter pops those keys on the next load and passes them to the view.
- `CustomerPresenter` uses `$_SESSION['cust_flash']` (type + msg), `$_SESSION['cust_errors']`, and `$_SESSION['cust_old']`.
- `CheckoutPresenter` uses `$_SESSION['checkout_errors']` and `$_SESSION['checkout_old']`.

## Routing Reference

| URL pattern | Presenter → method |
|---|---|
| `?page=home` | `HomePresenter::index` |
| `?page=products` | `ProductPresenter::index` |
| `?page=products&action=show&id=N` | `ProductPresenter::show` |
| `?page=cart` | `CartPresenter::index` |
| `?page=cart&action=add` (POST) | `CartPresenter::add` |
| `?page=cart&action=update` (POST) | `CartPresenter::update` |
| `?page=cart&action=remove&id=N` | `CartPresenter::remove` |
| `?page=checkout` | `CheckoutPresenter::index` |
| `?page=checkout&action=process` (POST) | `CheckoutPresenter::process` |
| `?page=checkout&action=success&id=N` | `CheckoutPresenter::success` |
| `?page=customers` | `CustomerPresenter::index` |
| `?page=customers&action=create` | `CustomerPresenter::create` |
| `?page=customers&action=store` (POST) | `CustomerPresenter::store` |
| `?page=customers&action=edit&id=N` | `CustomerPresenter::edit` |
| `?page=customers&action=update&id=N` (POST) | `CustomerPresenter::update` |
| `?page=customers&action=delete&id=N` (POST) | `CustomerPresenter::delete` |
| `?page=orders` | `OrderPresenter::index` |
| `?page=orders&action=show&id=N` | `OrderPresenter::show` |

## Gotchas

- `config/`, `models/`, `presenters/`, `views/` each have a `.htaccess` with `Require all denied`. Any new server-side directory needs one too.
- `page` is reserved for routing; never reuse it for pagination. The product list paginates with `&p=N`.
- `OrderDetails` stores no price. Order totals use the current `Products.Price`, so changing a price changes historical orders.
- `CheckoutPresenter::process` writes customer, order and details without a transaction; a failure midway leaves partial data.
- `CustomerPresenter` spreads `array_values($data)` into `CustomerModel::create/update`, so the key order in `validate()` must match the method parameters.
- Each view sets `$pageTitle` before requiring the header. UI text is Traditional Chinese (zh-TW).
- There is no automated test suite.

## Adding a New Page

1. Create `models/FooModel.php` (class `FooModel`)
2. Create `presenters/FooPresenter.php` (class `FooPresenter`) — inject `CategoryModel` and `CartModel` so the layout variables are available
3. Create `views/foo/index.php` — start with `require layouts/header.php`, end with `require layouts/footer.php`
4. Add a `case 'foo':` block in `index.php`
