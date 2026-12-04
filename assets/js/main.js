/**
 * ONN Security - Main Application Scripts
 */
document.addEventListener('DOMContentLoaded', () => {
    // 1. Mobile Menu Toggle
    const menuToggle = document.getElementById('menu-toggle');
    const navigation = document.getElementById('navigation');

    if (menuToggle && navigation) {
        menuToggle.addEventListener('click', () => {
            const isOpen = navigation.classList.toggle('open');
            menuToggle.setAttribute('aria-expanded', String(isOpen));
            menuToggle.textContent = isOpen ? '×' : '☰';
            menuToggle.setAttribute('aria-label', isOpen ? 'Close navigation' : 'Open navigation');
        });
    }

    // 2. Services Mega-Menu Dropdown
    const servicesMenu = document.getElementById('services-menu');
    if (servicesMenu) {
        const panelButtons = servicesMenu.querySelectorAll('.mega-index button');
        const panels = servicesMenu.querySelectorAll('.mega-panel');

        panelButtons.forEach((btn) => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                const targetPanelId = btn.getAttribute('data-service-panel');

                panelButtons.forEach((b) => {
                    const isActive = (b === btn);
                    b.classList.toggle('active', isActive);
                    b.setAttribute('aria-expanded', String(isActive));
                });

                panels.forEach((p) => {
                    if (p.id === `mega-${targetPanelId}`) {
                        p.removeAttribute('hidden');
                    } else {
                        p.setAttribute('hidden', '');
                    }
                });
            });
        });

        // Close on escape key
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                if (servicesMenu.hasAttribute('open')) {
                    servicesMenu.removeAttribute('open');
                }
                if (navigation && navigation.classList.contains('open')) {
                    navigation.classList.remove('open');
                    menuToggle.setAttribute('aria-expanded', 'false');
                    menuToggle.textContent = '☰';
                }
            }
        });

        // Close when clicking outside
        document.addEventListener('click', (e) => {
            if (!servicesMenu.contains(e.target) && servicesMenu.hasAttribute('open')) {
                servicesMenu.removeAttribute('open');
            }
        });
    }

    // 3. Contact Form Mode Switcher & AJAX Submission
    const contactForm = document.getElementById('enquiry');
    if (contactForm) {
        const modeInput = document.getElementById('form-mode');
        const callbackFields = document.getElementById('callback-fields');
        const enquiryFields = document.getElementById('enquiry-fields');
        const callbackNotice = document.getElementById('callback-notice');
        const mobileInput = document.getElementById('mobile');
        const emailInput = document.getElementById('email');
        const submitBtn = document.getElementById('enquiry-submit-btn');
        const modeButtons = contactForm.querySelectorAll('[data-switch-mode]');

        const setMode = (nextMode) => {
            if (modeInput) modeInput.value = nextMode;
            contactForm.setAttribute('data-mode', nextMode);
            const isCallback = nextMode === 'callback';
            if (callbackFields) callbackFields.style.display = isCallback ? 'block' : 'none';
            if (enquiryFields) enquiryFields.style.display = isCallback ? 'none' : 'grid';
            if (callbackNotice) callbackNotice.style.display = isCallback ? 'block' : 'none';
            if (mobileInput) mobileInput.required = isCallback;
            if (emailInput) emailInput.required = !isCallback;
            if (submitBtn) {
                submitBtn.innerHTML = isCallback
                    ? 'Request Callback (Preview) <span>↗</span>'
                    : 'Preview enquiry <span>↗</span>';
            }
            modeButtons.forEach((btn) => {
                const active = btn.getAttribute('data-switch-mode') === nextMode;
                btn.setAttribute('aria-selected', String(active));
                btn.classList.toggle('dark', !active);
            });
        };

        modeButtons.forEach((btn) => {
            btn.addEventListener('click', () => {
                setMode(btn.getAttribute('data-switch-mode'));
            });
        });

        contactForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const statusEl = document.getElementById('form-status');
            const isCallback = (modeInput?.value || 'enquiry') === 'callback';

            if (isCallback && mobileInput) {
                const digits = mobileInput.value.replace(/\D/g, '');
                if (digits.length < 10) {
                    if (statusEl) {
                        statusEl.style.display = 'block';
                        statusEl.style.color = 'var(--red)';
                        statusEl.textContent = 'Please enter a valid 10-digit mobile number.';
                    }
                    mobileInput.focus();
                    return;
                }
            }

            if (statusEl) {
                statusEl.style.display = 'block';
                statusEl.style.color = 'var(--navy)';
                statusEl.textContent = isCallback
                    ? 'Submitting callback request...'
                    : 'Submitting enquiry...';
            }
            if (submitBtn) submitBtn.disabled = true;

            try {
                const formData = new FormData(contactForm);
                const res = await fetch(contactForm.action, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'Accept': 'application/json'
                    }
                });
                const data = await res.json();

                if (statusEl) {
                    if (res.ok && data.success) {
                        statusEl.style.color = 'var(--navy)';
                        statusEl.textContent = data.message || 'Request saved.';
                    } else {
                        statusEl.style.color = 'var(--red)';
                        statusEl.textContent = data.error || 'Unable to save your request. Please check your details.';
                    }
                }
            } catch (err) {
                if (statusEl) {
                    statusEl.style.color = 'var(--red)';
                    statusEl.textContent = 'Preview mode: backend unavailable. No enquiry was saved or call scheduled.';
                }
            } finally {
                if (submitBtn) submitBtn.disabled = false;
            }
        });
    }
});

