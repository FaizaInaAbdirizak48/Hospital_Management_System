
<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/response.php';
require_once __DIR__ . '/../../middleware/authorize.php';

header('Content-Type: application/json; charset=utf-8');

authorize(['Admin']);

if ($_SERVER['REQUEST_METHOD'] !== 'PUT') {
    jsonResponse(false, 'Method not allowed', null, 405);
}

$input = json_decode(file_get_contents('php://input'), true);

if (!is_array($input)) {
    jsonResponse(false, 'Invalid JSON request', null, 400);
}

$id = filter_var($input['department_id'] ?? null, FILTER_VALIDATE_INT);
$name = trim($input['department_name'] ?? '');
$description = trim($input['description'] ?? '');

if (!$id || $id < 1 || $name === '') {
    jsonResponse(false, 'Valid ID and department name are required', null, 422);
}

if (strlen($name) > 100 || strlen($description) > 255) {
    jsonResponse(false, 'Field length exceeded', null, 422);
}

try {

    $check = $conn->prepare(
        "SELECT department_id FROM departments
         WHERE department_id = :id"
    );

    $check->execute(['id' => $id]);

    if (!$check->fetch()) {
        jsonResponse(false, 'Department not found', null, 404);
    }

    $duplicate = $conn->prepare(
        "SELECT department_id FROM departments
         WHERE department_name = :name
         AND department_id != :id"
    );

    $duplicate->execute([
        'name' => $name,
        'id' => $id
    ]);

    if ($duplicate->fetch()) {
        jsonResponse(false, 'Department name already exists', null, 409);
    }

    $stmt = $conn->prepare(
        "UPDATE departments
         SET department_name = :name,
             description = :description
         WHERE department_id = :id"
    );

    $stmt->execute([
        'name' => $name,
        'description' => $description === '' ? null : $description,
        'id' => $id
    ]);

    jsonResponse(true, 'Department updated successfully', [
        'department_id' => $id
    ], 200);

} catch (PDOException $e) {

    error_log($e->getMessage());

    jsonResponse(false, 'Failed to update department', null, 500);
}
