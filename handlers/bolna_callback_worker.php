<?php
declare(strict_types=1);

/**
 * Bolna Outbound Callback Worker (CLI / Cron only)
 *
 * Usage:
 *   php handlers/bolna_callback_worker.php --dry-run
 *   php handlers/bolna_callback_worker.php
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    echo 'CLI only';
    exit(1);
}

require_once __DIR__ . '/../config/db.php';

$dryRun = in_array('--dry-run', $argv ?? [], true);
$apiKey = getenv('BOLNA_API_KEY') ?: '';
$agentId = getenv('BOLNA_AGENT_ID') ?: '';
$fromPhone = getenv('BOLNA_FROM_PHONE') ?: '';

if (!$dryRun && ($apiKey === '' || $agentId === '')) {
    fwrite(STDERR, "ERROR: Missing BOLNA_API_KEY or BOLNA_AGENT_ID. Run with --dry-run to simulate.\n");
    exit(2);
}

$pdo = getOnnDb();
$stmt = $pdo->query(
    'SELECT c.id AS callback_id, c.status, e.id AS enquiry_db_id, e.enquiry_uid, e.name, e.phone, e.notes, e.source
     FROM callbacks c
     INNER JOIN enquiries e ON e.id = c.enquiry_id
     WHERE c.status = "pending" AND e.callback_requested = 1
     ORDER BY c.id ASC'
);
$pending = $stmt->fetchAll();

if (empty($pending)) {
    echo "No pending opted-in callbacks to process.\n";
    exit(0);
}

foreach ($pending as $row) {
    $cbId = (int)$row['callback_id'];
    $now = gmdate('c');

    // Atomic claim to prevent duplicate calls if worker reruns concurrently
    $claim = $pdo->prepare(
        'UPDATE callbacks SET status = "processing", attempt_count = attempt_count + 1, updated_at = :now
         WHERE id = :id AND status = "pending"'
    );
    $claim->execute([':now' => $now, ':id' => $cbId]);
    if ($claim->rowCount() === 0) {
        continue;
    }

    $payload = [
        'agent_id' => $agentId ?: 'DRY_RUN_AGENT_ID',
        'recipient_phone_number' => $row['phone'],
        'user_data' => [
            'enquiry_id' => $row['enquiry_uid'],
            'name' => $row['name'],
            'notes' => $row['notes'],
            'source' => $row['source'],
        ],
    ];
    if ($fromPhone !== '') {
        $payload['from_phone_number'] = $fromPhone;
    }

    if ($dryRun) {
        $simExecId = 'dryrun-' . bin2hex(random_bytes(6));
        $upd = $pdo->prepare(
            'UPDATE callbacks SET status = "dispatched", execution_id = :eid, last_error = "", updated_at = :now WHERE id = :id'
        );
        $upd->execute([':eid' => $simExecId, ':now' => gmdate('c'), ':id' => $cbId]);
        echo "[DRY-RUN] Dispatched {$row['enquiry_uid']} -> execution_id={$simExecId}\n";
        continue;
    }

    $ch = curl_init('https://api.bolna.ai/call');
    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 15,
        CURLOPT_CONNECTTIMEOUT => 5,
        CURLOPT_HTTPHEADER => [
            'Authorization: Bearer ' . $apiKey,
            'Content-Type: application/json',
        ],
        CURLOPT_POSTFIELDS => json_encode($payload),
    ]);

    $response = curl_exec($ch);
    $curlErrNo = curl_errno($ch);
    $curlErr = curl_error($ch);
    $httpCode = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($curlErrNo === CURLE_OPERATION_TIMEDOUT || $curlErrNo === 28) {
        // Uncertain outcome: flag for reconciliation before retrying
        $upd = $pdo->prepare(
            'UPDATE callbacks SET status = "reconcile_needed", last_error = :err, updated_at = :now WHERE id = :id'
        );
        $upd->execute([':err' => 'Timeout during Bolna dispatch; reconcile before retry', ':now' => gmdate('c'), ':id' => $cbId]);
        echo "[RECONCILE] {$row['enquiry_uid']} timed out; flagged reconcile_needed\n";
        continue;
    }

    $decoded = is_string($response) ? json_decode($response, true) : null;
    if ($httpCode >= 200 && $httpCode < 300 && !empty($decoded['execution_id'])) {
        $upd = $pdo->prepare(
            'UPDATE callbacks SET status = "dispatched", execution_id = :eid, last_error = "", updated_at = :now WHERE id = :id'
        );
        $upd->execute([':eid' => $decoded['execution_id'], ':now' => gmdate('c'), ':id' => $cbId]);
        echo "[DISPATCHED] {$row['enquiry_uid']} -> execution_id={$decoded['execution_id']}\n";
    } else {
        $errMsg = $curlErr !== '' ? $curlErr : ('HTTP ' . $httpCode);
        $upd = $pdo->prepare(
            'UPDATE callbacks SET status = "failed", last_error = :err, updated_at = :now WHERE id = :id'
        );
        $upd->execute([':err' => substr($errMsg, 0, 200), ':now' => gmdate('c'), ':id' => $cbId]);
        echo "[FAILED] {$row['enquiry_uid']} -> {$errMsg}\n";
    }
}
