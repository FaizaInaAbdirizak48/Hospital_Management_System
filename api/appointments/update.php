
<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/response.php';
require_once __DIR__ . '/../../middleware/authorize.php';

header('Content-Type: application/json; charset=utf-8');

authorize(['Admin', 'Receptionist']);

if ($_SERVER['REQUEST_METHOD'] !== 'PUT') {
    jsonResponse(false, 'Method not allowed', null, 405);
}

$input = json_decode(file_get_contents('php://input'), true);

if (!is_array($input)) {
    jsonResponse(false, 'Invalid JSON request', null, 400);
}

$id = filter_var($input['appointment_id'] ?? null, FILTER_VALIDATE_INT);
$patientId = filter_var($input['patient_id'] ?? null, FILTER_VALIDATE_INT);
$doctorId = filter_var($input['doctor_id'] ?? null, FILTER_VALIDATE_INT);

$date = trim($input['appointment_date'] ?? '');
$time = trim($input['appointment_time'] ?? '');
$reason = trim($input['reason'] ?? '');
$status = trim($input['status'] ?? '');

if (!$id || !$patientId || !$doctorId || $date === '' || $time === '') {
    jsonResponse(false, 'Required fields are missing', null, 422);
}

$allowedStatuses = ['Pending', 'Approved', 'Completed', 'Cancelled'];

if (!in_array($status, $allowedStatuses, true)) {
    jsonResponse(false, 'Invalid appointment status', null, 422);
}

$dateObject = DateTime::createFromFormat('!Y-m-d', $date);

if (!$dateObject || $dateObject->format('Y-m-d') !== $date) {
    jsonResponse(false, 'Invalid appointment date', null, 422);
}

$timeObject = DateTime::createFromFormat('!H:i', $time);

if (!$timeObject || $timeObject->format('H:i') !== $time) {
    jsonResponse(false, 'Invalid appointment time', null, 422);
}

if (strlen($reason) > 255) {
    jsonResponse(false, 'Reason must not exceed 255 characters', null, 422);
}

try {

    // Check appointment
    $check = $conn->prepare(
        "SELECT appointment_id FROM appointments
         WHERE appointment_id = :id"
    );

    $check->execute(['id' => $id]);

    if (!$check->fetch()) {
        jsonResponse(false, 'Appointment not found', null, 404);
    }

    // Check patient
    $patientCheck = $conn->prepare(
        "SELECT patient_id FROM patients WHERE patient_id = :id"
    );

    $patientCheck->execute(['id' => $patientId]);

    if (!$patientCheck->fetch()) {
        jsonResponse(false, 'Patient not found', null, 404);
    }

    // Check active doctor
    $doctorCheck = $conn->prepare(
        "SELECT doctor_id FROM doctors
         WHERE doctor_id = :id AND status = 'Active'"
    );

    $doctorCheck->execute(['id' => $doctorId]);

    if (!$doctorCheck->fetch()) {
        jsonResponse(false, 'Active doctor not found', null, 404);
    }

    // Update appointment
    $sql = "UPDATE appointments SET
                patient_id = :patient_id,
                doctor_id = :doctor_id,
                appointment_date = :appointment_date,
                appointment_time = :appointment_time,
                reason = :reason,
                status = :status
            WHERE appointment_id = :appointment_id";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        'patient_id' => $patientId,
        'doctor_id' => $doctorId,
        'appointment_date' => $date,
        'appointment_time' => $time,
        'reason' => $reason === '' ? null : $reason,
        'status' => $status,
        'appointment_id' => $id
    ]);

    jsonResponse(true, 'Appointment updated successfully', [
        'appointment_id' => $id,
        'status' => $status
    ], 200);

} catch (PDOException $e) {

    error_log($e->getMessage());

    jsonResponse(false, 'Failed to update appointment', null, 500);
}
