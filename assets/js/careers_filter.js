/**
 * ONN Security - Careers Page Filtering, Search & Modal Interactions
 */
document.addEventListener('DOMContentLoaded', () => {
    // 1. Elements
    const searchForm = document.getElementById('careers-search-form');
    const keywordInput = document.getElementById('search-keyword-input');
    const locationInput = document.getElementById('search-location-input');
    const teamFilter = document.getElementById('job-filter');
    const activeBar = document.getElementById('search-active-bar');
    const activeText = document.getElementById('search-active-text');
    const resetBtn = document.getElementById('search-reset-btn');
    const resetNoRolesBtn = document.getElementById('reset-no-roles-btn');
    const noRolesCard = document.getElementById('no-roles-card');
    const jobCount = document.getElementById('job-count');
    const cards = document.querySelectorAll('.featured-job-card');
    const categoryCards = document.querySelectorAll('.career-area-card');
    const hintTags = document.querySelectorAll('.hint-tag');

    // Modal elements
    const modalBackdrop = document.getElementById('job-details-modal-backdrop');
    const modalCloseBtn = document.getElementById('modal-close-btn');
    const modalCancelBtn = document.getElementById('modal-cancel-btn');
    const modalTeam = document.getElementById('modal-role-team');
    const modalTitle = document.getElementById('modal-role-title');
    const modalLocation = document.getElementById('modal-role-location');
    const modalType = document.getElementById('modal-role-type');
    const modalImg = document.getElementById('modal-role-img');
    const modalOverview = document.getElementById('modal-role-overview');
    const modalDuties = document.getElementById('modal-role-duties');
    const modalQual = document.getElementById('modal-role-qual');
    const modalApplyLink = document.getElementById('modal-apply-link');

    let activeKeyword = '';
    let activeLocation = '';
    let activeTeam = 'all';

    function filterRoles() {
        let visibleCount = 0;
        const kw = activeKeyword.toLowerCase().trim();
        const loc = activeLocation.toLowerCase().trim();

        cards.forEach((card) => {
            const team = card.getAttribute('data-team') || '';
            const title = (card.getAttribute('data-title') || '').toLowerCase();
            const location = (card.getAttribute('data-location') || '').toLowerCase();
            const desc = (card.getAttribute('data-desc') || '').toLowerCase();

            // 1. Team filter
            const teamMatches = (activeTeam === 'all' || team === activeTeam);

            // 2. Keyword filter
            let kwMatches = true;
            if (kw) {
                kwMatches = title.includes(kw) || team.toLowerCase().includes(kw) || desc.includes(kw);
            }

            // 3. Location filter
            let locMatches = true;
            if (loc) {
                locMatches = location.includes(loc);
            }

            const isVisible = teamMatches && kwMatches && locMatches;
            card.style.display = isVisible ? 'flex' : 'none';
            if (isVisible) visibleCount++;
        });

        // Update count
        if (jobCount) {
            jobCount.textContent = `${visibleCount} sample ${visibleCount === 1 ? 'role' : 'roles'}`;
        }

        // Empty state
        if (noRolesCard) {
            noRolesCard.style.display = (visibleCount === 0) ? 'block' : 'none';
        }

        // Active search bar feedback
        if (activeBar && activeText) {
            if (activeKeyword || activeLocation) {
                activeBar.style.display = 'flex';
                let msg = 'Showing results for: ';
                if (activeKeyword) msg += `Keyword: "${activeKeyword}" `;
                if (activeLocation) msg += `Location: "${activeLocation}"`;
                activeText.textContent = msg;
            } else {
                activeBar.style.display = 'none';
            }
        }
    }

    function resetFilters() {
        activeKeyword = '';
        activeLocation = '';
        activeTeam = 'all';
        if (keywordInput) keywordInput.value = '';
        if (locationInput) locationInput.value = '';
        if (teamFilter) teamFilter.value = 'all';
        filterRoles();
    }

    if (searchForm) {
        searchForm.addEventListener('submit', (e) => {
            e.preventDefault();
            activeKeyword = keywordInput ? keywordInput.value : '';
            activeLocation = locationInput ? locationInput.value : '';
            filterRoles();
            const target = document.getElementById('careers-listings');
            if (target) {
                target.scrollIntoView({ behavior: 'smooth' });
            }
        });
    }

    if (teamFilter) {
        teamFilter.addEventListener('change', (e) => {
            activeTeam = e.target.value;
            filterRoles();
        });
    }

    if (resetBtn) resetBtn.addEventListener('click', resetFilters);
    if (resetNoRolesBtn) resetNoRolesBtn.addEventListener('click', resetFilters);

    // Hint tags
    hintTags.forEach((tag) => {
        tag.addEventListener('click', () => {
            const kw = tag.getAttribute('data-keyword') || '';
            activeKeyword = kw;
            if (keywordInput) keywordInput.value = kw;
            filterRoles();
            const target = document.getElementById('careers-listings');
            if (target) target.scrollIntoView({ behavior: 'smooth' });
        });
    });

    // Category cards click
    categoryCards.forEach((card) => {
        card.addEventListener('click', () => {
            const kw = card.getAttribute('data-keyword') || '';
            const tm = card.getAttribute('data-team') || 'all';

            activeKeyword = kw;
            activeTeam = tm;
            if (keywordInput) keywordInput.value = kw;
            if (teamFilter) teamFilter.value = tm;

            filterRoles();

            const target = document.getElementById('careers-listings');
            if (target) {
                target.scrollIntoView({ behavior: 'smooth' });
            }
        });
    });

    // Scroll buttons
    const ctaExploreBtn = document.getElementById('cta-explore-btn');
    if (ctaExploreBtn) {
        ctaExploreBtn.addEventListener('click', () => {
            const target = document.getElementById('careers-listings');
            if (target) target.scrollIntoView({ behavior: 'smooth' });
        });
    }

    const jobAlertsScrollBtn = document.getElementById('job-alerts-scroll-btn');
    if (jobAlertsScrollBtn) {
        jobAlertsScrollBtn.addEventListener('click', () => {
            const target = document.getElementById('careers-listings');
            if (target) target.scrollIntoView({ behavior: 'smooth' });
        });
    }

    // Modal role details
    function openModal(card) {
        if (!modalBackdrop) return;

        const roleId = card.getAttribute('data-role-id') || '0';
        const title = card.getAttribute('data-title') || '';
        const team = card.getAttribute('data-team') || '';
        const location = card.getAttribute('data-location') || '';
        const type = card.getAttribute('data-employment-type') || '';
        const img = card.getAttribute('data-image') || '';
        const imgAlt = card.getAttribute('data-image-alt') || title;
        const overview = card.getAttribute('data-overview') || card.getAttribute('data-desc') || '';
        const qual = card.getAttribute('data-qualifications') || '';
        let duties = [];

        try {
            duties = JSON.parse(card.getAttribute('data-duties') || '[]');
        } catch (e) {
            duties = [];
        }

        if (modalTeam) modalTeam.textContent = `${team} · SAMPLE ROLE`;
        if (modalTitle) modalTitle.textContent = title;
        if (modalLocation) modalLocation.textContent = location;
        if (modalType) modalType.textContent = type;
        if (modalImg) {
            modalImg.src = img;
            modalImg.alt = imgAlt;
        }
        if (modalOverview) modalOverview.textContent = overview;
        if (modalQual) modalQual.textContent = qual;
        if (modalApplyLink) modalApplyLink.href = `recruitment.html?role=${roleId}`;

        if (modalDuties) {
            modalDuties.innerHTML = '';
            duties.forEach((duty) => {
                const li = document.createElement('li');
                li.textContent = duty;
                modalDuties.appendChild(li);
            });
        }

        modalBackdrop.removeAttribute('hidden');
        if (modalCloseBtn) modalCloseBtn.focus();
    }

    function closeModal() {
        if (modalBackdrop) {
            modalBackdrop.setAttribute('hidden', '');
        }
    }

    document.querySelectorAll('.view-details-btn').forEach((btn) => {
        btn.addEventListener('click', (e) => {
            const card = e.target.closest('.featured-job-card');
            if (card) openModal(card);
        });
    });

    if (modalCloseBtn) modalCloseBtn.addEventListener('click', closeModal);
    if (modalCancelBtn) modalCancelBtn.addEventListener('click', closeModal);

    if (modalBackdrop) {
        modalBackdrop.addEventListener('click', (e) => {
            if (e.target === modalBackdrop) closeModal();
        });
    }

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && modalBackdrop && !modalBackdrop.hasAttribute('hidden')) {
            closeModal();
        }
    });
});

