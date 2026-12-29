<?php
// XAMPP defaults. Use environment variables on a real host; never commit real passwords.
define('DB_HOST', getenv('DB_HOST') ?: '127.0.0.1');
define('DB_NAME', getenv('DB_NAME') ?: 'smart_car_service');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') ?: '');
date_default_timezone_set('Asia/Colombo');
