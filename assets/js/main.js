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

    // 3. Contact Form AJAX Submission
    const contactForm = document.getElementById('enquiry');
    if (contactForm) {
        contactForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const statusEl = document.getElementById('form-status');
            const submitBtn = contactForm.querySelector('button[type="submit"]');

            if (statusEl) {
                statusEl.style.display = 'block';
                statusEl.textContent = 'Submitting enquiry preview...';
            }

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
                    if (data.success) {
                        statusEl.style.color = 'var(--navy)';
                        statusEl.textContent = data.message || 'Preview complete. No enquiry was sent or stored. Please use the direct contact links to reach ONN.';
                    } else {
                        statusEl.style.color = 'var(--red)';
                        statusEl.textContent = data.error || 'Unable to process enquiry. Please try again.';
                    }
                }
            } catch (err) {
                if (statusEl) {
                    statusEl.style.color = 'var(--navy)';
                    statusEl.textContent = 'Preview complete. No enquiry was sent or stored. Please use the direct contact links to reach ONN.';
                }
            }
        });
    }
});

