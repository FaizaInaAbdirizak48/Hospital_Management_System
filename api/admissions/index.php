
<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/response.php';
require_once __DIR__ . '/../../middleware/authenticate.php';
require_once __DIR__ . '/../../middleware/authorize.php';

// Allow authorized hospital staff
authorize(['Admin']);

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    jsonResponse(false, 'Method not allowed', null, 405);
}

try {

    // Get all admissions
    $stmt = $conn->prepare(
        "SELECT * FROM admissions ORDER BY admission_id DESC"
    );

    $stmt->execute();

    $admissions = $stmt->fetchAll(PDO::FETCH_ASSOC);

    jsonResponse(
        true,
        'Admissions retrieved successfully',
        $admissions,
        200
    );

} catch (PDOException $e) {

    error_log($e->getMessage());

    jsonResponse(false, 'Database error', null, 500);
}
