<?php
session_start();
include("db.php");

if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit;
}

// ADD FLIGHT
if(isset($_POST['add'])){
    $flight_no   = mysqli_real_escape_string($conn, $_POST['flight_no']);
    $departure   = mysqli_real_escape_string($conn, $_POST['departure']);
    $destination = mysqli_real_escape_string($conn, $_POST['destination']);
    $date        = $_POST['date'];
    $price       = floatval($_POST['price']);

    mysqli_query($conn, "INSERT INTO flights (flight_no,departure,destination,date,price)
        VALUES ('$flight_no','$departure','$destination','$date','$price')");
    $success_msg = "Flight added successfully!";
}

// AUTO-GENERATE RECURRING FLIGHTS
if(isset($_POST['auto_generate'])){
    $weeks = intval($_POST['weeks']);
    $result_auto = mysqli_query($conn, "SELECT * FROM flights WHERE date >= CURDATE() ORDER BY id ASC LIMIT 6");
    $templates = [];
    while($r = mysqli_fetch_assoc($result_auto)){
        $templates[] = $r;
    }
    $generated = 0;
    foreach($templates as $t){
        for($w = 1; $w <= $weeks; $w++){
            $newDate = date('Y-m-d', strtotime($t['date'] . " + $w weeks"));
            // Avoid duplicates
            $check = mysqli_query($conn, "SELECT id FROM flights WHERE flight_no='{$t['flight_no']}' AND date='$newDate'");
            if(mysqli_num_rows($check) == 0){
                $fn  = mysqli_real_escape_string($conn, $t['flight_no']);
                $dep = mysqli_real_escape_string($conn, $t['departure']);
                $dst = mysqli_real_escape_string($conn, $t['destination']);
                $prc = floatval($t['price']);
                mysqli_query($conn, "INSERT INTO flights (flight_no,departure,destination,date,price)
                    VALUES ('$fn','$dep','$dst','$newDate','$prc')");
                $generated++;
            }
        }
    }
    $success_msg = "Auto-generated $generated new flights for the next $weeks week(s)!";
}

// DELETE FLIGHT
if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);
    mysqli_query($conn, "DELETE FROM flights WHERE id=$id");
    header("Location: manageflight.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<title>Manage Flights | Ineit Airlines Admin</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<link rel="stylesheet" href="styles.css?v=8">
<style>
    .admin-container { max-width: 1100px; margin: 110px auto 50px; padding: 0 20px; }
    .page-title { color:#0a2540; font-size:2rem; font-weight:800; margin-bottom:5px; }
    .page-sub { color:#999; margin-bottom:30px; }
    .card { background:#fff; border-radius:15px; padding:30px; box-shadow:0 5px 20px rgba(0,0,0,0.07); margin-bottom:30px; border-top:4px solid #0a2540; }
    .card h3 { color:#0a2540; margin-bottom:20px; display:flex; align-items:center; gap:10px; }
    .form-grid { display:grid; grid-template-columns:repeat(auto-fit, minmax(200px,1fr)); gap:15px; }
    .form-grid input, .form-grid select { padding:12px; border:2px solid #e1e1e1; border-radius:10px; font-family:Poppins,sans-serif; font-size:.95rem; width:100%; box-sizing:border-box; }
    .form-grid input:focus, .form-grid select:focus { border-color:#0a2540; outline:none; }
    .btn-primary { background:#0a2540; color:#fff; padding:12px 30px; border:none; border-radius:50px; font-family:Poppins,sans-serif; font-size:1rem; font-weight:600; cursor:pointer; margin-top:15px; display:inline-flex; align-items:center; gap:8px; transition:all .3s; }
    .btn-primary:hover { background:#e53935; }
    .btn-auto { background:linear-gradient(135deg,#28a745,#20c997); }
    .btn-auto:hover { background:linear-gradient(135deg,#20c997,#28a745); }
    .success-msg { background:#f0fff4; border:2px solid #28a745; color:#28a745; padding:14px 20px; border-radius:10px; margin-bottom:20px; font-weight:600; }
    .flights-table { width:100%; border-collapse:collapse; font-size:.95rem; }
    .flights-table th { background:#0a2540; color:#fff; padding:12px 15px; text-align:left; }
    .flights-table td { padding:12px 15px; border-bottom:1px solid #eee; }
    .flights-table tr:hover td { background:#f8f9fa; }
    .delete-btn { color:#e53935; text-decoration:none; font-weight:600; }
    .delete-btn:hover { text-decoration:underline; }
    .auto-row { display:flex; align-items:center; gap:15px; flex-wrap:wrap; margin-top:10px; }
    .auto-row label { font-weight:600; color:#0a2540; }
    .auto-row select { padding:10px; border:2px solid #e1e1e1; border-radius:10px; font-family:Poppins,sans-serif; }
    .badge { display:inline-block; padding:3px 10px; border-radius:50px; font-size:.75rem; font-weight:700; }
    .badge-future { background:#e8f4fd; color:#0a2540; }
    .badge-past { background:#fce8e6; color:#e53935; }
</style>
</head>
<body>

<nav class="navbar">
    <div class="logo" style="display:flex;align-items:center;gap:10px;">
        <svg style="width:50px;height:50px;" viewBox="0 0 100 100">
            <path d="M15 75 Q45 85 85 40 Q55 40 15 75" fill="#e53935"/>
            <path d="M25 55 L90 25 L65 60 L55 50 Z" fill="#fff" opacity="0.9"/>
        </svg>
        <span style="color:#fff;font-weight:800;font-size:1.3rem;letter-spacing:2px;">ADMIN PANEL</span>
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

<div class="admin-container">

    <h1 class="page-title"> Flight Manager</h1>
    <p class="page-sub">Add individual flights or automatically generate recurring schedules  so you never have to add the same route twice!</p>

    <?php if(isset($success_msg)): ?>
    <div class="success-msg"><i class="fas fa-check-circle"></i> <?= $success_msg ?></div>
    <?php endif; ?>

    <!-- Auto-Generate Flights -->
    <div class="card" style="border-top-color:#28a745;">
        <h3><i class="fas fa-magic" style="color:#28a745;"></i> Auto-Schedule Recurring Flights</h3>
        <p style="color:#666;margin-bottom:10px;"><span class="notranslate">Ineit Airlines</span> will automatically duplicate all existing upcoming flights for the next N weeks, so you never have to re-add them manually!</p>
        <form method="POST">
            <div class="auto-row">
                <label>Repeat for next:</label>
                <select name="weeks">
                    <option value="1">1 week</option>
                    <option value="2" selected>2 weeks</option>
                    <option value="4">4 weeks</option>
                    <option value="8">8 weeks</option>
                    <option value="12">12 weeks</option>
                </select>
                <button type="submit" name="auto_generate" class="btn-primary btn-auto">
                    <i class="fas fa-magic"></i> Auto-Generate Flights
                </button>
            </div>
        </form>
    </div>

    <!-- Add Individual Flight -->
    <div class="card">
        <h3><i class="fas fa-plus-circle" style="color:#0a2540;"></i> Add Individual Flight</h3>
        <form method="POST">
            <div class="form-grid">
                <input type="text" name="flight_no" placeholder="Flight No (e.g. ET608)" required>
                <input type="text" name="departure"  placeholder="Departure City"   required>
                <input type="text" name="destination" placeholder="Destination City" required>
                <input type="date"   name="date"    min="<?= date('Y-m-d') ?>" required>
                <input type="number" name="price" placeholder="Price (ETB)" step="0.01" min="0" required>
            </div>
            <button type="submit" name="add" class="btn-primary">
                <i class="fas fa-plus"></i> Add Flight
            </button>
        </form>
    </div>

    <!-- Flight List -->
    <div class="card">
        <h3><i class="fas fa-list" style="color:#0a2540;"></i> All Flights</h3>
        <table class="flights-table">
            <tr>
                <th>ID</th><th>Flight No</th><th>Departure</th><th>Destination</th><th>Date</th><th>Price (ETB)</th><th>Status</th><th>Action</th>
            </tr>
            <?php
            $result = mysqli_query($conn, "SELECT * FROM flights ORDER BY date ASC");
            $today  = date('Y-m-d');
            while($row = mysqli_fetch_assoc($result)){
                $isPast  = $row['date'] < $today;
                $badge   = $isPast ? '<span class="badge badge-past">Past</span>' : '<span class="badge badge-future">Upcoming</span>';
                $rowStyle = $isPast ? 'opacity:.6;' : '';
                echo "<tr style='$rowStyle'>
                    <td>{$row['id']}</td>
                    <td><strong>{$row['flight_no']}</strong></td>
                    <td>{$row['departure']}</td>
                    <td>{$row['destination']}</td>
                    <td>{$row['date']}</td>
                    <td>".number_format($row['price'])."</td>
                    <td>$badge</td>
                    <td><a class='delete-btn' href='manageflight.php?delete={$row['id']}' onclick='return confirm(\"Cancel this flight?\")'>Cancel</a></td>
                </tr>";
            }
            ?>
        </table>
    </div>

</div>
<script src="theme.js"></script>
</body>
</html>









