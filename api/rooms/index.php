
<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/response.php';
require_once __DIR__ . '/../../middleware/authorize.php';

authorize(['Admin', 'Receptionist', 'Nurse']);

try {
    $stmt = $conn->query("
        SELECT room_id, room_number, room_type,
               price_per_day, status
        FROM rooms
        ORDER BY room_id DESC
    ");

    $rooms = $stmt->fetchAll();

    jsonResponse(true, 'Rooms retrieved successfully', $rooms, 200);

} catch (PDOException $e) {
    error_log($e->getMessage());
    jsonResponse(false, 'Failed to retrieve rooms', null, 500);
}
