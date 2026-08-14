<?php
include('db.php');
// Test with empty date string which happens if one-way flights are submitted
$query = "INSERT INTO reservations (passenger_name, email, phone, departure_city, destination_city, departure_date, return_date, passengers, travel_class, flight_no, seats, total_price, booking_ref, status) VALUES ('test2', 'e', 'p', 'd', 'a', '2026-03-31', '', 1, 'eco', 'f1', 's1', 100, 'ref2', 'Confirmed')";
if (!mysqli_query($conn, $query)) { echo 'Error3: ' . mysqli_error($conn) . "\n"; } else { echo "Success3\n"; }
?>

