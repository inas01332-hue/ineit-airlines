<?php
include('db.php');
$query = "INSERT INTO reservations (passenger_name, email, phone, departure_city, destination_city, departure_date, return_date, passengers, travel_class, flight_no, seats, total_price, booking_ref, status) VALUES ('test', 'e', 'p', 'd', 'a', '2026-03-31', '2026-04-05', 1, 'eco', 'f1', 's1', 100, 'ref1', 'Confirmed')";
if (!mysqli_query($conn, $query)) { echo 'Error1: ' . mysqli_error($conn) . "\n"; } else { echo "Success1\n"; }
$bookings_query = "INSERT INTO bookings (passenger_name, email, flight_number, departure, arrival, status) VALUES ('test', 'e', 'f1', 'd', 'a', 'Confirmed')";
if (!mysqli_query($conn, $bookings_query)) { echo 'Error2: ' . mysqli_error($conn) . "\n"; } else { echo "Success2\n"; }
?>

