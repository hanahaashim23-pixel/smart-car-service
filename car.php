<?php
require 'includes/bootstrap.php';
$userId = require_login();
$id = (int)($_GET['id'] ?? 0);
$car = ['plate'=>'', 'make'=>'', 'model'=>'', 'year'=>date('Y'), 'mileage'=>'',
        'last_service_mileage'=>0, 'last_service_date'=>'', 'driving_style'=>'mixed'];
if ($id) {
    $car = query('SELECT * FROM cars WHERE id = ? AND user_id = ?', [$id, $userId])->fetch();
    if (!$car) { http_response_code(404); exit('Car not found.'); }
}
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (['plate','make','model','year','mileage','last_service_mileage','last_service_date','driving_style'] as $f) $car[$f] = post($f);
    $year = filter_var($car['year'], FILTER_VALIDATE_INT, ['options'=>['min_range'=>1950, 'max_range'=>date('Y') + 1]]);
    $km = filter_var($car['mileage'], FILTER_VALIDATE_INT, ['options'=>['min_range'=>0, 'max_range'=>2000000]]);
    $last = filter_var($car['last_service_mileage'] ?: 0, FILTER_VALIDATE_INT, ['options'=>['min_range'=>0, 'max_range'=>2000000]]);
    $date = $car['last_service_date'];
    $parsed = DateTime::createFromFormat('!Y-m-d', $date);
    if ($car['plate'] === '' || $car['make'] === '' || $car['model'] === '' || $year === false || $km === false || $last === false
        || !in_array($car['driving_style'], ['city','highway','mixed'], true)) {
        $error = 'Please fill in every field with a sensible value.';
    } elseif ($last > $km) {
        $error = 'Mileage at last service cannot be more than the current mileage.';
    } elseif ($date !== '' && (!$parsed || $parsed->format('Y-m-d') !== $date || $date > date('Y-m-d'))) {
        $error = 'Last service date must be a real date, not in the future.';
    } else {
        $values = [$car['plate'], $car['make'], $car['model'], $year, $km, $last, $date ?: null, $car['driving_style']];
        if ($id) {
            query('UPDATE cars SET plate=?, make=?, model=?, year=?, mileage=?, last_service_mileage=?, last_service_date=?, driving_style=? WHERE id=? AND user_id=?',
                  [...$values, $id, $userId]);
        } else {
            query('INSERT INTO cars (plate, make, model, year, mileage, last_service_mileage, last_service_date, driving_style, user_id) VALUES (?,?,?,?,?,?,?,?,?)',
                  [...$values, $userId]);
        }
        redirect('index.php');
    }
}
page_start($id ? 'Edit car' : 'Add a car', $error);
?>
<form method="post">
  <?= csrf_field() ?>
  <label>Number plate <input name="plate" required maxlength="20" value="<?= e($car['plate']) ?>"></label>
  <label>Make <input name="make" required maxlength="50" value="<?= e($car['make']) ?>"></label>
  <label>Model <input name="model" required maxlength="50" value="<?= e($car['model']) ?>"></label>
  <label>Year <input type="number" name="year" required min="1950" value="<?= e($car['year']) ?>"></label>
  <label>Current mileage (km) <input type="number" name="mileage" required min="0" value="<?= e($car['mileage']) ?>"></label>
  <label>Mileage at last service (km, leave blank if never serviced) <input type="number" name="last_service_mileage" min="0" value="<?= e($car['last_service_mileage'] ?: '') ?>"></label>
  <label>Last service date (optional) <input type="date" name="last_service_date" value="<?= e($car['last_service_date']) ?>"></label>
  <label>Driving style <select name="driving_style">
    <?php foreach (['city','highway','mixed'] as $s): ?><option <?= $car['driving_style'] === $s ? 'selected' : '' ?>><?= $s ?></option><?php endforeach; ?>
  </select></label>
  <button>Save car</button>
</form>
<?php page_end();
