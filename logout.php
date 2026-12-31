<?php
session_start();
$_SESSION = [];
session_destroy();
header('Location: /textile-shop/login.php');
exit;
