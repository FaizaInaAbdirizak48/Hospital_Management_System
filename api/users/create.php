
<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/response.php';
require_once __DIR__ . '/../../middleware/authenticate.php';
require_once __DIR__ . '/../../middleware/authorize.php';

authorize(['Admin']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(false, "Method not allowed", null, 405);
}

$data = json_decode(file_get_contents("php://input"), true);

if (!is_array($data)) {
    jsonResponse(false, "Invalid JSON data", null, 400);
}

$first_name = trim($data['first_name'] ?? '');
$last_name = trim($data['last_name'] ?? '');
$sex = $data['sex'] ?? '';
$username = trim($data['username'] ?? '');
$password = $data['password'] ?? '';
$phone = trim($data['phone'] ?? '');
$email = trim($data['email'] ?? '');
$profile_picture = trim($data['profile_picture'] ?? '');
$user_type = $data['user_type'] ?? 'Receptionist';
$user_status = $data['user_status'] ?? 'Active';

if (
    $first_name === '' || $last_name === '' ||
    $username === '' || $password === '' || $email === ''
) {
    jsonResponse(false, "Required fields are missing", null, 400);
}

if (!in_array($sex, ['Male', 'Female'], true)) {
    jsonResponse(false, "Sex must be Male or Female", null, 400);
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    jsonResponse(false, "Invalid email address", null, 400);
}

if (strlen($password) < 8) {
    jsonResponse(false, "Password must contain at least 8 characters", null, 400);
}

if (!in_array($user_type, ['Admin', 'Doctor', 'Receptionist', 'Nurse'], true)) {
    jsonResponse(false, "Invalid user type", null, 400);
}

if (!in_array($user_status, ['Active', 'Not Active'], true)) {
    jsonResponse(false, "Invalid user status", null, 400);
}

try {
    $check = $conn->prepare(
        "SELECT user_id FROM users WHERE username = :username OR email = :email"
    );
    $check->execute([
        'username' => $username,
        'email' => $email
    ]);

    if ($check->fetch()) {
        jsonResponse(false, "Username or email already exists", null, 409);
    }

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (
                first_name, last_name, sex, username, password,
                phone, email, profile_picture, user_type, user_status
            ) VALUES (
                :first_name, :last_name, :sex, :username, :password,
                :phone, :email, :profile_picture, :user_type, :user_status
            )";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        'first_name' => $first_name,
        'last_name' => $last_name,
        'sex' => $sex,
        'username' => $username,
        'password' => $hashed_password,
        'phone' => $phone !== '' ? $phone : null,
        'email' => $email,
        'profile_picture' => $profile_picture !== '' ? $profile_picture : null,
        'user_type' => $user_type,
        'user_status' => $user_status
    ]);

    jsonResponse(true, "User created successfully", [
        'user_id' => $conn->lastInsertId()
    ], 201);

} catch (PDOException $e) {
    error_log($e->getMessage());
    jsonResponse(false, "Failed to create user", null, 500);
}
