<?php
header("Content-Type: application/json");

$raw = file_get_contents("php://input");

$data = json_decode($raw, true);

error_log("[save_booking] RAW: $raw");
error_log("[save_booking] PARSED: " . print_r($data, true));

$required = ['name','booking_date','time_range','room','service'];
$missing  = [];

foreach ($required as $f) {
    if (! isset($data[$f]) || $data[$f] === '') {
        $missing[] = $f;
    }
}

if (!empty($missing)) {
    http_response_code(400);
    echo json_encode([
        "error"    => "Incomplete booking data",
        "missing"  => $missing,
        "received" => $data
    ]);
    exit();
}

if (
    empty($data['name']) ||
    empty($data['booking_date']) ||    
    empty($data['time_range']) ||
    empty($data['room']) ||
    empty($data['service'])
) {
    http_response_code(400);
    echo json_encode(["error" => "Incomplete booking data"]);
    exit();
}

$conn = new mysqli("localhost", "root", "", "flicks");
if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(["error" => "DB connection failed: " . $conn->connect_error]);
    exit();
}

$stmt = $conn->prepare(
    "INSERT INTO bookings
       (name, booking_date, time_range, room, service)
     VALUES
       (?, ?, ?, ?, ?)"
);
$stmt->bind_param(
    "sssss",
    $data['name'],
    $data['booking_date'],
    $data['time_range'],
    $data['room'],
    $data['service']
);

if (! $stmt->execute()) {
    http_response_code(500);
    echo json_encode(["error" => "DB insert failed: " . $stmt->error]);
    exit();
}

echo json_encode(["success" => true]);
