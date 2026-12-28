
<?php

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if user is logged in
function requireLogin()
{
    if (!isset($_SESSION['user_id'])) {
        header("Location: ../auth/login.php");
        exit;
    }
}

// Check user role
function requireRole($allowedRoles)
{
    requireLogin();

    if (!in_array($_SESSION['user_type'], $allowedRoles, true)) {
        http_response_code(403);
        exit("Access denied. You do not have permission.");
    }
}
