<?php
require 'includes/bootstrap.php';
$_SESSION = [];
session_destroy();
redirect('login.php');
