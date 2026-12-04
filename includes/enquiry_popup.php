<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../handlers/csrf.php';
$companyData = require __DIR__ . '/../config/company.php';
$whatsapp = $companyData['company']['whatsapp'] ?? '+917073528438';
?>
<dialog id="enquiry-popup" aria-labelledby="enquiry-popup-title" style="max-width:520px;width:92%;max-height:90dvh;overflow-y:auto;border:1px solid #dbe1e4;padding:28px;background:#fff;color:#152a3a;">
    <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:12px;margin-bottom:14px;">
        <div>
            <div class="eyebrow" style="margin-bottom:6px;">ONN SECURITY</div>
            <h2 id="enquiry-popup-title" style="font-size:26px;margin:0;">How can ONN help?</h2>
        </div>
        <button type="button" id="enquiry-popup-close" aria-label="Close enquiry popup" style="background:none;border:1px solid #dbe1e4;width:36px;height:36px;font-size:20px;line-height:1;color:#0d2233;">×</button>
    </div>

    <div style="display:flex;gap:8px;margin-bottom:18px;flex-wrap:wrap;" role="tablist" aria-label="Enquiry options">
        <button type="button" role="tab" aria-selected="true" class="button small" data-popup-mode="callback">
            Call me back
        </button>
        <button type="button" role="tab" aria-selected="false" class="button small dark" data-popup-mode="enquiry">
            Write to us
        </button>
        <a href="tel:<?= e($whatsapp) ?>" class="button small dark" style="background:#f4f5f3;color:#0d2233;border:1px solid #dbe1e4;">
            Call Now
        </a>
    </div>

    <form id="popup-enquiry-form" action="<?= BASE_URL ?>/handlers/contact_submit.php" method="POST" data-mode="callback">
        <?= renderCsrfInput() ?>
        <input type="text" name="website_hp" style="display:none;" tabindex="-1" autocomplete="off">
        <input type="hidden" name="mode" id="popup-form-mode" value="callback">
        <input type="hidden" name="source" value="homepage_enquiry_popup">
        <input type="hidden" name="idempotency_key" id="popup-idempotency-key" value="<?= bin2hex(random_bytes(16)) ?>">

        <label for="popup-name">Full name</label>
        <input id="popup-name" name="name" autocomplete="name" placeholder="Full name" required>

        <div id="popup-callback-fields">
            <label for="popup-mobile">Mobile number (+91 default)</label>
            <div style="display:flex;gap:8px;align-items:center;">
                <input id="popup-country-code" name="country_code" value="+91" aria-label="Country code" style="width:76px;flex-shrink:0;text-align:center;">
                <input id="popup-mobile" name="mobile" type="tel" autocomplete="tel-national" placeholder="10-digit mobile number" required>
            </div>
        </div>

        <div id="popup-enquiry-fields" style="display:none;">
            <label for="popup-email">Email address</label>
            <input id="popup-email" name="email" type="email" autocomplete="email" placeholder="you@company.com">
            <label for="popup-interest">I’m interested in</label>
            <select id="popup-interest" name="interest">
                <option value="General enquiry">General enquiry</option>
                <option value="Security personnel">Security personnel</option>
                <option value="Electronic security">Electronic security</option>
                <option value="Manpower &amp; facility support">Manpower &amp; facility support</option>
            </select>
        </div>

        <label for="popup-message">Requirements or notes (optional)</label>
        <textarea id="popup-message" name="message" rows="3" placeholder="Location, type of premises and the support you need"></textarea>

        <p id="popup-callback-notice" style="font-size:12px;color:#152a3a;margin:8px 0 12px;">
            <strong>Callback Request (Demo):</strong> Submitting requests a callback from ONN Security. Live Bolna calls are disabled in this demo.
        </p>

        <button type="submit" class="button" id="popup-submit-btn" style="width:100%;justify-content:center;">
            Request Callback <span>↗</span>
        </button>
        <p id="popup-form-status" role="status" style="display:none;margin-top:10px;font-size:13px;"></p>
    </form>
</dialog>
