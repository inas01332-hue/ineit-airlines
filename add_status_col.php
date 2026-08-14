<?php
include("db.php");
mysqli_query($conn, "ALTER TABLE reservations ADD COLUMN status VARCHAR(20) DEFAULT 'Confirmed'");
echo "Done";
?>
