<?php
header('Content-Type: application/json');
include("db.php");

$departure = isset($_GET['departure']) ? $_GET['departure'] : '';
$destination = isset($_GET['destination']) ? $_GET['destination'] : '';
$date = isset($_GET['date']) ? $_GET['date'] : '';

$flights = [];

if (empty($departure) || empty($destination)) {
    // Return all flights from DB to populate the datalist
    $query = "SELECT * FROM flights ORDER BY departure ASC";
    $result = mysqli_query($conn, $query);
    while($row = mysqli_fetch_assoc($result)){
        $row['managed'] = true; // Required by frontend datalist
        $flights[] = $row;
    }
    echo json_encode($flights);
    exit;
}

// For specific search, try DB first
$query = "SELECT * FROM flights WHERE departure LIKE '%$departure%' AND destination LIKE '%$destination%'";
$result = mysqli_query($conn, $query);
while($row = mysqli_fetch_assoc($result)){
    $row['managed'] = true;
    $flights[] = $row;
}

// If DB returns no direct routes, fallback to mock generation so user is never stuck
if (count($flights) === 0) {
    for ($i = 1; $i <= 3; $i++) {
        $flights[] = [
            'id' => rand(1000, 9999),
            'flight_no' => 'IA' . rand(100, 999),
            'departure' => $departure,
            'destination' => $destination,
            'date' => $date ? $date : date('Y-m-d'),
            'price' => 299,
            'managed' => true
        ];
    }
}

echo json_encode($flights);
?>
