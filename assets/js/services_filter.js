/**
 * ONN Security - Services Filter & Anchor Navigation
 */
document.addEventListener('DOMContentLoaded', () => {
    const select = document.getElementById('service-select');
    const resetBtn = document.getElementById('filter-reset-btn');
    const statusBox = document.getElementById('filter-status-box');
    const statusTag = document.getElementById('status-tag');
    const statusText = document.getElementById('status-text');
    const enquireLink = document.getElementById('status-enquire-link');

    if (!select) return;

    function applyFilter(val) {
        select.value = val;
        const selectedOption = select.options[select.selectedIndex];
        const targetId = selectedOption.getAttribute('data-target');
        const requiresConfirmation = selectedOption.getAttribute('data-requires-confirmation') === 'true';

        if (val === 'all') {
            if (resetBtn) resetBtn.style.display = 'none';
            if (statusBox) statusBox.style.display = 'none';
            document.querySelectorAll('.service-chapter').forEach((c) => c.classList.remove('chapter-focused'));
            return;
        }

        if (resetBtn) resetBtn.style.display = 'inline-block';
        if (statusBox) {
            statusBox.style.display = 'block';
            statusBox.className = `filter-status-box ${requiresConfirmation ? 'status-pending' : ''}`;
            if (statusTag) {
                statusTag.textContent = requiresConfirmation ? 'PENDING CONFIRMATION' : 'ACTIVE SERVICE FILTER';
            }
            if (statusText) {
                statusText.textContent = requiresConfirmation
                    ? `Capabilities under "${selectedOption.text}" require operational review and site confirmation by ONN Security.`
                    : `Showing focused chapter and requirements for "${selectedOption.text}".`;
            }
            if (enquireLink) {
                enquireLink.style.display = requiresConfirmation ? 'inline-block' : 'none';
            }
        }

        // Highlight and scroll to target chapter/environment
        if (targetId) {
            const targetEl = document.getElementById(targetId);
            if (targetEl) {
                document.querySelectorAll('.service-chapter').forEach((c) => c.classList.remove('chapter-focused'));
                targetEl.classList.add('chapter-focused');

                targetEl.scrollIntoView({ behavior: 'smooth' });
                const expand = targetEl.querySelector('details.service-expand, details.environment-detail');
                if (expand) expand.open = true;
            }
        }
    }

    select.addEventListener('change', (e) => {
        applyFilter(e.target.value);
    });

    if (resetBtn) {
        resetBtn.addEventListener('click', () => {
            applyFilter('all');
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    // Handle hash on load
    if (window.location.hash) {
        const hash = window.location.hash.substring(1);
        const targetEl = document.getElementById(hash);
        if (targetEl) {
            setTimeout(() => {
                targetEl.scrollIntoView({ behavior: 'smooth' });
            }, 100);
        }
    }
});

