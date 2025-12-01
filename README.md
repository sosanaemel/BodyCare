# BodyCare 

A simple PHP 8.x and Bootstrap 5 website with MySQL (managed via phpMyAdmin). Features include:
- Public landing page showcasing package items:Body Wash, Cream, Body Oil, Perfume Mist 
- Product catalog pages per category
- Package builder (size: small, intensity: strong, scent: cheesecake) to assemble and review a custom package
- Admin panel for CRUD on products, options (size/intensity/scent), images, and predefined packages
- Contact/inquiry form that stores inquiries in DB with selected package JSON

## Prerequisites
- PHP 8.x
- MySQL server (5.7+ or 8.x; JSON column support required)
- phpMyAdmin (optional, for DB management)
- Web server (Apache) or PHP built-in server
-Port 80
## Setup Steps
1. Create the database:
   - Open phpMyAdmin and create a database named `bodycare` with collation `utf8mb4_general_ci`.
2. Import schema and seed data:
   - In phpMyAdmin, select the `bodycare` database.
   - Import `/workspace/bodycare/db/schema.sql`.
   - Import `/workspace/bodycare/db/seed.sql`.
3. Configure database connection:
   - Edit `/workspace/bodycare/config/config.php` if needed to match your MySQL credentials.
     - Defaults: host=localhost, user=root, pass='', db=bodycare
4. File permissions:
   - Ensure `/workspace/bodycare/assets/images` is writable by the web server user if you plan to upload images via admin.
5. Run locally (PHP built-in server from project root):
   - cd /workspace/bodycare
   - php -S localhost -t .
   - Visit `http://localhost/bodycare/public/index.php` for public pages.
   - Admin panel: `http://localhost/bodycare/admin/login.php`. 
   

## Admin Login
- Create an admin user by inserting a username and a secure password hash:
  1) Generate a password hash (run via PHP CLI or a temporary script):
  ```php
  <?php echo password_hash('your_password', PASSWORD_DEFAULT), PHP_EOL; ?>
  ```
  2) Insert into the `admins` table:
  ```sql
  INSERT INTO admins (username, password_hash) VALUES ('admin', '<paste_generated_hash_here>');
  ```
- Then log in at `/admin/login.php` with those credentials.

## Project Structure
- config/
  - config.php (DB config)
- includes/
  - db.php (PDO connection)
  - header.php, footer.php (layout)
- public/
  - index.php, contact.php
  - products/
    - splash.php, lotion.php, body-butter.php, mokhmariyah.php
  - package-builder.php
- admin/
  - login.php, logout.php, dashboard.php
  - products.php, options.php, packages.php, images.php, inquiries.php
- assets/
  - css/custom.css (optional)
  - images/bodycare.jpg (hero image, copied from uploads)
- db/
  - schema.sql, seed.sql

## Notes
- All pages use UTF-8 encoding.
- PDO with ERRMODE_EXCEPTION is used for database operations.
- Admin authentication uses PHP sessions and `password_hash`/`password_verify`.
- Image uploads are stored in `assets/images/` and their relative paths recorded in database.
- Package builder generates a JSON payload included in the inquiry record.
- No payment processing (inquiry only).

## Troubleshooting
- If product pages show "No products found", ensure you've imported `seed.sql`.
- If images fail to upload, check directory permissions for `assets/images`.
- If login fails, verify the admin user exists and the password hash is correct.
