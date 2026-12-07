/**
 * ONN Security - Careers Search, Cascading Location & Role Filters
 */
document.addEventListener('DOMContentLoaded', () => {
    const exploreRolesSelect = document.getElementById('explore-roles-select');
    const searchForm = document.getElementById('careers-search-form');
    const roleSelect = document.getElementById('search-role-select');
    const keywordInput = document.getElementById('search-keyword-input');
    const countrySelect = document.getElementById('search-country-select');
    const stateSelect = document.getElementById('search-state-select');
    const cityInput = document.getElementById('search-location-input');
    const cityDatalist = document.getElementById('careers-city-list');
    const teamFilter = document.getElementById('job-filter');
    const jobCards = Array.from(document.querySelectorAll('#careers-listings .featured-job-card, #careers-listings .job-row, .job-card'));
    const emptyState = document.getElementById('no-roles-card');
    const countEl = document.getElementById('job-count');

    // Location hierarchy derived from ONN's job data (no external API key required)
    const LOCATION_DATA = {
        India: {
            Maharashtra: ['Pune']
        }
    };

    const populateStates = (country) => {
        if (!stateSelect) return;
        const states = Object.keys(LOCATION_DATA[country] || {});
        stateSelect.innerHTML = '<option value="all">All states</option>';
        states.forEach((st) => {
            const opt = document.createElement('option');
            opt.value = st;
            opt.textContent = st;
            stateSelect.appendChild(opt);
        });
    };

    const populateCities = (country, state) => {
        if (!cityDatalist) return;
        const countryObj = LOCATION_DATA[country] || {};
        const cities = state && state !== 'all'
            ? (countryObj[state] || [])
            : Object.values(countryObj).flat();
        cityDatalist.innerHTML = '';
        Array.from(new Set(cities)).forEach((c) => {
            const opt = document.createElement('option');
            opt.value = c;
            cityDatalist.appendChild(opt);
        });
    };

    let activeArea = 'all';

    const syncUrlParams = () => {
        const params = new URLSearchParams();
        if (activeArea && activeArea !== 'all') params.set('area', activeArea);
        if (teamFilter && teamFilter.value !== 'all') params.set('team', teamFilter.value);
        if (roleSelect && roleSelect.value !== 'all') params.set('role', roleSelect.value);
        if (keywordInput && keywordInput.value.trim()) params.set('q', keywordInput.value.trim());
        if (countrySelect && countrySelect.value) params.set('country', countrySelect.value);
        if (stateSelect && stateSelect.value !== 'all') params.set('state', stateSelect.value);
        if (cityInput && cityInput.value.trim()) params.set('city', cityInput.value.trim());
        const qs = params.toString();
        const nextUrl = window.location.pathname + (qs ? '?' + qs : '') + window.location.hash;
        window.history.replaceState({}, '', nextUrl);
    };

    const applyFilters = () => {
        const selectedRole = (roleSelect?.value || 'all').toLowerCase();
        const kw = (keywordInput?.value || '').trim().toLowerCase();
        const stateVal = (stateSelect?.value || 'all').toLowerCase();
        const cityVal = (cityInput?.value || '').trim().toLowerCase();
        const teamVal = (teamFilter?.value || 'all').toLowerCase();

        let visible = 0;
        jobCards.forEach((card) => {
            const text = (card.textContent || '').toLowerCase();
            const cardTeam = (card.getAttribute('data-team') || '').toLowerCase();
            const cardArea = (card.getAttribute('data-area') || '').toLowerCase();
            const cardLoc = (card.getAttribute('data-location') || text).toLowerCase();

            let match = true;
            if (activeArea && activeArea !== 'all' && cardArea !== activeArea.toLowerCase()) match = false;
            if (selectedRole !== 'all' && !text.includes(selectedRole)) match = false;
            if (teamVal !== 'all' && cardTeam !== teamVal) match = false;
            if (kw && !text.includes(kw)) match = false;
            if (stateVal !== 'all' && !cardLoc.includes(stateVal) && !cardLoc.includes('pune')) match = false;
            if (cityVal && !cardLoc.includes(cityVal)) match = false;

            card.style.display = match ? '' : 'none';
            if (match) visible++;
        });

        if (emptyState) emptyState.style.display = visible === 0 ? 'block' : 'none';
        if (countEl) countEl.textContent = `Showing ${visible} of ${jobCards.length} sample roles`;
        syncUrlParams();
        const currentQs = window.location.search.replace(/^\?/, '');
        document.querySelectorAll('.view-details-btn[href]').forEach((a) => {
            const base = a.getAttribute('href').split('&team=')[0].split('&q=')[0].split('&role=')[0];
            a.setAttribute('href', currentQs ? `${base}&${currentQs}` : base);
        });
    };

    if (countrySelect) {
        countrySelect.addEventListener('change', () => {
            populateStates(countrySelect.value);
            if (stateSelect) stateSelect.value = 'all';
            if (cityInput) cityInput.value = '';
            populateCities(countrySelect.value, 'all');
            applyFilters();
        });
    }

    if (stateSelect) {
        stateSelect.addEventListener('change', () => {
            if (cityInput) cityInput.value = '';
            populateCities(countrySelect?.value || 'India', stateSelect.value);
            applyFilters();
        });
    }

    if (exploreRolesSelect) {
        exploreRolesSelect.addEventListener('change', () => {
            if (!exploreRolesSelect.value) return;
            if (roleSelect) roleSelect.value = exploreRolesSelect.value;
            applyFilters();
            const target = document.getElementById('careers-listings');
            if (target) target.scrollIntoView({ behavior: 'smooth' });
        });
    }

    if (searchForm) {
        searchForm.addEventListener('submit', (e) => {
            e.preventDefault();
            applyFilters();
            const target = document.getElementById('careers-listings');
            if (target) target.scrollIntoView({ behavior: 'smooth' });
        });
    }

    if (roleSelect) roleSelect.addEventListener('change', applyFilters);
    if (teamFilter) teamFilter.addEventListener('change', applyFilters);

    // Restore filters from URL query params on load/refresh
    const initParams = new URLSearchParams(window.location.search);
    if (initParams.get('area')) activeArea = initParams.get('area');
    if (teamFilter && initParams.get('team')) teamFilter.value = initParams.get('team');
    if (countrySelect && initParams.get('country')) countrySelect.value = initParams.get('country');
    populateStates(countrySelect?.value || 'India');
    if (stateSelect && initParams.get('state')) stateSelect.value = initParams.get('state');
    populateCities(countrySelect?.value || 'India', stateSelect?.value || 'all');
    if (cityInput && initParams.get('city')) cityInput.value = initParams.get('city');
    if (keywordInput && initParams.get('q')) keywordInput.value = initParams.get('q');
    if (roleSelect && initParams.get('role')) roleSelect.value = initParams.get('role');
    if (exploreRolesSelect && initParams.get('role')) exploreRolesSelect.value = initParams.get('role');

    applyFilters();
});
