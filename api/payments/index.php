
<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/response.php';
require_once __DIR__ . '/../../middleware/authenticate.php';
require_once __DIR__ . '/../../middleware/authorize.php';

authorize(['Admin']);

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    jsonResponse(false, 'Method not allowed', null, 405);
}

try {

    $stmt = $conn->prepare(
        "SELECT * FROM payments ORDER BY payment_id DESC"
    );

    $stmt->execute();

    $payments = $stmt->fetchAll(PDO::FETCH_ASSOC);

    jsonResponse(
        true,
        'Payments retrieved successfully',
        $payments,
        200
    );

} catch (PDOException $e) {

    error_log($e->getMessage());

    jsonResponse(false, 'Database error', null, 500);
}
