
<?php

require_once __DIR__ . '/authenticate.php';

function authorize(array $allowedRoles): void
{
    authenticate();

    $userRole = $_SESSION['user_type'] ?? '';

    if (!in_array($userRole, $allowedRoles, true)) {
        jsonResponse(
            false,
            'Forbidden. You do not have permission.',
            null,
            403
        );
    }
}
