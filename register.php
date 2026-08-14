<?php
$conn = new mysqli("localhost", "root", "", "ineit_airlines");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$message = "";
$message_type = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $passenger_name = trim($_POST['passenger_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $departure_city = trim($_POST['departure_city']);
    $destination_city = trim($_POST['destination_city']);
    $departure_date = $_POST['departure_date'];
    $return_date = $_POST['return_date'];
    $passengers = $_POST['passengers'];
    $travel_class = $_POST['travel_class'];

    // Validation
    if (empty($passenger_name) || empty($email) || empty($phone) || empty($departure_city) || empty($destination_city) || empty($departure_date) || 
        empty($return_date) || empty($passengers) || empty($travel_class)) {

        $message = "All fields are required!";
        $message_type = "error";
    }
    elseif ($departure_city === $destination_city) {
        $message = "Departure and destination cannot be the same!";
        $message_type = "error";
    }
    elseif ($return_date < $departure_date) {
        $message = "Return date cannot be before departure date!";
        $message_type = "error";
    }
    else {

        $stmt = $conn->prepare("INSERT INTO reservations 
        (passenger_name, email, phone, departure_city, destination_city, departure_date, return_date, passengers, travel_class) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");

        $stmt->bind_param("sssssssis", 
            $passenger_name,
            $email,
            $phone,
            $departure_city,
            $destination_city,
            $departure_date,
            $return_date,
            $passengers,
            $travel_class
        );

        if ($stmt->execute()) {
            $message = "Reservation Successful ";
            $message_type = "success";
        } else {
            $message = "Something went wrong. Please try again.";
            $message_type = "error";
        }

        $stmt->close();
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ineit Airlines | Flight Reservation</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="styles.css?v=8">
</head>
<body>

  <!-- ===== NAVIGATION BAR ===== -->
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
      <li><a href="admin_login.php" class="admin-button">Admin Login</a></li>
    </ul>
  </nav>

  <!-- ===== RESERVATION FORM SECTION ===== -->
  <section class="reservation-section">
    <div class="reservation-container">
      <h2>Book Your Flight</h2>
      <?php if ($message != ""): ?>
        <div style="padding: 15px; margin-bottom: 20px; border-radius: 8px; font-weight: bold; <?php echo $message_type === 'success' ? 'background-color: #d4edda; color: #155724;' : 'background-color: #f8d7da; color: #721c24;'; ?>">
            <?php echo htmlspecialchars($message); ?>
        </div>
      <?php endif; ?>

      <form action="register.php" method="post">
        <div>
          <label for="name">Full Name</label>
          <input type="text" id="name" name="passenger_name" placeholder="Enter your full name" required>
        </div>

        <div>
          <label for="email">Email Address</label>
          <input type="email" id="email" name="email" placeholder="Enter your email address" required>
        </div>

        <div>
          <label for="phone">Phone Number</label>
          <input type="tel" id="phone" name="phone" placeholder="Enter your phone number" required>
        </div>

        <div>
          <label for="from">From</label>
          <input type="text" id="from" name="departure_city" list="airports" placeholder="Type or select a city..." required>
        </div>

        <div>
          <label for="to">To</label>
          <input type="text" id="to" name="destination_city" list="airports" placeholder="Type or select a city..." required>
        </div>

        <datalist id="airports">
            <option value="New York, USA (JFK)">
            <option value="London, UK (LHR)">
            <option value="Tokyo, Japan (HND)">
            <option value="Paris, France (CDG)">
            <option value="Singapore (SIN)">
            <option value="Sydney, Australia (SYD)">
            <option value="Toronto, Canada (YYZ)">
            <option value="Berlin, Germany (BER)">
            <option value="Rome, Italy (FCO)">
            <option value="Madrid, Spain (MAD)">
            <option value="Seoul, South Korea (ICN)">
            <option value="Rio de Janeiro, Brazil (GIG)">
            <option value="Cape Town, South Africa (CPT)">
            <option value="Mumbai, India (BOM)">
            <option value="Bangkok, Thailand (BKK)">
            <option value="Mexico City, Mexico (MEX)">
            <option value="Buenos Aires, Argentina (EZE)">
            <option value="Auckland, New Zealand (AKL)">
        </datalist>

        <div>
          <label for="departure">Departure Date</label>
          <input type="date" id="departure" name="departure_date" required>
        </div>

        <div>
          <label for="return">Return Date</label>
          <input type="date" id="return" name="return_date" required>
        </div>

        <div>
          <label for="passengers">Number of Passengers</label>
          <select id="passengers" name="passengers" required>
            <option value="">Select passengers</option>
            <option>1</option>
            <option>2</option>
            <option>3</option>
            <option>4+</option>
          </select>
        </div>

        <div>
          <label for="class">Class</label>
          <select id="class" name="travel_class" required>
            <option value="">Select class</option>
            <option>Economy</option>
            <option>Business</option>
            <option>First Class</option>
          </select>
        </div>

        <button type="submit" class="btn">Search Flights</button>
      </form>
    </div>
  </section>

  <div class="footer">
    &copy; 2026 <span class="notranslate">Ineit Airlines</span>. All Rights Reserved.
  </div>

<script src="theme.js"></script>
</body>
</html>










