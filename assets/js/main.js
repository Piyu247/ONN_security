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


// 4. Timed Homepage & Careers Enquiry Popup (visible-time tracked)
document.addEventListener("DOMContentLoaded", () => {
    const HOME_CALLBACK_DELAY_MS = 5000;
    const HOME_SECOND_ACTION_DELAY_MS = 12000;
    const CAREERS_PROMPT_DELAY_MS = 12000;
    const SESSION_KEY = "onn_enquiry_popup_seen";

    const dialog = document.getElementById("enquiry-popup");
    const closeBtn = document.getElementById("enquiry-popup-close");
    const titleEl = document.getElementById("enquiry-popup-title");
    const writeActionBtn = document.getElementById("popup-write-action");
    const actionBtns = document.querySelectorAll("[data-popup-action]");
    const popupForm = document.getElementById("popup-enquiry-form");
    if (!dialog || !popupForm) return;

    const modeInput = document.getElementById("popup-form-mode");
    const sourceInput = document.getElementById("popup-form-source");
    const nameEl = document.getElementById("popup-name");
    const nameOptEl = document.getElementById("popup-name-opt");
    const extraEl = document.getElementById("popup-enquiry-extra");
    const mobileEl = document.getElementById("popup-mobile");
    const msgLabelEl = document.getElementById("popup-message-label");
    const submitBtn = document.getElementById("popup-submit-btn");
    const statusEl = document.getElementById("popup-form-status");
    let lastFocusedEl = null;

    const isUserTyping = () => {
        const ae = document.activeElement;
        return ae && ["INPUT", "TEXTAREA", "SELECT"].includes(ae.tagName);
    };

    const setPopupMode = (nextMode, showForm = true) => {
        const isCallback = nextMode === "callback";
        if (modeInput) modeInput.value = nextMode;
        popupForm.setAttribute("data-mode", nextMode);
        popupForm.style.display = showForm ? "block" : "none";
        if (nameEl) nameEl.required = true;
        if (msgLabelEl) msgLabelEl.textContent = isCallback ? "Requirements or notes (optional)" : "What do you need?";
        if (submitBtn) {
            submitBtn.innerHTML = isCallback
                ? "Request a Callback <span>↗</span>"
                : "Send Enquiry <span>↗</span>";
        }
        actionBtns.forEach((btn) => {
            const active = btn.getAttribute("data-popup-action") === nextMode;
            btn.classList.toggle("dark", !active);
        });
    };

    const openPopup = ({ showSecondAction = true, showForm = false, mode = "callback", heading = "How can ONN help?" } = {}) => {
        try { sessionStorage.setItem(SESSION_KEY, "1"); } catch (_) {}
        lastFocusedEl = document.activeElement;
        if (titleEl) titleEl.textContent = heading;
        if (writeActionBtn) writeActionBtn.style.display = showSecondAction ? "inline-flex" : "none";
        setPopupMode(mode, showForm);
        if (!dialog.open) dialog.showModal();
    };

    const closePopup = () => {
        try { sessionStorage.setItem(SESSION_KEY, "1"); } catch (_) {}
        if (dialog.open) dialog.close();
        if (lastFocusedEl && typeof lastFocusedEl.focus === "function") lastFocusedEl.focus();
    };

    actionBtns.forEach((btn) => {
        btn.addEventListener("click", () => {
            const m = btn.getAttribute("data-popup-action") || "callback";
            setPopupMode(m, true);
            if (mobileEl) mobileEl.focus();
        });
    });

    if (closeBtn) closeBtn.addEventListener("click", closePopup);
    dialog.addEventListener("cancel", () => {
        try { sessionStorage.setItem(SESSION_KEY, "1"); } catch (_) {}
    });

    document.querySelectorAll("[data-open-enquiry-popup]").forEach((trigger) => {
        trigger.addEventListener("click", (e) => {
            e.preventDefault();
            openPopup({ showSecondAction: true, showForm: true, mode: "callback" });
        });
    });

    // Visible-time tracker (pauses when tab is hidden or language modal is open)
    const langModal = document.getElementById("onn-lang-modal");
    const path = window.location.pathname;
    const isHomepage = (path === "/" || path === "/index.html" || path === "/index.php");
    const isCareers = (path === "/careers.html" || path === "/careers.php");
    if (sourceInput) sourceInput.value = isCareers ? "careers_popup" : "homepage_enquiry_popup";

    let alreadySeen = false;
    try { alreadySeen = sessionStorage.getItem(SESSION_KEY) === "1"; } catch (_) {}

    if ((isHomepage || isCareers) && !alreadySeen && !langModal) {
        let visibleMs = 0;
        let firstShown = false;
        let secondShown = false;
        const tick = window.setInterval(() => {
            if (document.hidden) return;
            visibleMs += 250;

            if (isHomepage) {
                if (!firstShown && visibleMs >= HOME_CALLBACK_DELAY_MS) {
                    firstShown = true;
                    let seenNow = false;
                    try { seenNow = sessionStorage.getItem(SESSION_KEY) === "1"; } catch (_) {}
                    if (!seenNow && !dialog.open && !isUserTyping()) {
                        openPopup({ showSecondAction: false, showForm: false, mode: "callback" });
                    }
                }
                if (!secondShown && visibleMs >= HOME_SECOND_ACTION_DELAY_MS) {
                    secondShown = true;
                    if (writeActionBtn) writeActionBtn.style.display = "inline-flex";
                    window.clearInterval(tick);
                }
            } else if (isCareers && visibleMs >= CAREERS_PROMPT_DELAY_MS) {
                window.clearInterval(tick);
                let seenNow = false;
                try { seenNow = sessionStorage.getItem(SESSION_KEY) === "1"; } catch (_) {}
                if (!seenNow && !dialog.open && !isUserTyping()) {
                    openPopup({
                        showSecondAction: true,
                        showForm: false,
                        mode: "enquiry",
                        heading: "Have a careers question?"
                    });
                }
            }
        }, 250);
    }

    popupForm.addEventListener("submit", async (e) => {
        e.preventDefault();
        const isCallback = (modeInput?.value || "callback") === "callback";
        const digits = (mobileEl?.value || "").replace(/\D/g, "");
        if (digits.length < 10) {
            if (statusEl) {
                statusEl.style.display = "block";
                statusEl.style.color = "var(--red)";
                statusEl.textContent = "Please enter a valid 10-digit mobile number.";
            }
            mobileEl?.focus();
            return;
        }

        if (statusEl) {
            statusEl.style.display = "block";
            statusEl.style.color = "var(--navy)";
            statusEl.textContent = isCallback ? "Submitting callback request..." : "Sending enquiry...";
        }
        if (submitBtn) submitBtn.disabled = true;

        try {
            const res = await fetch(popupForm.action, {
                method: "POST",
                body: new FormData(popupForm),
                headers: { "Accept": "application/json" }
            });
            const data = await res.json();
            if (statusEl) {
                if (res.ok && data.success) {
                    statusEl.style.color = "var(--navy)";
                    statusEl.textContent = data.message || "Request saved.";
                } else {
                    statusEl.style.color = "var(--red)";
                    statusEl.textContent = data.error || "Unable to process request.";
                }
            }
        } catch (_) {
            if (statusEl) {
                statusEl.style.color = "var(--red)";
                statusEl.textContent = "Demo only: no enquiry was saved and no call was requested.";
            }
        } finally {
            if (submitBtn) submitBtn.disabled = false;
        }
    });

    // Homepage 12-Service Category Filter
    const homeFilterBtns = document.querySelectorAll('[data-home-svc-filter]');
    const homeSvcCards = document.querySelectorAll('[data-home-svc-card]');
    if (homeFilterBtns.length > 0 && homeSvcCards.length > 0) {
        homeFilterBtns.forEach((btn) => {
            btn.addEventListener('click', () => {
                const filter = btn.getAttribute('data-home-svc-filter');
                homeFilterBtns.forEach((b) => {
                    const active = b === btn;
                    b.classList.toggle('active', active);
                    b.setAttribute('aria-pressed', String(active));
                });
                homeSvcCards.forEach((card) => {
                    const match = filter === 'all' || card.getAttribute('data-home-svc-card') === filter;
                    if (match) {
                        card.removeAttribute('hidden');
                    } else {
                        card.setAttribute('hidden', '');
                    }
                });
            });
        });
    }
});

