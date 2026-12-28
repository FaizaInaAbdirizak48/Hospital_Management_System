
<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/response.php';
require_once __DIR__ . '/../../middleware/authorize.php';

header('Content-Type: application/json; charset=utf-8');

authorize(['Admin', 'Doctor', 'Receptionist', 'Nurse']);

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    jsonResponse(false, 'Method not allowed', null, 405);
}

$patientId = filter_input(INPUT_GET, 'patient_id', FILTER_VALIDATE_INT);

if (!$patientId || $patientId < 1) {
    jsonResponse(false, 'Valid patient ID is required', null, 422);
}

try {

    $stmt = $conn->prepare(
        "SELECT patient_id, first_name, last_name,
                gender, date_of_birth, phone, email,
                address, blood_group, registration_date
         FROM patients
         WHERE patient_id = :patient_id"
    );

    $stmt->execute(['patient_id' => $patientId]);

    $patient = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$patient) {
        jsonResponse(false, 'Patient not found', null, 404);
    }

    jsonResponse(true, 'Patient retrieved successfully', $patient, 200);

} catch (PDOException $e) {

    error_log($e->getMessage());

    jsonResponse(false, 'Failed to retrieve patient', null, 500);
}
