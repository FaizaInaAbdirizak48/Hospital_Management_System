
<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/response.php';
require_once __DIR__ . '/../../middleware/authorize.php';

header('Content-Type: application/json; charset=utf-8');

authorize(['Admin']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(false, 'Method not allowed', null, 405);
}

$input = json_decode(file_get_contents('php://input'), true);

if (!is_array($input)) {
    jsonResponse(false, 'Invalid JSON request', null, 400);
}

$name = trim($input['department_name'] ?? '');
$description = trim($input['description'] ?? '');

if ($name === '') {
    jsonResponse(false, 'Department name is required', null, 422);
}

if (strlen($name) > 100 || strlen($description) > 255) {
    jsonResponse(false, 'Field length exceeded', null, 422);
}

try {

    $check = $conn->prepare(
        "SELECT department_id FROM departments
         WHERE department_name = :name"
    );

    $check->execute(['name' => $name]);

    if ($check->fetch()) {
        jsonResponse(false, 'Department already exists', null, 409);
    }

    $stmt = $conn->prepare(
        "INSERT INTO departments (department_name, description)
         VALUES (:name, :description)"
    );

    $stmt->execute([
        'name' => $name,
        'description' => $description === '' ? null : $description
    ]);

    jsonResponse(true, 'Department created successfully', [
        'department_id' => $conn->lastInsertId(),
        'department_name' => $name
    ], 201);

} catch (PDOException $e) {

    error_log($e->getMessage());

    jsonResponse(false, 'Failed to create department', null, 500);
}
