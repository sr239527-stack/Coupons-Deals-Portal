DEALNEST – COUPONS AND DEALS PORTAL
BT504(A) – Internet & Web Technology Mini Project

TECHNOLOGIES
- HTML5
- CSS3 (responsive layout)
- JavaScript (client-side validation and DOM events)
- PHP 8+
- MySQL
- PHP sessions for login/logout
- Cookies for recently viewed deals
- PDO prepared statements for database access

PROJECT REQUIREMENTS COVERED
1. Home Page: index.php
2. Login Page: login.php
3. Registration Page: register.php
4. About Us / Contact Us: about.php
5. Topic pages: Deals, Deal Details, Add Coupon, Categories, Admin
6. JavaScript: required-field validation, password confirmation, menu click event,
   copy coupon code event, delete confirmation event.
7. PHP: form processing, password hashing, sessions, logout, cookie feature.
8. MySQL: users, categories, coupons, redemptions (4 related tables).
9. CRUD: coupons can be created by registered users and read publicly after approval;
   admin can update coupon information/status and delete coupons. Admin can create
   and delete categories (category deletion is blocked when coupons use it).

INSTALLATION USING XAMPP
1. Install and open XAMPP.
2. Start Apache and MySQL.
3. Copy the complete "Coupons_Deals_Portal" folder into:
   C:\xampp\htdocs\
4. Open http://localhost/phpmyadmin
5. Select Import, choose database.sql from this project folder, and click Import/Go.
   The SQL creates the database named coupons_deals_portal and its tables.
6. Check config/db.php. Default XAMPP settings are host=localhost, user=root,
   password empty. If your MySQL password is different, update $dbpass.
7. Open http://localhost/Coupons_Deals_Portal/

CREATE YOUR ADMIN ACCOUNT
1. Open the project in the browser and register a normal account.
2. Open phpMyAdmin and select the coupons_deals_portal database.
3. Open the SQL tab and run the following query, replacing the email with the
   exact email address used during registration:

   UPDATE users SET role='admin' WHERE email='your-email@example.com';

4. Log out and log in again. The Admin link will appear in the navigation.
5. Visit Admin Dashboard to approve submitted coupons and manage categories.

HOW TO TEST
- Register a new account and log in.
- Browse categories and approved deals.
- Open a deal and use Copy Coupon Code.
- Submit a coupon from Add Coupon. It will initially have Pending status.
- Log in as the admin and approve/reject, edit or delete coupons.
- Add a category in Admin Dashboard.
- Check responsive navigation on a narrow browser screen.
- Open multiple deal detail pages. The recently viewed deal IDs are stored in
  the browser cookie named recent_deals for 30 days.

DATABASE TABLE RELATIONSHIPS
users (1) ---- (many) coupons
categories (1) ---- (many) coupons
users (1) ---- (many) redemptions
coupons (1) ---- (many) redemptions

IMPORTANT
- Sample coupon codes and offers are for academic demonstration only.
- The contact email is a sample local-project address.
- This is a learning project, not a live commercial coupon service.
- Keep database.sql and the source folder together.
