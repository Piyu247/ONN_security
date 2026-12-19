<?php
declare(strict_types=1);

/**
 * Global Footer Include for ONN Security PHP Application
 */

require_once __DIR__ . '/../config/app.php';
$companyData = require __DIR__ . '/../config/company.php';
$company = $companyData['company'] ?? [];
$primaryPhone = $company['primaryPhone'] ?? '08048046850';
$whatsapp = $company['whatsapp'] ?? '+917073528438';
$email = $company['email'] ?? 'onnsecure1@gmail.com';
$social = $company['social'] ?? [];
?>
    <footer>
        <div class="wrap footer-main">
            <div class="footer-brand">
                <img alt="ONN Security" height="68" src="<?= MEDIA_PATH ?>/logo.png" width="85">
                <div>
                    <p>
                        <strong><?= e($company['name'] ?? 'ONN Security & Intelligence Solutions Pvt. Ltd.') ?></strong><br>
                        CIN: <?= e($company['cin'] ?? 'U74910PN2021PTC201246') ?> · Est. <?= e($company['founded'] ?? '2021') ?>
                    </p>
                    <p style="margin-top:8px;">
                        <?= e($company['registeredAddress'] ?? 'Talegaon Dabhade, Pune, Maharashtra 410507') ?>
                    </p>
                    <p style="margin-top:6px;">
                        <strong><?= e(t('footer_hours_label')) ?>:</strong> <?= e($company['hours'] ?? 'Sun–Fri: 08:30 AM – 09:00 PM') ?>
                    </p>
                </div>
            </div>
            <div>
                <h4><?= e(t('footer_solutions_heading')) ?></h4>
                <a href="<?= BASE_URL ?>/services.html#guarding">Security Solutions</a>
                <a href="<?= BASE_URL ?>/services.html#facility">Facility &amp; Manpower</a>
                <a href="<?= BASE_URL ?>/services.html#electronic">Electronic Security</a>
                <a href="<?= BASE_URL ?>/products.html"><?= e(t('footer_systems')) ?></a>
                <a href="<?= BASE_URL ?>/services.html#environments"><?= e(t('footer_environments')) ?></a>
            </div>
            <div>
                <h4><?= e(t('footer_company_heading')) ?></h4>
                <a href="<?= BASE_URL ?>/about.html"><?= e(t('footer_about')) ?></a>
                <a href="<?= BASE_URL ?>/careers.html" target="_blank" rel="noopener"><?= e(t('footer_careers')) ?> <span aria-hidden="true">↗</span><span class="sr-only"> (opens in a new tab)</span></a>
                <a href="<?= BASE_URL ?>/recruitment.html#three-tiers"><?= e(t('footer_quick_apply')) ?></a>
                <a href="<?= BASE_URL ?>/policies.html"><?= e(t('footer_compliance')) ?></a>
                <a href="<?= BASE_URL ?>/contact.html"><?= e(t('footer_contact')) ?></a>
            </div>
            <div>
                <h4><?= e(t('footer_connect')) ?></h4>
                <a href="tel:<?= e($primaryPhone) ?>">Phone: <?= e($primaryPhone) ?></a>
                <a href="<?= e($company['whatsappUrl'] ?? 'https://wa.me/917073528438') ?>" rel="noopener noreferrer" target="_blank">
                    WhatsApp: <?= e($whatsapp) ?> ↗
                </a>
                <a href="mailto:<?= e($email) ?>"><?= e($email) ?></a>
                <a href="<?= e($company['mapUrl'] ?? 'https://www.onnsecurity.com/mapview/18-7480523/73-6909699') ?>" rel="noopener noreferrer" target="_blank">
                    Office Map ↗
                </a>
                <?php if (!empty($social['facebook'])): ?>
                    <a href="<?= e($social['facebook']) ?>" rel="noopener noreferrer" target="_blank">Facebook ↗</a>
                <?php endif; ?>
                <?php if (!empty($social['x'])): ?>
                    <a href="<?= e($social['x']) ?>" rel="noopener noreferrer" target="_blank">X (@onn_security) ↗</a>
                <?php endif; ?>
            </div>
        </div>
        <div class="wrap footer-bottom">
            <span><?= e(t('footer_copyright')) ?></span>
            <span>
                <?= e(t('footer_demo_note')) ?>
                <a href="<?= BASE_URL ?>/ASSET_CREDITS.txt" target="_blank" rel="noopener noreferrer">
                    <?= e(t('footer_sources')) ?>
                </a>
            </span>
            <a href="<?= BASE_URL ?>/policies.html"><?= e(t('footer_policies')) ?></a>
        </div>
    </footer>

    <?php require __DIR__ . '/floating_contact.php'; ?>
    <?php require __DIR__ . '/enquiry_popup.php'; ?>
    <?php require __DIR__ . '/appointment_modal.php'; ?>
    <?php require __DIR__ . '/language_modal.php'; ?>
