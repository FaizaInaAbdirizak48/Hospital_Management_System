
<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/response.php';
require_once __DIR__ . '/../../middleware/authorize.php';

header('Content-Type: application/json; charset=utf-8');

authorize(['Admin', 'Doctor', 'Receptionist']);

if ($_SERVER['REQUEST_METHOD'] !== 'PUT') {
    jsonResponse(false, 'Method not allowed', null, 405);
}

$input = json_decode(file_get_contents('php://input'), true);

if (!is_array($input)) {
    jsonResponse(false, 'Invalid JSON request', null, 400);
}

$id = filter_var($input['patient_id'] ?? null, FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    jsonResponse(false, 'Valid patient ID is required', null, 422);
}

$fields = [
    'first_name',
    'last_name',
    'gender',
    'date_of_birth',
    'phone',
    'email',
    'address',
    'blood_group'
];

$values = [];

foreach ($fields as $field) {
    if (!array_key_exists($field, $input)) {
        jsonResponse(false, "Missing field: $field", null, 422);
    }
    $values[$field] = $input[$field];
}

$values['first_name'] = trim($values['first_name']);
$values['last_name'] = trim($values['last_name']);
$values['gender'] = trim($values['gender']);
$values['phone'] = trim($values['phone']);

if (
    $values['first_name'] === '' ||
    $values['last_name'] === '' ||
    $values['phone'] === ''
) {
    jsonResponse(false, 'Required fields cannot be empty', null, 422);
}

if (!in_array($values['gender'], ['Male', 'Female'], true)) {
    jsonResponse(false, 'Invalid gender', null, 422);
}

if (
    strlen($values['first_name']) > 50 ||
    strlen($values['last_name']) > 50 ||
    strlen($values['phone']) > 20 ||
    strlen($values['email'] ?? '') > 100 ||
    strlen($values['address'] ?? '') > 255 ||
    strlen($values['blood_group'] ?? '') > 5
) {
    jsonResponse(false, 'One or more fields exceed the allowed length', null, 422);
}

if ($values['email'] !== null && $values['email'] !== '') {
    if (!filter_var($values['email'], FILTER_VALIDATE_EMAIL)) {
        jsonResponse(false, 'Invalid email address', null, 422);
    }
} else {
    $values['email'] = null;
}

if ($values['date_of_birth'] !== null && $values['date_of_birth'] !== '') {
    $date = DateTime::createFromFormat('!Y-m-d', $values['date_of_birth']);

    if (
        !$date ||
        $date->format('Y-m-d') !== $values['date_of_birth'] ||
        $values['date_of_birth'] > date('Y-m-d')
    ) {
        jsonResponse(false, 'Invalid date of birth', null, 422);
    }
} else {
    $values['date_of_birth'] = null;
}

if ($values['address'] === '') {
    $values['address'] = null;
}

if ($values['blood_group'] === '') {
    $values['blood_group'] = null;
}

if ($values['blood_group'] !== null &&
    !in_array($values['blood_group'], ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'], true)) {
    jsonResponse(false, 'Invalid blood group', null, 422);
}

try {

    $check = $conn->prepare(
        "SELECT patient_id FROM patients WHERE patient_id = :id"
    );

    $check->execute(['id' => $id]);

    if (!$check->fetch()) {
        jsonResponse(false, 'Patient not found', null, 404);
    }

    $sql = "UPDATE patients SET
                first_name = :first_name,
                last_name = :last_name,
                gender = :gender,
                date_of_birth = :date_of_birth,
                phone = :phone,
                email = :email,
                address = :address,
                blood_group = :blood_group
            WHERE patient_id = :id";

    $stmt = $conn->prepare($sql);

    $values['id'] = $id;
    $stmt->execute($values);

    jsonResponse(true, 'Patient updated successfully', [
        'patient_id' => $id
    ], 200);

} catch (PDOException $e) {

    error_log($e->getMessage());

    jsonResponse(false, 'Failed to update patient', null, 500);
}
