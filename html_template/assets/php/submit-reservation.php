<?php
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => false, 'message' => 'Invalid request']);
    exit;
}

$data = [
    'name'     => trim($_POST['name'] ?? ''),
    'email'    => filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL),
    'checkin'  => $_POST['checkin'] ?? '',
    'checkout' => $_POST['checkout'] ?? '',
    'adult'    => $_POST['adult'] ?? '',
    'children' => $_POST['children'] ?? '',
    'room'     => $_POST['room'] ?? ''
];

foreach ($data as $key => $value) {
    if ($value === '' || $value === false) {
        echo json_encode(['status' => false, 'message' => 'Reservation data is incomplete']);
        exit;
    }
}

// Save to file (example)
file_put_contents(
    'reservations.txt',
    json_encode($data) . PHP_EOL,
    FILE_APPEND
);

echo json_encode([
    'status' => true,
    'message' => 'Reservation submitted successfully'
]);
