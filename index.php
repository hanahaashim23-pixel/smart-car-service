<?php
require 'includes/bootstrap.php';
if (empty($_SESSION['user_id'])) redirect('home.php');
$userId = $_SESSION['user_id'];
$cars = query('SELECT * FROM cars WHERE user_id = ? ORDER BY id', [$userId])->fetchAll();
page_start('My cars');
?>
<p><a class="button" href="car.php">Add a car</a></p>
<?php if (!$cars): ?><p>No cars yet. Add one to book a service.</p><?php endif; ?>
<div class="grid">
<?php foreach ($cars as $car): ?>
  <section class="card">
    <h2><?= e($car['plate']) ?></h2>
    <p><?= e($car['year'] . ' ' . $car['make'] . ' ' . $car['model']) ?> · <?= number_format($car['mileage']) ?> km · <?= e($car['driving_style']) ?> driving</p>
    <a class="button" href="car.php?id=<?= (int)$car['id'] ?>">Edit</a>
    <?php if (file_exists('recommend.php')): ?><a class="button" data-loading href="recommend.php?car=<?= (int)$car['id'] ?>">AI advice</a><?php endif; ?>
  </section>
<?php endforeach; ?>
</div>
<?php page_end();
