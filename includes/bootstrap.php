<?php
require __DIR__ . '/config.php';
session_start();

$db = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4', DB_USER, DB_PASS, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);

function query(string $sql, array $params = []): PDOStatement {
    global $db;
    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    return $stmt;
}

function e($value): string { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }

function post(string $key): string { return is_string($_POST[$key] ?? null) ? trim($_POST[$key]) : ''; }

function redirect(string $page): void { header("Location: $page"); exit; }

function require_login(): int {
    if (empty($_SESSION['user_id'])) redirect('login.php');
    return $_SESSION['user_id'];
}

function csrf_field(): string {
    $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
    return '<input type="hidden" name="csrf" value="' . $_SESSION['csrf'] . '">';
}

// Reject forged form submissions.
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !hash_equals($_SESSION['csrf'] ?? '', post('csrf'))) {
    http_response_code(403);
    exit('Form expired. Go back, refresh and try again.');
}

function page_start(string $title, string $error = ''): void {
    echo '<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">';
    echo '<title>' . e($title) . ' | Smart Car Service</title><link rel="stylesheet" href="assets/style.css"></head><body>';
    echo '<header><strong>Smart Car Service</strong><nav>';
    if (!empty($_SESSION['user_id'])) {
        echo '<a href="index.php">My cars</a><a href="book.php">Book</a><a href="bookings.php">Bookings</a><a href="logout.php">Log out</a>';
    } else {
        echo '<a href="login.php">Log in</a><a href="register.php">Register</a>';
    }
    echo '</nav></header><main><h1>' . e($title) . '</h1>';
    if ($error) echo '<p class="error">' . e($error) . '</p>';
}

function page_end(): void { echo '</main></body></html>'; }
