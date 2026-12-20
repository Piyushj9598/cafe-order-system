# Cafe Order System

A simple cafe ordering web app built with **PHP and MySQL**. Customers fill in an order form, the order is saved in a database, and staff can view all orders on a separate page.


## Screenshots

### Order form
![Order form with photo background](screenshots/cafe-form.png)

### Orders page
![Table of saved orders](screenshots/orders-table.png)


## Features
- Order form with name, email, drink, size, extras and special instructions
- Server-side handling of form data with PHP (`POST`)
- Orders saved in a MySQL database using **prepared statements** (protects against SQL injection)
- Output escaped with `htmlspecialchars()` (protects against XSS)
- Orders page that lists all saved orders, newest first
- Style the pages with CSS
- Show orders in a table

## Technologies
- HTML
- PHP 8.4
- MySQL (via XAMPP and phpMyAdmin)
- PDO for database access
- Git and GitHub

## How to run it locally
1. Install [XAMPP](https://www.apachefriends.org) and start **Apache** and **MySQL**.
2. Copy this project into `C:\xampp\htdocs\myproject`.
3. Open `http://localhost/phpmyadmin` and create a database named `cafe_db` (collation `utf8mb4_general_ci`).
4. Run this SQL in the **SQL** tab to create the table:

```sql
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    drink VARCHAR(50) NOT NULL,
    size VARCHAR(20) NOT NULL,
    extras VARCHAR(100) NOT NULL,
    instructions TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

5. Open `http://localhost/myproject/cafe.html` to place an order.
6. Open `http://localhost/myproject/orders.php` to see saved orders.

## Project structure
| File | Purpose |
|---|---|
| `cafe.html` | The order form |
| `process.php` | Validates the request and saves the order |
| `db.php` | Database connection (PDO) |
| `orders.php` | Lists all saved orders |
| `profile.html` | A personal profile page (HTML practice) |

## What I learned
- How HTML forms send data to PHP with `method="post"`
- Reading `$_POST` values and handling checkbox arrays
- Writing safe SQL with prepared statements
- Escaping output to prevent XSS
- Using Git and GitHub to save and share a project

## Planned improvements
- Add a staff login and a delete option
- Stronger server-side validation

## Author
Piyush Netawat
