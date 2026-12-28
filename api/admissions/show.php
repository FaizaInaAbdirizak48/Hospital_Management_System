
<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/response.php';
require_once __DIR__ . '/../../middleware/authenticate.php';
require_once __DIR__ . '/../../middleware/authorize.php';

// Only administrators can access this endpoint
authorize(['Admin']);

// Check request method
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    jsonResponse(false, 'Method not allowed', null, 405);
}

// Validate admission ID
$admission_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$admission_id || $admission_id <= 0) {
    jsonResponse(false, 'Valid admission ID is required', null, 400);
}

try {

    // Find one admission
    $stmt = $conn->prepare(
        "SELECT * FROM admissions WHERE admission_id = ?"
    );

    $stmt->execute([$admission_id]);

    $admission = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$admission) {
        jsonResponse(false, 'Admission not found', null, 404);
    }

    jsonResponse(
        true,
        'Admission retrieved successfully',
        $admission,
        200
    );

} catch (PDOException $e) {

    error_log($e->getMessage());

    jsonResponse(false, 'Database error', null, 500);
}
