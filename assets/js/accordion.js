/**
 * ONN Security - FAQ Accordion Driver
 */
document.addEventListener('DOMContentLoaded', () => {
    const accordionTriggers = document.querySelectorAll('.careers-accordion .accordion-trigger');

    accordionTriggers.forEach((btn) => {
        btn.addEventListener('click', () => {
            const item = btn.closest('.accordion-item');
            const panel = item ? item.querySelector('.accordion-panel') : null;
            const icon = btn.querySelector('.accordion-icon');

            if (!item || !panel) return;

            const isCurrentlyOpen = item.classList.contains('open');

            if (isCurrentlyOpen) {
                item.classList.remove('open');
                btn.setAttribute('aria-expanded', 'false');
                panel.setAttribute('hidden', '');
                if (icon) icon.textContent = '+';
            } else {
                item.classList.add('open');
                btn.setAttribute('aria-expanded', 'true');
                panel.removeAttribute('hidden');
                if (icon) icon.textContent = '−';
            }
        });
    });
});

