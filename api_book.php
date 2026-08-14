<?php
include("db.php");

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);

    $passenger_name = mysqli_real_escape_string($conn, $data['passenger_name'] ?? '');
    $email = mysqli_real_escape_string($conn, $data['email'] ?? '');
    $phone = mysqli_real_escape_string($conn, $data['phone'] ?? '');
    $departure_city = mysqli_real_escape_string($conn, $data['departure_city'] ?? '');
    $destination_city = mysqli_real_escape_string($conn, $data['destination_city'] ?? '');
    $departure_date = mysqli_real_escape_string($conn, $data['departure_date'] ?? '');
    $return_date = mysqli_real_escape_string($conn, $data['return_date'] ?? '');
    $passengers = intval($data['passengers'] ?? 1);
    $travel_class = mysqli_real_escape_string($conn, $data['travel_class'] ?? 'economy');
    $flight_no = mysqli_real_escape_string($conn, $data['flight_no'] ?? '');
    $seats = mysqli_real_escape_string($conn, $data['seats'] ?? '');
    $total_price = floatval($data['total_price'] ?? 0);
    $booking_ref = mysqli_real_escape_string($conn, $data['booking_ref'] ?? '');

    $query = "INSERT INTO reservations 
        (passenger_name, email, phone, departure_city, destination_city, departure_date, return_date, passengers, travel_class, flight_no, seats, total_price, booking_ref, status)
        VALUES 
        ('$passenger_name', '$email', '$phone', '$departure_city', '$destination_city', '$departure_date', '$return_date', $passengers, '$travel_class', '$flight_no', '$seats', $total_price, '$booking_ref', 'Confirmed')";

    if (mysqli_query($conn, $query)) {
        $resId = mysqli_insert_id($conn);

        // Also save to bookings table so it shows in admin
        $bookings_query = "INSERT INTO bookings 
            (passenger_name, email, flight_number, departure, arrival, status)
            VALUES 
            ('$passenger_name', '$email', '$flight_no', '$departure_city', '$destination_city', 'Confirmed')";
        mysqli_query($conn, $bookings_query);

        echo json_encode(['success' => true, 'message' => 'Booking saved successfully', 'id' => $resId]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error saving booking: ' . mysqli_error($conn)]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?>

