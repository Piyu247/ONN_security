<?php
declare(strict_types=1);

/**
 * Bilingual Language Loader & Translation Helper (English / Hindi)
 */

if (session_status() === PHP_SESSION_NONE && !headers_sent()) {
    session_start();
}

function setOnnLanguage(string $lang): void {
    $lang = ($lang === 'hi') ? 'hi' : 'en';
    $_SESSION['onn_lang'] = $lang;
    $_COOKIE['onn_lang'] = $lang;
    if (!headers_sent()) {
        setcookie('onn_lang', $lang, [
            'expires' => time() + (86400 * 30),
            'path' => '/',
            'samesite' => 'Lax',
            'httponly' => false,
        ]);
    }
}

if (isset($_GET['lang']) && in_array($_GET['lang'], ['en', 'hi'], true)) {
    setOnnLanguage($_GET['lang']);
}

function isFirstVisitLangUnset(): bool {
    return empty($_COOKIE['onn_lang']) && empty($_SESSION['onn_lang']);
}

function currentLang(): string {
    $lang = $_COOKIE['onn_lang'] ?? $_SESSION['onn_lang'] ?? 'en';
    return ($lang === 'hi') ? 'hi' : 'en';
}

function t(string $key, array $vars = []): string {
    static $bundles = null;
    if ($bundles === null) {
        $bundles = [
            'en' => require __DIR__ . '/../lang/en.php',
            'hi' => require __DIR__ . '/../lang/hi.php',
        ];
    }
    $lang = currentLang();
    $text = $bundles[$lang][$key] ?? $bundles['en'][$key] ?? $key;
    foreach ($vars as $k => $v) {
        $text = str_replace('{' . $k . '}', (string)$v, $text);
    }
    return $text;
}

function langSwitchUrl(string $targetLang): string {
    $uri = $_SERVER['REQUEST_URI'] ?? '/';
    $parts = parse_url($uri);
    $path = $parts['path'] ?? '/';
    $query = [];
    if (!empty($parts['query'])) {
        parse_str($parts['query'], $query);
    }
    $query['lang'] = ($targetLang === 'hi') ? 'hi' : 'en';
    return $path . '?' . http_build_query($query);
}
