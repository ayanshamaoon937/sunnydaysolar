<?php
header('Content-Type: application/json');

require_once __DIR__ . '/sendmailfunction.php';

// Basic input sanitation
$name = isset($_POST['Name']) ? trim($_POST['Name']) : '';
$phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$service = isset($_POST['service']) ? trim($_POST['service']) : '';
$message = isset($_POST['message']) ? trim($_POST['message']) : '';

if ($name === '' || $email === '') {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Name and email are required.']);
    exit;
}

// Build email body
$subject = 'New Free Solar Quote Request';
$body = '<h2>Free Solar Quote Request</h2>' .
    '<p><strong>Name:</strong> ' . htmlspecialchars($name, ENT_QUOTES, 'UTF-8') . '</p>' .
    '<p><strong>Phone:</strong> ' . htmlspecialchars($phone, ENT_QUOTES, 'UTF-8') . '</p>' .
    '<p><strong>Email:</strong> ' . htmlspecialchars($email, ENT_QUOTES, 'UTF-8') . '</p>' .
    '<p><strong>Service:</strong> ' . htmlspecialchars($service, ENT_QUOTES, 'UTF-8') . '</p>' .
    '<p><strong>Message:</strong><br>' . nl2br(htmlspecialchars($message, ENT_QUOTES, 'UTF-8')) . '</p>';

try {
    // Send to requested address with reply-to set to submitter
    sendemailsmtp('info@sunnydaysolarservices.com', $body, $subject, $email, $name);
    echo json_encode(['success' => true, 'message' => 'Submitted']);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Error']);
}

?>


