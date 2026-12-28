
<?php

require_once __DIR__ . '/../middleware/authorize.php';
require_once __DIR__ . '/../includes/response.php';

// Only Admin can access this endpoint
authorize(['Admin']);

jsonResponse(
    true,
    'Authentication and authorization successful',
    [
        'user_id' => $_SESSION['user_id'],
        'role' => $_SESSION['user_type']
    ]
);
