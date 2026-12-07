<?php
declare(strict_types=1);

/**
 * Reusable Career Area Overview Page (/career_area.html?area=...)
 */

require_once __DIR__ . '/config/app.php';
$careersConfig = require __DIR__ . '/config/careers.php';
$areas = $careersConfig['careerCategories'] ?? [];

$slug = trim($_GET['area'] ?? '');
$area = null;
foreach ($areas as $a) {
    if (($a['slug'] ?? '') === $slug) {
        $area = $a;
        break;
    }
}

if (!$area) {
    http_response_code(404);
    $pageTitle = 'Career Area Not Found';
} else {
    $pageTitle = $area['title'] . ' | Careers';
    $pageDescription = $area['description'] ?? '';
}

require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/navbar.php';
?>

<main id="main">
    <?php if (!$area): ?>
        <section class="wrap section" style="padding-top:72px;padding-bottom:72px;">
            <div class="eyebrow">404 · AREA NOT FOUND</div>
            <h1>Career area not found.</h1>
            <a class="button dark" href="<?= BASE_URL ?>/careers.html">Back to Careers <span>→</span></a>
        </section>
    <?php else: ?>
        <section class="page-intro">
            <div class="wrap">
                <div class="eyebrow">CAREER AREA OVERVIEW</div>
                <h1><?= e($area['title']) ?></h1>
                <p><?= e($area['overview'] ?? $area['description']) ?></p>
                <div style="display:flex;gap:14px;flex-wrap:wrap;margin-top:20px;">
                    <a class="button" href="<?= BASE_URL ?>/careers.html?team=<?= urlencode($area['teamFilter']) ?>#careers-listings">
                        View Jobs in this Area <span>→</span>
                    </a>
                    <a class="button dark" href="<?= BASE_URL ?>/careers.html" style="background:#fff;color:#0d2233;border:1px solid #0d2233;">
                        ← Back to Careers
                    </a>
                </div>
            </div>
        </section>

        <section class="wrap section">
            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:32px;align-items:start;">
                <div>
                    <img src="<?= MEDIA_PATH ?>/<?= e($area['image']) ?>" alt="<?= e($area['title']) ?>" style="width:100%;max-height:320px;object-fit:cover;border:1px solid #dbe1e4;">
                </div>
                <div>
                    <h2>Example Roles</h2>
                    <p style="font-size:12px;color:#64717b;margin-bottom:14px;">
                        Illustrative example roles in this area — not confirmed vacancies.
                    </p>
                    <ul class="content-list">
                        <?php foreach (($area['exampleRoles'] ?? []) as $ex): ?>
                            <li><?= e($ex) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </section>
    <?php endif; ?>
</main>

<?php
require __DIR__ . '/includes/footer.php';
require __DIR__ . '/includes/scripts.php';
?>
