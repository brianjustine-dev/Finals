<?php
header("Content-Type: application/json");

$servername = "localhost";
$username   = "root";
$password   = "";     
$dbname     = "flicks";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(["error" => "DB connection failed: " . $conn->connect_error]);
    exit();
}

$sql    = "SELECT name, booking_date, time_range, room, service
           FROM bookings
           ORDER BY booking_date, time_range";
$result = $conn->query($sql);

$bookings = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $bookings[] = $row;
    }
}

echo json_encode($bookings);
$conn->close();
