<?php
require 'init.php';
require_admin();
$statuses = ['Booked', 'Received', 'In service', 'Ready', 'Completed'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $status = post('status');
    $b = query('SELECT b.*, c.user_id, c.plate, s.name AS service FROM bookings b JOIN cars c ON c.id = b.car_id
        JOIN services s ON s.id = b.service_id WHERE b.id = ?', [(int)post('id')])->fetch();
    if ($b && in_array($status, $statuses, true) && $status !== $b['status']) {
        query('UPDATE bookings SET status = ? WHERE id = ?', [$status, $b['id']]);
        notify((int)$b['user_id'], "{$b['plate']}: {$b['service']} is now '$status'.", "status-{$b['id']}-$status");
        // Only these two count as a general service for the car's history.
        if ($status === 'Completed' && in_array($b['service'], ['Oil change', 'Full engine check-up'], true)) {
            query('UPDATE cars SET last_service_mileage = mileage, last_service_date = ? WHERE id = ?', [date('Y-m-d'), $b['car_id']]);
        }
    }
    redirect('index.php');
}
$rows = query('SELECT b.*, c.plate, u.name, u.email, s.name AS service FROM bookings b JOIN cars c ON c.id = b.car_id
    JOIN users u ON u.id = c.user_id JOIN services s ON s.id = b.service_id ORDER BY slot_date, slot_time')->fetchAll();
page_start('Appointments');
if (!$rows): ?><p>No bookings yet.</p><?php else: ?>
<div class="table-wrap"><table>
  <tr><th>When</th><th>Customer</th><th>Contact</th><th>Car</th><th>Service</th><th>Status</th><th>Change to</th></tr>
  <?php foreach ($rows as $r): ?>
  <tr>
    <td><?= e($r['slot_date'] . ' ' . substr($r['slot_time'], 0, 5)) ?></td><td><?= e($r['contact_name'] ?: $r['name']) ?></td>
    <td><?= e($r['contact_phone']) ?><br><small><?= e($r['email']) ?></small></td>
    <td><?= e($r['plate']) ?></td><td><?= e($r['service']) ?><br><small><?= e($r['notes']) ?></small></td><td><?= badge($r['status']) ?></td>
    <td><form method="post"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
      <select name="status"><?php foreach ($statuses as $s): ?><option <?= $s === $r['status'] ? 'selected' : '' ?>><?= $s ?></option><?php endforeach; ?></select>
      <button>Save</button></form></td>
  </tr>
  <?php endforeach; ?>
</table></div>
<?php endif; page_end();
