
<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/response.php';
require_once __DIR__ . '/../../middleware/authorize.php';

header('Content-Type: application/json; charset=utf-8');

// Only Admin, Doctor and Receptionist can register patients
authorize(['Admin', 'Doctor', 'Receptionist']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(false, 'Method not allowed', null, 405);
}

$input = json_decode(file_get_contents('php://input'), true);

if (!is_array($input)) {
    jsonResponse(false, 'Invalid JSON request', null, 400);
}

$firstName = trim($input['first_name'] ?? '');
$lastName  = trim($input['last_name'] ?? '');
$gender    = trim($input['gender'] ?? '');
$dob       = $input['date_of_birth'] ?? null;
$phone     = trim($input['phone'] ?? '');
$email     = trim($input['email'] ?? '');
$address   = trim($input['address'] ?? '');
$bloodGroup = trim($input['blood_group'] ?? '');

if ($firstName === '' || $lastName === '' ||
    $gender === '' || $phone === '') {
    jsonResponse(false, 'Required fields are missing', null, 422);
}

if (!in_array($gender, ['Male', 'Female'], true)) {
    jsonResponse(false, 'Invalid gender', null, 422);
}

if (strlen($firstName) > 50 || strlen($lastName) > 50 ||
    strlen($phone) > 20 || strlen($email) > 100 ||
    strlen($address) > 255 || strlen($bloodGroup) > 5) {
    jsonResponse(false, 'One or more fields exceed the allowed length', null, 422);
}

// Validate date of birth
if ($dob !== null && $dob !== '') {
    $date = DateTime::createFromFormat('!Y-m-d', $dob);

    if (!$date || $date->format('Y-m-d') !== $dob ||
        $dob > date('Y-m-d')) {
        jsonResponse(false, 'Invalid date of birth', null, 422);
    }
} else {
    $dob = null;
}

// Validate optional email
if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    jsonResponse(false, 'Invalid email address', null, 422);
}

$email = $email === '' ? null : $email;
$address = $address === '' ? null : $address;
$bloodGroup = $bloodGroup === '' ? null : $bloodGroup;
$dob = $dob === '' ? null : $dob;

$allowedBloodGroups = [
    'A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'
];

if ($bloodGroup !== null &&
    !in_array($bloodGroup, $allowedBloodGroups, true)) {
    jsonResponse(false, 'Invalid blood group', null, 422);
}

try {

    $sql = "INSERT INTO patients
            (first_name, last_name, gender, date_of_birth,
             phone, email, address, blood_group)
            VALUES
            (:first_name, :last_name, :gender, :dob,
             :phone, :email, :address, :blood_group)";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        'first_name' => $firstName,
        'last_name' => $lastName,
        'gender' => $gender,
        'dob' => $dob,
        'phone' => $phone,
        'email' => $email,
        'address' => $address,
        'blood_group' => $bloodGroup
    ]);

    jsonResponse(true, 'Patient registered successfully', [
        'patient_id' => $conn->lastInsertId(),
        'first_name' => $firstName,
        'last_name' => $lastName
    ], 201);

} catch (PDOException $e) {

    error_log($e->getMessage());

    jsonResponse(false, 'Failed to register patient', null, 500);
}
