<?php
declare(strict_types=1);

/**
 * Vacancy Detail Page (/job.html?slug=...)
 */

require_once __DIR__ . '/config/app.php';
$companyConfig = require __DIR__ . '/config/company.php';
$sampleRoles = $companyConfig['sampleRoles'] ?? [];

$slug = trim($_GET['slug'] ?? '');
$role = null;
foreach ($sampleRoles as $r) {
    if (($r['slug'] ?? '') === $slug || (string)($r['roleId'] ?? '') === $slug) {
        $role = $r;
        break;
    }
}

$backParams = [];
foreach (['area', 'team', 'q', 'role', 'country', 'state', 'city'] as $k) {
    if (!empty($_GET[$k])) {
        $backParams[$k] = $_GET[$k];
    }
}
$backUrl = BASE_URL . '/careers.html' . (!empty($backParams) ? '?' . http_build_query($backParams) : '') . '#careers-listings';

if (!$role) {
    http_response_code(404);
    $pageTitle = 'Vacancy Not Found';
    $pageDescription = 'The requested sample vacancy could not be found.';
} else {
    $pageTitle = $role['title'] . ' | Careers';
    $pageDescription = $role['description'] ?? 'Sample role details at ONN Security.';
}

require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/navbar.php';
?>

<main id="main">
    <?php if (!$role): ?>
        <section class="wrap section" style="padding-top:72px;padding-bottom:72px;">
            <div class="eyebrow">404 · VACANCY NOT FOUND</div>
            <h1>This sample vacancy could not be found.</h1>
            <p style="color:#64717b;max-width:520px;margin-bottom:24px;">
                The vacancy link may be outdated or invalid. Return to Careers to browse current sample roles.
            </p>
            <a class="button dark" href="<?= BASE_URL ?>/careers.html#careers-listings">Browse jobs <span>→</span></a>
        </section>
    <?php else: ?>
        <section class="page-intro">
            <div class="wrap">
                <div class="eyebrow"><?= e($role['teamLabel'] ?? 'SAMPLE ROLE') ?></div>
                <h1><?= e($role['title']) ?></h1>
                <p><?= e($role['overview'] ?? $role['description'] ?? '') ?></p>
                <div style="display:flex;gap:14px;flex-wrap:wrap;margin-top:22px;">
                    <a class="button" href="<?= BASE_URL ?>/recruitment.html?role=<?= e($role['slug']) ?>">
                        Apply Now <span>↗</span>
                    </a>
                    <a class="button dark" href="<?= e($backUrl) ?>" style="background:#fff;color:#0d2233;border:1px solid #0d2233;">
                        ← Back to jobs
                    </a>
                </div>
            </div>
        </section>

        <section class="wrap section">
            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:18px;padding:20px;background:#f4f5f3;border:1px solid #dbe1e4;margin-bottom:32px;">
                <div>
                    <div style="font-size:11px;font-weight:700;letter-spacing:1.2px;color:#64717b;">LOCATION</div>
                    <div style="font-weight:600;margin-top:4px;"><?= e($role['location'] ?? 'To be confirmed') ?></div>
                </div>
                <div>
                    <div style="font-size:11px;font-weight:700;letter-spacing:1.2px;color:#64717b;">SHIFT / TYPE</div>
                    <div style="font-weight:600;margin-top:4px;"><?= e($role['shift'] ?? $role['employmentType'] ?? 'To be confirmed') ?></div>
                </div>
                <?php if (!empty($role['salary'])): ?>
                    <div>
                        <div style="font-size:11px;font-weight:700;letter-spacing:1.2px;color:#64717b;">SALARY</div>
                        <div style="font-weight:600;margin-top:4px;"><?= e($role['salary']) ?></div>
                    </div>
                <?php endif; ?>
                <?php if (!empty($role['closingDate'])): ?>
                    <div>
                        <div style="font-size:11px;font-weight:700;letter-spacing:1.2px;color:#64717b;">CLOSING DATE</div>
                        <div style="font-weight:600;margin-top:4px;"><?= e($role['closingDate']) ?></div>
                    </div>
                <?php endif; ?>
            </div>

            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:36px;">
                <div>
                    <h2>Duties &amp; Responsibilities</h2>
                    <ul class="content-list">
                        <?php foreach (($role['duties'] ?? []) as $duty): ?>
                            <li><?= e($duty) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <div>
                    <h2>Qualifications</h2>
                    <p style="color:#152a3a;line-height:1.7;"><?= e($role['qualifications'] ?? '') ?></p>
                    <div class="brief-note" style="margin-top:24px;">
                        <strong>Sample Role Notice</strong>
                        <p>This is a sample role for review. Clicking Apply opens the recruitment page with this role selected.</p>
                    </div>
                </div>
            </div>
        </section>
    <?php endif; ?>
</main>

<?php
require __DIR__ . '/includes/footer.php';
require __DIR__ . '/includes/scripts.php';
?>
