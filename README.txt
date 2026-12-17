BAKLEND BAKERY - Setup Guide (WAMP Server)
============================================

WHAT CHANGED FROM THE ORIGINAL PROJECT
---------------------------------------
1. Brand renamed everywhere: "FreshCart" -> "Baklend Bakery"
2. Color theme changed from blue to a warm bakery brown/cream palette
3. Categories changed: Fruits/Vegetables/Dairy/Snacks/Bakery -> Breads/Cakes/Cookies/Pastries
4. Database renamed: grocery_db -> baklend_db
5. Sample bakery products added (bread, buns, cakes, cookies, pastries)

HOW TO RUN ON WAMP SERVER
---------------------------------------
1. Install / start WAMP Server (make sure the tray icon is green).
2. Copy the whole "baklend_bakery" folder into:
   C:\wamp64\www\baklend_bakery
   (path may be C:\wamp\www\ on older WAMP installs)

3. Open http://localhost/phpmyadmin in your browser.
4. Click "Import" -> choose the file "baklend_db.sql" from this folder -> click Go.
   This will automatically create the "baklend_db" database with all
   tables (users, admin, products, cart, addresses, orders, order_items)
   and insert sample bakery products + a default admin login.

5. Visit your site: http://localhost/baklend_bakery/index.php

LOGINS
---------------------------------------
Customer: Sign up a new account from the Sign Up page.
Admin panel: http://localhost/baklend_bakery/admin_login.php
   Username: admin
   Password: admin123

NOTE ON SECURITY
---------------------------------------
This is a student/demo project. Passwords are stored in plain text and
queries are built with basic escaping only (mysqli_real_escape_string) -
same approach as the original template. Do not deploy this to a public/
live server without adding password hashing (password_hash /
password_verify) and prepared statements first.

FILES
---------------------------------------
- db.php              -> database connection (localhost / root / no password / baklend_db)
- baklend_db.sql       -> import this to create the database
- images/              -> product images (existing grocery images are still there;
                          only bread.jpg, bun.jpg, cake.jpg, biscuit.jpg, biscuits.jpg
                          are used by the sample bakery products - feel free to delete
                          the unused ones or replace them with your own bakery photos)
