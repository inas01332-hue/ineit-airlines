<?php
session_start();
include("db.php");

$error = "";

if(isset($_POST['login'])){

    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $query = "SELECT * FROM users WHERE email='$email' AND role='admin'";
    $result = mysqli_query($conn, $query);

    if(mysqli_num_rows($result) == 1){
        $row = mysqli_fetch_assoc($result);

        if($row['password'] == $password){
            $_SESSION['admin'] = $row['email'];
            header("Location: admin_dashboard.php");
            exit();
        } else {
            $error = "Incorrect Password!";
        }
    } else {
        $error = "Admin not found!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Admin Login - Ineit Airlines</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="styles.css?v=8">
</head>
<body>

<nav class="navbar">
    <div class="logo"><span class="notranslate">Ineit Airlines</span></div>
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
      <li><a href="admin_login.php" class="admin-button active">Admin Login</a></li>
    </ul>
</nav>

<div class="login-wrapper">
    <div class="login-box">
        <h2>Admin Login</h2>

    <form method="POST">
        <input type="email" name="email" placeholder="Admin Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" name="login">Login</button>
    </form>

    <?php if($error != "") echo "<div class='error'>$error</div>"; ?>
    </div>
</div>

<script src="theme.js"></script>
</body>
</html>








