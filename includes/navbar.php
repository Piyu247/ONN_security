<?php
declare(strict_types=1);

/**
 * Global Navigation Include for ONN Security PHP Application
 */

require_once __DIR__ . '/../config/app.php';
$servicesConfig = require __DIR__ . '/../config/services.php';
$serviceCategories = $servicesConfig['serviceCategories'] ?? [];

$currentScript = basename($_SERVER['SCRIPT_NAME'] ?? '');
?>
    <div class="utility">
        <div class="wrap">
            <span>ONN Security &amp; Intelligence Solutions Pvt. Ltd.</span>
            <span>
                Talegaon Dabhade, Pune <i aria-hidden="true"></i>
                <a href="<?= BASE_URL ?>/careers.html" target="_blank" rel="noopener">Build your career with ONN <span aria-hidden="true">↗</span><span class="sr-only"> (opens in a new tab)</span></a>
            </span>
        </div>
    </div>
    <header>
        <div class="wrap nav">
            <a aria-label="ONN Security home" href="<?= BASE_URL ?>/">
                <img alt="ONN - Redefining Security" class="logo" height="80" src="<?= MEDIA_PATH ?>/logo.png" width="100">
            </a>

            <nav aria-label="Main navigation" id="navigation">
                <details class="services-menu" id="services-menu">
                    <summary>
                        Services <span aria-hidden="true">⌄</span>
                    </summary>
                    <div class="services-dropdown mega-library">
                        <div class="mega-index" aria-label="Service categories">
                            <?php foreach ($serviceCategories as $idx => $cat): ?>
                                <button
                                    type="button"
                                    data-service-panel="<?= e($cat['id']) ?>"
                                    aria-controls="mega-<?= e($cat['id']) ?>"
                                    aria-expanded="<?= $idx === 0 ? 'true' : 'false' ?>"
                                    class="<?= $idx === 0 ? 'active' : '' ?>"
                                >
                                    <?= e($cat['name']) ?>
                                </button>
                            <?php endforeach; ?>
                        </div>

                        <div class="mega-panels">
                            <?php foreach ($serviceCategories as $idx => $cat): ?>
                                <section
                                    id="mega-<?= e($cat['id']) ?>"
                                    class="mega-panel"
                                    <?= $idx !== 0 ? 'hidden' : '' ?>
                                >
                                    <h2><?= e($cat['name']) ?></h2>
                                    <p><?= e($cat['summary']) ?></p>
                                    <?php foreach ($cat['links'] as $link): ?>
                                        <a href="<?= BASE_URL ?>/services.html#<?= e($link['anchor']) ?>">
                                            <?= e($link['label']) ?>
                                        </a>
                                    <?php endforeach; ?>
                                    <small>Potential settings: <?= e($cat['settings']) ?></small>
                                    <a href="<?= BASE_URL ?>/services.html<?= e($cat['hash']) ?>" class="mega-more">
                                        Explore this service →
                                    </a>
                                </section>
                            <?php endforeach; ?>
                        </div>

                        <div class="mega-footer">
                            <a href="<?= BASE_URL ?>/services.html">All services →</a>
                            <a href="<?= BASE_URL ?>/services.html#environments">Browse potential environments →</a>
                        </div>
                    </div>
                </details>

                <a href="<?= BASE_URL ?>/products.html" <?= isActiveRoute('products.php') ?>><?= e(t('nav_products')) ?></a>
                <a href="<?= BASE_URL ?>/careers.html" target="_blank" rel="noopener" <?= isActiveRoute('careers.php') ?>><?= e(t('nav_careers')) ?> <span aria-hidden="true">↗</span><span class="sr-only"> (opens in a new tab)</span></a>
                <a href="<?= BASE_URL ?>/about.html" <?= isActiveRoute('about.php') ?>><?= e(t('nav_about')) ?></a>
                <a href="tel:+917073528438" class="nav-call-mobile"><?= e(t('nav_call_now')) ?>: +91 7073528438</a>
                <a href="#appointment-modal" class="nav-call-mobile" data-open-appointment="Appointment with Management"><?= e(t('appt_cta')) ?> ↗</a>
                <span class="lang-switcher" aria-label="Language switcher" style="display:inline-flex;align-items:center;gap:6px;font-size:12px;font-weight:600;">
                    <a href="<?= e(langSwitchUrl('en')) ?>" <?= currentLang() === 'en' ? 'aria-current="true" style="color:var(--red);"' : '' ?>>English</a>
                    <span aria-hidden="true" style="color:#94a3b8;">|</span>
                    <a href="<?= e(langSwitchUrl('hi')) ?>" <?= currentLang() === 'hi' ? 'aria-current="true" style="color:var(--red);"' : '' ?>>हिंदी</a>
                </span>
            </nav>

            <div class="nav-actions" style="display:flex;align-items:center;gap:10px;">
                <a class="button small dark" href="tel:+917073528438" title="Call ONN Security (number to be confirmed before launch)">
                    <?= e(t('nav_call_now')) ?>
                </a>
                <a class="button small" href="<?= BASE_URL ?>/contact.html?mode=callback#enquiry" data-open-appointment="Business / Security Services">
                    <?= e(t('appt_cta')) ?> <span>↗</span>
                </a>
            </div>

            <button
                aria-controls="navigation"
                aria-expanded="false"
                aria-label="Open navigation"
                class="menu"
                id="menu-toggle"
            >
                ☰
            </button>
        </div>
    </header>

