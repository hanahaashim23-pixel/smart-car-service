<?php
require 'includes/bootstrap.php';
$userId = require_login();
$cars = query('SELECT * FROM cars WHERE user_id = ? ORDER BY id', [$userId])->fetchAll();
page_start('My cars');
?>
<p><a class="button" href="car.php">Add a car</a></p>
<?php if (!$cars): ?><p>No cars yet. Add one to book a service.</p><?php endif; ?>
<?php foreach ($cars as $car): ?>
  <section class="card">
    <h2><?= e($car['plate']) ?></h2>
    <p><?= e($car['year'] . ' ' . $car['make'] . ' ' . $car['model']) ?> · <?= number_format($car['mileage']) ?> km · <?= e($car['driving_style']) ?> driving</p>
    <a href="car.php?id=<?= (int)$car['id'] ?>">Edit</a>
  </section>
<?php endforeach; page_end();
