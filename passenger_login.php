<?php
session_start();
include("db.php");

$error = "";

if (isset($_POST['login'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $query = "SELECT * FROM users WHERE email='$email' AND password='$password' AND role='user'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);
        $_SESSION['passenger'] = $row['email'];
        
        // Let's attempt to retrieve passenger name/phone from bookings or reservations if possible, or just default it
        $res_query = "SELECT passenger_name, phone FROM reservations WHERE email='$email' LIMIT 1";
        $res_result = mysqli_query($conn, $res_query);
        if (mysqli_num_rows($res_result) == 1) {
            $res_row = mysqli_fetch_assoc($res_result);
            $_SESSION['passenger_name'] = $res_row['passenger_name'];
            $_SESSION['passenger_phone'] = $res_row['phone'];
        } else {
            $_SESSION['passenger_name'] = explode('@', $row['email'])[0];
            $_SESSION['passenger_phone'] = "";
        }
        
        header("Location: passenger_dashboard.php");
        exit();
    } else {
        $error = "Incorrect email or password!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Passenger Login - Ineit Airlines</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="styles.css?v=8">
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

  <div class="login-wrapper" style="padding: 80px 20px;">
    <div class="login-box" style="max-width: 450px; background: rgba(255, 255, 255, 0.95); padding: 40px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); margin: auto;">
      <h2 style="text-align: center; color: #003d80; margin-bottom: 30px; font-weight: 600;">Passenger Login</h2>
      
      <?php if ($error != ""): ?>
        <div style="padding: 15px; margin-bottom: 20px; border-radius: 8px; font-weight: bold; text-align: center; background-color: #f8d7da; color: #721c24;">
            <?php echo htmlspecialchars($error); ?>
        </div>
      <?php endif; ?>

      <form method="POST">
        <div style="margin-bottom: 20px;">
          <label style="display: block; margin-bottom: 8px; color: #003d80; font-weight: 500;">Email Address</label>
          <input type="email" name="email" placeholder="Enter your email" style="width: 100%; padding: 12px; border: 1px solid #c6beb5; border-radius: 8px;" required>
        </div>

        <div style="margin-bottom: 30px;">
          <label style="display: block; margin-bottom: 8px; color: #003d80; font-weight: 500;">Password</label>
          <input type="password" name="password" placeholder="Enter your password" style="width: 100%; padding: 12px; border: 1px solid #c6beb5; border-radius: 8px;" required>
        </div>

        <button type="submit" name="login" style="width: 100%; background: #0056b3; color: white; padding: 14px; border: none; border-radius: 8px; font-size: 16px; font-weight: 600; cursor: pointer; transition: background 0.3s;">Login</button>
      </form>

      <p style="text-align: center; margin-top: 20px; color: #4a3e3d;">New to Ineit Airlines? <a href="passenger_register.php" style="color: #0056b3; text-decoration: none; font-weight: 600;">Sign Up Here</a></p>
    </div>
  </div>

  <script src="theme.js"></script>
</body>
</html>






