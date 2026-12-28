
<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/response.php';
require_once __DIR__ . '/../../middleware/authorize.php';

header('Content-Type: application/json; charset=utf-8');

authorize(['Admin', 'Doctor', 'Receptionist', 'Nurse']);

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    jsonResponse(false, 'Method not allowed', null, 405);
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
            ORDER BY a.appointment_date DESC, a.appointment_time DESC";

    $stmt = $conn->query($sql);

    $appointments = $stmt->fetchAll(PDO::FETCH_ASSOC);

    jsonResponse(
        true,
        'Appointments retrieved successfully',
        $appointments,
        200
    );

} catch (PDOException $e) {

    error_log($e->getMessage());

    jsonResponse(false, 'Failed to retrieve appointments', null, 500);
}
