
<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/response.php';
require_once __DIR__ . '/../../middleware/authorize.php';

authorize(['Admin']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(false, 'Method not allowed', null, 405);
}

$data = json_decode(file_get_contents("php://input"), true);

if (!is_array($data)) {
    jsonResponse(false, 'Invalid JSON body', null, 400);
}

$room_number = trim($data['room_number'] ?? '');
$room_type = trim($data['room_type'] ?? '');
$price_per_day = $data['price_per_day'] ?? null;

if ($room_number === '' || $room_type === '' || $price_per_day === null) {
    jsonResponse(false, 'All fields are required', null, 422);
}

if (!is_numeric($price_per_day) || $price_per_day < 0) {
    jsonResponse(false, 'Price must be a valid non-negative number', null, 422);
}

if (strlen($room_number) > 20 || strlen($room_type) > 50) {
    jsonResponse(false, 'Room number or room type is too long', null, 422);
}

try {
    $stmt = $conn->prepare("
        INSERT INTO rooms (room_number, room_type, price_per_day)
        VALUES (:room_number, :room_type, :price_per_day)
    ");

    $stmt->execute([
        ':room_number' => $room_number,
        ':room_type' => $room_type,
        ':price_per_day' => $price_per_day
    ]);

    jsonResponse(true, 'Room created successfully', [
        'room_id' => $conn->lastInsertId()
    ], 201);

} catch (PDOException $e) {
    if ($e->getCode() === '23000') {
        jsonResponse(false, 'Room number already exists', null, 409);
    }

    error_log($e->getMessage());
    jsonResponse(false, 'Failed to create room', null, 500);
}
