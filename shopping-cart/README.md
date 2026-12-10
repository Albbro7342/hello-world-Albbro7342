# Brown's Garage Supply – Online Shopping Cart

SDC310L Course Project – Albert Brown

A PHP and MySQL online store for car and motorcycle parts. Users can browse the catalog, add items to a cart, change quantities, remove items and check out.

## Features
- Product catalog loaded from the database
- Add to cart with a quantity from 1 to 99
- Adding the same product again raises its quantity instead of adding a new row
- Cart page with line totals, subtotal, 6% sales tax and order total
- Update quantities (0 removes the item) and remove items
- Checkout shows an order summary and then empties the cart
- Item count in the nav bar
- Friendly error pages and messages for bad input

## Technologies
- PHP 8 with PDO
- MySQL / MariaDB
- HTML and CSS
- XAMPP for local development
- Git and GitHub

## Folder Structure (MVC)
```
shopping-cart/
  index.php            Controller – handles every request
  config.sample.php    Template for database settings
  model/               Database connection and queries
  view/                Pages, header, footer and cart table
  sql/                 Database export
```

## Setup
1. Copy the `shopping-cart` folder into `C:\xampp\htdocs\`.
2. Start Apache and MySQL in the XAMPP Control Panel.
3. In phpMyAdmin, import `sql/shopping_cart_db.sql`. This creates the database, tables, sample products and the `cart_user` login.
4. Copy `config.sample.php` to `config.php` and enter the database password.
5. Open http://localhost/shopping-cart/

## Project Summary

**Overview**
For this project I built a simplified online store in PHP with a MySQL database. A user can pick a quantity of a product, add it to their cart, update or remove items and check out. The store sells car and motorcycle parts and gear.

**How it was built**
I planned the work in Week 1 and broke it into weekly tasks. Week 2 set up the database and the basic page framework. Week 3 added the database code for adding, reading, updating and deleting cart items. Week 4 moved the app to the Model-View-Controller pattern so the database code, the pages and the control logic are each in their own place. Week 5 was for testing, fixing bugs and finishing touches.

**Security**
The app connects with a limited MySQL user instead of root. Every query uses prepared statements to stop SQL injection. All user input is checked and all output is escaped to stop cross-site scripting. Database errors are logged instead of shown on screen. The real database password is kept out of GitHub.

**Testing**
I ran 25 test cases covering the catalog, adding to the cart, bad input, cart totals, updating, removing, checkout, security and error handling. Testing found one bug: adding the same item more than once could push its quantity past 99. I fixed it so the quantity stops at 99 and the user sees a message. All 25 tests pass.

**What I learned**
I learned how to connect PHP to MySQL with PDO and how to write safe queries. I also learned why MVC helps. After the move to MVC, each file has one job, and it was much easier to find and fix code. Planning the work in small tasks each week kept the project on track.

**Future improvements**
- Customer login so each person has their own cart
- Product photos
- An orders table to save order history
- Product search and categories
