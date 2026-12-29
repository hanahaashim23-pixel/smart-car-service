# Run on localhost (XAMPP, PHP 8+)
1. Install XAMPP and start **Apache** and **MySQL**.
2. Put this project in `htdocs/smart-car-service` (Windows: `C:\xampp\htdocs\`).
3. Open http://localhost/phpmyadmin, choose **Import**, select `database/schema.sql`, run it.
4. Open http://localhost/smart-car-service/

Database settings are in `includes/config.php` (XAMPP default: user `root`, no password).
Before hosting: create a database user with a password, turn off `display_errors`, and use HTTPS.
