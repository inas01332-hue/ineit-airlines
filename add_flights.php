<?php
include("db.php");

$flights = [
    ['ET101', 'Addis Ababa', 'Nairobi', '2026-06-10', 450.00],
    ['ET202', 'Addis Ababa', 'Dubai', '2026-06-11', 780.00],
    ['QR303', 'Doha', 'London', '2026-06-12', 920.00],
    ['EK404', 'Dubai', 'New York', '2026-06-13', 1050.00],
    ['KQ505', 'Nairobi', 'Kigali', '2026-06-14', 390.00],
    ['BA606', 'London', 'Toronto', '2026-06-15', 1200.00],
    ['TK707', 'Istanbul', 'Paris', '2026-06-16', 670.00],
    ['LH808', 'Frankfurt', 'Chicago', '2026-06-17', 980.00],
    ['AF909', 'Paris', 'Rome', '2026-06-18', 890.00],
    ['EY110', 'Abu Dhabi', 'Mumbai', '2026-06-19', 760.00],
    ['ET567', 'Addis Ababa', 'Frankfurt', '2026-06-20', 850.00],
    ['SA890', 'Johannesburg', 'Cape Town', '2026-06-21', 200.00],
    ['DL345', 'New York', 'Los Angeles', '2026-06-22', 300.00],
    ['JL123', 'Tokyo', 'Seoul', '2026-06-23', 250.00],
    ['SQ456', 'Singapore', 'Sydney', '2026-06-24', 600.00],
    ['AA789', 'Los Angeles', 'London', '2026-06-25', 900.00]
];

$added = 0;
foreach ($flights as $f) {
    // Check if exists
    $res = mysqli_query($conn, "SELECT id FROM flights WHERE flight_no='{$f[0]}'");
    if (mysqli_num_rows($res) == 0) {
        $q = "INSERT INTO flights (flight_no, departure, destination, date, price) 
              VALUES ('{$f[0]}', '{$f[1]}', '{$f[2]}', '{$f[3]}', '{$f[4]}')";
        mysqli_query($conn, $q);
        $added++;
    }
}
echo "Successfully added $added new managed flights to the database.";
?>
