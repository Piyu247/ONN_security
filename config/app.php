<?php
declare(strict_types=1);

/**
 * Global Configuration for ONN Security PHP Application
 */

// Environment settings
define('ONN_ENV', getenv('ONN_ENV') ?: 'production');
define('ONN_SHOW_DEMO_FACTS', (getenv('VITE_SHOW_DEMO_FACTS') === 'true' || getenv('ONN_SHOW_DEMO_FACTS') === 'true' || true));

// Base asset paths
define('BASE_URL', '');
define('ASSETS_PATH', BASE_URL . '/assets');
define('CSS_PATH', ASSETS_PATH . '/css');
define('JS_PATH', ASSETS_PATH . '/js');
define('MEDIA_PATH', ASSETS_PATH . '/media');

// Helper function to sanitize output
function e(?string $str): string {
    return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
}

// Helper function to check active navigation item
function isActiveRoute(string $route): string {
    $current = basename($_SERVER['SCRIPT_NAME'] ?? '');
    return ($current === $route) ? 'aria-current="page"' : '';
}

