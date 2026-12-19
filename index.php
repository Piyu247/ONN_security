<?php
declare(strict_types=1);

/**
 * ONN Security Homepage — AUS + SIS India Hybrid Corporate Design
 */

$pageTitle = 'People. Prepared. Protection.';
$pageDescription = 'ONN Security & Intelligence Solutions Pvt. Ltd. — Security guarding, facility manpower and electronic surveillance from Talegaon Dabhade, Pune.';
$extraScripts = ['scroll_counter.js'];

require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/navbar.php';

$companyInfo = $companyConfig['company'] ?? [];
$businessLines = $companyConfig['businessLines'] ?? [];
$featuredServices = $companyConfig['featuredServices'] ?? [];
$leadership = $companyConfig['leadership'] ?? [];
$aboutHighlights = $companyConfig['aboutHighlights'] ?? [];
$clientTestimonials = $companyConfig['clientTestimonials'] ?? [];
$companyUpdates = $companyConfig['companyUpdates'] ?? [];
$galleryPreview = $companyConfig['galleryPreview'] ?? [];
$environments = $servicesConfig['serviceEnvironments'] ?? [];
?>

<main id="main">
    <!-- 1. Full-Bleed Video Hero (AUS-inspired) -->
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

    <!-- AUS-inspired 3-Column Value Proposition Strip -->
    <section class="onn-value-strip" aria-label="ONN Security highlights">
        <div class="wrap onn-vp-grid">
            <div class="onn-vp-card">
                <span class="onn-vp-num">01</span>
                <h2><?= e(t('home_vp1_title')) ?></h2>
                <p><?= e(t('home_vp1_desc')) ?></p>
            </div>
            <div class="onn-vp-card">
                <span class="onn-vp-num">02</span>
                <h2><?= e(t('home_vp2_title')) ?></h2>
                <p><?= e(t('home_vp2_desc')) ?></p>
            </div>
            <div class="onn-vp-card onn-vp-career">
                <span class="onn-vp-num">03</span>
                <h2><?= e(t('home_vp3_title')) ?></h2>
                <p><?= e(t('home_vp3_desc')) ?></p>
                <a href="<?= BASE_URL ?>/careers.html" target="_blank" rel="noopener" class="inline-link">
                    <?= e(t('home_vp3_cta')) ?> ↗<span class="sr-only"> (opens in a new tab)</span>
                </a>
            </div>
        </div>
    </section>

    <!-- 2. Corporate Intro & 3 Core Business Lines (SIS India-inspired) -->
    <section class="section wrap onn-business-lines" id="business-lines">
        <div class="onn-bl-header reveal">
            <div>
                <div class="eyebrow"><span></span> <?= e(t('home_bl_eyebrow')) ?></div>
                <h2><?= e(t('home_bl_h2')) ?></h2>
            </div>
            <div class="onn-bl-intro">
                <p><?= e(t('home_bl_intro')) ?></p>
                <a href="<?= BASE_URL ?>/about.html" class="inline-link">
                    <?= e(t('home_bl_about_cta')) ?>
                </a>
            </div>
        </div>

        <div class="onn-bl-grid reveal">
            <?php foreach ($businessLines as $line): ?>
                <article class="onn-bl-card">
                    <div class="onn-bl-media">
                        <img src="<?= e($line['image']) ?>" alt="<?= e($line['imageAlt']) ?>" loading="lazy">
                        <span class="onn-bl-index"><?= e($line['index']) ?></span>
                    </div>
                    <div class="onn-bl-body">
                        <h3><?= e($line['title']) ?></h3>
                        <ul>
                            <?php foreach ($line['bullets'] as $bullet): ?>
                                <li><?= e($bullet) ?></li>
                            <?php endforeach; ?>
                        </ul>
                        <a href="<?= BASE_URL ?>/services.html<?= e($line['anchor']) ?>" class="inline-link">
                            <?= e(t('home_bl_explore')) ?>
                        </a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- 3. Scalable End-to-End Services Grid (12 Live Services, AUS-inspired) -->
    <section class="onn-services-catalog" id="solutions">
        <div class="wrap">
            <div class="section-heading reveal">
                <div>
                    <div class="eyebrow"><span></span> <?= e(t('home_svc_eyebrow')) ?></div>
                    <h2><?= e(t('home_svc_h2')) ?></h2>
                </div>
                <div>
                    <p><?= e(t('home_svc_sub')) ?></p>
                </div>
            </div>

            <div class="onn-svc-filters" role="group" aria-label="Filter services">
                <button type="button" class="onn-filter-pill active" data-home-svc-filter="all" aria-pressed="true"><?= e(t('home_svc_all')) ?></button>
                <button type="button" class="onn-filter-pill" data-home-svc-filter="guarding" aria-pressed="false"><?= e(t('home_svc_guarding')) ?></button>
                <button type="button" class="onn-filter-pill" data-home-svc-filter="consulting" aria-pressed="false"><?= e(t('home_svc_consulting')) ?></button>
                <button type="button" class="onn-filter-pill" data-home-svc-filter="electronic" aria-pressed="false"><?= e(t('home_svc_electronic')) ?></button>
            </div>

            <div class="onn-svc-grid reveal">
                <?php foreach ($featuredServices as $svc): ?>
                    <article class="onn-svc-card" data-home-svc-card="<?= e($svc['filter']) ?>">
                        <span class="onn-svc-cat"><?= e($svc['category']) ?></span>
                        <h3><?= e($svc['title']) ?></h3>
                        <p><?= e($svc['summary']) ?></p>
                        <div class="onn-svc-actions">
                            <a
                                href="<?= BASE_URL ?>/contact.html?topic=<?= urlencode($svc['title']) ?>"
                                class="onn-svc-quote"
                                data-open-appointment="<?= e($svc['enquiryType']) ?>"
                            >
                                <?= e(t('home_svc_enquire')) ?>
                            </a>
                            <a href="<?= BASE_URL ?>/services.html<?= e($svc['anchor']) ?>" class="onn-svc-detail">
                                <?= e(t('home_svc_scope')) ?>
                            </a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

            <div class="onn-svc-footer">
                <a href="<?= BASE_URL ?>/services.html" class="button dark">
                    <?= e(t('home_svc_view_all')) ?>
                </a>
            </div>
        </div>
    </section>

    <!-- 4. Group Facts and Figures with India Map (SIS India-inspired) -->
    <?php require __DIR__ . '/components/group_facts.php'; ?>

    <!-- 5. Industries & Environments We Protect (AUS-inspired) -->
    <section class="section wrap onn-industries-band" id="industries">
        <div class="section-heading reveal">
            <div>
                <div class="eyebrow"><span></span> <?= e(t('home_ind_eyebrow')) ?></div>
                <h2><?= e(t('home_ind_h2')) ?></h2>
            </div>
            <div>
                <p><?= e(t('home_ind_sub')) ?></p>
                <a href="<?= BASE_URL ?>/services.html#environments" class="inline-link">
                    <?= e(t('home_ind_cta')) ?>
                </a>
            </div>
        </div>

        <div class="onn-ind-grid reveal">
            <?php foreach ($environments as $env): ?>
                <article class="onn-ind-card">
                    <span class="onn-ind-num"><?= e($env['number']) ?></span>
                    <h3><?= e($env['name']) ?></h3>
                    <p class="onn-ind-tagline"><?= e($env['tagline']) ?></p>
                    <p class="onn-ind-priorities"><?= e($env['priorities']) ?></p>
                    <a href="<?= BASE_URL ?>/services.html#environments" class="inline-link">
                        <?= e(t('home_ind_cta')) ?>
                    </a>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- 6. Leadership, Mission & Strategic Thrust Areas (SIS India-inspired) -->
    <section class="onn-leadership-section" id="governance">
        <div class="wrap onn-lead-grid">
            <div class="onn-lead-narrative reveal">
                <div class="eyebrow light"><span></span> <?= e(t('home_lead_eyebrow')) ?></div>
                <h2><?= e(t('home_lead_h2')) ?></h2>

                <div class="onn-mv-grid">
                    <div class="onn-mv-box">
                        <h3><?= e(t('home_lead_mission_label')) ?></h3>
                        <p><?= e($aboutHighlights['mission'] ?? '') ?></p>
                    </div>
                    <div class="onn-mv-box">
                        <h3><?= e(t('home_lead_vision_label')) ?></h3>
                        <p><?= e($aboutHighlights['vision'] ?? '') ?></p>
                    </div>
                </div>

                <?php if (!empty($aboutHighlights['thrustAreas'])): ?>
                    <h3 class="onn-thrust-heading"><?= e(t('home_lead_thrust_label')) ?></h3>
                    <ol class="onn-thrust-list">
                        <?php foreach ($aboutHighlights['thrustAreas'] as $idx => $item): ?>
                            <li>
                                <span>0<?= $idx + 1 ?></span>
                                <span><?= e($item) ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ol>
                <?php endif; ?>

                <div class="onn-lead-actions">
                    <a href="<?= BASE_URL ?>/about.html" class="button">
                        <?= e(t('home_lead_about_btn')) ?>
                    </a>
                    <a href="<?= BASE_URL ?>/policies.html" class="button dark onn-btn-outline">
                        <?= e(t('home_lead_policy_btn')) ?>
                    </a>
                </div>
            </div>

            <div class="onn-lead-cards reveal">
                <?php foreach ($leadership as $leader): ?>
                    <article class="onn-leader-card">
                        <div class="onn-leader-top">
                            <div class="onn-leader-monogram" aria-hidden="true">
                                <?= e($leader['initials']) ?>
                            </div>
                            <div>
                                <span class="onn-leader-badge"><?= e(t('home_lead_card_badge')) ?></span>
                                <h3><?= e($leader['name']) ?></h3>
                                <p class="onn-leader-exp"><?= e($leader['experience']) ?></p>
                            </div>
                        </div>
                        <p class="onn-leader-role"><?= e($leader['roleLabel']) ?></p>
                        <p class="onn-leader-note"><?= e($leader['note']) ?></p>
                    </article>
                <?php endforeach; ?>

                <article class="onn-reg-card">
                    <span class="onn-leader-badge">CORPORATE REGISTRATION</span>
                    <h3><?= e($companyInfo['name'] ?? 'ONN Security & Intelligence Solutions Pvt. Ltd.') ?></h3>
                    <dl class="onn-reg-dl">
                        <div>
                            <dt>CIN</dt>
                            <dd><?= e($companyInfo['cin'] ?? 'U74910PN2021PTC201246') ?></dd>
                        </div>
                        <div>
                            <dt>Established</dt>
                            <dd><?= e($companyInfo['founded'] ?? '2021') ?></dd>
                        </div>
                        <div>
                            <dt>Headquarters</dt>
                            <dd><?= e($companyInfo['location'] ?? 'Talegaon Dabhade, Pune') ?></dd>
                        </div>
                        <div>
                            <dt>Hours</dt>
                            <dd><?= e($companyInfo['hours'] ?? 'Sun–Fri: 08:30 AM – 09:00 PM') ?></dd>
                        </div>
                    </dl>
                </article>
            </div>
        </div>
    </section>

    <!-- 7. Dual-Funnel Careers Banner (AUS + SIS India-inspired) -->
    <section class="section wrap">
        <div class="careers onn-careers-banner reveal" id="careers" style="margin-bottom:0;">
            <div class="career-image">
                <img alt="Security personnel in formation" loading="lazy" src="<?= MEDIA_PATH ?>/other.jpg">
                <div class="photo-label">THE PEOPLE BEHIND THE PROTECTION</div>
            </div>
            <div class="career-copy">
                <div class="eyebrow"><span></span> <?= e(t('home_careers_eyebrow')) ?></div>
                <h2><?= e(t('home_careers_h2')) ?></h2>
                <p><?= e(t('home_careers_sub')) ?></p>
                <div class="role-tags">
                    <span>Security Guard</span>
                    <span>Supervisor &amp; Sales</span>
                    <span>Facility Support</span>
                    <span>Management</span>
                </div>
                <div class="onn-career-ctas">
                    <a class="button dark" href="<?= BASE_URL ?>/careers.html" target="_blank" rel="noopener">
                        <?= e(t('home_careers_cta')) ?> <span>↗</span><span class="sr-only"> (opens in a new tab)</span>
                    </a>
                    <a class="button" href="<?= BASE_URL ?>/recruitment.html#three-tiers">
                        <?= e(t('home_careers_quick_cta')) ?>
                    </a>
                </div>
                <small><?= e(t('home_careers_note')) ?></small>
            </div>
        </div>
    </section>

    <!-- 8. Client Feedback, Latest Updates & Operations Gallery (SIS India-inspired) -->
    <section class="onn-proof-section" id="updates">
        <div class="wrap">
            <div class="onn-proof-split reveal">
                <div>
                    <div class="eyebrow"><span></span> <?= e(t('home_proof_eyebrow')) ?></div>
                    <h2><?= e(t('home_proof_h2')) ?></h2>
                    <div class="onn-testimonials-stack">
                        <?php foreach ($clientTestimonials as $review): ?>
                            <blockquote class="onn-quote-card">
                                <p>“<?= e($review['quote']) ?>”</p>
                                <footer>
                                    <strong><?= e($review['author']) ?></strong>
                                    <span><?= e($review['context']) ?></span>
                                </footer>
                            </blockquote>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div>
                    <div class="eyebrow"><span></span> <?= e(t('home_updates_eyebrow')) ?></div>
                    <h2><?= e(t('home_updates_h2')) ?></h2>
                    <div class="onn-updates-stack">
                        <?php foreach ($companyUpdates as $upd): ?>
                            <article class="onn-update-card">
                                <span class="onn-update-tag"><?= e($upd['tag']) ?></span>
                                <h3><?= e($upd['title']) ?></h3>
                                <p><?= e($upd['summary']) ?></p>
                                <a
                                    href="<?= BASE_URL . e($upd['href']) ?>"
                                    class="inline-link"
                                    <?= !empty($upd['newTab']) ? 'target="_blank" rel="noopener"' : '' ?>
                                >
                                    View details <?= !empty($upd['newTab']) ? '↗' : '→' ?>
                                    <?php if (!empty($upd['newTab'])): ?><span class="sr-only"> (opens in a new tab)</span><?php endif; ?>
                                </a>
                            </article>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <div class="onn-gallery-block reveal">
                <div class="onn-gallery-head">
                    <div>
                        <div class="eyebrow"><span></span> <?= e(t('home_gallery_eyebrow')) ?></div>
                        <h3><?= e(t('home_gallery_h2')) ?></h3>
                    </div>
                </div>
                <div class="onn-gallery-grid">
                    <?php foreach ($galleryPreview as $photo): ?>
                        <figure class="onn-gallery-item">
                            <img src="<?= e($photo['src']) ?>" alt="<?= e($photo['alt']) ?>" loading="lazy">
                            <figcaption><?= e($photo['caption']) ?></figcaption>
                        </figure>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- 9. Bold Red Pre-Footer CTA Strip (SIS India + AUS-inspired) -->
    <section class="onn-red-cta">
        <div class="wrap onn-red-cta-inner">
            <div>
                <span class="onn-red-eyebrow"><?= e(t('home_cta_eyebrow')) ?></span>
                <h2><?= e(t('home_cta_h2')) ?></h2>
                <p><?= e(t('home_cta_sub')) ?></p>
            </div>
            <div class="onn-red-actions">
                <a class="button onn-btn-white" href="<?= BASE_URL ?>/contact.html" data-open-appointment="Business / Security Services">
                    <?= e(t('appt_cta')) ?> <span>↗</span>
                </a>
                <a class="button dark" href="tel:<?= e($companyInfo['primaryPhone'] ?? '08048046850') ?>">
                    <?= e(t('home_cta_call')) ?>
                </a>
                <a class="button onn-btn-outline-white" href="<?= BASE_URL ?>/recruitment.html#three-tiers">
                    <?= e(t('home_hero_talk')) ?> →
                </a>
            </div>
        </div>
    </section>
</main>

<?php 
require __DIR__ . '/includes/footer.php';
require __DIR__ . '/includes/scripts.php';
?>
