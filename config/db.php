<?php
declare(strict_types=1);

/**
 * Server-side Database Connection & Schema Helper
 *
 * Uses ONN_DB_DSN / ONN_DB_USER / ONN_DB_PASS from environment variables when set.
 * Falls back to a local SQLite test database at data/onn_enquiries.sqlite.
 */

function getOnnDb(): PDO {
    $dsn = getenv('ONN_DB_DSN') ?: ('sqlite:' . __DIR__ . '/../data/onn_enquiries.sqlite');
    $user = getenv('ONN_DB_USER') ?: null;
    $pass = getenv('ONN_DB_PASS') ?: null;

    if (str_starts_with($dsn, 'sqlite:')) {
        $dbPath = substr($dsn, 7);
        $dir = dirname($dbPath);
        if (!is_dir($dir)) {
            @mkdir($dir, 0755, true);
        }
    }

    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);

    $pdo->exec('CREATE TABLE IF NOT EXISTS enquiries (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        enquiry_uid TEXT NOT NULL UNIQUE,
        idempotency_key TEXT NOT NULL UNIQUE,
        mode TEXT NOT NULL,
        name TEXT NOT NULL,
        email TEXT NOT NULL DEFAULT "",
        phone TEXT NOT NULL DEFAULT "",
        interest TEXT NOT NULL DEFAULT "",
        notes TEXT NOT NULL DEFAULT "",
        source TEXT NOT NULL DEFAULT "website",
        callback_requested INTEGER NOT NULL DEFAULT 0,
        created_at TEXT NOT NULL
    )');

    $pdo->exec('CREATE TABLE IF NOT EXISTS callbacks (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        enquiry_id INTEGER NOT NULL UNIQUE,
        status TEXT NOT NULL DEFAULT "pending",
        execution_id TEXT NOT NULL DEFAULT "",
        attempt_count INTEGER NOT NULL DEFAULT 0,
        last_error TEXT NOT NULL DEFAULT "",
        created_at TEXT NOT NULL,
        updated_at TEXT NOT NULL DEFAULT "",
        FOREIGN KEY (enquiry_id) REFERENCES enquiries(id)
    )');

    $pdo->exec('CREATE TABLE IF NOT EXISTS appointments (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        appointment_uid TEXT NOT NULL UNIQUE,
        enquiry_type TEXT NOT NULL,
        name TEXT NOT NULL,
        phone TEXT NOT NULL,
        email TEXT NOT NULL,
        company TEXT NOT NULL DEFAULT "",
        preferred_date TEXT NOT NULL DEFAULT "",
        preferred_time TEXT NOT NULL DEFAULT "",
        meeting_type TEXT NOT NULL DEFAULT "Phone",
        department TEXT NOT NULL DEFAULT "",
        message TEXT NOT NULL DEFAULT "",
        status TEXT NOT NULL DEFAULT "requested",
        created_at TEXT NOT NULL
    )');

    // Safe column migration for existing local SQLite DBs
    $cols = array_column($pdo->query('PRAGMA table_info(callbacks)')->fetchAll(), 'name');
    foreach ([
        'execution_id' => 'TEXT NOT NULL DEFAULT ""',
        'attempt_count' => 'INTEGER NOT NULL DEFAULT 0',
        'last_error' => 'TEXT NOT NULL DEFAULT ""',
        'updated_at' => 'TEXT NOT NULL DEFAULT ""',
    ] as $col => $def) {
        if (!in_array($col, $cols, true)) {
            $pdo->exec("ALTER TABLE callbacks ADD COLUMN $col $def");
        }
    }

    return $pdo;
}
