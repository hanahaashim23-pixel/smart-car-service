<?php
define('ADMIN_AREA', true);
require __DIR__ . '/../includes/bootstrap.php';
require __DIR__ . '/../includes/notify.php';

function require_admin(): void {
    $id = $_SESSION['user_id'] ?? 0;
    if (!$id || !query("SELECT 1 FROM users WHERE id = ? AND role = 'admin'", [$id])->fetch()) redirect('login.php');
}
