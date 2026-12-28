
<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/response.php';
require_once __DIR__ . '/../../middleware/authorize.php';

header('Content-Type: application/json; charset=utf-8');

authorize(['Admin', 'Receptionist']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(false, 'Method not allowed', null, 405);
}

// Read JSON input
$input = json_decode(file_get_contents('php://input'), true);

if (!is_array($input)) {
    jsonResponse(false, 'Invalid JSON request', null, 400);
}

// Get input values
$patientId = filter_var(
    $input['patient_id'] ?? null,
    FILTER_VALIDATE_INT
);

$doctorId = filter_var(
    $input['doctor_id'] ?? null,
    FILTER_VALIDATE_INT
);

$date = trim($input['appointment_date'] ?? '');
$time = trim($input['appointment_time'] ?? '');
$reason = trim($input['reason'] ?? '');

// Validate required fields
if (!$patientId || !$doctorId || $date === '' || $time === '') {
    jsonResponse(false, 'All required fields must be provided', null, 422);
}

// Validate date
$dateObject = DateTime::createFromFormat('!Y-m-d', $date);

if (!$dateObject || $dateObject->format('Y-m-d') !== $date) {
    jsonResponse(false, 'Invalid appointment date. Use YYYY-MM-DD', null, 422);
}

// Validate time
$timeObject = DateTime::createFromFormat('!H:i', $time);

if (!$timeObject || $timeObject->format('H:i') !== $time) {
    jsonResponse(false, 'Invalid appointment time. Use HH:MM', null, 422);
}

// Validate reason length
if (strlen($reason) > 255) {
    jsonResponse(false, 'Reason must not exceed 255 characters', null, 422);
}

try {

    // Check whether patient exists
    $patientCheck = $conn->prepare(
        "SELECT patient_id FROM patients WHERE patient_id = :id"
    );

    $patientCheck->execute(['id' => $patientId]);

    if (!$patientCheck->fetch()) {
        jsonResponse(false, 'Patient not found', null, 404);
    }

    // Check whether doctor exists
    $doctorCheck = $conn->prepare(
        "SELECT doctor_id FROM doctors
         WHERE doctor_id = :id AND status = 'Active'"
    );

    $doctorCheck->execute(['id' => $doctorId]);

    if (!$doctorCheck->fetch()) {
        jsonResponse(false, 'Active doctor not found', null, 404);
    }

    // Create appointment
    $sql = "INSERT INTO appointments
            (patient_id, doctor_id, appointment_date,
             appointment_time, reason, status)
            VALUES
            (:patient_id, :doctor_id, :appointment_date,
             :appointment_time, :reason, 'Pending')";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        'patient_id' => $patientId,
        'doctor_id' => $doctorId,
        'appointment_date' => $date,
        'appointment_time' => $time,
        'reason' => $reason === '' ? null : $reason
    ]);

    jsonResponse(true, 'Appointment created successfully', [
        'appointment_id' => $conn->lastInsertId(),
        'patient_id' => $patientId,
        'doctor_id' => $doctorId,
        'appointment_date' => $date,
        'appointment_time' => $time,
        'status' => 'Pending'
    ], 201);

} catch (PDOException $e) {

    error_log($e->getMessage());

    jsonResponse(false, 'Failed to create appointment', null, 500);
}
