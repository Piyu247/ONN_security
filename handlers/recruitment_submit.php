<?php
declare(strict_types=1);

/**
 * Recruitment Application Handler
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
    echo json_encode(['success' => true, 'message' => 'Application submitted.']);
    exit;
}

$roleIndex = isset($_POST['role']) ? (int)$_POST['role'] : 0;
$fullName = trim($_POST['full_name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$city = trim($_POST['city'] ?? '');
$experience = trim($_POST['experience'] ?? 'New to the field');
$consent = isset($_POST['consent']) && ($_POST['consent'] === '1' || $_POST['consent'] === 'on' || $_POST['consent'] === 'true');

if (empty($fullName) || strlen($fullName) > 100) {
    http_response_code(422);
    echo json_encode(['success' => false, 'error' => 'Please provide a valid full name.']);
    exit;
}

if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(422);
    echo json_encode(['success' => false, 'error' => 'Please provide a valid email address.']);
    exit;
}

if (empty($phone) || !preg_match('/^[+0-9 ()\-]{7,20}$/', $phone)) {
    http_response_code(422);
    echo json_encode(['success' => false, 'error' => 'Please provide a valid phone number.']);
    exit;
}

if (empty($city) || strlen($city) > 80) {
    http_response_code(422);
    echo json_encode(['success' => false, 'error' => 'Please provide your city.']);
    exit;
}

if (!$consent) {
    http_response_code(422);
    echo json_encode(['success' => false, 'error' => 'Please agree to the demonstration consent.']);
    exit;
}

$uploadedFilename = 'None';
if (!empty($_FILES['cv']) && $_FILES['cv']['error'] !== UPLOAD_ERR_NO_FILE) {
    $file = $_FILES['cv'];
    if ($file['error'] !== UPLOAD_ERR_OK) {
        http_response_code(422);
        echo json_encode(['success' => false, 'error' => 'File upload error occurred.']);
        exit;
    }

    if ($file['size'] > 5 * 1024 * 1024) {
        http_response_code(422);
        echo json_encode(['success' => false, 'error' => 'File size exceeds 5 MB limit.']);
        exit;
    }

    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $allowed = ['pdf', 'doc', 'docx'];
    if (!in_array($ext, $allowed, true)) {
        http_response_code(422);
        echo json_encode(['success' => false, 'error' => 'Select a PDF, DOC or DOCX file up to 5 MB.']);
        exit;
    }

    $uploadedFilename = basename($file['name']);
}

// Log application safely
$logDir = __DIR__ . '/../data';
if (!is_dir($logDir)) {
    @mkdir($logDir, 0755, true);
}
$logFile = $logDir . '/applications.log';
$entry = sprintf(
    "[%s] IP: %s | Role: %d | Name: %s | Email: %s | Phone: %s | City: %s | Exp: %s | CV: %s\n",
    date('c'),
    $_SERVER['REMOTE_ADDR'] ?? 'UNKNOWN',
    $roleIndex,
    $fullName,
    $email,
    $phone,
    $city,
    $experience,
    $uploadedFilename
);
@file_put_contents($logFile, $entry, FILE_APPEND | LOCK_EX);

echo json_encode([
    'success' => true,
    'message' => 'Demo completed. No application or CV was submitted or stored.'
]);
exit;

