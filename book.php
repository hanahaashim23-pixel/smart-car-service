<?php
require 'includes/bootstrap.php';
$userId = require_login();
$times = ['09:00','10:00','11:00','13:00','14:00','15:00','16:00'];
$today = date('Y-m-d');
$date = is_string($_REQUEST['date'] ?? null) ? $_REQUEST['date'] : date('Y-m-d', strtotime('+1 day'));
$parsed = DateTime::createFromFormat('!Y-m-d', $date);
if (!$parsed || $parsed->format('Y-m-d') !== $date || $date <= $today) $date = date('Y-m-d', strtotime('+1 day'));

$cars = query('SELECT id, plate FROM cars WHERE user_id = ?', [$userId])->fetchAll();
$services = query('SELECT * FROM services ORDER BY id')->fetchAll();
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $carId = (int)post('car_id'); $serviceId = (int)post('service_id'); $time = post('time');
    if (!in_array($carId, array_map('intval', array_column($cars, 'id')), true)
        || !in_array($serviceId, array_map('intval', array_column($services, 'id')), true)
        || !in_array($time, $times, true)) {
        $error = 'Choose a car, a service and a time.';
    } else {
        try {
            query('INSERT INTO bookings (car_id, service_id, slot_date, slot_time) VALUES (?,?,?,?)', [$carId, $serviceId, $date, $time]);
            redirect('bookings.php');
        } catch (PDOException $ex) {
            if ($ex->getCode() !== '23000') throw $ex;
            $error = 'Someone just took that slot. Please pick another.';
        }
    }
}
$taken = array_map(fn($t) => substr($t, 0, 5),
    query('SELECT slot_time FROM bookings WHERE slot_date = ?', [$date])->fetchAll(PDO::FETCH_COLUMN));
$free = array_diff($times, $taken);
page_start('Book a service', $error);
if (!$cars): ?>
  <p><a href="car.php">Add a car</a> before booking.</p>
<?php else: ?>
  <form method="get">
    <label>Date <input type="date" name="date" value="<?= e($date) ?>" min="<?= date('Y-m-d', strtotime('+1 day')) ?>"></label>
    <button>Show free slots</button>
  </form>
  <?php if (!$free): ?><p>No free slots on <?= e($date) ?>.</p><?php else: ?>
  <form method="post">
    <?= csrf_field() ?>
    <input type="hidden" name="date" value="<?= e($date) ?>">
    <h2>Free on <?= e($date) ?></h2>
    <label>Car <select name="car_id"><?php foreach ($cars as $c): ?><option value="<?= (int)$c['id'] ?>"><?= e($c['plate']) ?></option><?php endforeach; ?></select></label>
    <label>Service <select name="service_id"><?php foreach ($services as $s): ?><option value="<?= (int)$s['id'] ?>"><?= e($s['name']) ?></option><?php endforeach; ?></select></label>
    <label>Time <select name="time"><?php foreach ($free as $t): ?><option><?= $t ?></option><?php endforeach; ?></select></label>
    <button>Confirm booking</button>
  </form>
<?php endif; endif; page_end();
