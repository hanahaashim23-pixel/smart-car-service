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
$last = query('SELECT b.contact_name, b.contact_phone FROM bookings b JOIN cars c ON c.id = b.car_id
    WHERE c.user_id = ? ORDER BY b.id DESC LIMIT 1', [$userId])->fetch();
$name = post('contact_name') ?: ($last['contact_name'] ?? '') ?: query('SELECT name FROM users WHERE id = ?', [$userId])->fetchColumn();
$phone = post('contact_phone') ?: ($last['contact_phone'] ?? '');
$notes = post('notes');
$error = '';
$wanted = (int)($_GET['service'] ?? post('service_id'));
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $carId = (int)post('car_id'); $serviceId = (int)post('service_id'); $time = post('time');
    if (!in_array($carId, array_map('intval', array_column($cars, 'id')), true)
        || !in_array($serviceId, array_map('intval', array_column($services, 'id')), true)
        || !in_array($time, $times, true)) {
        $error = 'Choose a car, a service and a time.';
    } elseif ($name === '' || !preg_match('/^\+?[0-9 ]{9,15}$/', $phone)) {
        $error = 'Enter a contact name and a valid phone number.';
    } elseif (mb_strlen($name) > 100 || mb_strlen($notes) > 500) {
        $error = 'That name or note is too long.';
    } else {
        try {
            query('INSERT INTO bookings (car_id, service_id, slot_date, slot_time, contact_name, contact_phone, notes) VALUES (?,?,?,?,?,?,?)',
                  [$carId, $serviceId, $date, $time, $name, $phone, $notes]);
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
    <input type="hidden" name="service" value="<?= $wanted ?>">
    <label>Date <input type="date" name="date" value="<?= e($date) ?>" min="<?= date('Y-m-d', strtotime('+1 day')) ?>"></label>
    <button>Show free slots</button>
  </form>
  <?php if (!$free): ?><p>No free slots on <?= e($date) ?>.</p><?php else: ?>
  <form method="post">
    <?= csrf_field() ?>
    <input type="hidden" name="date" value="<?= e($date) ?>">
    <h2>Free on <?= e($date) ?></h2>
    <label>Car <select name="car_id"><?php foreach ($cars as $c): ?><option value="<?= (int)$c['id'] ?>"><?= e($c['plate']) ?></option><?php endforeach; ?></select></label>
    <label>Service <select name="service_id"><?php foreach ($services as $s): ?><option value="<?= (int)$s['id'] ?>" <?= $wanted === (int)$s['id'] ? 'selected' : '' ?>><?= e($s['name']) ?></option><?php endforeach; ?></select></label>
    <label>Time <select name="time"><?php foreach ($free as $t): ?><option><?= $t ?></option><?php endforeach; ?></select></label>
    <label>Contact name <input name="contact_name" required maxlength="100" value="<?= e($name) ?>"></label>
    <label>Phone number <input type="tel" name="contact_phone" required maxlength="15" placeholder="07X XXX XXXX" value="<?= e($phone) ?>"></label>
    <label>Anything we should know? (optional) <textarea name="notes" maxlength="500" rows="3"><?= e($notes) ?></textarea></label>
    <p><small>We use these details only to contact you about this booking.</small></p>
    <button>Confirm booking</button>
  </form>
<?php endif; endif; page_end();