// 5. Appointment & Business Enquiry Modal
document.addEventListener("DOMContentLoaded", () => {
    const modal = document.getElementById("appointment-modal");
    const closeBtn = document.getElementById("appointment-modal-close");
    const form = document.getElementById("appointment-form");
    const typeSelect = document.getElementById("appt-enquiry-type");
    const submitBtn = document.getElementById("appt-submit-btn");
    const statusEl = document.getElementById("appt-form-status");
    if (!modal || !form) return;

    let lastFocus = null;
    const openModal = (presetType) => {
        lastFocus = document.activeElement;
        if (presetType && typeSelect) {
            for (const opt of typeSelect.options) {
                if (opt.value === presetType) {
                    typeSelect.value = presetType;
                    break;
                }
            }
        }
        if (!modal.open) modal.showModal();
        document.getElementById("appt-name")?.focus();
    };

    const closeModal = () => {
        if (modal.open) modal.close();
        if (lastFocus && typeof lastFocus.focus === "function") lastFocus.focus();
    };

    if (closeBtn) closeBtn.addEventListener("click", closeModal);

    document.querySelectorAll("[data-open-appointment]").forEach((el) => {
        el.addEventListener("click", (e) => {
            e.preventDefault();
            openModal(el.getAttribute("data-open-appointment") || "");
        });
    });

    form.addEventListener("submit", async (e) => {
        e.preventDefault();
        if (statusEl) {
            statusEl.style.display = "block";
            statusEl.style.color = "var(--navy)";
            statusEl.textContent = "Submitting appointment request...";
        }
        if (submitBtn) submitBtn.disabled = true;

        try {
            const res = await fetch(form.action, {
                method: "POST",
                body: new FormData(form),
                headers: { "Accept": "application/json" }
            });
            const data = await res.json();
            if (statusEl) {
                if (res.ok && data.success) {
                    statusEl.style.color = "var(--navy)";
                    statusEl.textContent = data.message;
                } else {
                    statusEl.style.color = "var(--red)";
                    statusEl.textContent = data.error || "Unable to submit request.";
                }
            }
        } catch (_) {
            if (statusEl) {
                statusEl.style.color = "var(--red)";
                statusEl.textContent = "Unable to submit request right now. Please call us directly.";
            }
        } finally {
            if (submitBtn) submitBtn.disabled = false;
        }
    });

    // Homepage 12-Service Category Filter
    const homeFilterBtns = document.querySelectorAll('[data-home-svc-filter]');
    const homeSvcCards = document.querySelectorAll('[data-home-svc-card]');
    if (homeFilterBtns.length > 0 && homeSvcCards.length > 0) {
        homeFilterBtns.forEach((btn) => {
            btn.addEventListener('click', () => {
                const filter = btn.getAttribute('data-home-svc-filter');
                homeFilterBtns.forEach((b) => {
                    const active = b === btn;
                    b.classList.toggle('active', active);
                    b.setAttribute('aria-pressed', String(active));
                });
                homeSvcCards.forEach((card) => {
                    const match = filter === 'all' || card.getAttribute('data-home-svc-card') === filter;
                    if (match) {
                        card.removeAttribute('hidden');
                    } else {
                        card.setAttribute('hidden', '');
                    }
                });
            });
        });
    }
});
