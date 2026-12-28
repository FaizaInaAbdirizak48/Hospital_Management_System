
<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/response.php';
require_once __DIR__ . '/../../middleware/authorize.php';

header('Content-Type: application/json; charset=utf-8');

authorize(['Admin', 'Doctor', 'Receptionist', 'Nurse']);

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    jsonResponse(false, 'Method not allowed', null, 405);
}

$doctorId = filter_input(INPUT_GET, 'doctor_id', FILTER_VALIDATE_INT);

if (!$doctorId || $doctorId < 1) {
    jsonResponse(false, 'Valid doctor ID is required', null, 422);
}

try {

    $stmt = $conn->prepare(
        "SELECT doctor_id, first_name, last_name, gender,
                phone, email, specialization, department_id, status
         FROM doctors
         WHERE doctor_id = :doctor_id"
    );

    $stmt->execute(['doctor_id' => $doctorId]);

    $doctor = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$doctor) {
        jsonResponse(false, 'Doctor not found', null, 404);
    }

    jsonResponse(true, 'Doctor retrieved successfully', $doctor, 200);

} catch (PDOException $e) {

    error_log($e->getMessage());

    jsonResponse(false, 'Failed to retrieve doctor', null, 500);
}
