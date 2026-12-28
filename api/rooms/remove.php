
<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/response.php';
require_once __DIR__ . '/../../middleware/authenticate.php';
require_once __DIR__ . '/../../middleware/authorize.php';

// Only administrators can delete rooms
authorize(['Admin']);

// Check request method
if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {
    jsonResponse(false, 'Method not allowed', null, 405);
}

// Get and validate room ID
$room_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$room_id || $room_id <= 0) {
    jsonResponse(false, 'Valid room ID is required', null, 400);
}

try {

    // Delete using the correct primary key
    $stmt = $conn->prepare(
        "DELETE FROM rooms WHERE room_id = ?"
    );

    $stmt->execute([$room_id]);

    if ($stmt->rowCount() === 0) {
        jsonResponse(false, 'Room not found', null, 404);
    }

    jsonResponse(
        true,
        'Room deleted successfully',
        null,
        200
    );

} catch (PDOException $e) {

    if ($e->getCode() === '23000') {
        jsonResponse(
            false,
            'Cannot delete room because it is linked to another record.',
            null,
            409
        );
    }

    error_log($e->getMessage());

    jsonResponse(false, 'Database error', null, 500);
}
