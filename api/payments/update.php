

<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/response.php';
require_once __DIR__ . '/../../middleware/authenticate.php';
require_once __DIR__ . '/../../middleware/authorize.php';

authorize(['Admin']);

if ($_SERVER['REQUEST_METHOD'] !== 'PUT') {
    jsonResponse(false, 'Method not allowed', null, 405);
}

// Read JSON input
$input = json_decode(file_get_contents("php://input"), true);

if (!is_array($input)) {
    jsonResponse(false, 'Invalid JSON request', null, 400);
}

// Get input values
$payment_id = filter_var(
    $input['payment_id'] ?? null,
    FILTER_VALIDATE_INT
);

$amount = $input['amount'] ?? null;
$payment_method = $input['payment_method'] ?? null;
$description = trim($input['description'] ?? '');
$status = $input['status'] ?? null;

// Validate payment ID
if (!$payment_id || $payment_id <= 0) {
    jsonResponse(false, 'Valid payment ID is required', null, 400);
}

// Validate amount
if (!is_numeric($amount) || (float)$amount <= 0) {
    jsonResponse(false, 'Amount must be greater than zero', null, 400);
}

// Validate payment method
$allowedMethods = ['Cash', 'Card', 'Mobile Money'];

if (!in_array($payment_method, $allowedMethods, true)) {
    jsonResponse(false, 'Invalid payment method', null, 400);
}

// Validate payment status
$allowedStatuses = ['Paid', 'Pending', 'Cancelled'];

if (!in_array($status, $allowedStatuses, true)) {
    jsonResponse(false, 'Invalid payment status', null, 400);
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

    // Update payment
    $stmt = $conn->prepare(
        "UPDATE payments
         SET amount = ?,
             payment_method = ?,
             description = ?,
             status = ?
         WHERE payment_id = ?"
    );

    $stmt->execute([
        (float)$amount,
        $payment_method,
        $description !== '' ? $description : null,
        $status,
        $payment_id
    ]);

    jsonResponse(
        true,
        'Payment updated successfully',
        null,
        200
    );

} catch (PDOException $e) {

    error_log($e->getMessage());

    jsonResponse(false, 'Database error', null, 500);
}
