<?php
declare(strict_types=1);

/**
 * Contact Enquiry Submission Handler
 * 
 * Validates enquiry input, checks CSRF, logs enquiry safely.
 */

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/csrf.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Method not allowed']);
    exit;
}

$token = $_POST['csrf_token'] ?? '';
if (!validateCsrfToken($token)) {
    http_response_code(403);
    echo json_encode(['success' => false, 'error' => 'Invalid or expired session token. Please refresh the page.']);
    exit;
}

// Honeypot check
if (!empty($_POST['website_hp'])) {
    // Bot detected - silently return success
    echo json_encode(['success' => true, 'message' => 'Enquiry submitted successfully.']);
    exit;
}

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$interest = trim($_POST['interest'] ?? 'General enquiry');
$message = trim($_POST['message'] ?? '');

if (empty($name) || strlen($name) > 100) {
    http_response_code(422);
    echo json_encode(['success' => false, 'error' => 'Please provide a valid name (up to 100 characters).']);
    exit;
}

if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(422);
    echo json_encode(['success' => false, 'error' => 'Please provide a valid email address.']);
    exit;
}

// Header injection check
if (preg_match('/[\r\n]/', $name) || preg_match('/[\r\n]/', $email)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Malformed input detected.']);
    exit;
}

// Safe log-only mode
$logDir = __DIR__ . '/../data';
if (!is_dir($logDir)) {
    @mkdir($logDir, 0755, true);
}
$logFile = $logDir . '/enquiries.log';
$entry = sprintf(
    "[%s] IP: %s | Name: %s | Email: %s | Interest: %s | Message: %s\n",
    date('c'),
    $_SERVER['REMOTE_ADDR'] ?? 'UNKNOWN',
    $name,
    $email,
    $interest,
    str_replace(["\r", "\n"], ' ', substr($message, 0, 500))
);
@file_put_contents($logFile, $entry, FILE_APPEND | LOCK_EX);

echo json_encode([
    'success' => true,
    'message' => 'Preview complete. No enquiry was sent or stored. Please use the direct contact links to reach ONN.'
]);
exit;

