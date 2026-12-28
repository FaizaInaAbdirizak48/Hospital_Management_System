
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

$firstName = trim($input['first_name'] ?? '');
$lastName = trim($input['last_name'] ?? '');
$gender = trim($input['gender'] ?? '');
$phone = trim($input['phone'] ?? '');
$email = trim($input['email'] ?? '');
$specialization = trim($input['specialization'] ?? '');
$departmentId = $input['department_id'] ?? null;
$status = trim($input['status'] ?? 'Active');

if (
    $firstName === '' ||
    $lastName === '' ||
    $gender === '' ||
    $specialization === ''
) {
    jsonResponse(false, 'Required fields are missing', null, 422);
}

if (!in_array($gender, ['Male', 'Female'], true)) {
    jsonResponse(false, 'Invalid gender', null, 422);
}

if (!in_array($status, ['Active', 'Not Active'], true)) {
    jsonResponse(false, 'Invalid doctor status', null, 422);
}

if (
    strlen($firstName) > 50 ||
    strlen($lastName) > 50 ||
    strlen($phone) > 20 ||
    strlen($email) > 100 ||
    strlen($specialization) > 100
) {
    jsonResponse(false, 'Field length exceeded', null, 422);
}

if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    jsonResponse(false, 'Invalid email address', null, 422);
}

if ($departmentId === '') {
    $departmentId = null;
}

if ($departmentId !== null) {
    $departmentId = filter_var($departmentId, FILTER_VALIDATE_INT);

    if (!$departmentId || $departmentId < 1) {
        jsonResponse(false, 'Invalid department ID', null, 422);
    }
}

$email = $email === '' ? null : $email;
$phone = $phone === '' ? null : $phone;

try {

    $sql = "INSERT INTO doctors
            (first_name, last_name, gender, phone,
             email, specialization, department_id, status)
            VALUES
            (:first_name, :last_name, :gender, :phone,
             :email, :specialization, :department_id, :status)";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        'first_name' => $firstName,
        'last_name' => $lastName,
        'gender' => $gender,
        'phone' => $phone,
        'email' => $email,
        'specialization' => $specialization,
        'department_id' => $departmentId,
        'status' => $status
    ]);

    jsonResponse(true, 'Doctor created successfully', [
        'doctor_id' => $conn->lastInsertId(),
        'first_name' => $firstName,
        'last_name' => $lastName,
        'specialization' => $specialization
    ], 201);

} catch (PDOException $e) {

    error_log($e->getMessage());

    jsonResponse(false, 'Failed to create doctor', null, 500);
}
