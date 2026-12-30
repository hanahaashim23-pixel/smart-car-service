<?php
require 'includes/bootstrap.php';
require 'includes/notify.php';
$userId = require_login();
create_reminders($userId);
$rows = query('SELECT * FROM notifications WHERE user_id = ? ORDER BY id DESC LIMIT 50', [$userId])->fetchAll();
query('UPDATE notifications SET is_read = 1 WHERE user_id = ?', [$userId]);
page_start('Alerts');
if (!$rows): ?><p>No alerts yet.</p><?php endif;
foreach ($rows as $n): ?>
  <section class="card">
    <?php if (!$n['is_read']): ?><span class="badge badge-in-service">New</span><?php endif; ?>
    <p><?= e($n['message']) ?></p><small><?= e($n['created_at']) ?></small>
  </section>
<?php endforeach; page_end();
