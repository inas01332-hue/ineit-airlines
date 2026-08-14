<?php
session_start();
header('Content-Type: application/json');

if (isset($_SESSION['passenger'])) {
    echo json_encode([
        'logged_in' => true,
        'email' => $_SESSION['passenger'],
        'name' => $_SESSION['passenger_name'] ?? 'Passenger'
    ]);
} else {
    echo json_encode([
        'logged_in' => false
    ]);
}
?>
