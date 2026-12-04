<?php
declare(strict_types=1);

/**
 * Contact & Callback Submission Handler
 *
 * Validates input, normalizes phone numbers, enforces idempotency,
 * persists enquiries and pending callbacks to the database, and omits PII from logs.
 */

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/db.php';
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
    echo json_encode(['success' => true, 'message' => 'Request received.']);
    exit;
}

$mode = ($_POST['mode'] ?? 'enquiry') === 'callback' ? 'callback' : 'enquiry';
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$countryCode = trim($_POST['country_code'] ?? '+91');
$mobile = trim($_POST['mobile'] ?? '');
$interest = trim($_POST['interest'] ?? 'General enquiry');
$notes = trim($_POST['message'] ?? '');
$source = trim($_POST['source'] ?? 'website_contact_form');
$idempotencyKey = trim($_POST['idempotency_key'] ?? '');

if (empty($idempotencyKey) || !preg_match('/^[a-zA-Z0-9_-]{16,64}$/', $idempotencyKey)) {
    http_response_code(422);
    echo json_encode(['success' => false, 'error' => 'Missing or invalid idempotency key. Please refresh the page.']);
    exit;
}

if ($mode === 'enquiry' && $name === '') {
    $name = 'Website Visitor';
}

if (empty($name) || strlen($name) > 100) {
    http_response_code(422);
    echo json_encode(['success' => false, 'error' => 'Please provide a valid name (up to 100 characters).']);
    exit;
}

// Header injection check
if (preg_match('/[\r\n]/', $name) || preg_match('/[\r\n]/', $email)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Malformed input detected.']);
    exit;
}

// Normalize phone number to +<country><digits> when provided
$normalizedPhone = '';
$ccDigits = preg_replace('/\D/', '', $countryCode) ?: '91';
$mobileDigits = preg_replace('/\D/', '', $mobile);
if ($mobileDigits !== '') {
    if (strlen($mobileDigits) === 10) {
        $normalizedPhone = '+' . $ccDigits . $mobileDigits;
    } elseif (strlen($mobileDigits) >= 11 && strlen($mobileDigits) <= 15) {
        $normalizedPhone = '+' . $mobileDigits;
    } else {
        http_response_code(422);
        echo json_encode(['success' => false, 'error' => 'Please provide a valid 10-digit mobile number.']);
        exit;
    }
}

$callbackRequested = ($mode === 'callback') ? 1 : 0;

if ($mode === 'callback') {
    if ($normalizedPhone === '') {
        http_response_code(422);
        echo json_encode(['success' => false, 'error' => 'Please provide a valid 10-digit mobile number.']);
        exit;
    }
} else {
    // Enquiry mode: require valid mobile OR valid email (phone-only is valid)
    if ($normalizedPhone === '' && (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL))) {
        http_response_code(422);
        echo json_encode(['success' => false, 'error' => 'Please provide a valid 10-digit mobile number.']);
        exit;
    }
    if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        http_response_code(422);
        echo json_encode(['success' => false, 'error' => 'Please provide a valid email address.']);
        exit;
    }
}

try {
    $pdo = getOnnDb();
    $pdo->beginTransaction();

    // Idempotency check: return existing record if already saved
    $stmt = $pdo->prepare('SELECT id, enquiry_uid, callback_requested FROM enquiries WHERE idempotency_key = :key LIMIT 1');
    $stmt->execute([':key' => $idempotencyKey]);
    $existing = $stmt->fetch();

    if ($existing) {
        $pdo->commit();
        echo json_encode([
            'success' => true,
            'duplicate' => true,
            'enquiry_id' => $existing['enquiry_uid'],
            'callback_status' => ((int)$existing['callback_requested'] === 1) ? 'pending' : null,
            'message' => ((int)$existing['callback_requested'] === 1)
                ? 'Callback request already received (Ref: ' . $existing['enquiry_uid'] . ').'
                : 'Enquiry already received (Ref: ' . $existing['enquiry_uid'] . ').'
        ]);
        exit;
    }

    $enquiryUid = 'ONN-' . strtoupper(bin2hex(random_bytes(4)));
    $now = gmdate('c');

    $insertEnquiry = $pdo->prepare(
        'INSERT INTO enquiries (enquiry_uid, idempotency_key, mode, name, email, phone, interest, notes, source, callback_requested, created_at)
         VALUES (:uid, :ikey, :mode, :name, :email, :phone, :interest, :notes, :source, :cb, :created_at)'
    );
    $insertEnquiry->execute([
        ':uid' => $enquiryUid,
        ':ikey' => $idempotencyKey,
        ':mode' => $mode,
        ':name' => $name,
        ':email' => $email,
        ':phone' => $normalizedPhone,
        ':interest' => $interest,
        ':notes' => substr($notes, 0, 1000),
        ':source' => substr($source, 0, 60),
        ':cb' => $callbackRequested,
        ':created_at' => $now,
    ]);

    $enquiryDbId = (int)$pdo->lastInsertId();

    if ($callbackRequested === 1) {
        $insertCb = $pdo->prepare(
            'INSERT INTO callbacks (enquiry_id, status, created_at) VALUES (:eid, :status, :created_at)'
        );
        $insertCb->execute([
            ':eid' => $enquiryDbId,
            ':status' => 'pending',
            ':created_at' => $now,
        ]);
    }

    $pdo->commit();

    // Non-PII operational log (omits phone numbers and notes)
    $logFile = __DIR__ . '/../data/enquiries.log';
    @file_put_contents(
        $logFile,
        sprintf("[%s] Saved %s | mode=%s | callback=%d\n", $now, $enquiryUid, $mode, $callbackRequested),
        FILE_APPEND | LOCK_EX
    );

    echo json_encode([
        'success' => true,
        'duplicate' => false,
        'enquiry_id' => $enquiryUid,
        'callback_status' => ($callbackRequested === 1) ? 'pending' : null,
        'message' => ($callbackRequested === 1)
            ? 'Callback request saved (Ref: ' . $enquiryUid . '). Status: pending.'
            : 'Enquiry saved (Ref: ' . $enquiryUid . ').'
    ]);
    exit;
} catch (Throwable $e) {
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    // Log error without PII (no phone numbers, no notes)
    error_log('[ONN contact_submit] DB error: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => 'Unable to save your request right now. Please try again or call us directly.'
    ]);
    exit;
}
