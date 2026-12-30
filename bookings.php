<?php
require 'includes/bootstrap.php';
$userId = require_login();
$rows = query('SELECT b.*, c.plate, s.name AS service FROM bookings b JOIN cars c ON c.id = b.car_id
    JOIN services s ON s.id = b.service_id WHERE c.user_id = ? ORDER BY slot_date, slot_time', [$userId])->fetchAll();
page_start('My bookings');
if (!$rows): ?><p>No bookings yet.</p><?php else: ?>
<table>
  <tr><th>Date</th><th>Time</th><th>Car</th><th>Service</th><th>Status</th></tr>
  <?php foreach ($rows as $r): ?>
  <tr><td><?= e($r['slot_date']) ?></td><td><?= e(substr($r['slot_time'], 0, 5)) ?></td><td><?= e($r['plate']) ?></td><td><?= e($r['service']) ?></td><td><?= e($r['status']) ?></td></tr>
  <?php endforeach; ?>
</table>
<?php endif; page_end();
