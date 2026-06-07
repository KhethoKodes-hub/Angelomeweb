<?php
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => false, 'message' => 'Invalid request']);
    exit;
}

$name    = trim($_POST['name'] ?? '');
$email   = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
$subject = trim($_POST['subject'] ?? '');
$message = trim($_POST['message'] ?? '');

if ($name === '' || !$email || $subject === '' || $message === '') {
    echo json_encode(['status' => false, 'message' => 'field required']);
    exit;
}

// Sending Email
$to = 'aquila@mail.com';
$headers = "From: $name <$email>";

mail($to, $subject, $message, $headers);

echo json_encode([
    'status' => true,
    'message' => 'Message submitted successfully'
]);
