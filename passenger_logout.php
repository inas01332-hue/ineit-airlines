<?php
session_start();
unset($_SESSION['passenger']);
unset($_SESSION['passenger_name']);
unset($_SESSION['passenger_phone']);
header("Location: index.php");
exit();
?>
