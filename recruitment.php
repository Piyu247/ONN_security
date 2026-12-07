<?php
declare(strict_types=1);

/**
 * Three-Tier Recruitment Page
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
?>

<style>
.rec-quick-banner {
    background: #fff;
    border: 2px solid var(--red);
    padding: 20px 24px;
    margin-bottom: 28px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 18px;
    flex-wrap: wrap;
}
.rec-tier-card {
    background: #fff;
    display: grid;
    grid-template-columns: minmax(280px, 42%) 1fr;
    overflow: hidden;
}
.rec-tier-media {
    position: relative;
    min-height: 280px;
    background: var(--navy);
}
.rec-tier-media img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center top;
    display: block;
}
.rec-tier1-dual {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 3px;
    height: 100%;
    min-height: 280px;
    background: var(--navy);
}
.rec-tier1-dual img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center top;
    display: block;
}
.rec-tier-body {
    padding: 28px;
}
@media (max-width: 820px) {
    .rec-tier-card {
        grid-template-columns: 1fr;
    }
    .rec-tier-media,
    .rec-tier1-dual {
        min-height: 200px;
        height: 210px;
    }
    .rec-tier-body {
        padding: 20px 16px;
    }
    .rec-quick-banner {
        padding: 16px;
    }
}
</style>

<main id="main">
    <section class="page-intro">
        <div class="wrap">
            <div class="eyebrow"><?= e(t('recruitment_eyebrow')) ?></div>
            <h1><?= e(t('rec_hero_title')) ?></h1>
            <p><?= e(t('rec_hero_sub')) ?></p>
            <?php if ($selectedRole): ?>
                <div style="margin-top:12px;display:inline-block;padding:8px 14px;background:#f4f5f3;border-left:3px solid var(--red);font-size:13px;">
                    Selected role: <strong><?= e($selectedRole['title']) ?></strong> (<?= e($selectedRole['tier'] === 'supervisor_sales' ? 'Tier 2: Supervisor & Sales' : 'Tier 1: Simple Jobs') ?>)
                </div>
            <?php endif; ?>
        </div>
    </section>

    <section id="three-tiers" class="wrap section" aria-label="Three-Tier Recruitment">
        <!-- Quick Job Application (Entry Point into Tier 1) -->
        <div class="rec-quick-banner">
            <div style="max-width:660px;">
                <div class="eyebrow" style="margin-bottom:6px;"><?= e(t('quick_app_title')) ?></div>
                <p style="margin:0;color:#152a3a;font-size:15px;line-height:1.5;"><?= e(t('quick_app_sub')) ?></p>
            </div>
            <a
                href="#tier-worker"
                class="button"
                onclick="setTimeout(function(){ var el=document.getElementById('t1-name'); if(el) el.focus(); }, 120);"
            >
                <?= e(t('quick_app_btn')) ?> <span>↓</span>
            </a>
        </div>

        <div style="display:grid;gap:28px;">
            <!-- TIER 1: WORKER & SUPPORT STAFF (Dual Image Frame) -->
            <article id="tier-worker" class="rec-tier-card" style="border:2px solid var(--red);">
                <div class="rec-tier1-dual" aria-label="Housekeeping worker and security guard photographs">
                    <img src="<?= MEDIA_PATH ?>/tier1-worker.jpg" alt="Housekeeping and cleaning support staff">
                    <img src="<?= MEDIA_PATH ?>/tier2-supervisor.jpg" alt="Uniformed security guard on duty">
                </div>
                <div class="rec-tier-body">
                    <div class="eyebrow" style="margin-bottom:8px;"><?= e(t('t1_badge')) ?></div>
                    <h2 style="font-size:26px;margin-bottom:8px;color:var(--navy);"><?= e(t('t1_title')) ?></h2>
                    <p style="color:#64717b;margin-bottom:16px;"><?= e(t('t1_sub')) ?></p>

                    <form class="tier-rec-form" action="<?= BASE_URL ?>/handlers/recruitment_submit.php" method="POST">
                        <?= renderCsrfInput() ?>
                        <input type="text" name="website_hp" style="display:none;" tabindex="-1" autocomplete="off">
                        <input type="hidden" name="tier" value="worker">

                        <label for="t1-name" style="font-size:14px;font-weight:700;"><?= $isHi ? 'पूरा नाम *' : 'Full Name *' ?></label>
                        <input id="t1-name" name="full_name" required placeholder="<?= $isHi ? 'आपका पूरा नाम' : 'Your full name' ?>" style="padding:14px;font-size:16px;margin-bottom:12px;">

                        <label for="t1-phone" style="font-size:14px;font-weight:700;"><?= $isHi ? 'मोबाइल नंबर (+91) *' : 'Mobile Number (+91) *' ?></label>
                        <input id="t1-phone" name="phone" type="tel" required placeholder="<?= $isHi ? '10-अंकीय मोबाइल नंबर' : '10-digit mobile number' ?>" style="padding:14px;font-size:16px;margin-bottom:12px;">

                        <label for="t1-cat" style="font-size:13px;"><?= $isHi ? 'नौकरी का प्रकार (वैकल्पिक)' : 'Job Type (optional)' ?></label>
                        <select id="t1-cat" name="position" style="padding:12px;font-size:15px;margin-bottom:12px;">
                            <option value="Security Guard / Watchman"><?= $isHi ? 'सिक्योरिटी गार्ड / चौकीदार' : 'Security Guard / Watchman' ?></option>
                            <option value="Housekeeping"><?= $isHi ? 'हाउसकीपिंग' : 'Housekeeping' ?></option>
                            <option value="Cleaner"><?= $isHi ? 'सफाईकर्मी (क्लीनर)' : 'Cleaner' ?></option>
                            <option value="Helper"><?= $isHi ? 'हेल्पर' : 'Helper' ?></option>
                            <option value="Machine Operator"><?= $isHi ? 'मशीन ऑपरेटर' : 'Machine Operator' ?></option>
                            <option value="Other"><?= $isHi ? 'अन्य' : 'Other' ?></option>
                        </select>

                        <button type="submit" class="button" style="width:100%;justify-content:center;padding:16px;font-size:15px;margin-top:8px;">
                            <?= e(t('t1_btn')) ?> <span>↗</span>
                        </button>
                        <p class="tier-form-status" role="status" style="display:none;margin-top:10px;font-size:14px;font-weight:600;"></p>
                    </form>
                </div>
            </article>

            <!-- TIER 2: SUPERVISOR & SALES REPRESENTATIVE -->
            <article id="tier-supervisor" class="rec-tier-card" style="border:1px solid #dbe1e4;">
                <div class="rec-tier-media">
                    <img src="<?= MEDIA_PATH ?>/team.jpg" alt="Security supervisor coordinating field operations team">
                </div>
                <div class="rec-tier-body">
                    <div class="eyebrow" style="margin-bottom:8px;"><?= e(t('t2_badge')) ?></div>
                    <h2 style="font-size:24px;margin-bottom:8px;color:var(--navy);"><?= e(t('t2_title')) ?></h2>
                    <p style="color:#64717b;margin-bottom:16px;"><?= e(t('t2_sub')) ?></p>

                    <form class="tier-rec-form" action="<?= BASE_URL ?>/handlers/recruitment_submit.php" method="POST" enctype="multipart/form-data">
                        <?= renderCsrfInput() ?>
                        <input type="text" name="website_hp" style="display:none;" tabindex="-1" autocomplete="off">
                        <input type="hidden" name="tier" value="supervisor_sales">

                        <div class="form-row">
                            <div>
                                <label for="t2-name"><?= $isHi ? 'पूरा नाम *' : 'Full Name *' ?></label>
                                <input id="t2-name" name="full_name" required>
                            </div>
                            <div>
                                <label for="t2-phone"><?= $isHi ? 'मोबाइल नंबर *' : 'Mobile Number *' ?></label>
                                <input id="t2-phone" name="phone" type="tel" required>
                            </div>
                        </div>

                        <div class="form-row">
                            <div>
                                <label for="t2-email"><?= $isHi ? 'ईमेल पता *' : 'Email Address *' ?></label>
                                <input id="t2-email" name="email" type="email" required>
                            </div>
                            <div>
                                <label for="t2-pos"><?= $isHi ? 'पद जिसके लिए आवेदन कर रहे हैं *' : 'Position Applying For *' ?></label>
                                <select id="t2-pos" name="position" onchange="document.getElementById('t2-sales-fields').style.display=(this.value==='Sales Representative'?'block':'none');">
                                    <option value="Security Supervisor"><?= $isHi ? 'सिक्योरिटी सुपरवाइजर' : 'Security Supervisor' ?></option>
                                    <option value="Field Supervisor"><?= $isHi ? 'फील्ड सुपरवाइजर' : 'Field Supervisor' ?></option>
                                    <option value="Sales Representative"><?= $isHi ? 'सेल्स रिप्रेजेंटेटिव' : 'Sales Representative' ?></option>
                                </select>
                            </div>
                        </div>

                        <div class="form-row">
                            <div>
                                <label for="t2-exp"><?= $isHi ? 'कुल कार्य अनुभव' : 'Total Work Experience' ?></label>
                                <input id="t2-exp" name="experience" placeholder="<?= $isHi ? 'जैसे: 3 वर्ष' : 'e.g. 3 years' ?>">
                            </div>
                            <div>
                                <label for="t2-prev-co"><?= $isHi ? 'पिछली कंपनी' : 'Previous Company' ?></label>
                                <input id="t2-prev-co" name="previous_company">
                            </div>
                        </div>

                        <label for="t2-prev-des"><?= $isHi ? 'पिछला पद और अनुभव विवरण' : 'Previous Designation & Experience Details' ?></label>
                        <textarea id="t2-prev-des" name="experience_details" rows="2"></textarea>

                        <div id="t2-sales-fields" style="display:none;background:#f4f5f3;padding:12px;margin:10px 0;border:1px solid #dbe1e4;">
                            <label for="t2-sector"><?= $isHi ? 'पिछला सेल्स सेक्टर / उद्योग' : 'Previous Sales Sector / Industry' ?></label>
                            <input id="t2-sector" name="sales_sector">
                            <label for="t2-slip"><?= $isHi ? 'पिछले महीने की सैलरी स्लिप (PDF/JPG/PNG, अधिकतम 5MB)' : 'Last Month\'s Salary Slip (PDF/JPG/PNG, max 5MB)' ?></label>
                            <input id="t2-slip" name="salary_slip" type="file" accept=".pdf,.jpg,.jpeg,.png">
                        </div>

                        <label for="t2-cv"><?= $isHi ? 'CV / रिज्यूमे (PDF/DOC/DOCX, अधिकतम 5MB) *' : 'CV / Resume (PDF/DOC/DOCX, max 5MB) *' ?></label>
                        <input id="t2-cv" name="cv" type="file" accept=".pdf,.doc,.docx" required>

                        <button type="submit" class="button dark" style="width:100%;justify-content:center;margin-top:12px;">
                            <?= e(t('t2_btn')) ?> <span>↗</span>
                        </button>
                        <p class="tier-form-status" role="status" style="display:none;margin-top:10px;font-size:13px;"></p>
                    </form>
                </div>
            </article>

            <!-- TIER 3: MANAGEMENT-LEVEL POSITIONS -->
            <article id="tier-management" class="rec-tier-card" style="border:1px solid #dbe1e4;">
                <div class="rec-tier-media">
                    <img src="<?= MEDIA_PATH ?>/tier3-management.jpg" alt="Management professionals in business environment">
                </div>
                <div class="rec-tier-body">
                    <div class="eyebrow" style="margin-bottom:8px;"><?= e(t('t3_badge')) ?></div>
                    <h2 style="font-size:24px;margin-bottom:8px;color:var(--navy);"><?= e(t('t3_title')) ?></h2>
                    <p style="color:#64717b;margin-bottom:16px;"><?= e(t('t3_sub')) ?></p>

                    <form class="tier-rec-form" action="<?= BASE_URL ?>/handlers/recruitment_submit.php" method="POST" enctype="multipart/form-data">
                        <?= renderCsrfInput() ?>
                        <input type="text" name="website_hp" style="display:none;" tabindex="-1" autocomplete="off">
                        <input type="hidden" name="tier" value="management">

                        <div class="form-row">
                            <div>
                                <label for="t3-name"><?= $isHi ? 'पूरा नाम *' : 'Full Name *' ?></label>
                                <input id="t3-name" name="full_name" required>
                            </div>
                            <div>
                                <label for="t3-phone"><?= $isHi ? 'मोबाइल नंबर *' : 'Mobile Number *' ?></label>
                                <input id="t3-phone" name="phone" type="tel" required>
                            </div>
                        </div>

                        <div class="form-row">
                            <div>
                                <label for="t3-email"><?= $isHi ? 'ईमेल पता *' : 'Email Address *' ?></label>
                                <input id="t3-email" name="email" type="email" required>
                            </div>
                            <div>
                                <label for="t3-pos"><?= $isHi ? 'पद जिसके लिए आवेदन कर रहे हैं *' : 'Position Applying For *' ?></label>
                                <select id="t3-pos" name="position">
                                    <option value="Branch Manager"><?= $isHi ? 'ब्रांच मैनेजर' : 'Branch Manager' ?></option>
                                    <option value="Operations Manager"><?= $isHi ? 'ऑपरेशंस मैनेजर' : 'Operations Manager' ?></option>
                                </select>
                            </div>
                        </div>

                        <div class="form-row">
                            <div>
                                <label for="t3-exp"><?= $isHi ? 'कुल पेशेवर अनुभव' : 'Total Professional Experience' ?></label>
                                <input id="t3-exp" name="experience" placeholder="<?= $isHi ? 'जैसे: 8 वर्ष' : 'e.g. 8 years' ?>">
                            </div>
                            <div>
                                <label for="t3-sal"><?= $isHi ? 'वर्तमान / अंतिम वेतन (वैकल्पिक)' : 'Current / Last-Drawn Salary (optional)' ?></label>
                                <input id="t3-sal" name="salary_details">
                            </div>
                        </div>

                        <label for="t3-mgmt"><?= $isHi ? 'पिछली कंपनियां, पद और ब्रांच/टीम प्रबंधन अनुभव' : 'Previous Companies, Designations & Branch/Team Management Experience' ?></label>
                        <textarea id="t3-mgmt" name="experience_details" rows="2"></textarea>

                        <label for="t3-cv"><?= $isHi ? 'CV / रिज्यूमे (PDF/DOC/DOCX, अधिकतम 5MB) *' : 'CV / Resume (PDF/DOC/DOCX, max 5MB) *' ?></label>
                        <input id="t3-cv" name="cv" type="file" accept=".pdf,.doc,.docx" required>

                        <label for="t3-doc"><?= $isHi ? 'सहायक दस्तावेज़ (वैकल्पिक, PDF/JPG/PNG)' : 'Supporting Documents (optional, PDF/JPG/PNG)' ?></label>
                        <input id="t3-doc" name="supporting_doc" type="file" accept=".pdf,.jpg,.jpeg,.png">

                        <button type="submit" class="button dark" style="width:100%;justify-content:center;margin-top:12px;">
                            <?= e(t('t3_btn')) ?> <span>↗</span>
                        </button>
                        <p class="tier-form-status" role="status" style="display:none;margin-top:10px;font-size:13px;"></p>
                    </form>
                </div>
            </article>
        </div>
    </section>

    <section class="wrap section" style="border-top:1px solid #dbe1e4;">
        <div class="eyebrow"><?= $isHi ? 'प्रक्रिया' : 'PROCESS' ?></div>
        <h2><?= e(t('rec_after_title')) ?></h2>
        <div class="three-cols" style="grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:20px;margin-top:20px;">
            <div><span class="step-number">01</span><p><?= e(t('rec_step1')) ?></p></div>
            <div><span class="step-number">02</span><p><?= e(t('rec_step2')) ?></p></div>
            <div><span class="step-number">03</span><p><?= e(t('rec_step3')) ?></p></div>
            <div><span class="step-number">04</span><p><?= e(t('rec_step4')) ?></p></div>
        </div>
    </section>
</main>

<script>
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
