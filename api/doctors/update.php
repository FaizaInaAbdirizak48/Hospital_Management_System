
<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/response.php';
require_once __DIR__ . '/../../middleware/authorize.php';

header('Content-Type: application/json; charset=utf-8');

authorize(['Admin']);

if ($_SERVER['REQUEST_METHOD'] !== 'PUT') {
    jsonResponse(false, 'Method not allowed', null, 405);
}

$input = json_decode(file_get_contents('php://input'), true);

if (!is_array($input)) {
    jsonResponse(false, 'Invalid JSON request', null, 400);
}

$doctorId = filter_var(
    $input['doctor_id'] ?? null,
    FILTER_VALIDATE_INT
);

if (!$doctorId || $doctorId < 1) {
    jsonResponse(false, 'Valid doctor ID is required', null, 422);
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

try {

    $check = $conn->prepare(
        "SELECT doctor_id FROM doctors WHERE doctor_id = :id"
    );

    $check->execute(['id' => $doctorId]);

    if (!$check->fetch()) {
        jsonResponse(false, 'Doctor not found', null, 404);
    }

    $sql = "UPDATE doctors SET
                first_name = :first_name,
                last_name = :last_name,
                gender = :gender,
                phone = :phone,
                email = :email,
                specialization = :specialization,
                department_id = :department_id,
                status = :status
            WHERE doctor_id = :doctor_id";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        'first_name' => $firstName,
        'last_name' => $lastName,
        'gender' => $gender,
        'phone' => $phone === '' ? null : $phone,
        'email' => $email === '' ? null : $email,
        'specialization' => $specialization,
        'department_id' => $departmentId,
        'status' => $status,
        'doctor_id' => $doctorId
    ]);

    jsonResponse(true, 'Doctor updated successfully', [
        'doctor_id' => $doctorId
    ], 200);

} catch (PDOException $e) {

    error_log($e->getMessage());

    jsonResponse(false, 'Failed to update doctor', null, 500);
}
