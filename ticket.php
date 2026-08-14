<?php
session_start();
include("db.php");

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
$passenger = htmlspecialchars($booking['passenger_name']);
$from = htmlspecialchars($booking['departure_city']);
$to = htmlspecialchars($booking['destination_city']);
$flight_no = htmlspecialchars($booking['flight_no'] ?? 'IN-105');
$date = htmlspecialchars($booking['departure_date']);
$class = htmlspecialchars(ucfirst($booking['travel_class']));
$seats = htmlspecialchars($booking['seats']);

// Mock some realistic ticket details
$gate = "G-" . rand(1, 25);
$boarding_time = "07:45 AM";
$departure_time = "08:30 AM";

?>
<!DOCTYPE html>
<html>
<head>
    <title>Flight Ticket - <?php echo $booking_ref; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: 'Poppins', sans-serif; background: #e0e5ec; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; }
        .ticket-wrapper { width: 850px; background: #fff; border-radius: 20px; box-shadow: 0 20px 50px rgba(0,0,0,0.15); display: flex; overflow: hidden; position: relative; margin: 40px; }
        .ticket-left { flex: 2; padding: 30px; background: #fff; position: relative; border-right: 2px dashed #ccc; }
        .ticket-right { flex: 1; background: #003580; color: #fff; padding: 30px; position: relative; display: flex; flex-direction: column; justify-content: space-between; }
        
        /* Cutouts */
        .ticket-wrapper::before, .ticket-wrapper::after { content: ''; position: absolute; width: 40px; height: 40px; background: #e0e5ec; border-radius: 50%; right: 263px; z-index: 10; }
        .ticket-wrapper::before { top: -20px; }
        .ticket-wrapper::after { bottom: -20px; }

        .airline-title { display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #f0f0f0; padding-bottom: 15px; margin-bottom: 20px; }
        .airline-title h1 { margin: 0; color: #003580; font-size: 1.8rem; display: flex; align-items: center; gap: 10px; }
        .airline-title .board-pass { font-weight: 600; color: #d9a05b; text-transform: uppercase; letter-spacing: 2px; }
        
        .route-info { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .city { text-align: center; }
        .city h2 { margin: 0; font-size: 2.5rem; color: #0a2540; font-weight: 700; }
        .city p { margin: 0; color: #666; font-size: 0.9rem; text-transform: uppercase; }
        .flight-icon { font-size: 2rem; color: #003580; }
        
        .details-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 15px; margin-bottom: 25px; }
        .detail-box { display: flex; flex-direction: column; }
        .detail-box span.label { font-size: 0.75rem; color: #888; text-transform: uppercase; margin-bottom: 3px; }
        .detail-box span.val { font-size: 1.1rem; color: #0a2540; font-weight: 600; }
        
        .barcode-area { margin-top: 20px; text-align: center; }
        .barcode { font-family: 'Libre Barcode 39', cursive, sans-serif; font-size: 3rem; color: #000; letter-spacing: 2px; }
        
        .right-header { font-size: 1.5rem; font-weight: 700; margin-bottom: 20px; text-transform: uppercase; letter-spacing: 1px; color: #d9a05b;}
        .right-row { margin-bottom: 15px; }
        .right-row span.label { display: block; font-size: 0.75rem; color: #a8b8d8; text-transform: uppercase; }
        .right-row span.val { display: block; font-size: 1.2rem; font-weight: 600; }
        
        .print-btn { position: absolute; top: 20px; right: 20px; background: #d9a05b; color: #fff; border: none; padding: 10px 20px; border-radius: 8px; cursor: pointer; font-family: 'Poppins', sans-serif; font-weight: 600; z-index: 100; }
        .print-btn:hover { background: #c28c4e; }
        
        @media print {
            body { background: white; margin: 0; padding: 0; display: block; }
            .ticket-wrapper { box-shadow: none; margin: 0; width: 100%; border: 1px solid #ccc; }
            .print-btn { display: none; }
            .ticket-wrapper::before, .ticket-wrapper::after { display: none; }
        }
        
        @import url('https://fonts.googleapis.com/css2?family=Libre+Barcode+39&display=swap');
    </style>
</head>
<body>

<button class="print-btn" onclick="window.print()"><i class="fas fa-print"></i> Print Ticket</button>

<div class="ticket-wrapper">
    <div class="ticket-left">
        <div class="airline-title">
            <h1><i class="fas fa-plane"></i> Ineit Airlines</h1>
            <div class="board-pass">Boarding Pass</div>
        </div>
        
        <div class="route-info">
            <div class="city">
                <h2><?php echo strtoupper(substr($from, 0, 3)); ?></h2>
                <p><?php echo $from; ?></p>
            </div>
            <div class="flight-icon"><i class="fas fa-plane"></i></div>
            <div class="city">
                <h2><?php echo strtoupper(substr($to, 0, 3)); ?></h2>
                <p><?php echo $to; ?></p>
            </div>
        </div>
        
        <div class="details-grid">
            <div class="detail-box">
                <span class="label">Passenger</span>
                <span class="val"><?php echo $passenger; ?></span>
            </div>
            <div class="detail-box">
                <span class="label">Flight</span>
                <span class="val"><?php echo $flight_no; ?></span>
            </div>
            <div class="detail-box">
                <span class="label">Date</span>
                <span class="val"><?php echo date('d M Y', strtotime($date)); ?></span>
            </div>
            <div class="detail-box">
                <span class="label">Class</span>
                <span class="val"><?php echo $class; ?></span>
            </div>
        </div>
        
        <div class="details-grid" style="grid-template-columns: repeat(3, 1fr);">
            <div class="detail-box">
                <span class="label">Gate</span>
                <span class="val"><?php echo $gate; ?></span>
            </div>
            <div class="detail-box">
                <span class="label">Boarding Time</span>
                <span class="val"><?php echo $boarding_time; ?></span>
            </div>
            <div class="detail-box">
                <span class="label">Seat(s)</span>
                <span class="val"><?php echo $seats; ?></span>
            </div>
        </div>
        
        <div class="barcode-area">
            <div class="barcode">*<?php echo $booking_ref; ?>*</div>
            <div style="font-size:0.8rem; color:#888; margin-top:5px;"><?php echo $booking_ref; ?></div>
        </div>
    </div>
    
    <div class="ticket-right">
        <div class="right-header">Boarding Pass</div>
        <div class="right-row">
            <span class="label">Passenger</span>
            <span class="val"><?php echo $passenger; ?></span>
        </div>
        <div class="right-row">
            <span class="label">From</span>
            <span class="val"><?php echo strtoupper(substr($from, 0, 3)); ?></span>
        </div>
        <div class="right-row">
            <span class="label">To</span>
            <span class="val"><?php echo strtoupper(substr($to, 0, 3)); ?></span>
        </div>
        <div style="display:flex; justify-content:space-between;">
            <div class="right-row">
                <span class="label">Flight</span>
                <span class="val"><?php echo $flight_no; ?></span>
            </div>
            <div class="right-row">
                <span class="label">Seat</span>
                <span class="val"><?php echo explode(',', $seats)[0]; ?></span>
            </div>
        </div>
        <div class="barcode" style="color:#fff; font-size:2.5rem; text-align:center; margin-top:auto;">*<?php echo $booking_ref; ?>*</div>
    </div>
</div>

<script src="theme.js"></script>
</body>
</html>
