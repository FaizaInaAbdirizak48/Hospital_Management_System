
<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/response.php';
require_once __DIR__ . '/../../middleware/authenticate.php';
require_once __DIR__ . '/../../middleware/authorize.php';

authorize(['Admin']);

if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {
    jsonResponse(false, "Method not allowed", null, 405);
}

$user_id = filter_input(INPUT_GET, 'user_id', FILTER_VALIDATE_INT);

if (!$user_id || $user_id <= 0) {
    jsonResponse(false, "Valid user_id is required", null, 400);
}

try {
    // Prevent deleting the currently logged-in administrator.
    $current_user_id = $_SESSION['user_id'] ?? null;

    if ($current_user_id && (int)$current_user_id === $user_id) {
        jsonResponse(false, "You cannot delete your own account", null, 403);
    }

    $check = $conn->prepare("SELECT user_id FROM users WHERE user_id = ?");
    $check->execute([$user_id]);

    if (!$check->fetch()) {
        jsonResponse(false, "User not found", null, 404);
    }

    $stmt = $conn->prepare("DELETE FROM users WHERE user_id = ?");
    $stmt->execute([$user_id]);

    jsonResponse(true, "User deleted successfully", null, 200);

} catch (PDOException $e) {
    error_log($e->getMessage());
    jsonResponse(false, "Failed to delete user. This user may be linked to other records.", null, 500);
}
