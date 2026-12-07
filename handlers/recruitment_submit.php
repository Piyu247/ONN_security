<?php
declare(strict_types=1);

/**
 * Three-Tier Recruitment Application Handler
 */

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/lang.php';
require_once __DIR__ . '/csrf.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => t('err_method')]);
    exit;
}

if (!validateCsrfToken($_POST['csrf_token'] ?? '')) {
    http_response_code(403);
    echo json_encode(['success' => false, 'error' => t('err_csrf')]);
    exit;
}

if (!empty($_POST['website_hp'])) {
    echo json_encode(['success' => true, 'message' => t('t1_success')]);
    exit;
}

$tier = $_POST['tier'] ?? 'worker';
if (!in_array($tier, ['worker', 'supervisor_sales', 'management'], true)) {
    $tier = 'worker';
}

$fullName = trim($_POST['full_name'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$email = trim($_POST['email'] ?? '');
$position = trim($_POST['position'] ?? 'General');
$city = trim($_POST['city'] ?? '');

if (empty($fullName) || strlen($fullName) > 100) {
    http_response_code(422);
    echo json_encode(['success' => false, 'error' => t('err_name')]);
    exit;
}

$phoneDigits = preg_replace('/\D/', '', $phone);
if (strlen($phoneDigits) < 10 || strlen($phoneDigits) > 15) {
    http_response_code(422);
    echo json_encode(['success' => false, 'error' => t('err_mobile')]);
    exit;
}

if ($tier !== 'worker') {
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        http_response_code(422);
        echo json_encode(['success' => false, 'error' => t('err_email')]);
        exit;
    }
}

$saveUpload = function (string $field, array $allowedExts, bool $required): ?string {
    if (empty($_FILES[$field]) || $_FILES[$field]['error'] === UPLOAD_ERR_NO_FILE) {
        if ($required) {
            http_response_code(422);
            echo json_encode(['success' => false, 'error' => 'Please upload the required document (' . implode('/', $allowedExts) . ').']);
            exit;
        }
        return null;
    }
    $file = $_FILES[$field];
    if ($file['error'] !== UPLOAD_ERR_OK || $file['size'] > 5 * 1024 * 1024) {
        http_response_code(422);
        echo json_encode(['success' => false, 'error' => 'File upload failed or exceeds 5 MB limit.']);
        exit;
    }
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowedExts, true)) {
        http_response_code(422);
        echo json_encode(['success' => false, 'error' => 'Invalid file type. Allowed: ' . implode(', ', $allowedExts)]);
        exit;
    }
    $uploadDir = __DIR__ . '/../uploads/recruitment';
    if (!is_dir($uploadDir)) {
        @mkdir($uploadDir, 0750, true);
    }
    $safeName = bin2hex(random_bytes(12)) . '.' . $ext;
    @move_uploaded_file($file['tmp_name'], $uploadDir . '/' . $safeName);
    return $safeName;
};

if ($tier !== 'worker') {
    $saveUpload('cv', ['pdf', 'doc', 'docx'], true);
    $saveUpload('salary_slip', ['pdf', 'jpg', 'jpeg', 'png'], false);
    $saveUpload('supporting_doc', ['pdf', 'jpg', 'jpeg', 'png'], false);
}

$logDir = __DIR__ . '/../data';
if (!is_dir($logDir)) {
    @mkdir($logDir, 0755, true);
}
@file_put_contents(
    $logDir . '/applications.log',
    sprintf("[%s] tier=%s | position=%s | city=%s\n", gmdate('c'), $tier, $position, $city),
    FILE_APPEND | LOCK_EX
);

echo json_encode([
    'success' => true,
    'tier' => $tier,
    'position' => $position,
    'message' => t('t1_success')
]);
exit;
