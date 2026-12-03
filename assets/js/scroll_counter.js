/**
 * ONN Security - Scroll Counter & India Map Driver
 * Replaces React ScrollCount.jsx, CountUp.jsx, and GroupFactsSection.jsx
 */

function formatIndianNumberJs(num) {
    const parts = Math.floor(num).toString().split('.');
    let lastThree = parts[0].substring(parts[0].length - 3);
    const otherNumbers = parts[0].substring(0, parts[0].length - 3);
    if (otherNumbers !== '') {
        lastThree = ',' + lastThree;
    }
    return otherNumbers.replace(/\B(?=(\d{2})+(?!\d))/g, ',') + lastThree;
}

document.addEventListener('DOMContentLoaded', () => {
    const track = document.getElementById('group-facts');
    if (!track) return;

    const scrollBar = document.getElementById('facts-scroll-bar');
    const markers = track.querySelectorAll('.map-marker');
    const countItems = track.querySelectorAll('.scroll-count-number');

    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

    function updateState(progress) {
        const clamped = Math.max(0, Math.min(1, progress));

        // 1. Update Scroll Bar
        if (scrollBar) {
            scrollBar.style.width = `${Math.round(clamped * 100)}%`;
        }

        // 2. Update India Map Markers
        markers.forEach((marker) => {
            const threshold = parseFloat(marker.getAttribute('data-threshold') || '0');
            const isRevealed = clamped >= threshold || prefersReducedMotion.matches;
            marker.classList.toggle('revealed', isRevealed);
        });

        // 3. Update Numeric Counters
        countItems.forEach((item) => {
            const target = parseFloat(item.getAttribute('data-target') || '0');
            const decimals = parseInt(item.getAttribute('data-decimals') || '0', 10);
            const formatIndian = item.getAttribute('data-format-indian') === 'true';
            const isConfirmed = item.getAttribute('data-confirmed') === 'true';
            const showDemo = item.getAttribute('data-show-demo') === 'true';
            const placeholder = item.getAttribute('data-placeholder') || 'Figures to be confirmed';
            const prefix = item.getAttribute('data-prefix') || '';
            const suffix = item.getAttribute('data-suffix') || '';
            const valueSpan = item.querySelector('.count-value');

            if (!isConfirmed && !showDemo) {
                if (valueSpan) valueSpan.textContent = placeholder;
                return;
            }

            // Ease out cubic
            const eased = prefersReducedMotion.matches ? 1 : 1 - Math.pow(1 - clamped, 3);
            const currentNumeric = target * eased;

            let formattedVal = decimals > 0 
                ? currentNumeric.toFixed(decimals) 
                : Math.round(currentNumeric);

            let displayString = formatIndian 
                ? formatIndianNumberJs(formattedVal) 
                : (decimals > 0 ? formattedVal : formattedVal.toLocaleString('en-IN'));

            if (valueSpan) {
                valueSpan.textContent = displayString;
            }
        });
    }

    if (prefersReducedMotion.matches) {
        updateState(1);
        return;
    }

    let ticking = false;
    function handleScroll() {
        if (!ticking) {
            requestAnimationFrame(() => {
                const rect = track.getBoundingClientRect();
                const totalDistance = rect.height - window.innerHeight;

                if (totalDistance <= 0) {
                    updateState(1);
                    ticking = false;
                    return;
                }

                const scrolled = -rect.top;
                const rawProgress = scrolled / totalDistance;
                updateState(rawProgress);
                ticking = false;
            });
            ticking = true;
        }
    }

    window.addEventListener('scroll', handleScroll, { passive: true });
    window.addEventListener('resize', handleScroll, { passive: true });
    handleScroll();
});

