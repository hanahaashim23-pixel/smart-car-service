<?php
require 'init.php';
require_admin();
$rows = query("SELECT u.name, u.email, c.plate, c.make, c.model, c.mileage FROM users u
    LEFT JOIN cars c ON c.user_id = u.id WHERE u.role = 'customer' ORDER BY u.name")->fetchAll();
page_start('Customers');
?>
<div class="table-wrap"><table>
  <tr><th>Name</th><th>Email</th><th>Car</th><th>Mileage (km)</th></tr>
  <?php foreach ($rows as $r): ?>
  <tr><td><?= e($r['name']) ?></td><td><?= e($r['email']) ?></td><td><?= e(trim("{$r['plate']} {$r['make']} {$r['model']}")) ?></td><td><?= $r['mileage'] === null ? '' : number_format($r['mileage']) ?></td></tr>
  <?php endforeach; ?>
</table></div>
<?php page_end();
