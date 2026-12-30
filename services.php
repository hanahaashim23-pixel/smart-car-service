<?php
require 'includes/bootstrap.php';
page_start('Our services');
?>
<p>Not sure what your car needs? Add it under <a href="index.php">My cars</a> and ask for AI advice.</p>
<?php service_cards(!empty($_SESSION['user_id'])); page_end();
