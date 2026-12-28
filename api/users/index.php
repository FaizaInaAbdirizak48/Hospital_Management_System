
<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/response.php';
require_once __DIR__ . '/../../middleware/authenticate.php';
require_once __DIR__ . '/../../middleware/authorize.php';

authorize(['Admin']);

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
            ORDER BY user_id DESC";

    $stmt = $conn->prepare($sql);
    $stmt->execute();

    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

    jsonResponse(true, "Users retrieved successfully", $users, 200);

} catch (PDOException $e) {
    error_log($e->getMessage());
    jsonResponse(false, "Failed to retrieve users", null, 500);
}
