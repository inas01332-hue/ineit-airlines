<?php
session_start();
include("db.php");

$message = "";
$message_type = "";

if (isset($_POST['register'])) {
    $name = mysqli_real_escape_string($conn, trim($_POST['name']));
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $phone = mysqli_real_escape_string($conn, trim($_POST['phone']));
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    
    if (empty($name) || empty($email) || empty($phone) || empty($password)) {
        $message = "All fields are required!";
        $message_type = "error";
    } else {
        // Check if email already exists
        $check_query = "SELECT * FROM users WHERE email='$email'";
        $check_result = mysqli_query($conn, $check_query);
        if (mysqli_num_rows($check_result) > 0) {
            $message = "Email is already registered!";
            $message_type = "error";
        } else {
            // Insert user into users table (passengers store plain text password like admin for compatibility/simplicity, or we can use hashing. Let's store as plain text since schema.sql has admin123 plain text)
            $query = "INSERT INTO users (email, password, role) VALUES ('$email', '$password', 'user')";
            if (mysqli_query($conn, $query)) {
                // Pre-fill reservations directory or just redirect to login
                $message = "Registration successful! You can now log in.";
                $message_type = "success";
                // Optionally save passenger session variables
                $_SESSION['passenger'] = $email;
                $_SESSION['passenger_name'] = $name;
                $_SESSION['passenger_phone'] = $phone;
                header("Location: passenger_dashboard.php");
                exit();
            } else {
                $message = "Error: " . mysqli_error($conn);
                $message_type = "error";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Passenger Sign Up - Ineit Airlines</title>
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

  <div class="login-wrapper" style="padding: 60px 20px;">
    <div class="login-box" style="max-width: 500px; background: rgba(255, 255, 255, 0.95); padding: 40px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); margin: auto;">
      <h2 style="text-align: center; color: #003d80; margin-bottom: 30px; font-weight: 600;">Passenger Sign Up</h2>
      
      <?php if ($message != ""): ?>
        <div style="padding: 15px; margin-bottom: 20px; border-radius: 8px; font-weight: bold; text-align: center; <?php echo $message_type === 'success' ? 'background-color: #d4edda; color: #155724;' : 'background-color: #f8d7da; color: #721c24;'; ?>">
            <?php echo htmlspecialchars($message); ?>
        </div>
      <?php endif; ?>

      <form method="POST">
        <div style="margin-bottom: 20px;">
          <label style="display: block; margin-bottom: 8px; color: #003d80; font-weight: 500;">Full Name</label>
          <input type="text" name="name" placeholder="Enter your full name" style="width: 100%; padding: 12px; border: 1px solid #c6beb5; border-radius: 8px;" required>
        </div>
        
        <div style="margin-bottom: 20px;">
          <label style="display: block; margin-bottom: 8px; color: #003d80; font-weight: 500;">Email Address</label>
          <input type="email" name="email" placeholder="Enter your email" style="width: 100%; padding: 12px; border: 1px solid #c6beb5; border-radius: 8px;" required>
        </div>

        <div style="margin-bottom: 20px;">
          <label style="display: block; margin-bottom: 8px; color: #003d80; font-weight: 500;">Phone Number</label>
          <input type="tel" name="phone" placeholder="Enter your phone number" style="width: 100%; padding: 12px; border: 1px solid #c6beb5; border-radius: 8px;" required>
        </div>

        <div style="margin-bottom: 30px;">
          <label style="display: block; margin-bottom: 8px; color: #003d80; font-weight: 500;">Password</label>
          <input type="password" name="password" placeholder="Create a password" style="width: 100%; padding: 12px; border: 1px solid #c6beb5; border-radius: 8px;" required>
        </div>

        <button type="submit" name="register" style="width: 100%; background: #0056b3; color: white; padding: 14px; border: none; border-radius: 8px; font-size: 16px; font-weight: 600; cursor: pointer; transition: background 0.3s;">Sign Up</button>
      </form>

      <p style="text-align: center; margin-top: 20px; color: #4a3e3d;">Already have an account? <a href="passenger_login.php" style="color: #0056b3; text-decoration: none; font-weight: 600;">Login Here</a></p>
    </div>
  </div>

  <script src="theme.js"></script>
</body>
</html>






