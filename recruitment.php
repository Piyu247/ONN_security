<?php
declare(strict_types=1);

/**
 * Three-Tier Recruitment Page
 */

$pageTitle = 'Recruitment';
$pageDescription = 'Apply for worker, supervisory, sales and management roles with ONN Security.';

require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/navbar.php';
?>

<main id="main">
    <section class="page-intro">
        <div class="wrap">
            <div class="eyebrow"><?= e(t('recruitment_eyebrow')) ?></div>
            <h1><?= e(t('rec_hero_title')) ?></h1>
            <p><?= e(t('rec_hero_sub')) ?></p>
        </div>
    </section>

    <section class="wrap section" aria-label="Three-Tier Recruitment">
        <div style="display:grid;gap:32px;">
            <!-- TIER 1: WORKER & SUPPORT STAFF (Most Prominent) -->
            <article id="tier-worker" style="border:2px solid var(--red);background:#fff;display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));overflow:hidden;">
                <div style="position:relative;min-height:260px;background:var(--navy);">
                    <img src="<?= MEDIA_PATH ?>/tier1-worker.jpg" alt="Worker and support staff" style="width:100%;height:100%;object-fit:cover;display:block;">
                </div>
                <div style="padding:28px;">
                    <div class="eyebrow" style="margin-bottom:8px;"><?= e(t('t1_badge')) ?></div>
                    <h2 style="font-size:28px;margin-bottom:10px;color:var(--navy);"><?= e(t('t1_title')) ?></h2>
                    <p style="color:#64717b;margin-bottom:18px;"><?= e(t('t1_sub')) ?></p>

                    <form class="tier-rec-form" action="<?= BASE_URL ?>/handlers/recruitment_submit.php" method="POST">
                        <?= renderCsrfInput() ?>
                        <input type="text" name="website_hp" style="display:none;" tabindex="-1" autocomplete="off">
                        <input type="hidden" name="tier" value="worker">

                        <label for="t1-name" style="font-size:14px;font-weight:700;">Full Name *</label>
                        <input id="t1-name" name="full_name" required placeholder="Your full name" style="padding:14px;font-size:16px;margin-bottom:12px;">

                        <label for="t1-phone" style="font-size:14px;font-weight:700;">Mobile Number (+91) *</label>
                        <input id="t1-phone" name="phone" type="tel" required placeholder="10-digit mobile number" style="padding:14px;font-size:16px;margin-bottom:12px;">

                        <div class="form-row">
                            <div>
                                <label for="t1-cat" style="font-size:13px;">Job Category (optional)</label>
                                <select id="t1-cat" name="position" style="padding:12px;">
                                    <option value="Security Guard">Security Guard</option>
                                    <option value="Housekeeping Staff">Housekeeping Staff</option>
                                    <option value="Cleaner">Cleaner</option>
                                    <option value="Helper">Helper</option>
                                    <option value="Machine Operator">Machine Operator</option>
                                    <option value="Field Support Worker">Other Field Support</option>
                                </select>
                            </div>
                            <div>
                                <label for="t1-city" style="font-size:13px;">Preferred City / Location (optional)</label>
                                <input id="t1-city" name="city" placeholder="e.g. Pune" style="padding:12px;">
                            </div>
                        </div>

                        <button type="submit" class="button" style="width:100%;justify-content:center;padding:16px;font-size:15px;margin-top:8px;">
                            <?= e(t('t1_btn')) ?> <span>↗</span>
                        </button>
                        <p class="tier-form-status" role="status" style="display:none;margin-top:10px;font-size:14px;font-weight:600;"></p>
                    </form>
                </div>
            </article>

            <!-- TIER 2: SUPERVISOR & SALES REPRESENTATIVE -->
            <article id="tier-supervisor" style="border:1px solid #dbe1e4;background:#fff;display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));overflow:hidden;">
                <div style="position:relative;min-height:240px;background:var(--navy);">
                    <img src="<?= MEDIA_PATH ?>/tier2-supervisor.jpg" alt="Security supervisor" style="width:100%;height:100%;object-fit:cover;display:block;">
                </div>
                <div style="padding:28px;">
                    <div class="eyebrow" style="margin-bottom:8px;"><?= e(t('t2_badge')) ?></div>
                    <h2 style="font-size:24px;margin-bottom:8px;color:var(--navy);"><?= e(t('t2_title')) ?></h2>
                    <p style="color:#64717b;margin-bottom:16px;"><?= e(t('t2_sub')) ?></p>

                    <form class="tier-rec-form" action="<?= BASE_URL ?>/handlers/recruitment_submit.php" method="POST" enctype="multipart/form-data">
                        <?= renderCsrfInput() ?>
                        <input type="text" name="website_hp" style="display:none;" tabindex="-1" autocomplete="off">
                        <input type="hidden" name="tier" value="supervisor_sales">

                        <div class="form-row">
                            <div>
                                <label for="t2-name">Full Name *</label>
                                <input id="t2-name" name="full_name" required>
                            </div>
                            <div>
                                <label for="t2-phone">Mobile Number *</label>
                                <input id="t2-phone" name="phone" type="tel" required>
                            </div>
                        </div>

                        <div class="form-row">
                            <div>
                                <label for="t2-email">Email Address *</label>
                                <input id="t2-email" name="email" type="email" required>
                            </div>
                            <div>
                                <label for="t2-pos">Position Applying For *</label>
                                <select id="t2-pos" name="position" onchange="document.getElementById('t2-sales-fields').style.display=(this.value==='Sales Representative'?'block':'none');">
                                    <option value="Security Supervisor">Security Supervisor</option>
                                    <option value="Field Supervisor">Field Supervisor</option>
                                    <option value="Sales Representative">Sales Representative</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-row">
                            <div>
                                <label for="t2-exp">Total Work Experience</label>
                                <input id="t2-exp" name="experience" placeholder="e.g. 3 years">
                            </div>
                            <div>
                                <label for="t2-prev-co">Previous Company</label>
                                <input id="t2-prev-co" name="previous_company">
                            </div>
                        </div>

                        <label for="t2-prev-des">Previous Designation &amp; Experience Details</label>
                        <textarea id="t2-prev-des" name="experience_details" rows="2"></textarea>

                        <div id="t2-sales-fields" style="display:none;background:#f4f5f3;padding:12px;margin:10px 0;border:1px solid #dbe1e4;">
                            <label for="t2-sector">Previous Sales Sector / Industry</label>
                            <input id="t2-sector" name="sales_sector">
                            <label for="t2-slip">Last Month's Salary Slip (PDF/JPG/PNG, max 5MB)</label>
                            <input id="t2-slip" name="salary_slip" type="file" accept=".pdf,.jpg,.jpeg,.png">
                        </div>

                        <label for="t2-cv">CV / Resume (PDF/DOC/DOCX, max 5MB) *</label>
                        <input id="t2-cv" name="cv" type="file" accept=".pdf,.doc,.docx" required>

                        <button type="submit" class="button dark" style="width:100%;justify-content:center;margin-top:12px;">
                            <?= e(t('t2_btn')) ?> <span>↗</span>
                        </button>
                        <p class="tier-form-status" role="status" style="display:none;margin-top:10px;font-size:13px;"></p>
                    </form>
                </div>
            </article>

            <!-- TIER 3: MANAGEMENT-LEVEL POSITIONS -->
            <article id="tier-management" style="border:1px solid #dbe1e4;background:#fff;display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));overflow:hidden;">
                <div style="position:relative;min-height:240px;background:var(--navy);">
                    <img src="<?= MEDIA_PATH ?>/tier3-management.jpg" alt="Management professionals" style="width:100%;height:100%;object-fit:cover;display:block;">
                </div>
                <div style="padding:28px;">
                    <div class="eyebrow" style="margin-bottom:8px;"><?= e(t('t3_badge')) ?></div>
                    <h2 style="font-size:24px;margin-bottom:8px;color:var(--navy);"><?= e(t('t3_title')) ?></h2>
                    <p style="color:#64717b;margin-bottom:16px;"><?= e(t('t3_sub')) ?></p>

                    <form class="tier-rec-form" action="<?= BASE_URL ?>/handlers/recruitment_submit.php" method="POST" enctype="multipart/form-data">
                        <?= renderCsrfInput() ?>
                        <input type="text" name="website_hp" style="display:none;" tabindex="-1" autocomplete="off">
                        <input type="hidden" name="tier" value="management">

                        <div class="form-row">
                            <div>
                                <label for="t3-name">Full Name *</label>
                                <input id="t3-name" name="full_name" required>
                            </div>
                            <div>
                                <label for="t3-phone">Mobile Number *</label>
                                <input id="t3-phone" name="phone" type="tel" required>
                            </div>
                        </div>

                        <div class="form-row">
                            <div>
                                <label for="t3-email">Email Address *</label>
                                <input id="t3-email" name="email" type="email" required>
                            </div>
                            <div>
                                <label for="t3-pos">Position Applying For *</label>
                                <select id="t3-pos" name="position">
                                    <option value="Branch Manager">Branch Manager</option>
                                    <option value="Operations Manager">Operations Manager</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-row">
                            <div>
                                <label for="t3-exp">Total Professional Experience</label>
                                <input id="t3-exp" name="experience" placeholder="e.g. 8 years">
                            </div>
                            <div>
                                <label for="t3-sal">Current / Last-Drawn Salary (optional)</label>
                                <input id="t3-sal" name="salary_details">
                            </div>
                        </div>

                        <label for="t3-mgmt">Previous Companies, Designations &amp; Branch/Team Management Experience</label>
                        <textarea id="t3-mgmt" name="experience_details" rows="2"></textarea>

                        <label for="t3-cv">CV / Resume (PDF/DOC/DOCX, max 5MB) *</label>
                        <input id="t3-cv" name="cv" type="file" accept=".pdf,.doc,.docx" required>

                        <label for="t3-doc">Supporting Documents (optional, PDF/JPG/PNG)</label>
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
        <div class="eyebrow">PROCESS</div>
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
        if (status) { status.style.display = 'block'; status.style.color = 'var(--navy)'; status.textContent = 'Submitting...'; }
        if (btn) btn.disabled = true;
        try {
            var res = await fetch(form.action, { method: 'POST', body: new FormData(form), headers: { 'Accept': 'application/json' } });
            var data = await res.json();
            if (status) {
                status.style.color = (res.ok && data.success) ? '#287452' : 'var(--red)';
                status.textContent = (res.ok && data.success) ? data.message : (data.error || 'Submission failed.');
            }
        } catch (err) {
            if (status) { status.style.color = 'var(--red)'; status.textContent = 'Unable to submit right now.'; }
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
