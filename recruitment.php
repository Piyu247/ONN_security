<?php
declare(strict_types=1);

/**
 * Three-Tier Recruitment Page (Mobile-First)
 */

$pageTitle = 'Recruitment';
$pageDescription = 'Apply for worker, supervisory, sales and management roles with ONN Security.';

require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/navbar.php';
$isHi = currentLang() === 'hi';

$companyData = require __DIR__ . '/config/company.php';
$sampleRoles = $companyData['sampleRoles'] ?? [];
$roleParam = trim($_GET['role'] ?? '');
$selectedRole = null;
foreach ($sampleRoles as $r) {
    if (($r['slug'] ?? '') === $roleParam || ($roleParam !== '' && (string)($r['roleId'] ?? '') === $roleParam)) {
        $selectedRole = $r;
        break;
    }
}
$activeTier = $selectedRole['tier'] ?? 'worker';
?>

<style>
.rec-banner { background: var(--navy); color: #fff; padding: 28px 0 24px; }
.rec-banner h1 { font-size: clamp(26px, 5vw, 40px); margin: 0 0 6px; color: #fff; }
.rec-banner p { margin: 0; color: #cbd7df; font-size: 14px; max-width: 560px; }
.rec-tabs { display: grid; grid-template-columns: repeat(3, 1fr); gap: 8px; margin-bottom: 20px; }
.rec-tab-btn {
    padding: 12px 10px;
    border: 1px solid #cfd6da;
    background: #fff;
    color: var(--navy);
    font-size: 13px;
    font-weight: 700;
    text-align: center;
    cursor: pointer;
    min-height: 46px;
}
.rec-tab-btn.is-active { background: var(--red); color: #fff; border-color: var(--red); }
.rec-tier-card {
    background: #fff;
    border: 1px solid #dbe1e4;
    display: grid;
    grid-template-columns: minmax(260px, 38%) 1fr;
    overflow: hidden;
    margin-bottom: 20px;
}
.rec-tier-card[data-tier="worker"] { border: 2px solid var(--red); }
.rec-tier-media { position: relative; min-height: 240px; background: var(--navy); }
.rec-tier-media img, .rec-tier1-dual img { width: 100%; height: 100%; object-fit: cover; object-position: center top; display: block; }
.rec-tier1-dual { display: grid; grid-template-columns: 1fr 1fr; gap: 3px; height: 100%; min-height: 240px; background: var(--navy); }
.rec-tier-body { padding: 24px; }
.rec-tier-body label { display: block; font-size: 13px; font-weight: 700; margin-bottom: 4px; color: var(--navy); }
.rec-tier-body input, .rec-tier-body select, .rec-tier-body textarea {
    width: 100%;
    padding: 11px 12px;
    font-size: 16px;
    min-height: 46px;
    border: 1px solid #cfd6da;
    background: #fff;
    margin-bottom: 12px;
    box-sizing: border-box;
}
.rec-more-details { border: 1px solid #dbe1e4; background: #f8fafc; padding: 10px 12px; margin-bottom: 14px; }
.rec-more-details summary { font-size: 13px; font-weight: 700; color: var(--navy); cursor: pointer; padding: 4px 0; }
@media (max-width: 820px) {
    .rec-banner { padding: 18px 0 16px; }
    .rec-tabs { grid-template-columns: 1fr; gap: 6px; }
    .rec-tier-card { display: none; grid-template-columns: 1fr; }
    .rec-tier-card.is-active { display: grid; }
    .rec-tier-media, .rec-tier1-dual { min-height: 150px; height: 155px; }
    .rec-tier-body { padding: 16px; }
}
</style>

<main id="main">
    <section class="rec-banner">
        <div class="wrap">
            <h1><?= $isHi ? 'ONN Security में आवेदन करें' : 'Apply to ONN Security' ?></h1>
            <p><?= $isHi ? 'अपनी श्रेणी चुनें और कुछ ही मिनटों में आवेदन करें।' : 'Choose your category below and apply in minutes.' ?></p>
            <?php if ($selectedRole): ?>
                <div style="margin-top:10px;display:inline-block;padding:6px 12px;background:rgba(255,255,255,0.12);border-left:3px solid var(--red);font-size:13px;">
                    Selected role: <strong><?= e($selectedRole['title']) ?></strong>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <section id="three-tiers" class="wrap section" style="padding-top:24px;padding-bottom:36px;" aria-label="Three-Tier Recruitment">
        <div class="rec-tabs" role="tablist" aria-label="Recruitment tiers">
            <button type="button" role="tab" class="rec-tab-btn <?= $activeTier === 'worker' ? 'is-active' : '' ?>" aria-selected="<?= $activeTier === 'worker' ? 'true' : 'false' ?>" data-select-tier="worker">
                <?= $isHi ? 'वर्कर और सपोर्ट' : 'Worker &amp; Support' ?>
            </button>
            <button type="button" role="tab" class="rec-tab-btn <?= $activeTier === 'supervisor_sales' ? 'is-active' : '' ?>" aria-selected="<?= $activeTier === 'supervisor_sales' ? 'true' : 'false' ?>" data-select-tier="supervisor_sales">
                <?= $isHi ? 'सुपरवाइजर और सेल्स' : 'Supervisor &amp; Sales' ?>
            </button>
            <button type="button" role="tab" class="rec-tab-btn <?= $activeTier === 'management' ? 'is-active' : '' ?>" aria-selected="<?= $activeTier === 'management' ? 'true' : 'false' ?>" data-select-tier="management">
                <?= $isHi ? 'मैनेजमेंट' : 'Management' ?>
            </button>
        </div>

        <!-- TIER 1: WORKER & SUPPORT -->
        <article id="tier-worker" data-tier="worker" class="rec-tier-card <?= $activeTier === 'worker' ? 'is-active' : '' ?>">
            <div class="rec-tier1-dual" aria-label="Housekeeping worker and security guard photographs">
                <img src="<?= MEDIA_PATH ?>/tier1-worker.jpg" alt="Housekeeping and cleaning support staff">
                <img src="<?= MEDIA_PATH ?>/tier2-supervisor.jpg" alt="Uniformed security guard on duty">
            </div>
            <div class="rec-tier-body">
                <div class="eyebrow" style="margin-bottom:6px;"><?= e(t('t1_badge')) ?></div>
                <h2 style="font-size:22px;margin:0 0 6px;color:var(--navy);"><?= e(t('t1_title')) ?></h2>
                <p style="color:#64717b;font-size:14px;margin:0 0 14px;"><?= e(t('t1_sub')) ?></p>

                <form class="tier-rec-form" action="<?= BASE_URL ?>/handlers/recruitment_submit.php" method="POST">
                    <?= renderCsrfInput() ?>
                    <input type="text" name="website_hp" style="display:none;" tabindex="-1" autocomplete="off">
                    <input type="hidden" name="tier" value="worker">

                    <label for="t1-name"><?= $isHi ? 'पूरा नाम *' : 'Full Name *' ?></label>
                    <input id="t1-name" name="full_name" class="shared-name" required placeholder="<?= $isHi ? 'आपका पूरा नाम' : 'Your full name' ?>">

                    <label for="t1-phone"><?= $isHi ? 'मोबाइल नंबर (+91) *' : 'Mobile Number (+91) *' ?></label>
                    <input id="t1-phone" name="phone" type="tel" inputmode="tel" class="shared-phone" required placeholder="<?= $isHi ? '10-अंकीय मोबाइल नंबर' : '10-digit mobile number' ?>">

                    <details class="rec-more-details">
                        <summary><?= $isHi ? 'अतिरिक्त विवरण जोड़ें (वैकल्पिक)' : 'Add more details (optional)' ?></summary>
                        <div style="margin-top:10px;">
                            <label for="t1-cat"><?= $isHi ? 'नौकरी का प्रकार' : 'Job Type' ?></label>
                            <select id="t1-cat" name="position" style="margin-bottom:0;">
                                <option value="Security Guard / Watchman"><?= $isHi ? 'सिक्योरिटी गार्ड / चौकीदार' : 'Security Guard / Watchman' ?></option>
                                <option value="Housekeeping"><?= $isHi ? 'हाउसकीपिंग' : 'Housekeeping' ?></option>
                                <option value="Cleaner"><?= $isHi ? 'सफाईकर्मी (क्लीनर)' : 'Cleaner' ?></option>
                                <option value="Helper"><?= $isHi ? 'हेल्पर' : 'Helper' ?></option>
                                <option value="Machine Operator"><?= $isHi ? 'मशीन ऑपरेटर' : 'Machine Operator' ?></option>
                                <option value="Other"><?= $isHi ? 'अन्य' : 'Other' ?></option>
                            </select>
                        </div>
                    </details>

                    <button type="submit" class="button" style="width:100%;justify-content:center;min-height:48px;">
                        <?= e(t('t1_btn')) ?> <span>↗</span>
                    </button>
                    <p class="tier-form-status" role="status" style="display:none;margin:10px 0 0;font-size:14px;font-weight:600;"></p>
                </form>
            </div>
        </article>

        <!-- TIER 2: SUPERVISOR & SALES -->
        <article id="tier-supervisor" data-tier="supervisor_sales" class="rec-tier-card <?= $activeTier === 'supervisor_sales' ? 'is-active' : '' ?>">
            <div class="rec-tier-media">
                <img src="<?= MEDIA_PATH ?>/team.jpg" alt="Security supervisor coordinating field operations team">
            </div>
            <div class="rec-tier-body">
                <div class="eyebrow" style="margin-bottom:6px;"><?= e(t('t2_badge')) ?></div>
                <h2 style="font-size:22px;margin:0 0 6px;color:var(--navy);"><?= e(t('t2_title')) ?></h2>
                <p style="color:#64717b;font-size:14px;margin:0 0 14px;"><?= e(t('t2_sub')) ?></p>

                <form class="tier-rec-form" action="<?= BASE_URL ?>/handlers/recruitment_submit.php" method="POST" enctype="multipart/form-data">
                    <?= renderCsrfInput() ?>
                    <input type="text" name="website_hp" style="display:none;" tabindex="-1" autocomplete="off">
                    <input type="hidden" name="tier" value="supervisor_sales">

                    <label for="t2-name"><?= $isHi ? 'पूरा नाम *' : 'Full Name *' ?></label>
                    <input id="t2-name" name="full_name" class="shared-name" required>

                    <label for="t2-phone"><?= $isHi ? 'मोबाइल नंबर *' : 'Mobile Number *' ?></label>
                    <input id="t2-phone" name="phone" type="tel" inputmode="tel" class="shared-phone" required>

                    <label for="t2-email"><?= $isHi ? 'ईमेल पता *' : 'Email Address *' ?></label>
                    <input id="t2-email" name="email" type="email" required>

                    <label for="t2-pos"><?= $isHi ? 'पद *' : 'Position *' ?></label>
                    <select id="t2-pos" name="position" onchange="document.getElementById('t2-sales-fields').style.display=(this.value==='Sales Representative'?'block':'none');">
                        <option value="Security Supervisor"><?= $isHi ? 'सिक्योरिटी सुपरवाइजर' : 'Security Supervisor' ?></option>
                        <option value="Field Supervisor"><?= $isHi ? 'फील्ड सुपरवाइजर' : 'Field Supervisor' ?></option>
                        <option value="Sales Representative"><?= $isHi ? 'सेल्स रिप्रेजेंटेटिव' : 'Sales Representative' ?></option>
                    </select>

                    <label for="t2-cv"><?= $isHi ? 'CV / रिज्यूमे (PDF/DOC/DOCX, 5MB) *' : 'CV / Resume (PDF/DOC/DOCX, 5MB) *' ?></label>
                    <input id="t2-cv" name="cv" type="file" accept=".pdf,.doc,.docx" required style="padding:8px;">

                    <details class="rec-more-details">
                        <summary><?= $isHi ? 'अतिरिक्त विवरण जोड़ें (वैकल्पिक)' : 'Add more details (optional)' ?></summary>
                        <div style="margin-top:10px;">
                            <label for="t2-exp"><?= $isHi ? 'कुल कार्य अनुभव' : 'Total Work Experience' ?></label>
                            <input id="t2-exp" name="experience" placeholder="<?= $isHi ? 'जैसे: 3 वर्ष' : 'e.g. 3 years' ?>">
                            <label for="t2-prev-co"><?= $isHi ? 'पिछली कंपनी' : 'Previous Company' ?></label>
                            <input id="t2-prev-co" name="previous_company">
                            <label for="t2-prev-des"><?= $isHi ? 'अनुभव विवरण' : 'Experience Details' ?></label>
                            <textarea id="t2-prev-des" name="experience_details" rows="2" style="margin-bottom:0;"></textarea>
                        </div>
                    </details>

                    <div id="t2-sales-fields" style="display:none;background:#f4f5f3;padding:12px;margin-bottom:12px;border:1px solid #dbe1e4;">
                        <label for="t2-sector"><?= $isHi ? 'पिछला सेल्स सेक्टर' : 'Previous Sales Sector' ?></label>
                        <input id="t2-sector" name="sales_sector">
                        <label for="t2-slip"><?= $isHi ? 'पिछले महीने की सैलरी स्लिप' : 'Last Month\'s Salary Slip' ?></label>
                        <input id="t2-slip" name="salary_slip" type="file" accept=".pdf,.jpg,.jpeg,.png" style="padding:8px;margin-bottom:0;">
                    </div>

                    <button type="submit" class="button dark" style="width:100%;justify-content:center;min-height:48px;">
                        <?= e(t('t2_btn')) ?> <span>↗</span>
                    </button>
                    <p class="tier-form-status" role="status" style="display:none;margin:10px 0 0;font-size:13px;"></p>
                </form>
            </div>
        </article>

        <!-- TIER 3: MANAGEMENT -->
        <article id="tier-management" data-tier="management" class="rec-tier-card <?= $activeTier === 'management' ? 'is-active' : '' ?>">
            <div class="rec-tier-media">
                <img src="<?= MEDIA_PATH ?>/tier3-management.jpg" alt="Management professionals in business environment">
            </div>
            <div class="rec-tier-body">
                <div class="eyebrow" style="margin-bottom:6px;"><?= e(t('t3_badge')) ?></div>
                <h2 style="font-size:22px;margin:0 0 6px;color:var(--navy);"><?= e(t('t3_title')) ?></h2>
                <p style="color:#64717b;font-size:14px;margin:0 0 14px;"><?= e(t('t3_sub')) ?></p>

                <form class="tier-rec-form" action="<?= BASE_URL ?>/handlers/recruitment_submit.php" method="POST" enctype="multipart/form-data">
                    <?= renderCsrfInput() ?>
                    <input type="text" name="website_hp" style="display:none;" tabindex="-1" autocomplete="off">
                    <input type="hidden" name="tier" value="management">

                    <label for="t3-name"><?= $isHi ? 'पूरा नाम *' : 'Full Name *' ?></label>
                    <input id="t3-name" name="full_name" class="shared-name" required>

                    <label for="t3-phone"><?= $isHi ? 'मोबाइल नंबर *' : 'Mobile Number *' ?></label>
                    <input id="t3-phone" name="phone" type="tel" inputmode="tel" class="shared-phone" required>

                    <label for="t3-email"><?= $isHi ? 'ईमेल पता *' : 'Email Address *' ?></label>
                    <input id="t3-email" name="email" type="email" required>

                    <label for="t3-pos"><?= $isHi ? 'पद *' : 'Position *' ?></label>
                    <select id="t3-pos" name="position">
                        <option value="Branch Manager"><?= $isHi ? 'ब्रांच मैनेजर' : 'Branch Manager' ?></option>
                        <option value="Operations Manager"><?= $isHi ? 'ऑपरेशंस मैनेजर' : 'Operations Manager' ?></option>
                    </select>

                    <label for="t3-cv"><?= $isHi ? 'CV / रिज्यूमे (PDF/DOC/DOCX, 5MB) *' : 'CV / Resume (PDF/DOC/DOCX, 5MB) *' ?></label>
                    <input id="t3-cv" name="cv" type="file" accept=".pdf,.doc,.docx" required style="padding:8px;">

                    <details class="rec-more-details">
                        <summary><?= $isHi ? 'अतिरिक्त विवरण जोड़ें (वैकल्पिक)' : 'Add more details (optional)' ?></summary>
                        <div style="margin-top:10px;">
                            <label for="t3-exp"><?= $isHi ? 'कुल पेशेवर अनुभव' : 'Total Professional Experience' ?></label>
                            <input id="t3-exp" name="experience" placeholder="<?= $isHi ? 'जैसे: 8 वर्ष' : 'e.g. 8 years' ?>">
                            <label for="t3-sal"><?= $isHi ? 'वर्तमान / अंतिम वेतन' : 'Current / Last-Drawn Salary' ?></label>
                            <input id="t3-sal" name="salary_details">
                            <label for="t3-mgmt"><?= $isHi ? 'प्रबंधन अनुभव' : 'Management Experience' ?></label>
                            <textarea id="t3-mgmt" name="experience_details" rows="2"></textarea>
                            <label for="t3-doc"><?= $isHi ? 'सहायक दस्तावेज़' : 'Supporting Documents' ?></label>
                            <input id="t3-doc" name="supporting_doc" type="file" accept=".pdf,.jpg,.jpeg,.png" style="padding:8px;margin-bottom:0;">
                        </div>
                    </details>

                    <button type="submit" class="button dark" style="width:100%;justify-content:center;min-height:48px;">
                        <?= e(t('t3_btn')) ?> <span>↗</span>
                    </button>
                    <p class="tier-form-status" role="status" style="display:none;margin:10px 0 0;font-size:13px;"></p>
                </form>
            </div>
        </article>

        <details class="rec-more-details" style="margin-top:8px;">
            <summary><?= e(t('rec_after_title')) ?></summary>
            <ol style="margin:10px 0 0;padding-left:18px;font-size:13px;color:#152a3a;line-height:1.7;">
                <li><?= e(t('rec_step1')) ?></li>
                <li><?= e(t('rec_step2')) ?></li>
                <li><?= e(t('rec_step3')) ?></li>
                <li><?= e(t('rec_step4')) ?></li>
            </ol>
        </details>
    </section>
</main>

<script>
// Tier switcher + preserve typed name/phone across tiers
document.querySelectorAll('[data-select-tier]').forEach(function (btn) {
    btn.addEventListener('click', function () {
        var tier = btn.getAttribute('data-select-tier');
        document.querySelectorAll('[data-select-tier]').forEach(function (b) {
            var active = b.getAttribute('data-select-tier') === tier;
            b.classList.toggle('is-active', active);
            b.setAttribute('aria-selected', String(active));
        });
        document.querySelectorAll('.rec-tier-card').forEach(function (card) {
            card.classList.toggle('is-active', card.getAttribute('data-tier') === tier);
        });
    });
});

document.querySelectorAll('.shared-name').forEach(function (inp) {
    inp.addEventListener('input', function () {
        document.querySelectorAll('.shared-name').forEach(function (o) { if (o !== inp) o.value = inp.value; });
    });
});
document.querySelectorAll('.shared-phone').forEach(function (inp) {
    inp.addEventListener('input', function () {
        document.querySelectorAll('.shared-phone').forEach(function (o) { if (o !== inp) o.value = inp.value; });
    });
});

document.querySelectorAll('.tier-rec-form').forEach(function (form) {
    form.addEventListener('submit', async function (e) {
        e.preventDefault();
        var status = form.querySelector('.tier-form-status');
        var btn = form.querySelector('button[type="submit"]');
        if (status) { status.style.display = 'block'; status.style.color = 'var(--navy)'; status.textContent = <?= json_encode($isHi ? 'जमा हो रहा है...' : 'Submitting...') ?>; }
        if (btn) btn.disabled = true;
        try {
            var res = await fetch(form.action, { method: 'POST', body: new FormData(form), headers: { 'Accept': 'application/json' } });
            var data = await res.json();
            if (status) {
                status.style.color = (res.ok && data.success) ? '#287452' : 'var(--red)';
                status.textContent = (res.ok && data.success) ? data.message : (data.error || <?= json_encode($isHi ? 'आवेदन विफल रहा।' : 'Submission failed.') ?>);
            }
        } catch (err) {
            if (status) { status.style.color = 'var(--red)'; status.textContent = <?= json_encode($isHi ? 'अभी आवेदन नहीं भेजा जा सका।' : 'Unable to submit right now.') ?>; }
        } finally {
            if (btn) btn.disabled = false;
        }
    });
});
</script>

<?php
require __DIR__ . '/includes/footer.php';
require __DIR__ . '/includes/scripts.php';
?>
