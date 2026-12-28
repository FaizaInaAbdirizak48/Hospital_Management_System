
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
                doctor_id,
                first_name,
                last_name,
                gender,
                phone,
                email,
                specialization,
                department_id,
                status
            FROM doctors
            ORDER BY doctor_id DESC";

    $stmt = $conn->query($sql);

    $doctors = $stmt->fetchAll(PDO::FETCH_ASSOC);

    jsonResponse(
        true,
        'Doctors retrieved successfully',
        $doctors,
        200
    );

} catch (PDOException $e) {

    error_log($e->getMessage());

    jsonResponse(false, 'Failed to retrieve doctors', null, 500);
}
