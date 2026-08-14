<?php
$data = json_encode(['booking_ref'=>'REF123', 'passenger_name'=>'John', 'flight_no'=>'IA123', 'departure_city'=>'ADD', 'destination_city'=>'DXB', 'departure_date'=>'2026-06-10', 'return_date'=>'', 'seats'=>'1A', 'travel_class'=>'economy', 'total_price'=>299]);
$ctx = stream_context_create(['http' => ['method' => 'POST', 'header' => 'Content-Type: application/json', 'content' => $data]]);
echo file_get_contents('http://localhost/redu/process_booking.php', false, $ctx);
?>
