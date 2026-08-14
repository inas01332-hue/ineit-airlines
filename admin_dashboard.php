<?php
session_start();
include("db.php");

// Protect page  only admin can access
if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit();
}

$admin_email = $_SESSION['admin'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard - Ineit Airlines</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="styles.css?v=8">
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
      <li><a href="passenger_login.php" class="admin-button active" style="margin-right: 5px;">Passenger Login</a></li>
      <li><a href="admin_login.php" class="admin-button">Admin Login</a></li>
    </ul>
</nav>

<div class="dashboard-container">
    <h1>Welcome Admin</h1>
    <p style="margin-bottom: 30px; font-size: 18px;">Logged in as: <strong><?php echo $admin_email; ?></strong></p>
    
    <div class="admin-links">
        <a href="manageflight.php">Manage Flights</a>
        <a href="viewbooking.php">View Bookings</a>
        <a href="index.php" style="background: #333; border: none;">Go to Main Site</a>
    </div>
</div>

<script src="theme.js"></script>
</body>
</html>









