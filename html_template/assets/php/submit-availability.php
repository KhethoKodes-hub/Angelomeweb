<?php
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => false, 'message' => 'Invalid request']);
    exit;
}

$checkin  = $_POST['checkin'] ?? '';
$checkout = $_POST['checkout'] ?? '';
$adult    = $_POST['adult'] ?? '';
$children = $_POST['children'] ?? '';
$room     = $_POST['room'] ?? '';

if ($checkin === '' || $checkout === '' || $adult === '' || $room === '') {
    echo json_encode(['status' => false, 'message' => 'Incomplete data']);
    exit;
}

// Example logic for availability (dummy)
$available = true;

echo json_encode([
    'status' => true,
    'available' => $available,
    'message' => $available 
        ? 'Room is available for the selected dates' 
        : 'Room is not available'
]);
