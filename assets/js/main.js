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


// 4. Timed Homepage Enquiry Popup & Manual Trigger
document.addEventListener('DOMContentLoaded', () => {
    const AUTO_POPUP_DELAY_MS = 20000;
    const SESSION_KEY = 'onn_enquiry_popup_seen';

    const dialog = document.getElementById('enquiry-popup');
    const closeBtn = document.getElementById('enquiry-popup-close');
    const popupForm = document.getElementById('popup-enquiry-form');
    if (!dialog || !popupForm) return;

    const modeInput = document.getElementById('popup-form-mode');
    const cbFields = document.getElementById('popup-callback-fields');
    const enqFields = document.getElementById('popup-enquiry-fields');
    const cbNotice = document.getElementById('popup-callback-notice');
    const mobileEl = document.getElementById('popup-mobile');
    const emailEl = document.getElementById('popup-email');
    const submitBtn = document.getElementById('popup-submit-btn');
    const statusEl = document.getElementById('popup-form-status');
    const modeBtns = dialog.querySelectorAll('[data-popup-mode]');
    let lastFocusedEl = null;

    const setPopupMode = (nextMode) => {
        const isCallback = nextMode === 'callback';
        if (modeInput) modeInput.value = nextMode;
        popupForm.setAttribute('data-mode', nextMode);
        if (cbFields) cbFields.style.display = isCallback ? 'block' : 'none';
        if (enqFields) enqFields.style.display = isCallback ? 'none' : 'block';
        if (cbNotice) cbNotice.style.display = isCallback ? 'block' : 'none';
        if (mobileEl) mobileEl.required = isCallback;
        if (emailEl) emailEl.required = !isCallback;
        if (submitBtn) {
            submitBtn.innerHTML = isCallback
                ? 'Request Callback <span>↗</span>'
                : 'Send Enquiry <span>↗</span>';
        }
        modeBtns.forEach((btn) => {
            const active = btn.getAttribute('data-popup-mode') === nextMode;
            btn.setAttribute('aria-selected', String(active));
            btn.classList.toggle('dark', !active);
        });
    };

    const openPopup = (mode = 'callback') => {
        try { sessionStorage.setItem(SESSION_KEY, '1'); } catch (_) {}
        lastFocusedEl = document.activeElement;
        setPopupMode(mode);
        if (!dialog.open) {
            dialog.showModal();
        }
        const nameInput = document.getElementById('popup-name');
        if (nameInput) nameInput.focus();
    };

    const closePopup = () => {
        try { sessionStorage.setItem(SESSION_KEY, '1'); } catch (_) {}
        if (dialog.open) dialog.close();
        if (lastFocusedEl && typeof lastFocusedEl.focus === 'function') {
            lastFocusedEl.focus();
        }
    };

    modeBtns.forEach((btn) => {
        btn.addEventListener('click', () => {
            setPopupMode(btn.getAttribute('data-popup-mode'));
        });
    });

    if (closeBtn) closeBtn.addEventListener('click', closePopup);
    dialog.addEventListener('cancel', () => {
        try { sessionStorage.setItem(SESSION_KEY, '1'); } catch (_) {}
    });

    document.querySelectorAll('[data-open-enquiry-popup]').forEach((trigger) => {
        trigger.addEventListener('click', (e) => {
            e.preventDefault();
            openPopup(trigger.getAttribute('data-open-enquiry-popup') || 'callback');
        });
    });

    // Timed auto-open on homepage only, once per tab session
    const path = window.location.pathname;
    const isHomepage = (path === '/' || path === '/index.html' || path === '/index.php');
    let alreadySeen = false;
    try { alreadySeen = sessionStorage.getItem(SESSION_KEY) === '1'; } catch (_) {}

    if (isHomepage && !alreadySeen) {
        window.setTimeout(() => {
            let seenNow = false;
            try { seenNow = sessionStorage.getItem(SESSION_KEY) === '1'; } catch (_) {}
            if (!seenNow && !dialog.open) {
                openPopup('callback');
            }
        }, AUTO_POPUP_DELAY_MS);
    }

    popupForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const isCallback = (modeInput?.value || 'callback') === 'callback';

        if (isCallback && mobileEl) {
            const digits = mobileEl.value.replace(/\D/g, '');
            if (digits.length < 10) {
                if (statusEl) {
                    statusEl.style.display = 'block';
                    statusEl.style.color = 'var(--red)';
                    statusEl.textContent = 'Please enter a valid 10-digit mobile number.';
                }
                mobileEl.focus();
                return;
            }
        }

        if (statusEl) {
            statusEl.style.display = 'block';
            statusEl.style.color = 'var(--navy)';
            statusEl.textContent = isCallback ? 'Submitting callback request...' : 'Submitting enquiry...';
        }
        if (submitBtn) submitBtn.disabled = true;

        try {
            const res = await fetch(popupForm.action, {
                method: 'POST',
                body: new FormData(popupForm),
                headers: { 'Accept': 'application/json' }
            });
            const data = await res.json();
            if (statusEl) {
                if (res.ok && data.success) {
                    statusEl.style.color = 'var(--navy)';
                    statusEl.textContent = data.message || 'Request received.';
                } else {
                    statusEl.style.color = 'var(--red)';
                    statusEl.textContent = data.error || 'Unable to process request.';
                }
            }
        } catch (_) {
            if (statusEl) {
                statusEl.style.color = 'var(--red)';
                statusEl.textContent = 'Demo only: no enquiry was saved and no call was requested.';
            }
        } finally {
            if (submitBtn) submitBtn.disabled = false;
        }
    });
});
