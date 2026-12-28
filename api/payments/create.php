
<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/response.php';
require_once __DIR__ . '/../../middleware/authenticate.php';
require_once __DIR__ . '/../../middleware/authorize.php';

authorize(['Admin']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(false, 'Method not allowed', null, 405);
}

// Read JSON input
$input = json_decode(file_get_contents("php://input"), true);

if (!is_array($input)) {
    jsonResponse(false, 'Invalid JSON request', null, 400);
}

// Get input values
$patient_id = filter_var(
    $input['patient_id'] ?? null,
    FILTER_VALIDATE_INT
);

$amount = $input['amount'] ?? null;
$payment_method = $input['payment_method'] ?? null;
$description = trim($input['description'] ?? '');

// Validate patient ID
if (!$patient_id || $patient_id <= 0) {
    jsonResponse(false, 'Valid patient ID is required', null, 400);
}

// Validate amount
if (!is_numeric($amount) || (float)$amount <= 0) {
    jsonResponse(false, 'Amount must be greater than zero', null, 400);
}

$amount = (float)$amount;

// Validate payment method
$allowedMethods = ['Cash', 'Card', 'Mobile Money'];

if ($payment_method !== null &&
    !in_array($payment_method, $allowedMethods, true)) {
    jsonResponse(false, 'Invalid payment method', null, 400);
}

try {

    // Check patient exists
    $patient = $conn->prepare(
        "SELECT patient_id FROM patients WHERE patient_id = ?"
    );

    $patient->execute([$patient_id]);

    if (!$patient->fetch()) {
        jsonResponse(false, 'Patient not found', null, 404);
    }

    // Create payment
    $stmt = $conn->prepare(
        "INSERT INTO payments
        (patient_id, amount, payment_method, description, status)
        VALUES (?, ?, ?, ?, 'Pending')"
    );

    $stmt->execute([
        $patient_id,
        $amount,
        $payment_method,
        $description !== '' ? $description : null
    ]);

    $newPaymentId = $conn->lastInsertId();

    jsonResponse(
        true,
        'Payment created successfully',
        ['payment_id' => $newPaymentId],
        201
    );

} catch (PDOException $e) {

    error_log($e->getMessage());

    jsonResponse(false, 'Database error', null, 500);
}
