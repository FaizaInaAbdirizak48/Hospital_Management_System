
<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/response.php';
require_once __DIR__ . '/../../middleware/authorize.php';

header('Content-Type: application/json; charset=utf-8');

// Only Admin can delete patient records
authorize(['Admin']);

if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {
    jsonResponse(false, 'Method not allowed', null, 405);
}

$input = json_decode(file_get_contents('php://input'), true);

if (!is_array($input)) {
    jsonResponse(false, 'Invalid JSON request', null, 400);
}

$patientId = filter_var(
    $input['patient_id'] ?? null,
    FILTER_VALIDATE_INT
);

if (!$patientId || $patientId < 1) {
    jsonResponse(false, 'Valid patient ID is required', null, 422);
}

try {

    $check = $conn->prepare(
        "SELECT patient_id FROM patients WHERE patient_id = :id"
    );

    $check->execute(['id' => $patientId]);

    if (!$check->fetch()) {
        jsonResponse(false, 'Patient not found', null, 404);
    }

    $stmt = $conn->prepare(
        "DELETE FROM patients WHERE patient_id = :id"
    );

    $stmt->execute(['id' => $patientId]);

    jsonResponse(
        true,
        'Patient deleted successfully',
        ['patient_id' => $patientId],
        200
    );

} catch (PDOException $e) {

    error_log($e->getMessage());

    jsonResponse(false, 'Failed to delete patient', null, 500);
}

