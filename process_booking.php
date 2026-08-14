<?php
session_start();
include("db.php");

header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);

if (!$data) {
    echo json_encode(['success' => false, 'message' => 'Invalid data']);
    exit;
}

$booking_ref = $data['booking_ref'];
$passenger_name = $data['passenger_name'];
$flight_no = $data['flight_no'];
$departure_city = $data['departure_city'];
$destination_city = $data['destination_city'];
$departure_date = $data['departure_date'];
$return_date = $data['return_date'] ?? null;
$seats = $data['seats'];
$travel_class = $data['travel_class'];
$total_price = $data['total_price'];
$email = $_SESSION['passenger'] ?? ($data['email'] ?? 'guest@example.com');
$query = "INSERT INTO reservations (booking_ref, passenger_name, flight_no, departure_city, destination_city, departure_date, return_date, seats, travel_class, total_price, email, status) 
          VALUES ('$booking_ref', '$passenger_name', '$flight_no', '$departure_city', '$destination_city', '$departure_date', '$return_date', '$seats', '$travel_class', '$total_price', '$email', 'Confirmed')";

if(mysqli_query($conn, $query)) {
    echo json_encode(['success' => true, 'id' => mysqli_insert_id($conn)]);
} else {
    echo json_encode(['success' => false, 'error' => mysqli_error($conn)]);
}
?>
