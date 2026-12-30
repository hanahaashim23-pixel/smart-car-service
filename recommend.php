<?php
require 'includes/bootstrap.php';
$userId = require_login();
$car = query('SELECT * FROM cars WHERE id = ? AND user_id = ?', [(int)($_GET['car'] ?? 0), $userId])->fetch();
if (!$car) { http_response_code(404); exit('Car not found.'); }

$age = max(0, (int)date('Y') - (int)$car['year']);
$kmSince = max(0, $car['mileage'] - $car['last_service_mileage']);
if ($car['last_service_date']) {
    $diff = (new DateTime($car['last_service_date']))->diff(new DateTime('today'));
    $months = $diff->y * 12 + $diff->m;
} elseif (!$car['last_service_mileage']) {
    $months = min(36, $age * 12);              // never serviced
} else {
    $months = min(36, intdiv($kmSince, 1000)); // date unknown: estimate about 1,000 km a month
}

session_write_close(); // don't block other pages while the AI thinks
$context = stream_context_create(['http' => [
    'method' => 'POST', 'header' => 'Content-Type: application/json', 'timeout' => 30,
    'content' => json_encode(['make' => $car['make'], 'model' => $car['model'], 'mileage' => (int)$car['mileage'], 'km_since' => $kmSince, 'months_since' => $months, 'car_age' => $age, 'style' => $car['driving_style']]),
]]);
$response = @file_get_contents(getenv('AI_URL') ?: 'http://127.0.0.1:5000/recommend', false, $context);
$data = $response ? json_decode($response, true) : null;
$ids = array_column(query('SELECT id, name FROM services')->fetchAll(), 'id', 'name');

page_start('AI advice for ' . $car['plate'], $data === null ? 'AI advice is unavailable. Check the AI window for errors, then refresh.' : '');
if ($data !== null && !$data['results']): ?><p class="card">Nothing is due yet. Keep your mileage up to date.</p><?php endif;
foreach ($data['results'] ?? [] as $r): ?>
  <section class="card">
    <h2><?= e($r['service']) ?></h2>
    <p><?= badge(ucfirst($r['priority']) . ' priority') ?></p>
    <p><?= e($r['reason']) ?></p>
    <a class="button" href="book.php?service=<?= (int)($ids[$r['service']] ?? 0) ?>">Book this</a>
  </section>
<?php endforeach; page_end();
