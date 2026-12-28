
<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/response.php';
require_once __DIR__ . '/../../middleware/authenticate.php';
require_once __DIR__ . '/../../middleware/authorize.php';

authorize(['Admin']);

if ($_SERVER['REQUEST_METHOD'] !== 'PUT') {
    jsonResponse(false, 'Method not allowed', null, 405);
}

$input = json_decode(file_get_contents("php://input"), true);

if (!is_array($input)) {
    jsonResponse(false, 'Invalid JSON request', null, 400);
}

$admission_id = filter_var(
    $input['admission_id'] ?? null,
    FILTER_VALIDATE_INT
);

if (!$admission_id || $admission_id <= 0) {
    jsonResponse(false, 'Valid admission ID is required', null, 400);
}

$discharge_date = trim($input['discharge_date'] ?? '');
$diagnosis = trim($input['diagnosis'] ?? '');
$status = trim($input['status'] ?? '');

if (!in_array($status, ['Admitted', 'Discharged'], true)) {
    jsonResponse(false, 'Invalid admission status', null, 400);
}

if ($status === 'Discharged' && $discharge_date === '') {
    jsonResponse(false, 'Discharge date is required', null, 400);
}

if ($discharge_date !== '') {
    $date = DateTime::createFromFormat('!Y-m-d', $discharge_date);

    if (!$date || $date->format('Y-m-d') !== $discharge_date) {
        jsonResponse(false, 'Invalid discharge date. Use YYYY-MM-DD', null, 400);
    }
}

try {

    $check = $conn->prepare(
        "SELECT admission_id, room_id FROM admissions WHERE admission_id = ?"
    );

    $check->execute([$admission_id]);
    $admission = $check->fetch(PDO::FETCH_ASSOC);

    if (!$admission) {
        jsonResponse(false, 'Admission not found', null, 404);
    }

    $conn->beginTransaction();

    $stmt = $conn->prepare(
        "UPDATE admissions
         SET discharge_date = ?, diagnosis = ?, status = ?
         WHERE admission_id = ?"
    );

    $stmt->execute([
        $discharge_date !== '' ? $discharge_date : null,
        $diagnosis !== '' ? $diagnosis : null,
        $status,
        $admission_id
    ]);

    // Release room when patient is discharged
    if ($status === 'Discharged') {
        $room = $conn->prepare(
            "UPDATE rooms SET status = 'Available' WHERE room_id = ?"
        );
        $room->execute([$admission['room_id']]);
    }

    $conn->commit();

    jsonResponse(true, 'Admission updated successfully', null, 200);

} catch (PDOException $e) {

    if ($conn->inTransaction()) {
        $conn->rollBack();
    }

    error_log($e->getMessage());

    jsonResponse(false, 'Database error', null, 500);
}
