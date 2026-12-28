SHOPEASE PHP + MYSQL - SETUP GUIDE
=================================

WHAT IS INCLUDED
- Existing ShopEase concept and pages: Home, Shop, Our Story, Contact.
- PHP + PDO database connection.
- MySQL product catalogue (8 starter products).
- Product listing on the website fetched from MySQL.
- Contact form validation and saving to MySQL.
- Newsletter email saving to MySQL.
- Admin login and product CRUD (Create, Read, Update, Delete).
- Recreated style.css because the original style.css file was not included in the uploaded files.
- Existing cart, search, category filter, favourites, dark mode and product detail modal remain JavaScript features.

REQUIREMENTS
Install XAMPP (Apache + MySQL + phpMyAdmin).

INSTALL
1. Extract this folder into C:\xampp\htdocs\
   Final path should be C:\xampp\htdocs\ShopEase_PHP_MySQL
2. Open XAMPP Control Panel. Start Apache and MySQL.
3. Open http://localhost/phpmyadmin
4. Click Import, choose database.sql from this folder, and click Import/Go.
   (Alternatively open database.sql in the SQL tab and run it.)
5. Visit http://localhost/ShopEase_PHP_MySQL/admin/setup_admin.php ONCE.
   It creates the first admin account.
6. DELETE admin/setup_admin.php after it reports success.
7. Open http://localhost/ShopEase_PHP_MySQL/

ADMIN LOGIN
URL: http://localhost/ShopEase_PHP_MySQL/admin/login.php
Username: admin
Password: ShopEase@123

IMPORTANT SECURITY
- This is a classroom/local demo starter account. Change the password before any public deployment.
- Do not upload real passwords or database credentials to a public GitHub repository.
- Do not use this demo as a production shopping/payment website.
- Checkout intentionally remains a demo; no payment gateway or order system is connected.

IF YOUR MYSQL ROOT PASSWORD IS NOT EMPTY
Edit config/db.php and enter your local MySQL password.

IF YOU ALREADY HAVE AN OLD DATABASE
Back up it first. The SQL uses CREATE TABLE IF NOT EXISTS and adds starter rows, so import once only to avoid duplicate sample products.
