<?php
// Command line only: php admin/create_admin.php email password
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
require __DIR__ . '/init.php';
[$email, $password] = [strtolower($argv[1] ?? ''), $argv[2] ?? ''];
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 8) exit("Give a valid email and a password of 8+ characters.\n");
if (query('SELECT 1 FROM users WHERE email = ?', [$email])->fetch()) exit("That email is already used. Use a different one for staff.\n");
query("INSERT INTO users (name, email, password_hash, role) VALUES ('Staff', ?, ?, 'admin')", [$email, password_hash($password, PASSWORD_DEFAULT)]);
echo "Admin account created.\n";
