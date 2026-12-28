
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

    $stmt = $conn->query(
        "SELECT department_id, department_name, description
         FROM departments
         ORDER BY department_id DESC"
    );

    $departments = $stmt->fetchAll(PDO::FETCH_ASSOC);

    jsonResponse(
        true,
        'Departments retrieved successfully',
        $departments,
        200
    );

} catch (PDOException $e) {

    error_log($e->getMessage());

    jsonResponse(false, 'Failed to retrieve departments', null, 500);
}
