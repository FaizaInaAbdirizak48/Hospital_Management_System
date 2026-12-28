
<?php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/response.php';

try {

    $conn->query("SELECT 1");

    jsonResponse(
        true,
        "Hospital Management API is running",
        [
            "database" => "Connected",
            "api_status" => "Online"
        ]
    );

} catch (PDOException $e) {

    error_log($e->getMessage());

    jsonResponse(
        false,
        "Database connection failed",
        null,
        500
    );
}
