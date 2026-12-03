<?php
declare(strict_types=1);

/**
 * Recruitment Application Portal Page
 */

require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/handlers/csrf.php';
$companyConfig = require __DIR__ . '/config/company.php';
$sampleRoles = $companyConfig['sampleRoles'] ?? [];

$roleIndex = isset($_GET['role']) ? (int)$_GET['role'] : 0;
if ($roleIndex < 0 || $roleIndex >= count($sampleRoles)) {
    $roleIndex = 0;
}
$currentRole = $sampleRoles[$roleIndex];

$pageTitle = 'Recruitment';
$pageDescription = 'A simple application experience, from role selection to review.';
$extraScripts = ['recruitment_form.js'];

require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/navbar.php';
?>

<main id="main">
    <section class="page-intro">
        <div class="wrap">
            <div class="eyebrow">RECRUITMENT PORTAL</div>
            <h1>
                Take the<br>
                <em>first step.</em>
            </h1>
            <p>A simple application experience, from role selection to review.</p>
        </div>
    </section>

    <section class="wrap section application-layout">
        <aside>
            <a class="inline-link" href="<?= BASE_URL ?>/careers.html">
                ← Back to careers
            </a>
            <h2 id="role-heading"><?= e($currentRole['title']) ?></h2>
            <p id="role-description"><?= e($currentRole['description']) ?></p>
            <ul class="content-list" id="role-duties">
                <?php foreach ($currentRole['duties'] as $duty): ?>
                    <li><?= e($duty) ?></li>
                <?php endforeach; ?>
            </ul>
            <div class="demo-note">Sample role. No live vacancy is implied.</div>
            <h3>Before you begin</h3>
            <p>Use sample contact information for this demo. A selected CV stays on your device and is not uploaded.</p>
            <p>Live eligibility, location, salary and shift details require ONN confirmation.</p>
            <details class="sector-brief">
                <summary>
                    How the review step works <span aria-hidden="true" class="plus">+</span>
                </summary>
                <p>
                    Review the selected role, contact details, experience and CV filename. Use “Edit details” to correct
                    anything before completing the demo.
                </p>
            </details>
        </aside>

        <div class="application-panel">
            <ol aria-label="Application progress" class="progress-steps" id="progress-steps">
                <li id="step-nav-0" class="" aria-current="step">
                    01 Details
                </li>
                <li id="step-nav-1" class="">
                    02 Review
                </li>
                <li id="step-nav-2" class="">
                    03 Complete
                </li>
            </ol>

            <!-- STEP 0: Details Form -->
            <form id="application-form" action="<?= BASE_URL ?>/handlers/recruitment_submit.php" method="POST" enctype="multipart/form-data">
                <?= renderCsrfInput() ?>
                <!-- Honeypot -->
                <input type="text" name="website_hp" style="display:none;" tabindex="-1" autocomplete="off">
                <input type="hidden" name="role" id="form-role-index" value="<?= $roleIndex ?>">

                <div class="form-row">
                    <div>
                        <label for="full-name">Full name *</label>
                        <input
                            autocomplete="name"
                            id="full-name"
                            name="full_name"
                            maxlength="100"
                            required
                        >
                    </div>
                    <div>
                        <label for="app-email">Email *</label>
                        <input
                            autocomplete="email"
                            id="app-email"
                            name="email"
                            required
                            type="email"
                        >
                    </div>
                </div>

                <div class="form-row">
                    <div>
                        <label for="phone">Phone number *</label>
                        <input
                            autocomplete="tel"
                            id="phone"
                            name="phone"
                            pattern="[+0-9 ()-]{7,20}"
                            required
                            type="tel"
                        >
                    </div>
                    <div>
                        <label for="city">City *</label>
                        <input
                            id="city"
                            name="city"
                            maxlength="80"
                            required
                        >
                    </div>
                </div>

                <label for="experience">Relevant experience</label>
                <select id="experience" name="experience">
                    <option>New to the field</option>
                    <option>Less than 1 year</option>
                    <option>1–3 years</option>
                    <option>More than 3 years</option>
                </select>

                <label for="cv">CV / Resume (optional · PDF, DOC, DOCX · up to 5 MB)</label>
                <input accept=".pdf,.doc,.docx" id="cv" name="cv" type="file">
                <p id="file-error" role="alert" style="display:none; color: var(--red);"></p>

                <label class="consent" for="demo-consent">
                    <input
                        id="demo-consent"
                        name="consent"
                        required
                        type="checkbox"
                    >
                    I understand this is a demo and my application will not be sent.
                </label>

                <button class="button dark" type="submit" id="submit-application-btn">
                    Review application ↗
                </button>
            </form>

            <!-- STEP 1: Review Panel -->
            <div id="application-review" style="display: none;">
                <h2>Review your details.</h2>
                <dl id="review-fields">
                    <dt>Role</dt>
                    <dd id="rev-role"><?= e($currentRole['title']) ?></dd>
                    <dt>Name</dt>
                    <dd id="rev-name"></dd>
                    <dt>Email</dt>
                    <dd id="rev-email"></dd>
                    <dt>Phone</dt>
                    <dd id="rev-phone"></dd>
                    <dt>City</dt>
                    <dd id="rev-city"></dd>
                    <dt>Experience</dt>
                    <dd id="rev-exp"></dd>
                    <dt>CV</dt>
                    <dd id="rev-cv">Not selected</dd>
                </dl>
                <div class="actions">
                    <button class="button dark" id="confirm-application-btn">
                        Complete demo ↗
                    </button>
                    <button type="button" class="inline-link" id="edit-application-btn">
                        Edit details
                    </button>
                </div>
            </div>

            <!-- STEP 2: Complete Panel -->
            <div id="application-complete" role="status" tabindex="-1" style="display: none;">
                <div class="success-mark">✓</div>
                <h2>You’ve reached the final step.</h2>
                <p>
                    Demo completed. No application or CV was submitted or stored. Live recruitment requires secure
                    submission, applicant privacy information and an authorised ONN review process.
                </p>
                <a class="button dark" href="<?= BASE_URL ?>/careers.html">
                    Back to careers ↗
                </a>
            </div>
        </div>
    </section>

    <section class="wrap recruitment-bottom">
        <div class="eyebrow">A CLEAR PROCESS</div>
        <p>
            Role-specific eligibility, work location, shifts and compensation must be confirmed by ONN. Please do not
            enter identity documents or other sensitive information into this demonstration.
        </p>
    </section>
</main>

<?php 
require __DIR__ . '/includes/footer.php';
require __DIR__ . '/includes/scripts.php';
?>

