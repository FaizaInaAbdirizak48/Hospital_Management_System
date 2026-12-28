
<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/response.php';
require_once __DIR__ . '/../../middleware/authorize.php';

header('Content-Type: application/json; charset=utf-8');

// Allow authorized hospital staff
authorize(['Admin', 'Doctor', 'Receptionist', 'Nurse']);

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    jsonResponse(false, 'Method not allowed', null, 405);
}

try {

    $sql = "SELECT patient_id, first_name, last_name,
                   gender, date_of_birth, phone, email,
                   address, blood_group, registration_date
            FROM patients
            ORDER BY patient_id DESC";

    $stmt = $conn->query($sql);
    $patients = $stmt->fetchAll(PDO::FETCH_ASSOC);

    jsonResponse(
        true,
        'Patients retrieved successfully',
        $patients,
        200
    );

} catch (PDOException $e) {

    error_log($e->getMessage());

    jsonResponse(false, 'Failed to retrieve patients', null, 500);
}
