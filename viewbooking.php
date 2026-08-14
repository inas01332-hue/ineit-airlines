<?php
session_start();
include("db.php");

// Check if admin is logged in
if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit();
}

// Cancel Booking functionality
if(isset($_GET['cancel'])){
    $cancel_id = $_GET['cancel'];
    // Ensure column exists (fails silently if it already exists)
    @mysqli_query($conn, "ALTER TABLE reservations ADD COLUMN status VARCHAR(20) DEFAULT 'Confirmed'");
    mysqli_query($conn, "UPDATE reservations SET status='Cancelled' WHERE id=$cancel_id");
    header("Location: viewbooking.php");
    exit();
}

// Fetch all reservations
$query = "SELECT * FROM reservations ORDER BY created_at DESC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>View Bookings - Ineit Airlines</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="styles.css?v=8">
<style>
    body { background-color: #f4f7fa; margin: 0; padding: 0; }
    .container {
        max-width: 1400px;
        margin: 120px auto 40px auto;
        padding: 30px;
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        overflow-x: auto;
    }
    h2 { color: #071533; margin-top: 0; font-size: 1.8rem; border-bottom: 2px solid #f0f0f0; padding-bottom: 15px; }
    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
        font-size: 0.95rem;
        min-width: 1000px; /* Ensures table doesn't get squished */
    }
    table th {
        background-color: #071533;
        color: white;
        padding: 15px;
        text-align: left;
        white-space: nowrap;
    }
    table td {
        padding: 15px;
        border-bottom: 1px solid #eef2f5;
        vertical-align: middle;
    }
    table tr:hover { background-color: #f8fafc; }
    .navbar { z-index: 1000; }
</style>
</head>
<body>

<nav class="navbar">
    <div class="logo"><span class="notranslate">Ineit Airlines</span> Admin</div>
    <ul class="nav-links">
      <li><a href="index.php">Home</a></li>
      <li><a href="explore.php">Explore</a></li>
      <li><a href="reservation.html">Reservation</a></li>
      <li class="dropdown">
        <a href="#">Services &#9662;</a>
        <div class="dropdown-content">
          <a href="status.php">Flight Status</a>
          <a href="baggage.html">Baggage</a>
          <a href="flight-map.php">Flight Map</a>
          <a href="reccomendation.html">Hotel Recommendation</a>
        </div>
      </li>
      <li><a href="about.html">About</a></li>
      <li><a href="passenger_login.php" class="admin-button" style="margin-right: 5px;">Passenger Login</a></li>
      <li><a href="admin_login.php" class="admin-button active">Admin Login</a></li>
    </ul>
</nav>

<div class="container">
    <h2>All Flight Bookings</h2>
    <table>
        <tr>
            <th>Ref</th>
            <th>Passenger</th>
            <th>Flight</th>
            <th>Route</th>
            <th>Dates</th>
            <th>Seats</th>
            <th>Class</th>
            <th>Total</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
        <?php
        if(mysqli_num_rows($result) > 0){
            while($row = mysqli_fetch_assoc($result)){
                $status = isset($row['status']) ? $row['status'] : 'Confirmed';
                $statusColor = $status === 'Confirmed' ? '#28a745' : '#dc3545';
                echo "<tr>
                    <td><strong>".htmlspecialchars($row['booking_ref'] ?? $row['id'])."</strong></td>
                    <td>".htmlspecialchars($row['passenger_name'] ?? 'N/A')."</td>
                    <td>".htmlspecialchars($row['flight_no'] ?? 'N/A')."</td>
                    <td>".htmlspecialchars($row['departure_city'])." - ".htmlspecialchars($row['destination_city'])."</td>
                    <td>Out: ".$row['departure_date']."<br>Return: ".$row['return_date']."</td>
                    <td>".htmlspecialchars($row['seats'] ?? 'N/A')."</td>
                    <td>".$row['travel_class']."</td>
                    <td>$".number_format($row['total_price'] ?? 0, 2)."</td>
                    <td><span style='background: $statusColor; color: white; padding: 4px 12px; border-radius: 50px; font-size: 0.85rem;'>$status</span></td>
                    <td style='white-space: nowrap;'>
                        <a href='receipt.php?id=".$row['id']."' target='_blank' style='background: #17a2b8; color: white; padding: 6px 12px; border-radius: 5px; text-decoration: none; margin-right: 5px;'>Receipt</a>
                        <a href='viewbooking.php?cancel=".$row['id']."' style='background: #dc3545; color: white; padding: 6px 12px; border-radius: 5px; text-decoration: none;' onclick=\"return confirm('Are you sure you want to cancel this booking?');\">Cancel</a>
                    </td>
                </tr>";
            }
        } else {
            echo "<tr><td colspan='10' style='text-align:center;'>No bookings found</td></tr>";
        }
        ?>
    </table>
</div>

<script src="theme.js"></script>
</body>
</html>
