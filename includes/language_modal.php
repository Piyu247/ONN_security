<?php
declare(strict_types=1);

if (!isFirstVisitLangUnset()) {
    return;
}
?>
<dialog id="onn-lang-modal" aria-labelledby="onn-lang-modal-title" style="max-width:400px;width:90%;border:1px solid #dbe1e4;padding:24px;background:#fff;color:#152a3a;margin:auto;box-shadow:0 20px 48px rgba(7,25,40,0.22);animation:onnFadeIn 0.2s ease-out;">
    <style>
        @keyframes onnFadeIn { from { opacity: 0; transform: translateY(6px); } to { opacity: 1; transform: translateY(0); } }
        #onn-lang-modal::backdrop { background: rgba(7, 25, 40, 0.55); }
    </style>
    <div style="font-size:10px;font-weight:700;letter-spacing:1.6px;color:#c82f40;margin-bottom:6px;">ONN SECURITY</div>
    <h2 id="onn-lang-modal-title" style="font-size:20px;line-height:1.3;margin:0 0 6px;color:#0d2233;">
        Choose Your Language<br>
        <span style="font-size:18px;font-weight:600;">अपनी भाषा चुनें</span>
    </h2>
    <p style="font-size:13px;color:#64717b;margin:0 0 18px;">Select your preferred language to continue.</p>
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
        <a href="<?= e(langSwitchUrl('en')) ?>" class="button small" style="justify-content:center;" data-lang-choice="en">
            English
        </a>
        <a href="<?= e(langSwitchUrl('hi')) ?>" class="button small dark" style="justify-content:center;" data-lang-choice="hi">
            हिंदी
        </a>
    </div>
</dialog>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var modal = document.getElementById('onn-lang-modal');
    if (modal && typeof modal.showModal === 'function' && !modal.open) {
        modal.showModal();
    }
});
</script>
