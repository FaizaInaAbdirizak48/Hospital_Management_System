
<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/response.php';
require_once __DIR__ . '/../../middleware/authorize.php';

header('Content-Type: application/json; charset=utf-8');

authorize(['Admin', 'Doctor', 'Receptionist', 'Nurse']);

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    jsonResponse(false, 'Method not allowed', null, 405);
}

$id = filter_input(INPUT_GET, 'department_id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    jsonResponse(false, 'Valid department ID is required', null, 422);
}

try {

    $stmt = $conn->prepare(
        "SELECT department_id, department_name, description
         FROM departments
         WHERE department_id = :id"
    );

    $stmt->execute(['id' => $id]);

    $department = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$department) {
        jsonResponse(false, 'Department not found', null, 404);
    }

    jsonResponse(true, 'Department retrieved successfully', $department, 200);

} catch (PDOException $e) {

    error_log($e->getMessage());

    jsonResponse(false, 'Failed to retrieve department', null, 500);
}
