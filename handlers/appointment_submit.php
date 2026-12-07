<?php
declare(strict_types=1);

/**
 * Appointment & Business Enquiry Submission Handler
 */

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/lang.php';
require_once __DIR__ . '/../config/db.php';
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
    echo json_encode(['success' => true, 'message' => t('appt_success')]);
    exit;
}

$enquiryType = trim($_POST['enquiry_type'] ?? 'Business / Security Services');
$name = trim($_POST['name'] ?? '');
$countryCode = trim($_POST['country_code'] ?? '+91');
$phone = trim($_POST['phone'] ?? '');
$email = trim($_POST['email'] ?? '');
$company = trim($_POST['company'] ?? '');
$preferredDate = trim($_POST['preferred_date'] ?? '');
$preferredTime = trim($_POST['preferred_time'] ?? '');
$meetingType = trim($_POST['meeting_type'] ?? 'Phone');
$department = trim($_POST['department'] ?? '');
$message = trim($_POST['message'] ?? '');

if (empty($name) || strlen($name) > 100) {
    http_response_code(422);
    echo json_encode(['success' => false, 'error' => t('err_name')]);
    exit;
}

$ccDigits = preg_replace('/\D/', '', $countryCode) ?: '91';
$phoneDigits = preg_replace('/\D/', '', $phone);
if (strlen($phoneDigits) === 10) {
    $normalizedPhone = '+' . $ccDigits . $phoneDigits;
} elseif (strlen($phoneDigits) >= 11 && strlen($phoneDigits) <= 15) {
    $normalizedPhone = '+' . $phoneDigits;
} else {
    http_response_code(422);
    echo json_encode(['success' => false, 'error' => t('err_mobile')]);
    exit;
}

if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(422);
    echo json_encode(['success' => false, 'error' => t('err_email')]);
    exit;
}

if (preg_match('/[\r\n]/', $name) || preg_match('/[\r\n]/', $email)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Malformed input detected.']);
    exit;
}

try {
    $pdo = getOnnDb();
    $uid = 'ONN-APT-' . strtoupper(bin2hex(random_bytes(3)));
    $now = gmdate('c');

    $stmt = $pdo->prepare(
        'INSERT INTO appointments (appointment_uid, enquiry_type, name, phone, email, company, preferred_date, preferred_time, meeting_type, department, message, status, created_at)
         VALUES (:uid, :type, :name, :phone, :email, :company, :pdate, :ptime, :mtype, :dept, :msg, "requested", :created_at)'
    );
    $stmt->execute([
        ':uid' => $uid,
        ':type' => substr($enquiryType, 0, 80),
        ':name' => $name,
        ':phone' => $normalizedPhone,
        ':email' => $email,
        ':company' => substr($company, 0, 120),
        ':pdate' => substr($preferredDate, 0, 30),
        ':ptime' => substr($preferredTime, 0, 30),
        ':mtype' => substr($meetingType, 0, 30),
        ':dept' => substr($department, 0, 100),
        ':msg' => substr($message, 0, 1000),
        ':created_at' => $now,
    ]);

    // Non-PII operational log
    @file_put_contents(
        __DIR__ . '/../data/enquiries.log',
        sprintf("[%s] Appointment requested %s | type=%s | meeting=%s\n", $now, $uid, $enquiryType, $meetingType),
        FILE_APPEND | LOCK_EX
    );

    echo json_encode([
        'success' => true,
        'appointment_id' => $uid,
        'message' => t('appt_success')
    ]);
    exit;
} catch (Throwable $e) {
    error_log('[ONN appointment_submit] DB error: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => t('err_db')]);
    exit;
}
