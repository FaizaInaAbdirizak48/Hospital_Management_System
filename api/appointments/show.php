
<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/response.php';
require_once __DIR__ . '/../../middleware/authorize.php';

header('Content-Type: application/json; charset=utf-8');

authorize(['Admin', 'Doctor', 'Receptionist', 'Nurse']);

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    jsonResponse(false, 'Method not allowed', null, 405);
}

$id = filter_input(INPUT_GET, 'appointment_id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    jsonResponse(false, 'Valid appointment ID is required', null, 422);
}

try {

    $sql = "SELECT
                a.appointment_id,
                a.patient_id,
                CONCAT(p.first_name, ' ', p.last_name) AS patient_name,
                a.doctor_id,
                CONCAT(d.first_name, ' ', d.last_name) AS doctor_name,
                a.appointment_date,
                a.appointment_time,
                a.reason,
                a.status
            FROM appointments a
            INNER JOIN patients p ON a.patient_id = p.patient_id
            INNER JOIN doctors d ON a.doctor_id = d.doctor_id
            WHERE a.appointment_id = :id";

    $stmt = $conn->prepare($sql);
    $stmt->execute(['id' => $id]);

    $appointment = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$appointment) {
        jsonResponse(false, 'Appointment not found', null, 404);
    }

    jsonResponse(
        true,
        'Appointment retrieved successfully',
        $appointment,
        200
    );

} catch (PDOException $e) {

    error_log($e->getMessage());

    jsonResponse(false, 'Failed to retrieve appointment', null, 500);
}
