<?php
/**
 * Vercel Serverless PHP Entrypoint
 * Routes all page requests to the root PHP files and blocks sensitive directories.
 */

$root = dirname(__DIR__);
$uri = urldecode(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH));
$trimmed = ltrim($uri, '/');

// Allow POST to handlers/ (form submissions), block direct GET
if (str_starts_with($trimmed, 'handlers/') && ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $handler = $root . '/' . $trimmed;
    if (file_exists($handler) && is_file($handler)) {
        require $handler;
        return;
    }
}

foreach (['config/', 'handlers/', 'data/', 'uploads/'] as $dir) {
    if (str_starts_with($trimmed, $dir)) {
        http_response_code(403);
        echo '<h1>403 Forbidden</h1>';
        return;
    }
}

if ($uri === '/' || $uri === '') {
    $_SERVER['SCRIPT_NAME'] = '/index.php';
    require $root . '/index.php';
    return;
}

if (preg_match('/^(.+)\.html$/', $uri, $m)) {
    $phpFile = $root . $m[1] . '.php';
    if (file_exists($phpFile)) {
        $_SERVER['SCRIPT_NAME'] = $m[1] . '.php';
        require $phpFile;
        return;
    }
}

if (preg_match('/^(.+)\.php$/', $uri)) {
    $phpFile = $root . $uri;
    if (file_exists($phpFile) && is_file($phpFile)) {
        $_SERVER['SCRIPT_NAME'] = $uri;
        require $phpFile;
        return;
    }
}

http_response_code(404);
echo '<h1>404 Not Found</h1>';
