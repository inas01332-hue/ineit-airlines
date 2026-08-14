<?php
include("db.php");

echo "<h2>Fixing Database...</h2>";

$queries = [
    "ALTER TABLE reservations ADD COLUMN passenger_name VARCHAR(150)" ,
    "ALTER TABLE reservations ADD COLUMN email VARCHAR(100)",
    "ALTER TABLE reservations ADD COLUMN phone VARCHAR(50)",
    "ALTER TABLE reservations ADD COLUMN flight_no VARCHAR(50)",
    "ALTER TABLE reservations ADD COLUMN seats VARCHAR(200)",
    "ALTER TABLE reservations ADD COLUMN total_price DECIMAL(10,2)",
    "ALTER TABLE reservations ADD COLUMN booking_ref VARCHAR(50)",
    "ALTER TABLE reservations ADD COLUMN status VARCHAR(50) DEFAULT 'Confirmed'"
];

foreach ($queries as $q) {
    if (mysqli_query($conn, $q)) {
        echo "<p style='color:green;'> OK: $q</p>";
    } else {
        $err = mysqli_error($conn);
        if (strpos($err, 'Duplicate column') !== false) {
            echo "<p style='color:orange;'> Already exists, skipped: $q</p>";
        } else {
            echo "<p style='color:red;'> Error: $err</p>";
        }
    }
}

echo "<h2 style='color:green;'> Database fixed! You can now delete this file.</h2>";
echo "<p><a href='manageflight.php'>Go to Manage Flights</a> | <a href='viewbooking.php'>Go to Bookings</a></p>";
?>


