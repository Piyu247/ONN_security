<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../handlers/csrf.php';
$companyData = require __DIR__ . '/../config/company.php';
$whatsapp = $companyData['company']['whatsapp'] ?? '+917073528438';
?>
<dialog id="enquiry-popup" class="onn-compact-popup" aria-labelledby="enquiry-popup-title">
    <style>
        .onn-compact-popup {
            width: min(420px, calc(100vw - 24px));
            max-height: 88dvh;
            overflow-y: auto;
            border: 1px solid #dbe1e4;
            padding: 20px;
            background: #fff;
            color: #152a3a;
            margin: auto;
            box-shadow: 0 18px 40px rgba(7, 25, 40, 0.18);
        }
        @media (max-width: 760px) {
            .onn-compact-popup {
                width: calc(100vw - 24px);
                margin: auto 12px 12px;
                max-height: 85dvh;
                padding: 16px;
            }
        }
    </style>

    <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:12px;margin-bottom:12px;">
        <div>
            <div class="eyebrow" style="margin-bottom:4px;">ONN SECURITY</div>
            <h2 id="enquiry-popup-title" style="font-size:21px;line-height:1.2;margin:0;">How can ONN help?</h2>
        </div>
        <button type="button" id="enquiry-popup-close" aria-label="Close enquiry popup" style="background:none;border:1px solid #dbe1e4;width:34px;height:34px;font-size:18px;line-height:1;color:#0d2233;flex-shrink:0;">×</button>
    </div>

    <div id="popup-action-buttons" style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:12px;">
        <button type="button" class="button small" data-popup-action="callback" style="flex:1 1 auto;justify-content:center;">
            Call me back
        </button>
        <button type="button" class="button small dark" id="popup-write-action" data-popup-action="enquiry" style="display:none;flex:1 1 auto;justify-content:center;">
            Tell us what you need
        </button>
        <a href="tel:<?= e($whatsapp) ?>" class="button small dark" style="background:#f4f5f3;color:#0d2233;border:1px solid #dbe1e4;">
            Call Now
        </a>
    </div>

    <form id="popup-enquiry-form" action="<?= BASE_URL ?>/handlers/contact_submit.php" method="POST" data-mode="callback" style="display:none;">
        <?= renderCsrfInput() ?>
        <input type="text" name="website_hp" style="display:none;" tabindex="-1" autocomplete="off">
        <input type="hidden" name="mode" id="popup-form-mode" value="callback">
        <input type="hidden" name="source" id="popup-form-source" value="homepage_enquiry_popup">
        <input type="hidden" name="idempotency_key" id="popup-idempotency-key" value="<?= bin2hex(random_bytes(16)) ?>">

        <label for="popup-mobile" style="font-size:12px;">Mobile number (+91 default) *</label>
        <div style="display:flex;gap:8px;align-items:center;margin-bottom:10px;">
            <input id="popup-country-code" name="country_code" value="+91" aria-label="Country code" style="width:70px;flex-shrink:0;text-align:center;margin:0;">
            <input id="popup-mobile" name="mobile" type="tel" autocomplete="tel-national" placeholder="10-digit mobile number" required style="margin:0;">
        </div>

        <label for="popup-name" style="font-size:12px;">Full name <span id="popup-name-opt" style="color:#64717b;font-weight:400;">(optional)</span></label>
        <input id="popup-name" name="name" autocomplete="name" placeholder="Your name" style="margin-bottom:10px;">

        <div id="popup-enquiry-extra" style="display:none;">
            <label for="popup-email" style="font-size:12px;">Email <span style="color:#64717b;font-weight:400;">(optional)</span></label>
            <input id="popup-email" name="email" type="email" autocomplete="email" placeholder="you@company.com" style="margin-bottom:10px;">
        </div>

        <label for="popup-message" id="popup-message-label" style="font-size:12px;">Requirements or notes (optional)</label>
        <textarea id="popup-message" name="message" rows="2" placeholder="Location, premises, or question" style="margin-bottom:8px;"></textarea>

        <p style="font-size:11px;color:#64717b;line-height:1.4;margin:0 0 10px;">
            ONN may use this number to follow up on your request. Demo mode: no live Bolna call is placed.
        </p>

        <button type="submit" class="button small" id="popup-submit-btn" style="width:100%;justify-content:center;">
            Request a Callback <span>↗</span>
        </button>
        <p id="popup-form-status" role="status" style="display:none;margin:8px 0 0;font-size:12px;"></p>
    </form>
</dialog>
