<?php
declare(strict_types=1);

/**
 * Careers Hub Page
 */

require_once __DIR__ . '/config/app.php';
$careersConfig = require __DIR__ . '/config/careers.php';
$companyConfig = require __DIR__ . '/config/company.php';

$sampleRoles = $companyConfig['sampleRoles'] ?? [];
$careerCategories = $careersConfig['careerCategories'] ?? [];
$employeeStoryCards = $careersConfig['employeeStoryCards'] ?? [];
$careerProgressionTracks = $careersConfig['careerProgressionTracks'] ?? [];
$learningAreas = $careersConfig['learningAreas'] ?? [];
$hiringJourneySteps = $careersConfig['hiringJourneySteps'] ?? [];
$careersFaqs = $careersConfig['careersFaqs'] ?? [];

$pageTitle = 'Careers';
$pageDescription = 'Build your career with ONN Security. Explore opportunities in security guarding, supervision, electronic security and facility support across India.';
$extraScripts = ['careers_filter.js', 'accordion.js'];

require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/navbar.php';
?>

<main id="main">
    <!-- Full-Width Search Strip Directly Below Header & Above Hero -->
    <section class="careers-search-strip" id="careers-job-search" aria-label="Search Career Opportunities" style="background:#f4f5f3;border-bottom:1px solid #dbe1e4;padding:16px 0;">
        <div class="wrap">
            <form
                id="careers-search-form"
                role="search"
                aria-label="Search job openings"
                style="display:grid;grid-template-columns:1.2fr 1.5fr auto;gap:12px;align-items:end;"
            >
                <div>
                    <label for="search-keyword-input" style="display:block;font-size:11px;font-weight:700;letter-spacing:0.8px;color:#152a3a;margin-bottom:4px;text-transform:uppercase;">Role or Keyword</label>
                    <input
                        id="search-keyword-input"
                        type="text"
                        placeholder="e.g. Supervisor, Security Officer"
                        autocomplete="off"
                        style="width:100%;padding:10px 12px;border:1px solid #cfd6da;background:#fff;margin:0;"
                    >
                </div>

                <div>
                    <span style="display:block;font-size:11px;font-weight:700;letter-spacing:0.8px;color:#152a3a;margin-bottom:4px;text-transform:uppercase;">Location (Country / State / City)</span>
                    <div style="display:grid;grid-template-columns:1fr 1fr 1.2fr;gap:8px;">
                        <select id="search-country-select" aria-label="Country" style="padding:10px 8px;border:1px solid #cfd6da;background:#fff;margin:0;">
                            <option value="India" selected>India</option>
                        </select>
                        <select id="search-state-select" aria-label="State" style="padding:10px 8px;border:1px solid #cfd6da;background:#fff;margin:0;">
                            <option value="all">All states</option>
                            <option value="Maharashtra">Maharashtra</option>
                        </select>
                        <input
                            id="search-location-input"
                            type="text"
                            list="careers-city-list"
                            aria-label="City"
                            placeholder="City (e.g. Pune)"
                            autocomplete="off"
                            style="padding:10px 10px;border:1px solid #cfd6da;background:#fff;margin:0;"
                        >
                        <datalist id="careers-city-list">
                            <option value="Pune">
                        </datalist>
                    </div>
                </div>

                <div>
                    <button type="submit" class="button small" style="padding:11px 18px;white-space:nowrap;">
                        Search Jobs <span>→</span>
                    </button>
                </div>
            </form>
        </div>
        <style>
            @media (max-width: 860px) {
                #careers-search-form { grid-template-columns: 1fr !important; }
                #careers-search-form > div:nth-child(2) > div { grid-template-columns: 1fr !important; }
                #careers-search-form button[type="submit"] { width: 100%; justify-content: center; }
            }
        </style>
    </section>

    <!-- ===================================================================
        PHASE 6.1: Dedicated Careers Hero Section
        =================================================================== -->
    <section class="careers-hero" aria-label="Careers Introduction">
        <div class="careers-hero-media">
            <img
                src="<?= MEDIA_PATH ?>/other.jpg"
                alt="ONN Security team of uniformed Indian security professionals standing together"
                class="careers-hero-img"
                loading="eager"
                fetchpriority="high"
            >
            <div class="careers-hero-shade" aria-hidden="true"></div>
        </div>

        <div class="wrap careers-hero-inner">
            <div class="careers-hero-content">
                <div class="careers-hero-eyebrow">
                    <span class="eyebrow-accent" aria-hidden="true"></span>
                    <span>CAREERS AT ONN</span>
                </div>

                <h1 class="careers-hero-title">
                    Build Your Career With <span class="brand-accent">ONN Security</span>
                </h1>

                <p class="careers-hero-description">
                    Be part of a team that protects people, secures workplaces and creates safer environments across India.
                </p>

                <div class="careers-hero-badges" aria-label="Career highlights">
                    <span class="hero-pill">Professional Training</span>
                    <span class="hero-pill">Structured Growth</span>
                    <span class="hero-pill">Pan-India Deployment</span>
                </div>

                <div style="margin-top:20px;"><a class="button" href="<?= BASE_URL ?>/recruitment.html#three-tiers"><?= e(t("home_hero_talk")) ?> <span>↗</span></a></div>
            </div>

                    </div>
    </section>

    <!-- Step 2: 8 Career Areas Grid (4 col desktop / 2 col tablet / 1 col mobile) -->
    <section class="wrap section" id="career-areas" aria-label="Career Areas">
        <style>
            .career-areas-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 18px; margin-top: 24px; }
            @media (max-width: 1024px) { .career-areas-grid { grid-template-columns: repeat(2, 1fr); } }
            @media (max-width: 600px) { .career-areas-grid { grid-template-columns: 1fr; } }
        </style>
        <div class="eyebrow">CAREER AREAS</div>
        <h2>Explore Career Areas at ONN</h2>
        <div class="career-areas-grid">
            <?php foreach ($careerCategories as $area):
                $areaCount = 0;
                foreach ($sampleRoles as $sr) {
                    if (strcasecmp($sr["team"] ?? "", $area["teamFilter"] ?? "") === 0) {
                        $areaCount++;
                    }
                }
            ?>
                <article style="border:1px solid #dbe1e4;background:#fff;display:flex;flex-direction:column;justify-content:space-between;">
                    <div>
                        <img src="<?= MEDIA_PATH ?>/<?= e($area["image"]) ?>" alt="<?= e($area["title"]) ?>" style="width:100%;height:150px;object-fit:cover;display:block;">
                        <div style="padding:16px;">
                            <div style="font-size:11px;font-weight:700;color:<?= $areaCount > 0 ? "#287452" : "#64717b" ?>;margin-bottom:6px;">
                                <?= $areaCount > 0 ? ($areaCount . " sample " . ($areaCount === 1 ? "vacancy" : "vacancies")) : "No vacancies listed." ?>
                            </div>
                            <h3 style="font-size:17px;margin:0 0 6px;color:var(--navy);"><?= e($area["title"]) ?></h3>
                            <p style="font-size:13px;color:#64717b;margin:0;line-height:1.5;"><?= e($area["description"]) ?></p>
                        </div>
                    </div>
                    <div style="padding:0 16px 16px;display:flex;gap:8px;flex-wrap:wrap;">
                        <button
                            type="button"
                            class="button small"
                            style="flex:1;justify-content:center;padding:9px 10px;font-size:12px;"
                            onclick="var jf=document.getElementById('job-filter');if(jf){jf.value=<?= htmlspecialchars(json_encode($area['teamFilter']), ENT_QUOTES, 'UTF-8') ?>;jf.dispatchEvent(new Event('change'));}document.getElementById('careers-listings')?.scrollIntoView({behavior:'smooth'});"
                        >
                            View Jobs
                        </button>
                        <a
                            href="<?= BASE_URL ?>/career_area.html?area=<?= e($area["slug"]) ?>"
                            class="button small dark"
                            style="flex:1;justify-content:center;padding:9px 10px;font-size:12px;background:#fff;color:#0d2233;border:1px solid #0d2233;"
                        >
                            Learn More
                        </a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- ===================================================================
        PHASE 6.2: Explore Career Areas Section
        =================================================================== -->
    <section class="career-areas-section" id="explore-career-areas" aria-label="Explore Career Opportunities">
        <div class="wrap">
            <div class="career-areas-header">
                <div class="eyebrow">CAREER PATHWAYS</div>
                <h2 class="career-areas-title">Explore Career Opportunities</h2>
                <p class="career-areas-description">
                    Find your place in a team dedicated to protecting people, supporting businesses and creating safer environments.
                </p>
            </div>

            <div class="career-areas-grid">
                <?php foreach ($careerCategories as $category): ?>
                    <article
                        class="career-area-card"
                        role="button"
                        tabindex="0"
                        data-category-id="<?= e($category['id']) ?>"
                        data-keyword="<?= e($category['searchKeyword'] ?? '') ?>"
                        data-team="<?= e($category['teamFilter'] ?? 'all') ?>"
                    >
                        <div class="career-area-media">
                            <img
                                src="<?= e($category['image']) ?>"
                                alt="<?= e($category['imageAlt']) ?>"
                                class="career-area-img"
                                loading="lazy"
                            >
                            <div class="career-area-overlay" aria-hidden="true"></div>
                            <?php if (!empty($category['requiresConfirmation'])): ?>
                                <span class="confirmation-pill" title="Specific vacancies require client confirmation">
                                    Client confirmation required
                                </span>
                            <?php endif; ?>
                        </div>

                        <div class="career-area-body">
                            <h3 class="career-area-name"><?= e($category['title']) ?></h3>
                            <p class="career-area-text"><?= e($category['description']) ?></p>

                            <div class="career-area-footer">
                                <span class="career-area-action" aria-label="Explore <?= e($category['title']) ?> roles">
                                    <span>Explore roles</span>
                                    <span aria-hidden="true" class="action-arrow">↗</span>
                                </span>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

            <div class="career-areas-note">
                <p>
                    <strong>Note on career categories:</strong> Category pathways reflect ONN Security service specialisms. Live openings, eligibility criteria and posting locations are verified prior to formal intake.
                </p>
            </div>
        </div>
    </section>

    <!-- ===================================================================
        PHASE 6.3: Featured Career Opportunities Section
        =================================================================== -->
    <section class="wrap section featured-jobs-section" id="careers-listings" aria-label="Featured Career Opportunities">
        <div class="featured-jobs-top">
            <div class="featured-jobs-heading-group">
                <div class="eyebrow">FEATURED ROLES</div>
                <h2 class="featured-jobs-title">Featured Career Opportunities</h2>
                <p class="featured-jobs-subtitle">
                    Explore available opportunities and take the next step in your career with ONN Security.
                </p>
            </div>

            <label class="team-filter-label" for="job-filter">
                Filter by team
                <select id="job-filter" class="job-filter-select">
                    <option value="all">All teams</option>
                    <option value="Guarding">Guarding</option>
                    <option value="Supervision">Supervision</option>
                    <option value="Site support">Site support</option>
                </select>
            </label>
        </div>

        <!-- Search Feedback / Active Filter Summary -->
        <div id="search-active-bar" class="search-active-bar" role="status" style="display: none;">
            <span id="search-active-text"></span>
            <button
                type="button"
                id="search-reset-btn"
                class="search-reset-btn"
                aria-label="Clear active search filters"
            >
                Clear search ×
            </button>
        </div>

        <div class="featured-jobs-meta-row">
            <p class="job-count" id="job-count" role="status">
                <?= count($sampleRoles) ?> sample roles
            </p>
            <span class="demo-badge-inline">
                Demonstration roles · Official vacancies to be confirmed by ONN HR
            </span>
        </div>

        <p class="demo-note">
            Demo vacancies for presentation only. These are not confirmed job offers or current openings. Live openings, locations and eligibility will be confirmed by ONN.
        </p>

        <!-- No roles matched empty state -->
        <div id="no-roles-card" class="no-roles-card" style="display: none;">
            <h3>No roles match your search</h3>
            <p>
                No sample vacancies found matching your criteria. Try adjusting your keyword or city, or clear the search to view all sample positions.
            </p>
            <button type="button" class="button small" id="reset-no-roles-btn">
                Reset search filters
            </button>
        </div>

        <!-- Featured Jobs Grid -->
        <div class="featured-jobs-grid" id="featured-jobs-grid">
            <?php foreach ($sampleRoles as $role): ?>
                <article
                    class="featured-job-card"
                    data-role-id="<?= $role['roleId'] ?>"
                    data-team="<?= e($role['team']) ?>"
                    data-title="<?= e($role['title']) ?>"
                    data-location="<?= e($role['location']) ?>"
                    data-desc="<?= e($role['description']) ?>"
                    data-overview="<?= e($role['overview']) ?>"
                    data-qualifications="<?= e($role['qualifications']) ?>"
                    data-employment-type="<?= e($role['employmentType']) ?>"
                    data-image="<?= e($role['image']) ?>"
                    data-image-alt="<?= e($role['imageAlt']) ?>"
                    data-duties='<?= json_encode($role['duties']) ?>'
                >
                    <div class="featured-job-header">
                        <div class="featured-job-media">
                            <img
                                src="<?= e($role['image']) ?>"
                                alt="<?= e($role['imageAlt'] ?? $role['title']) ?>"
                                class="featured-job-photo"
                                loading="lazy"
                            >
                        </div>
                        <div class="featured-job-header-text">
                            <span class="featured-job-team"><?= e($role['teamLabel'] ?? $role['team']) ?></span>
                            <h3 class="featured-job-title"><?= e($role['title']) ?></h3>
                        </div>
                    </div>

                    <div class="featured-job-tags">
                        <span class="job-meta-pill">
                            <svg class="meta-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                                <circle cx="12" cy="10" r="3"></circle>
                            </svg>
                            <?= e($role['location'] ?? 'Location to be confirmed') ?>
                        </span>
                        <span class="job-meta-pill">
                            <svg class="meta-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="12" cy="12" r="10"></circle>
                                <polyline points="12 6 12 12 16 14"></polyline>
                            </svg>
                            <?= e($role['employmentType'] ?? 'Details to be confirmed') ?>
                        </span>
                    </div>

                    <p class="featured-job-desc"><?= e($role['description']) ?></p>

                    <?php if (!empty($role['qualifications'])): ?>
                        <div class="featured-job-qual">
                            <span class="qual-label">Qualifications:</span>
                            <span class="qual-value"><?= e($role['qualifications']) ?></span>
                        </div>
                    <?php endif; ?>

                    <div class="featured-job-actions">
                        <a
                            class="job-btn-secondary view-details-btn"
                            href="<?= BASE_URL ?>/job.html?slug=<?= e($role['slug']) ?>"
                        >
                            View Details
                        </a>

                        <a
                            class="button dark job-btn-primary"
                            href="<?= BASE_URL ?>/recruitment.html?role=<?= $role['roleId'] ?>"
                        >
                            Apply Now ↗
                        </a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Phase 6.3 Details Modal Dialog -->
    <?php require __DIR__ . '/includes/modal_role_details.php'; ?>

    <!-- ===================================================================
        PHASE 6.4: Employee Stories & Career Growth Section
        =================================================================== -->
    <section class="career-growth-section" aria-label="Life at ONN and Career Growth">
        <div class="wrap">
            <!-- Section Introduction -->
            <div class="career-growth-header">
                <div class="eyebrow">LIFE AT ONN</div>
                <h2 class="career-growth-title">Grow Your Career With Purpose</h2>
                <p class="career-growth-subtitle">
                    Build practical skills, take on new responsibilities, and explore opportunities to grow in the security and facility services industry.
                </p>
            </div>

            <!-- 3 Story Cards -->
            <div class="story-cards-grid">
                <?php foreach ($employeeStoryCards as $card): ?>
                    <article class="story-card">
                        <div class="story-card-media">
                            <img
                                src="<?= e($card['image']) ?>"
                                alt="<?= e($card['imageAlt']) ?>"
                                class="story-card-img"
                                loading="lazy"
                            >
                            <span class="story-badge"><?= e($card['badge']) ?></span>
                        </div>
                        <div class="story-card-body">
                            <span class="story-track-label"><?= e($card['track']) ?></span>
                            <h3 class="story-title"><?= e($card['title']) ?></h3>
                            <p class="story-perspective"><?= e($card['perspective']) ?></p>
                            <div class="story-focus">
                                <span class="focus-label">Core Focus:</span>
                                <span class="focus-text"><?= e($card['keyFocus']) ?></span>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

            <!-- Career Growth Pathway -->
            <div class="progression-container">
                <div class="progression-header">
                    <span class="progression-eyebrow">CAREER PROGRESSION</span>
                    <h3 class="progression-title">Your Career. Your Next Step.</h3>
                    <p class="progression-subtitle">
                        Illustrative pathways highlighting how professional competence, leadership readiness, and operational discipline guide career advancement.
                    </p>
                </div>

                <div class="progression-tracks-wrap">
                    <?php foreach ($careerProgressionTracks as $track): ?>
                        <div class="progression-track-block">
                            <h4 class="track-name"><?= e($track['title']) ?></h4>
                            <div class="progression-flow">
                                <?php foreach ($track['steps'] as $idx => $step): ?>
                                    <div class="progression-step-item">
                                        <div class="step-circle-wrap">
                                            <span class="step-number"><?= $idx + 1 ?></span>
                                            <?php if ($idx < count($track['steps']) - 1): ?>
                                                <span class="step-connector" aria-hidden="true"></span>
                                            <?php endif; ?>
                                        </div>
                                        <div class="step-info">
                                            <h5 class="step-role-title"><?= e($step['role']) ?></h5>
                                            <p class="step-role-desc"><?= e($step['desc']) ?></p>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="progression-disclaimer">
                    <p>
                        <strong>Illustrative Notice:</strong> Actual career progression depends on role availability, performance, qualifications, and ONN HR policies. Specific positions and promotion timelines are subject to company requirements.
                    </p>
                </div>
            </div>

            <!-- Learning & Development -->
            <div class="learning-container">
                <div class="learning-header">
                    <span class="learning-eyebrow">CAPABILITY BUILDING</span>
                    <h3 class="learning-title">Learning &amp; Professional Development</h3>
                    <p class="learning-subtitle">
                        Core areas in which security and facility professionals develop their competencies throughout their journey with ONN.
                    </p>
                </div>

                <div class="learning-grid">
                    <?php foreach ($learningAreas as $idx => $area): ?>
                        <div class="learning-card">
                            <div class="learning-card-icon-wrap" aria-hidden="true">
                                <span class="learning-index">0<?= $idx + 1 ?></span>
                            </div>
                            <h4 class="learning-card-title"><?= e($area['title']) ?></h4>
                            <p class="learning-card-desc"><?= e($area['desc']) ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="learning-note">
                    <small>
                        Training modules and skill development initiatives are governed by operational requirements and confirmed by ONN HR.
                    </small>
                </div>
            </div>
        </div>
    </section>

    <!-- Workplace Culture & Approach -->
    <section class="approach">
        <div class="wrap">
            <div class="eyebrow light">WORK WITH PURPOSE</div>
            <h2>
                Professionalism shows<br>
                in everyday actions.
            </h2>
            <div class="three-cols">
                <div>
                    <h3>Be observant</h3>
                    <p>Pay attention to your surroundings, follow instructions and communicate information clearly.</p>
                </div>
                <div>
                    <h3>Be respectful</h3>
                    <p>Work courteously with colleagues, visitors and site teams, even during busy periods.</p>
                </div>
                <div>
                    <h3>Be dependable</h3>
                    <p>Understand your assigned duties, keep accurate records and make handovers useful.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ===================================================================
        PHASE 6.5: How to Get Hired & FAQs
        =================================================================== -->
    <section class="hiring-process-section" id="how-to-get-hired" aria-label="How to Get Hired">
        <div class="wrap">
            <div class="hiring-process-header">
                <div class="eyebrow">YOUR APPLICATION JOURNEY</div>
                <h2 class="hiring-process-title">Your Next Opportunity Starts Here</h2>
                <p class="hiring-process-subtitle">
                    Explore opportunities with ONN Security and follow the application process to express your interest.
                </p>
            </div>

            <div class="hiring-steps-grid">
                <?php foreach ($hiringJourneySteps as $idx => $item): ?>
                    <div class="hiring-step-card">
                        <div class="step-badge-row">
                            <span class="step-badge-number"><?= e($item['step']) ?></span>
                            <?php if ($idx < count($hiringJourneySteps) - 1): ?>
                                <span class="step-badge-arrow" aria-hidden="true">→</span>
                            <?php endif; ?>
                        </div>
                        <h3 class="hiring-step-title"><?= e($item['title']) ?></h3>
                        <p class="hiring-step-summary"><?= e($item['summary']) ?></p>
                        <div class="hiring-step-footer">
                            <span class="step-guidance-pill"><?= e($item['guidance']) ?></span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="hiring-process-note">
                <p>
                    <strong>General Application Journey:</strong> The recruitment steps above describe our general candidate pathway, subject to ONN HR confirmation. Individual selection rounds, verification checks, and timelines vary based on operational requirements.
                </p>
            </div>
        </div>
    </section>

    <!-- Accessible Careers FAQ Section -->
    <section class="careers-faq-section" id="careers-faq" aria-label="Frequently Asked Questions">
        <div class="wrap">
            <div class="careers-faq-header">
                <div class="eyebrow">FREQUENTLY ASKED QUESTIONS</div>
                <h2 class="careers-faq-title">Answers to Common Questions</h2>
                <p class="careers-faq-subtitle">
                    Find clear, transparent information regarding applications, eligibility, documentation, and career opportunities at ONN Security.
                </p>
            </div>

            <div class="careers-accordion" role="region" aria-label="Careers Frequently Asked Questions">
                <?php foreach ($careersFaqs as $idx => $faq): 
                    $isOpen = ($idx === 0);
                ?>
                    <div class="accordion-item <?= $isOpen ? 'open' : '' ?>" id="item-<?= e($faq['id']) ?>">
                        <button
                            type="button"
                            class="accordion-trigger"
                            aria-expanded="<?= $isOpen ? 'true' : 'false' ?>"
                            aria-controls="faq-answer-<?= e($faq['id']) ?>"
                            id="faq-btn-<?= e($faq['id']) ?>"
                        >
                            <span class="accordion-question-text"><?= e($faq['question']) ?></span>
                            <span class="accordion-icon" aria-hidden="true">
                                <?= $isOpen ? '−' : '+' ?>
                            </span>
                        </button>

                        <div
                            id="faq-answer-<?= e($faq['id']) ?>"
                            class="accordion-panel"
                            role="region"
                            aria-labelledby="faq-btn-<?= e($faq['id']) ?>"
                            <?= !$isOpen ? 'hidden' : '' ?>
                        >
                            <div class="accordion-content">
                                <p><?= e($faq['answer']) ?></p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Contact / Application Call to Action -->
            <div class="careers-cta-banner">
                <div class="cta-banner-content">
                    <h3 class="cta-banner-title">Ready to Take the Next Step?</h3>
                    <p class="cta-banner-text">
                        Explore the available opportunities and submit your application through our careers portal.
                    </p>
                </div>
                <div class="cta-banner-actions">
                    <button
                        type="button"
                        class="button secondary cta-btn-explore"
                        id="cta-explore-btn"
                    >
                        Explore Opportunities
                    </button>
                    <a
                        class="button dark cta-btn-apply"
                        href="<?= BASE_URL ?>/recruitment.html"
                    >
                        Apply Now ↗
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- ===================================================================
        PHASE 6.6: Job Alerts Section
        =================================================================== -->
    <section class="job-alerts-section" id="job-alerts" aria-label="Job Alerts">
        <div class="wrap">
            <div class="job-alerts-card">
                <div class="job-alerts-content">
                    <div class="job-alerts-badge-row">
                        <span class="job-alerts-status-pill">JOB ALERTS — COMING SOON</span>
                    </div>
                    <div class="eyebrow">STAY CONNECTED</div>
                    <h2 class="job-alerts-title">Be Ready for Your Next Opportunity</h2>
                    <p class="job-alerts-description">
                        New opportunities may become available as ONN Security's operational requirements evolve. Visit our Careers page to explore confirmed openings.
                    </p>
                    <div class="job-alerts-notice">
                        <small>
                            <strong>Note:</strong> Automated notifications and candidate email alerts are currently under development. To review active opportunities, browse our featured roles below.
                        </small>
                    </div>
                </div>

                <div class="job-alerts-action-wrap">
                    <button
                        type="button"
                        class="button dark job-alerts-btn"
                        id="job-alerts-scroll-btn"
                    >
                        <span>Explore Current Opportunities</span>
                        <span aria-hidden="true">↑</span>
                    </button>
                </div>
            </div>
        </div>
    </section>
</main>

<?php 
require __DIR__ . '/includes/footer.php';
require __DIR__ . '/includes/scripts.php';
?>

