<?php
session_start();
include("db.php");

// Check if admin is logged in (optional, but good for security as we linked it from admin)
$from_admin = isset($_SESSION['admin']);

if(!isset($_GET['id'])){
    die("Invalid request");
}

$id = intval($_GET['id']);
$query = "SELECT * FROM reservations WHERE id=$id";
$result = mysqli_query($conn, $query);

if(mysqli_num_rows($result) === 0){
    die("Booking not found");
}

$booking = mysqli_fetch_assoc($result);

$booking_ref = htmlspecialchars($booking['booking_ref'] ?? $booking['id']);
$date_issued = date('F j, Y');
$passenger = htmlspecialchars($booking['passenger_name']);
$route = htmlspecialchars($booking['departure_city']) . " &rarr; " . htmlspecialchars($booking['destination_city']);
$flight_no = htmlspecialchars($booking['flight_no'] ?? 'N/A');
$total = number_format($booking['total_price'], 2);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Payment Receipt - <?php echo $booking_ref; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:'Poppins', sans-serif; background:#f4f7fc; display:flex; justify-content:center; align-items:flex-start; padding:40px; min-height:100vh; }
        .receipt { width:600px; background:white; border-radius:15px; overflow:hidden; box-shadow:0 15px 40px rgba(0,0,0,0.1); }
        .header { background:#f8f9fa; padding:30px; text-align:center; border-bottom:2px dashed #ddd; }
        .header h1 { color:#003580; font-size:1.8rem; margin-bottom:5px; }
        .header p { color:#666; }
        .body { padding:40px; }
        .row { display:flex; justify-content:space-between; margin-bottom:15px; padding-bottom:15px; border-bottom:1px solid #eee; }
        .row:last-child { border-bottom:none; }
        .label { color:#666; font-weight:600; }
        .val { color:#0a2540; font-weight:700; text-align:right; }
        .total-row { display:flex; justify-content:space-between; margin-top:20px; padding-top:20px; border-top:2px solid #003580; font-size:1.4rem; font-weight:700; color:#28a745; }
        .footer { background:#f8f9fa; padding:20px; text-align:center; color:#666; font-size:0.9rem; }
        .print-btn { display:block; margin:30px auto 0; padding:12px 40px; background:#28a745; color:white; border:none; border-radius:50px; font-size:1rem; cursor:pointer; font-family:'Poppins'; transition: background 0.3s; }
        .print-btn:hover { background:#218838; }
        @media print { .print-btn { display:none; } body { background:white; padding:0; } .receipt { box-shadow:none; } }
    </style>
</head>
<body>

<div class="receipt">
    <div class="header">
        <h1><span class="notranslate">Ineit Airlines</span></h1>
        <p>Payment Receipt</p>
    </div>
    <div class="body">
        <div class="row"><span class="label">Receipt No:</span><span class="val">REC-<?php echo $booking_ref; ?></span></div>
        <div class="row"><span class="label">Date Issued:</span><span class="val"><?php echo $date_issued; ?></span></div>
        <div class="row"><span class="label">Booking Ref:</span><span class="val"><?php echo $booking_ref; ?></span></div>
        <div class="row"><span class="label">Flight No:</span><span class="val"><?php echo $flight_no; ?></span></div>
        <div class="row"><span class="label">Passenger(s):</span><span class="val"><?php echo $passenger; ?></span></div>
        <div class="row"><span class="label">Flight Route:</span><span class="val"><?php echo $route; ?></span></div>
        <div class="row"><span class="label">Flight Status:</span>
            <span class="val" style="color:<?php echo (isset($booking['status']) && $booking['status'] == 'Cancelled') ? '#dc3545' : '#28a745'; ?>;">
                <?php echo htmlspecialchars($booking['status'] ?? 'Confirmed'); ?>
            </span>
        </div>
        <div class="row"><span class="label">Payment Status:</span><span class="val" style="color:#28a745;">PAID</span></div>
        <div class="total-row"><span>Total Amount:</span><span>$<?php echo $total; ?></span></div>
    </div>
    <div class="footer">
        Thank you for choosing <span class="notranslate">Ineit Airlines</span>!<br>
        This is a computer generated receipt.
    </div>
</div>

<button class="print-btn" onclick="window.print()"> Print Receipt</button>

<script src="theme.js"></script>
</body>
</html>




