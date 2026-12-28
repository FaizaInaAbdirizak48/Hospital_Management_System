
<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/response.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(false, 'Method not allowed', null, 405);
}

// Read JSON request
$input = json_decode(file_get_contents('php://input'), true);

if (!is_array($input)) {
    jsonResponse(false, 'Invalid JSON request', null, 400);
}

$login = trim($input['login'] ?? '');
$password = $input['password'] ?? '';
$rememberMe = filter_var(
    $input['remember_me'] ?? false,
    FILTER_VALIDATE_BOOLEAN
);

if ($login === '' || $password === '') {
    jsonResponse(false, 'Username and password are required', null, 422);
}

// Remember Me: 30-day cookie; otherwise browser-session cookie.
// The separate 5-minute inactivity rule will still apply.
$cookieLifetime = $rememberMe ? 60 * 60 * 24 * 30 : 0;

session_set_cookie_params([
    'lifetime' => $cookieLifetime,
    'path' => '/',
    'domain' => '',
    'secure' => false, // Localhost HTTP
    'httponly' => true,
    'samesite' => 'Lax'
]);

session_start();

try {

    $sql = "SELECT user_id, first_name, last_name,
                   username, email, password, user_type, user_status
            FROM users
            WHERE username = :username OR email = :email
            LIMIT 1";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        'username' => $login,
        'email' => $login
    ]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (
        !$user ||
        $user['user_status'] !== 'Active' ||
        !password_verify($password, $user['password'])
    ) {
        jsonResponse(false, 'Invalid username or password', null, 401);
    }

    // Prevent session fixation
    session_regenerate_id(true);

    // Store authenticated user information
    $_SESSION['user_id'] = $user['user_id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['user_type'] = $user['user_type'];
    $_SESSION['full_name'] =
        $user['first_name'] . ' ' . $user['last_name'];

    // Used for automatic inactivity expiration
    $_SESSION['last_activity'] = time();

    jsonResponse(true, 'Login successful', [
        'user_id' => $user['user_id'],
        'username' => $user['username'],
        'full_name' => $_SESSION['full_name'],
        'role' => $user['user_type']
    ]);

} catch (PDOException $e) {

    error_log($e->getMessage());

    jsonResponse(false, 'Server error', null, 500);
}
