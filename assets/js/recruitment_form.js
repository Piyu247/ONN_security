/**
 * ONN Security - Recruitment Form Multi-Step Wizard Driver
 */
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('application-form');
    const reviewPanel = document.getElementById('application-review');
    const completePanel = document.getElementById('application-complete');

    const stepNav0 = document.getElementById('step-nav-0');
    const stepNav1 = document.getElementById('step-nav-1');
    const stepNav2 = document.getElementById('step-nav-2');

    const fullNameInput = document.getElementById('full-name');
    const emailInput = document.getElementById('app-email');
    const phoneInput = document.getElementById('phone');
    const cityInput = document.getElementById('city');
    const expSelect = document.getElementById('experience');
    const cvInput = document.getElementById('cv');
    const fileError = document.getElementById('file-error');
    const consentBox = document.getElementById('demo-consent');

    const editBtn = document.getElementById('edit-application-btn');
    const confirmBtn = document.getElementById('confirm-application-btn');

    // Review display fields
    const revName = document.getElementById('rev-name');
    const revEmail = document.getElementById('rev-email');
    const revPhone = document.getElementById('rev-phone');
    const revCity = document.getElementById('rev-city');
    const revExp = document.getElementById('rev-exp');
    const revCv = document.getElementById('rev-cv');

    if (!form) return;

    let selectedCvFileName = 'Not selected';

    if (cvInput) {
        cvInput.addEventListener('change', () => {
            const file = cvInput.files[0];
            if (file) {
                const ok = file.size <= 5 * 1024 * 1024 && /\.(pdf|doc|docx)$/i.test(file.name);
                if (!ok) {
                    if (fileError) {
                        fileError.style.display = 'block';
                        fileError.textContent = 'Select a PDF, DOC or DOCX file up to 5 MB.';
                    }
                    cvInput.value = '';
                    selectedCvFileName = 'Not selected';
                } else {
                    if (fileError) fileError.style.display = 'none';
                    selectedCvFileName = file.name;
                }
            } else {
                if (fileError) fileError.style.display = 'none';
                selectedCvFileName = 'Not selected';
            }
        });
    }

    form.addEventListener('submit', (e) => {
        e.preventDefault();

        // Populate review fields
        if (revName) revName.textContent = fullNameInput.value;
        if (revEmail) revEmail.textContent = emailInput.value;
        if (revPhone) revPhone.textContent = phoneInput.value;
        if (revCity) revCity.textContent = cityInput.value;
        if (revExp) revExp.textContent = expSelect.value;
        if (revCv) revCv.textContent = selectedCvFileName;

        // Transition to Step 1
        form.style.display = 'none';
        if (reviewPanel) reviewPanel.style.display = 'block';
        if (completePanel) completePanel.style.display = 'none';

        if (stepNav0) {
            stepNav0.className = 'complete';
            stepNav0.removeAttribute('aria-current');
        }
        if (stepNav1) {
            stepNav1.className = '';
            stepNav1.setAttribute('aria-current', 'step');
        }

        if (confirmBtn) confirmBtn.focus();
    });

    if (editBtn) {
        editBtn.addEventListener('click', () => {
            // Transition back to Step 0
            if (reviewPanel) reviewPanel.style.display = 'none';
            form.style.display = 'block';

            if (stepNav0) {
                stepNav0.className = '';
                stepNav0.setAttribute('aria-current', 'step');
            }
            if (stepNav1) {
                stepNav1.className = '';
                stepNav1.removeAttribute('aria-current');
            }

            if (fullNameInput) fullNameInput.focus();
        });
    }

    if (confirmBtn) {
        confirmBtn.addEventListener('click', async () => {
            // Submit form via AJAX to log application safely
            try {
                const formData = new FormData(form);
                await fetch(form.action, {
                    method: 'POST',
                    body: formData,
                    headers: { 'Accept': 'application/json' }
                });
            } catch (err) {
                // Safe ignore in demo
            }

            // Transition to Step 2
            if (reviewPanel) reviewPanel.style.display = 'none';
            if (completePanel) {
                completePanel.style.display = 'block';
                completePanel.focus();
            }

            if (stepNav1) {
                stepNav1.className = 'complete';
                stepNav1.removeAttribute('aria-current');
            }
            if (stepNav2) {
                stepNav2.className = 'complete';
                stepNav2.setAttribute('aria-current', 'step');
            }
        });
    }
});

