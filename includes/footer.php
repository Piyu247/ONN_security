<?php
declare(strict_types=1);

/**
 * Global Footer Include for ONN Security PHP Application
 */

require_once __DIR__ . '/../config/app.php';
$companyData = require __DIR__ . '/../config/company.php';
$company = $companyData['company'] ?? [];
?>
    <footer>
        <div class="wrap footer-main">
            <div class="footer-brand">
                <img alt="ONN Security" height="68" src="<?= MEDIA_PATH ?>/logo.png" width="85">
                <p>
                    ONN Security and Intelligence<br>
                    Solutions Pvt. Ltd.
                </p>
            </div>
            <div>
                <h4><?= e(t('footer_explore')) ?></h4>
                <a href="<?= BASE_URL ?>/services.html"><?= e(t('footer_solutions')) ?></a>
                <a href="<?= BASE_URL ?>/products.html"><?= e(t('footer_systems')) ?></a>
                <a href="<?= BASE_URL ?>/careers.html" target="_blank" rel="noopener"><?= e(t('footer_careers')) ?> <span aria-hidden="true">↗</span><span class="sr-only"> (opens in a new tab)</span></a>
                <a href="<?= BASE_URL ?>/services.html#environments"><?= e(t('footer_environments')) ?></a>
                <a href="<?= BASE_URL ?>/about.html"><?= e(t('footer_about')) ?></a>
                <a href="<?= BASE_URL ?>/contact.html"><?= e(t('footer_contact')) ?></a>
            </div>
            <div>
                <h4>Connect</h4>
                <a href="<?= e($company['whatsappUrl'] ?? 'https://wa.me/917073528438') ?>" rel="noopener noreferrer" target="_blank">
                    WhatsApp ↗
                </a>
                <a href="mailto:<?= e($company['email'] ?? 'onnsecure1@gmail.com') ?>">Email ONN ↗</a>
                <a href="<?= e($company['officialWebsite'] ?? 'https://www.onnsecurity.com/') ?>" rel="noopener noreferrer" target="_blank">
                    Current website ↗
                </a>
            </div>
            <div>
                <h4>Find us</h4>
                <p>
                    Talegaon Dabhade<br>
                    Pune, Maharashtra 410507<br>
                    India
                </p>
            </div>
        </div>
        <div class="wrap footer-bottom">
            <span>© 2026 ONN Security. Website concept for review.</span>
            <span>
                Demo website · No live applications or payments ·
                <a href="<?= BASE_URL ?>/ASSET_CREDITS.txt" target="_blank" rel="noopener noreferrer">
                    Sources &amp; footage licence
                </a>
            </span>
            <a href="<?= BASE_URL ?>/policies.html"><?= e(t('footer_policies')) ?></a>
        </div>
    </footer>

    <?php require __DIR__ . '/floating_contact.php'; ?>
    <?php require __DIR__ . '/enquiry_popup.php'; ?>
    <?php require __DIR__ . '/appointment_modal.php'; ?>
    <?php require __DIR__ . '/language_modal.php'; ?>

