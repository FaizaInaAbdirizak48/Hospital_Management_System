
<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/response.php';
require_once __DIR__ . '/../../middleware/authenticate.php';
require_once __DIR__ . '/../../middleware/authorize.php';

authorize(['Admin']);

if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {
    jsonResponse(false, 'Method not allowed', null, 405);
}

$admission_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$admission_id || $admission_id <= 0) {
    jsonResponse(false, 'Valid admission ID is required', null, 400);
}

try {

    $conn->beginTransaction();

    // Find admission and its room
    $check = $conn->prepare(
        "SELECT admission_id, room_id
         FROM admissions
         WHERE admission_id = ?"
    );

    $check->execute([$admission_id]);
    $admission = $check->fetch(PDO::FETCH_ASSOC);

    if (!$admission) {
        $conn->rollBack();
        jsonResponse(false, 'Admission not found', null, 404);
    }

    // Delete admission
    $stmt = $conn->prepare(
        "DELETE FROM admissions WHERE admission_id = ?"
    );

    $stmt->execute([$admission_id]);

    // Check whether another active admission uses this room
    $active = $conn->prepare(
        "SELECT COUNT(*)
         FROM admissions
         WHERE room_id = ? AND status = 'Admitted'"
    );

    $active->execute([$admission['room_id']]);

    $activeCount = (int) $active->fetchColumn();

    // Release room only if no active admissions remain
    if ($activeCount === 0) {
        $room = $conn->prepare(
            "UPDATE rooms
             SET status = 'Available'
             WHERE room_id = ? AND status = 'Occupied'"
        );

        $room->execute([$admission['room_id']]);
    }

    $conn->commit();

    jsonResponse(
        true,
        'Admission deleted successfully',
        null,
        200
    );

} catch (PDOException $e) {

    if ($conn->inTransaction()) {
        $conn->rollBack();
    }

    error_log($e->getMessage());

    if ($e->getCode() === '23000') {
        jsonResponse(false, 'Cannot delete admission because it is linked to another record', null, 409);
    }

    jsonResponse(false, 'Database error', null, 500);
}
