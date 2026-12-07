<?php
declare(strict_types=1);

/**
 * ONN Security Homepage
 */

$pageTitle = 'People. Prepared. Protection.';
$pageDescription = 'Security is personal. Bring people, premises and peace of mind together with ONN.';
$extraScripts = ['scroll_counter.js'];

require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/navbar.php';
?>

<main id="main">
    <section class="hero">
        <video
            aria-label="Illustrative stock footage of security guards managing a site entrance"
            autoplay
            class="hero-img"
            id="hero-video"
            loop
            muted
            playsinline
            poster="<?= MEDIA_PATH ?>/guards-wide.jpg"
            preload="metadata"
        >
            <source src="<?= MEDIA_PATH ?>/guards-wide.mp4" type="video/mp4">
        </video>
        <div class="hero-shade"></div>
        <div class="wrap hero-inner">
            <div class="eyebrow light">
                <span></span> <?= e(t('home_eyebrow')) ?>
            </div>
            <h1>
                <?= e(t('home_h1_line1')) ?><br><?= e(t('home_h1_line2')) ?><em><?= e(t('home_h1_em')) ?></em>
            </h1>
            <p><?= e(t('home_hero_p')) ?></p>
            <div class="actions" style="flex-wrap:wrap;gap:14px;">
                <a class="button" href="<?= BASE_URL ?>/contact.html" data-open-appointment="Business / Security Services">
                    <?= e(t('appt_cta')) ?> <span>↗</span>
                </a>
                <a class="button dark" href="<?= BASE_URL ?>/recruitment.html#three-tiers" style="border:1px solid rgba(255,255,255,0.35);">
                    <?= e(t('home_hero_talk')) ?> <span>→</span>
                </a>
            </div>
        </div>
        <div class="side-label"><?= e(t('home_side_label')) ?></div>
        <span class="stock-caption"><?= e(t('home_stock_caption')) ?></span>
    </section>

    <!-- Phase 2: Group Facts and Figures with India Map -->
    <?php require __DIR__ . '/components/group_facts.php'; ?>

    <!-- Primary Services Overview Section -->
    <section class="section wrap" id="solutions">
        <div class="section-heading reveal">
            <div>
                <div class="eyebrow"><?= e(t('home_solutions_eyebrow')) ?></div>
                <h2><?= e(t('home_solutions_h2')) ?></h2>
            </div>
        </div>
        <div class="solution-grid reveal">
            <div class="solution-visual">
                <img alt="ONN security team standing together" loading="lazy" src="<?= MEDIA_PATH ?>/other.jpg">
                <div>
                    <span><?= e(t('home_solutions_badge')) ?></span>
                    <h3>
                        <?= e(t('home_solutions_h3_1')) ?><br><?= e(t('home_solutions_h3_2')) ?>
                    </h3>
                </div>
            </div>
            <div class="solution-list">
                <details class="home-solution-detail">
                    <summary>
                        <span class="number">01</span>
                        <h3>Security personnel</h3>
                        <span class="plus">+</span>
                    </summary>
                    <div class="detail-body">
                        <p>Explore security guarding, on-site supervision and marshal services for your premises or event.</p>
                        <a
                            class="inline-link"
                            href="<?= BASE_URL ?>/contact.html?topic=Security%20personnel"
                        >
                            Discuss personnel requirements ↗
                        </a>
                    </div>
                </details>

                <details class="home-solution-detail">
                    <summary>
                        <span class="number">02</span>
                        <h3>Electronic security</h3>
                        <span class="plus">+</span>
                    </summary>
                    <div class="detail-body">
                        <p>Discuss CCTV, fire alarm and access control system requirements alongside your physical security needs.</p>
                        <a class="inline-link" href="<?= BASE_URL ?>/products.html">
                            Explore security systems ↗
                        </a>
                    </div>
                </details>

                <details class="home-solution-detail">
                    <summary>
                        <span class="number">03</span>
                        <h3>Manpower &amp; facility support</h3>
                        <span class="plus">+</span>
                    </summary>
                    <div class="detail-body">
                        <p>Connect with ONN about manpower and housekeeping support, with requirements shaped around your site.</p>
                        <a
                            class="inline-link"
                            href="<?= BASE_URL ?>/contact.html?topic=Manpower%20and%20facility%20support"
                        >
                            Discuss support requirements ↗
                        </a>
                    </div>
                </details>

                <details class="home-solution-detail">
                    <summary>
                        <span class="number">04</span>
                        <h3>Personal &amp; event security</h3>
                        <span class="plus">+</span>
                    </summary>
                    <div class="detail-body">
                        <p>Enquire about personal bodyguards, security marshals and bouncers for your protection needs.</p>
                        <a
                            class="inline-link"
                            href="<?= BASE_URL ?>/contact.html?topic=Personal%20and%20event%20security"
                        >
                            Plan your security ↗
                        </a>
                    </div>
                </details>
            </div>
        </div>
    </section>

    <!-- Careers Banner Section -->
    <section class="careers wrap reveal" id="careers">
        <div class="career-image">
            <img alt="Security personnel in formation" loading="lazy" src="<?= MEDIA_PATH ?>/other.jpg">
            <div class="photo-label">THE PEOPLE BEHIND THE PROTECTION</div>
        </div>
        <div class="career-copy">
            <div class="eyebrow">04 / CAREERS AT ONN</div>
            <h2>
                Bring your purpose.<br>
                <span>Find your place.</span>
            </h2>
            <p>Interested in a role in security or site support? Introduce yourself and explore opportunities with ONN.</p>
            <div class="role-tags">
                <span>Security personnel</span>
                <span>Supervision</span>
                <span>Site support</span>
            </div>
            <a class="button dark" href="<?= BASE_URL ?>/careers.html" target="_blank" rel="noopener">
                Explore careers <span>↗</span><span class="sr-only"> (opens in a new tab)</span>
            </a>
            <small>Career interests shown, not confirmed vacancies.</small>
        </div>
    </section>

    <section class="mini-cta">
        <div class="wrap">
            <h2>Let’s find your next step.</h2>
            <a class="button" href="<?= BASE_URL ?>/contact.html">
                Talk to ONN ↗
            </a>
        </div>
    </section>
</main>

<?php 
require __DIR__ . '/includes/footer.php';
require __DIR__ . '/includes/scripts.php';
?>

