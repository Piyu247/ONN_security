<?php
declare(strict_types=1);

/**
 * Services Hub Page
 */

require_once __DIR__ . '/config/app.php';
$servicesConfig = require __DIR__ . '/config/services.php';
$filterOptions = $servicesConfig['serviceFilterOptions'] ?? [];
$environments = $servicesConfig['serviceEnvironments'] ?? [];

$pageTitle = 'Services';
$pageDescription = 'Explore the support behind a considered security plan. Start with your site, then define the people, technology and responsibilities it needs.';
$extraScripts = ['services_filter.js'];

require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/navbar.php';
?>

<main id="main">
    <section class="page-intro">
        <div class="wrap">
            <div class="eyebrow">OUR SERVICES</div>
            <h1>Security services.</h1>
            <p>Choose a service. Explore the responsibilities and the environments it can support.</p>
        </div>
    </section>

    <!-- Phase 4: Service Filter Selection Bar -->
    <section class="service-filter-section" aria-label="Service Filter">
        <div class="wrap service-filter-inner">
            <div class="filter-select-wrapper">
                <label for="service-select" class="filter-select-label">
                    Filter by service:
                </label>
                <div class="select-container">
                    <select id="service-select" class="service-dropdown-select">
                        <?php foreach ($filterOptions as $opt): ?>
                            <option 
                                value="<?= e($opt['id']) ?>"
                                data-target="<?= e($opt['targetElementId'] ?? '') ?>"
                                data-requires-confirmation="<?= !empty($opt['requiresConfirmation']) ? 'true' : 'false' ?>"
                            >
                                <?= e($opt['label']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <button
                    type="button"
                    class="filter-reset-btn"
                    id="filter-reset-btn"
                    aria-label="Reset to all services"
                    style="display: none;"
                >
                    Reset to all services ×
                </button>
            </div>

            <!-- Active Filter Guidance / Status Feedback -->
            <div id="filter-status-box" class="filter-status-box" role="status" style="display: none;">
                <div class="status-tag" id="status-tag">ACTIVE SERVICE FILTER</div>
                <p class="status-text" id="status-text"></p>
                <a id="status-enquire-link" href="<?= BASE_URL ?>/contact.html?topic=General%20enquiry" class="button small dark" style="display: none;">
                    Enquire about this capability ↗
                </a>
            </div>
        </div>
    </section>

    <div aria-label="Service sections" class="wrap page-jumps">
        <a href="#guarding">Security personnel ↘</a>
        <a href="#electronic">Electronic security ↘</a>
        <a href="#facility">Manpower &amp; facility support ↘</a>
        <a href="#events">Personal &amp; event security ↘</a>
    </div>

    <section class="wrap section service-chapters">
        <article class="service-chapter reveal" id="guarding">
            <div class="service-lead">
                <div class="eyebrow">01 / SERVICE</div>
                <h2>Security personnel</h2>
                <p>
                    From reception to the site perimeter, guarding brings a visible point of contact to the places people use
                    every day. ONN lists security guards and supervisory support among its services.
                </p>
                <a class="button dark" href="<?= BASE_URL ?>/contact.html?service=0">
                    Discuss security personnel ↗
                </a>
                <p class="service-use">
                    <strong>Potential settings</strong>
                    <br>
                    Offices · Residential communities · Industrial &amp; logistics sites
                </p>
            </div>
            <details class="service-expand">
                <summary>
                    Responsibilities &amp; enquiry checklist <span>+</span>
                </summary>
                <div class="service-detail">
                    <h3>What the brief can cover</h3>
                    <div class="duty">
                        <h4>Access &amp; visitor support</h4>
                        <p>Check entry permissions against the site’s instructions, guide visitors and keep movement records.</p>
                    </div>
                    <div class="duty">
                        <h4>Observation &amp; reporting</h4>
                        <p>Observe assigned areas, record concerns and pass information to the agreed site contact.</p>
                    </div>
                    <div class="duty">
                        <h4>Supervision &amp; handovers</h4>
                        <p>Clarify duties, coordinate the team and communicate outstanding matters between shifts.</p>
                    </div>
                    <div class="brief-note">
                        <b>Bring to the conversation</b>
                        <p>Share your access points, operating hours, visitor volumes and supervision needs.</p>
                    </div>
                </div>
            </details>
        </article>

        <article class="service-chapter reveal" id="electronic">
            <div class="service-lead">
                <div class="eyebrow">02 / SERVICE</div>
                <h2>Electronic security</h2>
                <p>
                    Cameras, access systems and alarms can support the people responsible for a site. ONN’s published
                    offering includes CCTV, access control and fire-safety systems.
                </p>
                <a class="button dark" href="<?= BASE_URL ?>/contact.html?service=1">
                    Discuss electronic security ↗
                </a>
                <p class="service-use">
                    <strong>Potential settings</strong>
                    <br>
                    Offices · Retail &amp; hospitality · Residential communities
                </p>
            </div>
            <details class="service-expand">
                <summary>
                    Responsibilities &amp; enquiry checklist <span>+</span>
                </summary>
                <div class="service-detail">
                    <h3>What the brief can cover</h3>
                    <div class="duty">
                        <h4>CCTV &amp; monitoring</h4>
                        <p>
                            Discuss the areas to be viewed, image detail, lighting conditions and authorised access to recordings.
                        </p>
                    </div>
                    <div class="duty">
                        <h4>Access control</h4>
                        <p>Define who should enter each area and how permissions are issued, reviewed and withdrawn.</p>
                    </div>
                    <div class="duty">
                        <h4>Alarms &amp; maintenance</h4>
                        <p>Discuss alert handling, system checks and maintenance scope alongside the equipment itself.</p>
                    </div>
                    <div class="brief-note">
                        <b>Bring to the conversation</b>
                        <p>Share existing systems, the areas of concern and whether you need a new installation or maintenance.</p>
                    </div>
                </div>
            </details>
        </article>

        <article class="service-chapter reveal" id="facility">
            <div class="service-lead">
                <div class="eyebrow">03 / SERVICE</div>
                <h2>Manpower &amp; facility support</h2>
                <p>
                    ONN lists housekeeping, attendants and facility-related staffing. Start with the tasks your premises
                    need, then define responsibilities and working arrangements.
                </p>
                <a class="button dark" href="<?= BASE_URL ?>/contact.html?service=2">
                    Discuss manpower &amp; facility support ↗
                </a>
                <p class="service-use">
                    <strong>Potential settings</strong>
                    <br>
                    Offices · Hospitality · Education &amp; institutions
                </p>
            </div>
            <details class="service-expand">
                <summary>
                    Responsibilities &amp; enquiry checklist <span>+</span>
                </summary>
                <div class="service-detail">
                    <h3>What the brief can cover</h3>
                    <div class="duty">
                        <h4>Housekeeping support</h4>
                        <p>Outline cleaning areas, task frequency, consumables and site-specific hygiene instructions.</p>
                    </div>
                    <div class="duty">
                        <h4>Attendants &amp; site support</h4>
                        <p>Identify reception, pantry or general support tasks and the appropriate reporting contact.</p>
                    </div>
                    <div class="duty">
                        <h4>Coordination</h4>
                        <p>Agree working hours, task boundaries, handovers and how service feedback will be discussed.</p>
                    </div>
                    <div class="brief-note">
                        <b>Bring to the conversation</b>
                        <p>Share your site size, task list, working hours and any specialist requirements.</p>
                    </div>
                </div>
            </details>
        </article>

        <article class="service-chapter reveal" id="events">
            <div class="service-lead">
                <div class="eyebrow">04 / SERVICE</div>
                <h2>Personal &amp; event security</h2>
                <p>
                    ONN advertises security marshals, bouncers and personal protection. Discuss your event or individual
                    requirements, schedule and specific venue concerns.
                </p>
                <a class="button dark" href="<?= BASE_URL ?>/contact.html?service=3">
                    Discuss event or personal security ↗
                </a>
                <p class="service-use">
                    <strong>Potential settings</strong>
                    <br>
                    Events · Commercial functions · Individual protection requirements
                </p>
            </div>
            <details class="service-expand">
                <summary>
                    Responsibilities &amp; enquiry checklist <span>+</span>
                </summary>
                <div class="service-detail">
                    <h3>What the brief can cover</h3>
                    <div class="duty">
                        <h4>Event entry &amp; marshals</h4>
                        <p>Plan entry flow, manage queues and coordinate with local organisers and venue management.</p>
                    </div>
                    <div class="duty">
                        <h4>Premises &amp; perimeter</h4>
                        <p>Support designated restricted zones and maintain clear lines of communication throughout the event.</p>
                    </div>
                    <div class="duty">
                        <h4>Personal protection</h4>
                        <p>Discuss specific individual concerns, timing, routes and reporting requirements directly with ONN.</p>
                    </div>
                    <div class="brief-note">
                        <b>Bring to the conversation</b>
                        <p>Share event dates, venues, anticipated attendance and specific coordination needs.</p>
                    </div>
                </div>
            </details>
        </article>
    </section>

    <section class="approach">
        <div class="wrap">
            <div class="eyebrow light">FROM ENQUIRY TO SCOPE</div>
            <h2>
                Make the requirement clear.<br>
                Then agree the detail.
            </h2>
            <div class="three-cols">
                <div>
                    <span class="step-number">01</span>
                    <h3>Describe your site</h3>
                    <p>Share the setting, daily activity, present arrangements and priorities.</p>
                </div>
                <div>
                    <span class="step-number">02</span>
                    <h3>Review the requirement</h3>
                    <p>Discuss duties, systems, working hours and whether a site visit is needed.</p>
                </div>
                <div>
                    <span class="step-number">03</span>
                    <h3>Confirm the scope</h3>
                    <p>Agree the service, responsibilities, commercial terms and start arrangements with ONN.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="wrap section faq-section">
        <div>
            <div class="eyebrow">USEFUL TO KNOW</div>
            <h2>Before you enquire.</h2>
        </div>
        <div class="faq-list">
            <details>
                <summary>
                    Can guarding and electronic systems be discussed together?
                    <span aria-hidden="true" class="plus">+</span>
                </summary>
                <div class="faq-answer">
                    <p>
                        Yes. Include both in your brief so that site duties, system access and alert-handling responsibilities
                        can be considered together. Final availability and integration scope must be confirmed by ONN.
                    </p>
                </div>
            </details>

            <details>
                <summary>
                    What determines the service quotation?
                    <span aria-hidden="true" class="plus">+</span>
                </summary>
                <div class="faq-answer">
                    <p>
                        The location, number of posts or tasks, working hours, supervision and any equipment or specialist
                        requirements all help define the scope. Request a site-specific quotation.
                    </p>
                </div>
            </details>

            <details>
                <summary>
                    Can an existing system be reviewed?
                    <span aria-hidden="true" class="plus">+</span>
                </summary>
                <div class="faq-answer">
                    <p>
                        Describe the equipment already installed and the issue you want to address. Compatibility, repair work,
                        replacement parts and maintenance exclusions require assessment.
                    </p>
                </div>
            </details>
        </div>
    </section>

    <section class="mini-cta">
        <div class="wrap">
            <h2>A clear brief is the first step.</h2>
            <a class="button" href="<?= BASE_URL ?>/contact.html">
                Discuss your requirements ↗
            </a>
        </div>
    </section>

    <div class="source-note wrap">
        Company information checked against 
        <a href="https://www.onnsecurity.com/" rel="noopener noreferrer" target="_blank">
            ONN’s published website ↗
        </a>
        . Final service and product scope is confirmed directly with ONN.
    </div>

    <!-- Environments / Industries Section -->
    <section class="wrap section sector-list" id="environments">
        <div class="section-heading">
            <div>
                <div class="eyebrow">SERVICE APPLICATIONS</div>
                <h2>Find your environment.</h2>
                <p>Potential use cases, not a list of ONN clients or completed projects.</p>
            </div>
        </div>

        <?php foreach ($environments as $env): ?>
            <details class="environment-detail">
                <summary><?= e($env['name']) ?></summary>
                <article class="sector-row reveal">
                    <div>
                        <span class="editorial-number"><?= e($env['number']) ?></span>
                        <h2><?= e($env['name']) ?></h2>
                        <p class="sector-tagline"><?= e($env['tagline']) ?></p>
                    </div>
                    <div>
                        <p><?= e($env['description']) ?></p>
                        <div class="sector-columns">
                            <div>
                                <h3>Typical priorities</h3>
                                <p><?= e($env['priorities']) ?></p>
                            </div>
                            <div>
                                <h3>Support to discuss</h3>
                                <p><?= e($env['support']) ?></p>
                            </div>
                        </div>
                        <details class="sector-brief">
                            <summary>
                                What to include in your enquiry <span aria-hidden="true" class="plus">+</span>
                            </summary>
                            <p><?= e($env['enquiryHint']) ?></p>
                        </details>
                        <a class="inline-link" href="<?= BASE_URL ?>/contact.html?industry=<?= $env['index'] ?>">
                            Discuss this environment ↗
                        </a>
                    </div>
                </article>
            </details>
        <?php endforeach; ?>
    </section>
</main>

<?php 
require __DIR__ . '/includes/footer.php';
require __DIR__ . '/includes/scripts.php';
?>

