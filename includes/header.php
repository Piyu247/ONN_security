<?php
declare(strict_types=1);

/**
 * Global Header Include for ONN Security PHP Application
 * 
 * Expected variables:
 * @var string|null $pageTitle
 * @var string|null $pageDescription
 * @var string|null $activeRoute (e.g. 'index.php', 'services.php', etc.)
 */

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/lang.php';
require_once __DIR__ . '/../handlers/csrf.php';
$companyConfig = require __DIR__ . '/../config/company.php';
$servicesConfig = require __DIR__ . '/../config/services.php';

$title = !empty($pageTitle) 
    ? e($pageTitle) . ' | ONN Security' 
    : 'ONN Security | People. Prepared. Protection.';

$description = !empty($pageDescription) 
    ? e($pageDescription) 
    : 'Security is personal. Bring people, premises and peace of mind together with ONN.';
?>
<!DOCTYPE html>
<html lang="<?= currentLang() ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>
    <meta name="description" content="<?= $description ?>">

    <!-- Open Graph / Meta -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="<?= $title ?>">
    <meta property="og:description" content="<?= $description ?>">
    <meta property="og:image" content="<?= MEDIA_PATH ?>/hero.png">

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="<?= MEDIA_PATH ?>/logo.png">

    <!-- Fonts & Core Stylesheets -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Noto+Sans+Devanagari:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="<?= CSS_PATH ?>/global.css">
    <link rel="stylesheet" href="<?= CSS_PATH ?>/components.css">
</head>
<body>
    <a class="skip" href="#main">Skip to content</a>

