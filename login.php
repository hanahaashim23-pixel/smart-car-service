<?php
require 'includes/bootstrap.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = query("SELECT * FROM users WHERE email = ? AND role = 'customer'", [strtolower(post('email'))])->fetch();
    if ($user && password_verify(post('password'), $user['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int)$user['id'];
        redirect('index.php');
    }
    $error = 'Wrong email or password.';
}
page_start('Log in', $error);
?>
<form method="post">
  <?= csrf_field() ?>
  <label>Email <input type="email" name="email" required></label>
  <label>Password <input type="password" name="password" required></label>
  <button>Log in</button>
</form>
<?php page_end();
