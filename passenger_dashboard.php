<?php
session_start();
include("db.php");

// Check if passenger is logged in
if (!isset($_SESSION['passenger'])) {
    header("Location: passenger_login.php");
    exit();
}

$email = $_SESSION['passenger'];
$name = $_SESSION['passenger_name'] ?? 'Passenger';

// Fetch passenger's reservations
$query = "SELECT * FROM reservations WHERE email='$email' ORDER BY created_at DESC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Passenger Dashboard - Ineit Airlines</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="styles.css?v=8">
  <style>
    .dashboard-container {
        max-width: 1200px;
        margin: 40px auto;
        padding: 0 20px;
        flex: 1;
    }
    .welcome-card {
        background: linear-gradient(135deg, #003d80 0%, #0056b3 100%);
        color: white;
        padding: 30px;
        border-radius: 15px;
        margin-bottom: 30px;
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    }
    .welcome-card h2 {
        margin-bottom: 5px;
        font-weight: 600;
    }
    .welcome-card p {
        opacity: 0.9;
    }
    .bookings-table {
        width: 100%;
        border-collapse: collapse;
        background: white;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    }
    .bookings-table th, .bookings-table td {
        padding: 15px 20px;
        text-align: left;
    }
    .bookings-table th {
        background-color: #a8b8d8;
        color: #003d80;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.85rem;
        letter-spacing: 0.5px;
    }
    .bookings-table tr {
        border-bottom: 1px solid #a8b8d8;
        transition: background 0.3s;
    }
    .bookings-table tr:hover {
        background-color: #fbfaf7;
    }
    body.dark-mode .bookings-table {
        background: #1e140f;
        color: #a8b8d8;
    }
    body.dark-mode .bookings-table th {
        background-color: #003d80;
        color: #007bff;
    }
    body.dark-mode .bookings-table tr {
        border-bottom: 1px solid #003d80;
    }
    body.dark-mode .bookings-table tr:hover {
        background-color: #2a1b14;
    }
    .status-badge {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 50px;
        font-size: 0.8rem;
        font-weight: 600;
        color: white;
    }
  </style>
</head>
<body>

  <nav class="navbar">
    <div class="logo">
      <span class="notranslate">Ineit Airlines</span>
    </div>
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
    <div class="welcome-card">
      <h2>Welcome Back, <?php echo htmlspecialchars($name); ?>!</h2>
      <p>Manage your reservations, check flight status, and download travel receipts.</p>
    </div>

    <h3 style="color: #003d80; margin-bottom: 20px; font-weight: 600;" class="notranslate">My Reservations</h3>

    <div style="overflow-x: auto;">
        <table class="bookings-table">
            <thead>
                <tr>
                    <th>Ref / ID</th>
                    <th>Flight No</th>
                    <th>Route</th>
                    <th>Departure Date</th>
                    <th>Return Date</th>
                    <th>Seats</th>
                    <th>Class</th>
                    <th>Total Price</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        $status = isset($row['status']) ? $row['status'] : 'Confirmed';
                        $statusColor = $status === 'Confirmed' ? '#28a745' : '#dc3545';
                        echo "<tr>
                            <td><strong>" . htmlspecialchars($row['booking_ref'] ?? $row['id']) . "</strong></td>
                            <td>" . htmlspecialchars($row['flight_no'] ?? 'N/A') . "</td>
                            <td>" . htmlspecialchars($row['departure_city']) . " &rarr; " . htmlspecialchars($row['destination_city']) . "</td>
                            <td>" . htmlspecialchars($row['departure_date']) . "</td>
                            <td>" . htmlspecialchars($row['return_date']) . "</td>
                            <td>" . htmlspecialchars($row['seats'] ?? 'N/A') . "</td>
                            <td>" . htmlspecialchars($row['travel_class']) . "</td>
                            <td>$" . number_format($row['total_price'] ?? 0, 2) . "</td>
                            <td><span class='status-badge' style='background-color: $statusColor;'>$status</span></td>
                            <td>
                                <a href='ticket.php?id=" . $row['id'] . "' target='_blank' style='background: #d9a05b; color: white; padding: 6px 12px; border-radius: 5px; text-decoration: none; font-size: 0.85rem; font-weight: 500; margin-right: 5px;'>Ticket</a>
                                <a href='receipt.php?id=" . $row['id'] . "' target='_blank' style='background: #0056b3; color: white; padding: 6px 12px; border-radius: 5px; text-decoration: none; font-size: 0.85rem; font-weight: 500;'>Receipt</a>
                            </td>
                        </tr>";
                    }
                } else {
                    echo "<tr><td colspan='10' style='text-align: center; padding: 30px;'>No bookings found. Try <a href='reservation.html' style='color: #0056b3; font-weight: 600;'>booking a flight</a> first!</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
  </div>

  <footer style="margin-top: auto; padding: 20px; text-align: center; border-top: 1px solid #a8b8d8; background: #a8b8d8; color: #003d80;">
    &copy; 2026 <span class="notranslate">Ineit Airlines</span> | All Rights Reserved
  </footer>

  <script src="theme.js"></script>
</body>
</html>






