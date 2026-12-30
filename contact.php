<?php
require 'includes/bootstrap.php';
page_start('Contact us');
?>
<div class="grid">
  <section class="card"><h3>Call us</h3><p><a href="tel:<?= e(str_replace(' ', '', SITE_PHONE)) ?>"><?= e(SITE_PHONE) ?></a></p></section>
  <section class="card"><h3>Email</h3><p><a href="mailto:<?= e(SITE_EMAIL) ?>"><?= e(SITE_EMAIL) ?></a></p></section>
  <section class="card"><h3>Visit</h3><p><?= e(SITE_ADDRESS) ?></p></section>
  <section class="card"><h3>Opening hours</h3><p><?= e(SITE_HOURS) ?></p></section>
</div>
<?php page_end();
