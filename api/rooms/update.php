
<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/response.php';
require_once __DIR__ . '/../../middleware/authorize.php';

authorize(['Admin']);

if ($_SERVER['REQUEST_METHOD'] !== 'PUT') {
    jsonResponse(false, 'Method not allowed', null, 405);
}

$data = json_decode(file_get_contents("php://input"), true);

if (!is_array($data)) {
    jsonResponse(false, 'Invalid JSON body', null, 400);
}

$room_id = filter_var($data['room_id'] ?? null, FILTER_VALIDATE_INT);
$room_number = trim($data['room_number'] ?? '');
$room_type = trim($data['room_type'] ?? '');
$price_per_day = $data['price_per_day'] ?? null;
$status = $data['status'] ?? 'Available';

$allowed_statuses = ['Available', 'Occupied', 'Maintenance'];

if (!$room_id || $room_id < 1) {
    jsonResponse(false, 'Valid room_id is required', null, 422);
}

if ($room_number === '' || $room_type === '' || $price_per_day === null) {
    jsonResponse(false, 'All fields are required', null, 422);
}

if (!is_numeric($price_per_day) || $price_per_day < 0) {
    jsonResponse(false, 'Invalid price per day', null, 422);
}

if (strlen($room_number) > 20 || strlen($room_type) > 50) {
    jsonResponse(false, 'Room number or room type is too long', null, 422);
}

if (!in_array($status, $allowed_statuses, true)) {
    jsonResponse(false, 'Invalid room status', null, 422);
}

try {
    // Check whether room exists
    $check = $conn->prepare(
        "SELECT room_id FROM rooms WHERE room_id = :room_id"
    );
    $check->execute([':room_id' => $room_id]);

    if (!$check->fetch()) {
        jsonResponse(false, 'Room not found', null, 404);
    }

    // Check duplicate room number, excluding current room
    $duplicate = $conn->prepare("
        SELECT room_id
        FROM rooms
        WHERE room_number = :room_number
        AND room_id != :room_id
    ");

    $duplicate->execute([
        ':room_number' => $room_number,
        ':room_id' => $room_id
    ]);

    if ($duplicate->fetch()) {
        jsonResponse(false, 'Room number already belongs to another room', null, 409);
    }

    // Update room
    $stmt = $conn->prepare("
        UPDATE rooms
        SET room_number = :room_number,
            room_type = :room_type,
            price_per_day = :price_per_day,
            status = :status
        WHERE room_id = :room_id
    ");

    $stmt->execute([
        ':room_number' => $room_number,
        ':room_type' => $room_type,
        ':price_per_day' => $price_per_day,
        ':status' => $status,
        ':room_id' => $room_id
    ]);

    jsonResponse(true, 'Room updated successfully', null, 200);

} catch (PDOException $e) {
    error_log($e->getMessage());
    jsonResponse(false, 'Failed to update room', null, 500);
}
