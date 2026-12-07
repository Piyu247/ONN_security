<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/lang.php';
require_once __DIR__ . '/../handlers/csrf.php';
?>
<dialog id="appointment-modal" class="onn-appt-modal" aria-labelledby="appointment-modal-title">
    <style>
        .onn-appt-modal {
            width: min(560px, calc(100vw - 24px));
            max-height: 90dvh;
            overflow-y: auto;
            border: 1px solid #dbe1e4;
            padding: 22px;
            background: #fff;
            color: #152a3a;
            margin: auto;
            box-shadow: 0 22px 50px rgba(7, 25, 40, 0.22);
        }
        .onn-appt-modal::backdrop { background: rgba(7, 25, 40, 0.55); }
        .onn-appt-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
        @media (max-width: 640px) {
            .onn-appt-modal { padding: 16px; margin: auto 12px 12px; max-height: 86dvh; }
            .onn-appt-grid { grid-template-columns: 1fr; gap: 0; }
        }
    </style>

    <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:12px;margin-bottom:12px;">
        <div>
            <div style="font-size:10px;font-weight:700;letter-spacing:1.5px;color:#c82f40;margin-bottom:4px;">ONN SECURITY</div>
            <h2 id="appointment-modal-title" style="font-size:22px;line-height:1.2;margin:0 0 4px;"><?= e(t('appt_cta')) ?></h2>
            <p style="font-size:13px;color:#64717b;margin:0;"><?= e(t('appt_sub')) ?></p>
        </div>
        <button type="button" id="appointment-modal-close" aria-label="Close appointment modal" style="background:none;border:1px solid #dbe1e4;width:32px;height:32px;font-size:18px;line-height:1;color:#0d2233;flex-shrink:0;">×</button>
    </div>

    <form id="appointment-form" action="<?= BASE_URL ?>/handlers/appointment_submit.php" method="POST">
        <?= renderCsrfInput() ?>
        <input type="text" name="website_hp" style="display:none;" tabindex="-1" autocomplete="off">

        <label for="appt-enquiry-type" style="font-size:12px;display:block;margin-bottom:3px;"><?= e(t('appt_type_label')) ?></label>
        <select id="appt-enquiry-type" name="enquiry_type" required style="margin-bottom:10px;padding:9px 10px;">
            <option value="Business / Security Services"><?= e(t('appt_type_business')) ?></option>
            <option value="Appointment with Management"><?= e(t('appt_type_mgmt')) ?></option>
            <option value="Request a Callback"><?= e(t('appt_type_callback')) ?></option>
            <option value="General Business Enquiry"><?= e(t('appt_type_general')) ?></option>
            <option value="Careers / Recruitment"><?= e(t('appt_type_careers')) ?></option>
        </select>

        <div class="onn-appt-grid">
            <div>
                <label for="appt-name" style="font-size:12px;display:block;margin-bottom:3px;"><?= e(t('appt_name')) ?></label>
                <input id="appt-name" name="name" autocomplete="name" required style="margin-bottom:10px;padding:9px 10px;">
            </div>
            <div>
                <label for="appt-email" style="font-size:12px;display:block;margin-bottom:3px;"><?= e(t('appt_email')) ?></label>
                <input id="appt-email" name="email" type="email" autocomplete="email" required style="margin-bottom:10px;padding:9px 10px;">
            </div>
        </div>

        <div class="onn-appt-grid">
            <div>
                <label for="appt-phone" style="font-size:12px;display:block;margin-bottom:3px;"><?= e(t('appt_phone')) ?></label>
                <div style="display:flex;gap:6px;align-items:center;margin-bottom:10px;">
                    <input id="appt-cc" name="country_code" value="+91" aria-label="Country code" style="width:62px;flex-shrink:0;text-align:center;margin:0;padding:9px 6px;">
                    <input id="appt-phone" name="phone" type="tel" autocomplete="tel-national" placeholder="10-digit mobile" required style="margin:0;padding:9px 10px;">
                </div>
            </div>
            <div>
                <label for="appt-company" style="font-size:12px;display:block;margin-bottom:3px;"><?= e(t('appt_company')) ?></label>
                <input id="appt-company" name="company" autocomplete="organization" style="margin-bottom:10px;padding:9px 10px;">
            </div>
        </div>

        <div class="onn-appt-grid">
            <div>
                <label for="appt-date" style="font-size:12px;display:block;margin-bottom:3px;"><?= e(t('appt_date')) ?></label>
                <input id="appt-date" name="preferred_date" type="date" style="margin-bottom:10px;padding:9px 10px;">
            </div>
            <div>
                <label for="appt-time" style="font-size:12px;display:block;margin-bottom:3px;"><?= e(t('appt_time')) ?></label>
                <input id="appt-time" name="preferred_time" type="time" style="margin-bottom:10px;padding:9px 10px;">
            </div>
        </div>

        <div class="onn-appt-grid">
            <div>
                <label for="appt-meeting-type" style="font-size:12px;display:block;margin-bottom:3px;"><?= e(t('appt_meeting_type')) ?></label>
                <select id="appt-meeting-type" name="meeting_type" style="margin-bottom:10px;padding:9px 10px;">
                    <option value="Phone"><?= e(t('appt_meeting_phone')) ?></option>
                    <option value="Online"><?= e(t('appt_meeting_online')) ?></option>
                    <option value="In Person"><?= e(t('appt_meeting_inperson')) ?></option>
                </select>
            </div>
            <div>
                <label for="appt-department" style="font-size:12px;display:block;margin-bottom:3px;"><?= e(t('appt_department')) ?></label>
                <input id="appt-department" name="department" style="margin-bottom:10px;padding:9px 10px;">
            </div>
        </div>

        <label for="appt-message" style="font-size:12px;display:block;margin-bottom:3px;"><?= e(t('appt_message')) ?></label>
        <textarea id="appt-message" name="message" rows="2" style="margin-bottom:10px;padding:9px 10px;"></textarea>

        <button type="submit" class="button small" id="appt-submit-btn" style="width:100%;justify-content:center;padding:12px 16px;">
            <?= e(t('appt_submit')) ?> <span>↗</span>
        </button>
        <p id="appt-form-status" role="status" style="display:none;margin:8px 0 0;font-size:13px;"></p>
    </form>
</dialog>
