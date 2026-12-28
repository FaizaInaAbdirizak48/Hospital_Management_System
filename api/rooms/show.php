
<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/response.php';
require_once __DIR__ . '/../../middleware/authorize.php';

authorize(['Admin', 'Receptionist', 'Nurse']);

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    jsonResponse(false, 'Method not allowed', null, 405);
}

$room_id = filter_input(INPUT_GET, 'room_id', FILTER_VALIDATE_INT);

if (!$room_id || $room_id < 1) {
    jsonResponse(false, 'Valid room_id is required', null, 422);
}

try {
    $stmt = $conn->prepare("
        SELECT room_id, room_number, room_type,
               price_per_day, status
        FROM rooms
        WHERE room_id = :room_id
    ");

    $stmt->execute([':room_id' => $room_id]);
    $room = $stmt->fetch();

    if (!$room) {
        jsonResponse(false, 'Room not found', null, 404);
    }

    jsonResponse(true, 'Room retrieved successfully', $room, 200);

} catch (PDOException $e) {
    error_log($e->getMessage());
    jsonResponse(false, 'Failed to retrieve room', null, 500);
}
