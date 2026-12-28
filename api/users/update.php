
<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/response.php';
require_once __DIR__ . '/../../middleware/authenticate.php';
require_once __DIR__ . '/../../middleware/authorize.php';

authorize(['Admin']);

if ($_SERVER['REQUEST_METHOD'] !== 'PUT') {
    jsonResponse(false, "Method not allowed", null, 405);
}

$data = json_decode(file_get_contents("php://input"), true);

if (!is_array($data)) {
    jsonResponse(false, "Invalid JSON data", null, 400);
}

$user_id = filter_var($data['user_id'] ?? null, FILTER_VALIDATE_INT);

if (!$user_id || $user_id <= 0) {
    jsonResponse(false, "Valid user_id is required", null, 400);
}

$first_name = trim($data['first_name'] ?? '');
$last_name = trim($data['last_name'] ?? '');
$sex = $data['sex'] ?? '';
$username = trim($data['username'] ?? '');
$email = trim($data['email'] ?? '');
$phone = trim($data['phone'] ?? '');
$profile_picture = trim($data['profile_picture'] ?? '');
$user_type = $data['user_type'] ?? '';
$user_status = $data['user_status'] ?? '';

if (
    $first_name === '' || $last_name === '' ||
    $username === '' || $email === ''
) {
    jsonResponse(false, "Required fields are missing", null, 400);
}

if (!in_array($sex, ['Male', 'Female'], true)) {
    jsonResponse(false, "Sex must be Male or Female", null, 400);
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    jsonResponse(false, "Invalid email address", null, 400);
}

if (!in_array($user_type, ['Admin', 'Doctor', 'Receptionist', 'Nurse'], true)) {
    jsonResponse(false, "Invalid user type", null, 400);
}

if (!in_array($user_status, ['Active', 'Not Active'], true)) {
    jsonResponse(false, "Invalid user status", null, 400);
}

try {
    $check = $conn->prepare(
        "SELECT user_id FROM users
         WHERE (username = :username OR email = :email)
         AND user_id != :user_id"
    );

    $check->execute([
        'username' => $username,
        'email' => $email,
        'user_id' => $user_id
    ]);

    if ($check->fetch()) {
        jsonResponse(false, "Username or email already exists", null, 409);
    }

    $sql = "UPDATE users SET
                first_name = :first_name,
                last_name = :last_name,
                sex = :sex,
                username = :username,
                email = :email,
                phone = :phone,
                profile_picture = :profile_picture,
                user_type = :user_type,
                user_status = :user_status
            WHERE user_id = :user_id";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        'first_name' => $first_name,
        'last_name' => $last_name,
        'sex' => $sex,
        'username' => $username,
        'email' => $email,
        'phone' => $phone !== '' ? $phone : null,
        'profile_picture' => $profile_picture !== '' ? $profile_picture : null,
        'user_type' => $user_type,
        'user_status' => $user_status,
        'user_id' => $user_id
    ]);

    if ($stmt->rowCount() === 0) {
        $exists = $conn->prepare("SELECT user_id FROM users WHERE user_id = ?");
        $exists->execute([$user_id]);

        if (!$exists->fetch()) {
            jsonResponse(false, "User not found", null, 404);
        }
    }

    jsonResponse(true, "User updated successfully", null, 200);

} catch (PDOException $e) {
    error_log($e->getMessage());
    jsonResponse(false, "Failed to update user", null, 500);
}
