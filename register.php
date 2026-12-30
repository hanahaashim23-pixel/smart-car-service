<?php
require 'includes/bootstrap.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = post('name'); $email = strtolower(post('email')); $password = post('password');
    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 8) {
        $error = 'Enter your name, a valid email and a password of at least 8 characters.';
    } elseif (query('SELECT id FROM users WHERE email = ?', [$email])->fetch()) {
        $error = 'That email is already registered.';
    } else {
        query('INSERT INTO users (name, email, password_hash) VALUES (?, ?, ?)',
              [$name, $email, password_hash($password, PASSWORD_DEFAULT)]);
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int)$db->lastInsertId();
        redirect('index.php');
    }
}
page_start('Register', $error);
?>
<form method="post">
  <?= csrf_field() ?>
  <label>Name <input name="name" required maxlength="100"></label>
  <label>Email <input type="email" name="email" required maxlength="150"></label>
  <label>Password <input type="password" name="password" required minlength="8"></label>
  <button>Create account</button>
</form>
<?php page_end();
