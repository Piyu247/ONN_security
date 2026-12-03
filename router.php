<?php
/**
 * ONN Security — PHP Built-in Server Router
 *
 * This file is used ONLY with the PHP built-in development server:
 *   php -S localhost:8080 router.php
 *
 * It mimics the .htaccess rules (which the built-in server ignores):
 *  - Rewrites .html requests to their .php counterparts
 *  - Blocks access to sensitive directories
 *  - Serves real static files (CSS, JS, images, fonts) directly
 *  - Falls back to index.php for unmatched requests
 *
 * On Apache/Nginx in production the .htaccess / server config handles all of this.
 */

$uri = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));

// ── 1. Block sensitive directories ────────────────────────────────────────────
// Allow POST to handlers/ (form submissions), block everything else
$trimmed = ltrim($uri, '/');
if (str_starts_with($trimmed, 'handlers/') && $_SERVER['REQUEST_METHOD'] === 'POST') {
    // Allow form handler POSTs to pass through to PHP built-in server
    return false;
}
$blocked = ['config', 'handlers', 'data', 'uploads'];
foreach ($blocked as $dir) {
    if (str_starts_with($trimmed, $dir . '/')) {
        http_response_code(403);
        echo '<h1>403 Forbidden</h1>';
        return true;
    }
}

// ── 2. Block sensitive file extensions ────────────────────────────────────────
if (preg_match('/\.(log|ini|json|lock)$/i', $uri)) {
    http_response_code(403);
    echo '<h1>403 Forbidden</h1>';
    return true;
}

// ── 3. Serve real static files directly (CSS, JS, images, fonts, etc.) ────────
$filePath = __DIR__ . $uri;
if ($uri !== '/' && file_exists($filePath) && is_file($filePath)) {
    return false; // let PHP built-in server serve it
}

// ── 4. Rewrite .html → .php ────────────────────────────────────────────────────
if (preg_match('/^(.+)\.html(#.*)?(\?.*)?$/', $uri, $m)) {
    $phpFile = __DIR__ . $m[1] . '.php';
    if (file_exists($phpFile)) {
        // Preserve query string
        $_SERVER['SCRIPT_NAME'] = $m[1] . '.php';
        require $phpFile;
        return true;
    }
    // .php counterpart doesn't exist → 404
    http_response_code(404);
    echo '<h1>404 Not Found</h1><p>No page found for: ' . htmlspecialchars($uri) . '</p>';
    return true;
}

// ── 5. Serve index.php for root ────────────────────────────────────────────────
if ($uri === '/' || $uri === '') {
    require __DIR__ . '/index.php';
    return true;
}

// ── 6. If a matching .php file exists, serve it ────────────────────────────────
$phpDirect = __DIR__ . $uri;
if (file_exists($phpDirect) && is_file($phpDirect)) {
    return false; // let PHP built-in server handle it
}

// ── 7. Fallback: 404 ──────────────────────────────────────────────────────────
http_response_code(404);
echo '<h1>404 Not Found</h1><p>No page found for: ' . htmlspecialchars($uri) . '</p>';
return true;

