<?php
include("db.php");
$res = mysqli_query($conn, "SELECT * FROM flights");
$out = [];
while($row = mysqli_fetch_assoc($res)) {
    $out[] = $row;
}
echo json_encode($out, JSON_PRETTY_PRINT);
?>
