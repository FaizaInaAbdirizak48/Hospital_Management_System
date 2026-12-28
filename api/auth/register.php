
<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/response.php';
require_once __DIR__ . '/../../middleware/authorize.php';

header('Content-Type: application/json; charset=utf-8');

// Only Admin can register staff
authorize(['Admin']);

// Accept POST only
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(false, 'Method not allowed', null, 405);
}

// Read JSON input
$input = json_decode(file_get_contents('php://input'), true);

if (!is_array($input)) {
    jsonResponse(false, 'Invalid JSON request', null, 400);
}

// Get input values
$firstName = trim($input['first_name'] ?? '');
$lastName  = trim($input['last_name'] ?? '');
$sex       = trim($input['sex'] ?? '');
$username  = trim($input['username'] ?? '');
$email     = trim($input['email'] ?? '');
$phone     = trim($input['phone'] ?? '');
$password  = $input['password'] ?? '';
$userType  = trim($input['user_type'] ?? '');

// Validate required fields
if (
    $firstName === '' ||
    $lastName === '' ||
    $username === '' ||
    $email === '' ||
    $password === '' ||
    $userType === '' ||
    $sex === ''
) {
    jsonResponse(false, 'All required fields must be provided', null, 422);
}

// Validate email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    jsonResponse(false, 'Invalid email address', null, 422);
}

// Validate password
if (strlen($password) < 12) {
    jsonResponse(false, 'Password must contain at least 12 characters', null, 422);
}

// Validate role
$allowedRoles = ['Admin', 'Doctor', 'Receptionist', 'Nurse'];

if (!in_array($userType, $allowedRoles, true)) {
    jsonResponse(false, 'Invalid user role', null, 422);
}

// Validate sex
if (!in_array($sex, ['Male', 'Female'], true)) {
    jsonResponse(false, 'Invalid sex value', null, 422);
}

try {

    // Check duplicate username or email
    $check = $conn->prepare(
        "SELECT user_id FROM users
         WHERE username = :username OR email = :email
         LIMIT 1"
    );

    $check->execute([
        'username' => $username,
        'email' => $email
    ]);

    if ($check->fetch()) {
        jsonResponse(false, 'Username or email already exists', null, 409);
    }

    // Hash password
    $hashedPassword = password_hash(
        $password,
        PASSWORD_DEFAULT
    );

    // Create user
    $sql = "INSERT INTO users
            (first_name, last_name, sex, username,
             password, phone, email, user_type,
             user_status, created_at)
            VALUES
            (:first_name, :last_name, :sex, :username,
             :password, :phone, :email, :user_type,
             'Active', NOW())";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        'first_name' => $firstName,
        'last_name' => $lastName,
        'sex' => $sex,
        'username' => $username,
        'password' => $hashedPassword,
        'phone' => $phone,
        'email' => $email,
        'user_type' => $userType
    ]);

    jsonResponse(
        true,
        'User registered successfully',
        [
            'user_id' => $conn->lastInsertId(),
            'username' => $username,
            'email' => $email,
            'user_type' => $userType,
            'user_status' => 'Active'
        ],
        201
    );

} catch (PDOException $e) {

    error_log($e->getMessage());

    jsonResponse(false, 'Registration failed', null, 500);
}
