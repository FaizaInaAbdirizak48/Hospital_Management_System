
<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/response.php';
require_once __DIR__ . '/../../middleware/authenticate.php';
require_once __DIR__ . '/../../middleware/authorize.php';

authorize(['Admin']);

$user_id = filter_input(INPUT_GET, 'user_id', FILTER_VALIDATE_INT);

if (!$user_id || $user_id <= 0) {
    jsonResponse(false, "Valid user_id is required", null, 400);
}

try {
    $sql = "SELECT
                user_id,
                first_name,
                last_name,
                sex,
                username,
                phone,
                email,
                profile_picture,
                user_type,
                user_status,
                created_at
            FROM users
            WHERE user_id = :user_id";

    $stmt = $conn->prepare($sql);
    $stmt->execute(['user_id' => $user_id]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        jsonResponse(false, "User not found", null, 404);
    }

    jsonResponse(true, "User retrieved successfully", $user, 200);

} catch (PDOException $e) {
    error_log($e->getMessage());
    jsonResponse(false, "Failed to retrieve user", null, 500);
}
