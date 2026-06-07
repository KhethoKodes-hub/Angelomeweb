<?php
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => false, 'message' => 'Invalid request']);
    exit;
}

$email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);

if (!$email) {
    echo json_encode(['status' => false, 'message' => 'Email tidak valid']);
    exit;
}

// Example saving to file (can be change into database)
file_put_contents('newsletter.txt', $email . PHP_EOL, FILE_APPEND);

echo json_encode([
    'status' => true,
    'message' => 'Thanks for subscribing!'
]);
