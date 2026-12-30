<?php
require 'includes/bootstrap.php';
$in = !empty($_SESSION['user_id']);
page_start('Welcome');
?>
<div class="hero">
  <div>
    <h2>Car servicing, planned around you</h2>
    <p>Add your car, get service advice from its mileage and your driving, and book a time that suits you.</p>
    <a class="button" href="<?= $in ? 'book.php' : 'register.php' ?>">Book a service</a><a class="button" href="services.php">Our services</a>
  </div>
  <img src="assets/img/car.svg" alt="Illustration of a car">
</div>
<h2>What we do</h2>
<?php service_cards($in); ?>
<h2>How it works</h2>
<div class="grid">
  <section class="card"><h3>1. Add your car</h3><p>Tell us its mileage and how you drive.</p></section>
  <section class="card"><h3>2. Get AI advice</h3><p>See which services may be due.</p></section>
  <section class="card"><h3>3. Book a slot</h3><p>Pick a time and follow the progress online.</p></section>
</div>
<?php page_end();
