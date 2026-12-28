
<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/response.php';
require_once __DIR__ . '/../../middleware/authorize.php';

header('Content-Type: application/json; charset=utf-8');

authorize(['Admin']);

if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {
    jsonResponse(false, 'Method not allowed', null, 405);
}

$input = json_decode(file_get_contents('php://input'), true);

if (!is_array($input)) {
    jsonResponse(false, 'Invalid JSON request', null, 400);
}

$id = filter_var($input['department_id'] ?? null, FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    jsonResponse(false, 'Valid department ID is required', null, 422);
}

try {

    $check = $conn->prepare(
        "SELECT department_id FROM departments WHERE department_id = :id"
    );

    $check->execute(['id' => $id]);

    if (!$check->fetch()) {
        jsonResponse(false, 'Department not found', null, 404);
    }

    $stmt = $conn->prepare(
        "DELETE FROM departments WHERE department_id = :id"
    );

    $stmt->execute(['id' => $id]);

    jsonResponse(true, 'Department deleted successfully', [
        'department_id' => $id
    ], 200);

} catch (PDOException $e) {

    error_log($e->getMessage());

    if ($e->getCode() === '23000') {
        jsonResponse(
            false,
            'Cannot delete department because it is being used by other records',
            null,
            409
        );
    }

    jsonResponse(false, 'Failed to delete department', null, 500);
}
