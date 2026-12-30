<?php
require __DIR__ . '/config.php';
require __DIR__ . '/site.php';
// The admin area uses its own session, so customer and admin logins never mix.
session_name(defined('ADMIN_AREA') ? 'SCS_ADMIN' : 'SCS_CUSTOMER');
session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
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
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && !hash_equals($_SESSION['csrf'] ?? '', post('csrf'))) {
    http_response_code(403);
    exit('Form expired. Go back, refresh and try again.');
}

function badge(string $status): string {
    return '<span class="badge badge-' . e(strtolower(str_replace(' ', '-', $status))) . '">' . e($status) . '</span>';
}

// The version number changes when the file does, so browsers never show an old stylesheet.
function asset(string $path): string {
    return (defined('ADMIN_AREA') ? '../' : '') . $path . '?v=' . filemtime(__DIR__ . '/../' . $path);
}

function nav_link(string $href, string $label, string $extra = ''): string {
    $active = basename($_SERVER['SCRIPT_NAME'] ?? '') === $href ? ' class="active"' : '';
    return "<a href=\"$href\"$active>$label$extra</a>";
}

function page_start(string $title, string $error = ''): void {
    $admin = defined('ADMIN_AREA');
    $in = !empty($_SESSION['user_id']);
    echo '<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">';
    echo '<title>' . e($title) . ' | Smart Car Service</title>';
    echo '<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&family=Poppins:wght@600;700&display=swap" rel="stylesheet">';
    echo '<link rel="stylesheet" href="' . asset('assets/style.css') . '"><script src="' . asset('assets/app.js') . '" defer></script></head><body>';
    echo '<header><strong class="brand"><img src="' . asset('assets/img/logo.svg') . '" alt="" width="34" height="34">Smart Car <em>Service</em>' . ($admin ? ' · Staff' : '') . '</strong><nav>';
    if ($admin) {
        if ($in) echo nav_link('index.php', 'Appointments') . nav_link('customers.php', 'Customers') . nav_link('logout.php', 'Log out');
    } else {
        echo nav_link('home.php', 'Home') . nav_link('services.php', 'Services') . nav_link('contact.php', 'Contact');
        if ($in) {
            echo nav_link('index.php', 'My cars') . nav_link('book.php', 'Book') . nav_link('bookings.php', 'Bookings');
            if (file_exists(__DIR__ . '/../notifications.php')) echo nav_link('notifications.php', 'Alerts', ' <span id="alert-count" hidden></span>');
            echo nav_link('logout.php', 'Log out');
        } else {
            echo nav_link('login.php', 'Log in') . nav_link('register.php', 'Register');
        }
    }
    echo '</nav></header><main><h1>' . e($title) . '</h1>';
    if ($error) echo '<p class="error">' . e($error) . '</p>';
}

function page_end(): void {
    echo '</main><footer>';
    if (!defined('ADMIN_AREA')) {
        echo '<p><a href="tel:' . e(str_replace(' ', '', SITE_PHONE)) . '">' . e(SITE_PHONE) . '</a> · <a href="mailto:' . e(SITE_EMAIL) . '">' . e(SITE_EMAIL) . '</a></p>';
        echo '<p>' . e(SITE_ADDRESS) . ' · ' . e(SITE_HOURS) . '</p>';
    }
    echo '<p>&copy; ' . date('Y') . ' Smart Car Service</p></footer></body></html>';
}
