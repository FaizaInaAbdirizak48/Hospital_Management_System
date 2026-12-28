
<?php

require_once __DIR__ . '/../includes/response.php';

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Verify login and check inactivity
function authenticate(): void
{
    // Check whether user is logged in
    if (!isset($_SESSION['user_id'])) {
        jsonResponse(
            false,
            'Unauthorized. Please login first.',
            null,
            401
        );
    }

    // Five minutes = 300 seconds
    $timeout = 300;

    // Check last activity
    if (
        isset($_SESSION['last_activity']) &&
        (time() - $_SESSION['last_activity']) > $timeout
    ) {
        // Clear session data
        $_SESSION = [];

        // Remove session cookie
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();

            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        session_destroy();

        jsonResponse(
            false,
            'Your session has expired. Please login again.',
            null,
            401
        );
    }

    // Update last activity time
    $_SESSION['last_activity'] = time();
}
