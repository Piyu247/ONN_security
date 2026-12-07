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
            width: min(400px, calc(100vw - 24px));
            max-height: 86dvh;
            overflow-y: auto;
            border: 1px solid #dbe1e4;
            padding: 14px;
            background: #fff;
            color: #152a3a;
            margin: auto;
            box-shadow: 0 18px 40px rgba(7, 25, 40, 0.18);
        }
        @media (max-width: 760px) {
            .onn-compact-popup {
                width: calc(100vw - 24px);
                margin: auto 12px 12px;
                max-height: 82dvh;
                padding: 14px;
            }
        }
    </style>

    <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;margin-bottom:8px;">
        <div>
            <div style="font-size:9px;font-weight:700;letter-spacing:1.4px;color:#c82f40;margin-bottom:2px;">ONN SECURITY</div>
            <h2 id="enquiry-popup-title" style="font-size:18px;line-height:1.2;margin:0;"><?= e(t('popup_heading')) ?></h2>
        </div>
        <button type="button" id="enquiry-popup-close" aria-label="Close enquiry popup" style="background:none;border:1px solid #dbe1e4;width:30px;height:30px;font-size:16px;line-height:1;color:#0d2233;flex-shrink:0;">×</button>
    </div>

    <div id="popup-action-buttons" style="display:flex;gap:8px;flex-wrap:wrap;align-items:center;margin-bottom:10px;">
        <button type="button" class="button small" data-popup-action="callback" style="padding:9px 14px;font-size:12px;">
            <?= e(t('popup_call_me_back')) ?>
        </button>
        <button type="button" id="popup-write-action" data-popup-action="enquiry" style="display:none;padding:9px 12px;font-size:12px;font-weight:600;background:#f4f5f3;color:#0d2233;border:1px solid #cfd6da;">
            <?= e(t('popup_write_to_us')) ?>
        </button>
        <a href="tel:<?= e($whatsapp) ?>" style="font-size:12px;font-weight:600;color:#0d2233;text-decoration:underline;margin-left:auto;">
            <?= e(t('nav_call_now')) ?>
        </a>
    </div>

    <form id="popup-enquiry-form" action="<?= BASE_URL ?>/handlers/contact_submit.php" method="POST" data-mode="callback" style="display:none;">
        <?= renderCsrfInput() ?>
        <input type="text" name="website_hp" style="display:none;" tabindex="-1" autocomplete="off">
        <input type="hidden" name="mode" id="popup-form-mode" value="callback">
        <input type="hidden" name="source" id="popup-form-source" value="homepage_enquiry_popup">
        <input type="hidden" name="idempotency_key" id="popup-idempotency-key" value="<?= bin2hex(random_bytes(16)) ?>">

        <label for="popup-name" style="font-size:12px;display:block;margin-bottom:3px;">Full name *</label>
        <input id="popup-name" name="name" autocomplete="name" placeholder="Full name" required style="margin-bottom:8px;padding:9px 10px;">

        <label for="popup-mobile" style="font-size:12px;display:block;margin-bottom:3px;">Mobile number (+91 default) *</label>
        <div style="display:flex;gap:6px;align-items:center;margin-bottom:8px;">
            <input id="popup-country-code" name="country_code" value="+91" aria-label="Country code" style="width:64px;flex-shrink:0;text-align:center;margin:0;padding:9px 6px;">
            <input id="popup-mobile" name="mobile" type="tel" autocomplete="tel-national" placeholder="10-digit mobile number" required style="margin:0;padding:9px 10px;">
        </div>

        <label for="popup-message" id="popup-message-label" style="font-size:12px;display:block;margin-bottom:3px;">Requirements or notes (optional)</label>
        <textarea id="popup-message" name="message" rows="2" placeholder="Location, premises, or question" style="margin-bottom:8px;padding:8px 10px;"></textarea>

        <p style="font-size:11px;color:#64717b;line-height:1.35;margin:0 0 8px;">
            ONN may use this number to follow up on your request. Demo mode: no live Bolna call is placed.
        </p>

        <button type="submit" class="button small" id="popup-submit-btn" style="width:100%;justify-content:center;padding:11px 16px;">
            Request a Callback <span>↗</span>
        </button>
        <p id="popup-form-status" role="status" style="display:none;margin:8px 0 0;font-size:12px;"></p>
    </form>
</dialog>
