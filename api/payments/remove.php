
<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/response.php';
require_once __DIR__ . '/../../middleware/authenticate.php';
require_once __DIR__ . '/../../middleware/authorize.php';

authorize(['Admin']);

// Check request method
if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {
    jsonResponse(false, 'Method not allowed', null, 405);
}

// Validate payment ID
$payment_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$payment_id || $payment_id <= 0) {
    jsonResponse(false, 'Valid payment ID is required', null, 400);
}

try {

    // Check whether payment exists
    $check = $conn->prepare(
        "SELECT payment_id FROM payments WHERE payment_id = ?"
    );

    $check->execute([$payment_id]);

    if (!$check->fetch()) {
        jsonResponse(false, 'Payment not found', null, 404);
    }

    // Delete payment
    $stmt = $conn->prepare(
        "DELETE FROM payments WHERE payment_id = ?"
    );

    $stmt->execute([$payment_id]);

    jsonResponse(
        true,
        'Payment deleted successfully',
        null,
        200
    );

} catch (PDOException $e) {

    error_log($e->getMessage());

    if ($e->getCode() === '23000') {
        jsonResponse(
            false,
            'Cannot delete payment because it is linked to another record',
            null,
            409
        );
    }

    jsonResponse(false, 'Database error', null, 500);
}
