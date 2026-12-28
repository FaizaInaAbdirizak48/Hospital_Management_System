
<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/response.php';
require_once __DIR__ . '/../../middleware/authorize.php';

header('Content-Type: application/json; charset=utf-8');

// Only administrators can delete doctors
authorize(['Admin']);

if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {
    jsonResponse(false, 'Method not allowed', null, 405);
}

$input = json_decode(file_get_contents('php://input'), true);

if (!is_array($input)) {
    jsonResponse(false, 'Invalid JSON request', null, 400);
}

$doctorId = filter_var(
    $input['doctor_id'] ?? null,
    FILTER_VALIDATE_INT
);

if (!$doctorId || $doctorId < 1) {
    jsonResponse(false, 'Valid doctor ID is required', null, 422);
}

try {

    $check = $conn->prepare(
        "SELECT doctor_id FROM doctors WHERE doctor_id = :id"
    );

    $check->execute(['id' => $doctorId]);

    if (!$check->fetch()) {
        jsonResponse(false, 'Doctor not found', null, 404);
    }

    $stmt = $conn->prepare(
        "DELETE FROM doctors WHERE doctor_id = :id"
    );

    $stmt->execute(['id' => $doctorId]);

    jsonResponse(true, 'Doctor deleted successfully', [
        'doctor_id' => $doctorId
    ], 200);

} catch (PDOException $e) {

    error_log($e->getMessage());

    jsonResponse(false, 'Failed to delete doctor', null, 500);
}
