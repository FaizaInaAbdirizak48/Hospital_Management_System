
<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/response.php';
require_once __DIR__ . '/../../middleware/authenticate.php';
require_once __DIR__ . '/../../middleware/authorize.php';

authorize(['Admin']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(false, 'Method not allowed', null, 405);
}

// Read JSON request
$input = json_decode(file_get_contents("php://input"), true);

if (!is_array($input)) {
    jsonResponse(false, 'Invalid JSON request', null, 400);
}

// Validate required fields
$patient_id = filter_var($input['patient_id'] ?? null, FILTER_VALIDATE_INT);
$room_id = filter_var($input['room_id'] ?? null, FILTER_VALIDATE_INT);
$admission_date = trim($input['admission_date'] ?? '');
$diagnosis = trim($input['diagnosis'] ?? '');

if (!$patient_id || !$room_id || $admission_date === '') {
    jsonResponse(false, 'Patient ID, room ID and admission date are required', null, 400);
}

// Validate date format
$date = DateTime::createFromFormat('!Y-m-d', $admission_date);

if (!$date || $date->format('Y-m-d') !== $admission_date) {
    jsonResponse(false, 'Invalid admission date. Use YYYY-MM-DD', null, 400);
}

try {

    // Check whether patient exists
    $patient = $conn->prepare(
        "SELECT patient_id FROM patients WHERE patient_id = ?"
    );
    $patient->execute([$patient_id]);

    if (!$patient->fetch()) {
        jsonResponse(false, 'Patient not found', null, 404);
    }

    // Check whether room exists and is available
    $room = $conn->prepare(
        "SELECT room_id, status FROM rooms WHERE room_id = ?"
    );
    $room->execute([$room_id]);

    $roomData = $room->fetch(PDO::FETCH_ASSOC);

    if (!$roomData) {
        jsonResponse(false, 'Room not found', null, 404);
    }

    if ($roomData['status'] !== 'Available') {
        jsonResponse(false, 'Room is not available', null, 409);
    }

    // Create admission
    $stmt = $conn->prepare(
        "INSERT INTO admissions
        (patient_id, room_id, admission_date, diagnosis, status)
        VALUES (?, ?, ?, ?, 'Admitted')"
    );

    $stmt->execute([
        $patient_id,
        $room_id,
        $admission_date,
        $diagnosis !== '' ? $diagnosis : null
    ]);

    $newAdmissionId = $conn->lastInsertId();

    // Mark room as occupied
    $updateRoom = $conn->prepare(
        "UPDATE rooms SET status = 'Occupied' WHERE room_id = ?"
    );
    $updateRoom->execute([$room_id]);

    jsonResponse(
        true,
        'Admission created successfully',
        ['admission_id' => $newAdmissionId],
        201
    );

} catch (PDOException $e) {

    error_log($e->getMessage());

    jsonResponse(false, 'Database error', null, 500);
}
