{{--
    Global Widget (owner reference, 2026-12-13): a draggable FAB hub with a
    hotlinks/resources explorer modal and a full accessibility engine.
    Resources are admin-editable (App\Models\AgencyResource) per the owner's
    explicit instruction — "Make sure our global widget is editable for the
    resources section when we are adding more resource like our brand books
    etc." Hotlinks map to this fork's real pages (App\Support\AgencyHotlinks).
    Scoped to the public agency site only (included from
    components/layouts/agency.blade.php).
--}}
@php
    $mmsCategories = \App\Support\AgencyHotlinks::categories();
    $mmsResources = \App\Models\AgencyResource::published()->ordered()->get()->map(fn ($r) => [
        'title' => $r->title,
        'description' => $r->description,
        'image' => $r->image_url,
        'link' => $r->link,
    ])->values();
@endphp
<div id="mms-root">
    <div id="mms-reading-guide"></div>

    <div id="mms-hub" class="mms-glass">
        <div id="mms-fab-container">
            <div class="mms-glow-ring"></div>
            <button id="mms-fab" class="mms-glass" aria-label="Toggle Menu">
                <svg id="mms-fab-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="12" y1="5" x2="12" y2="19"></line>
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                </svg>
            </button>
        </div>

        <div id="mms-items-inner">
            <button class="mms-item-btn" id="mms-btn-cookies" title="Cookie Preferences">
                <div class="mms-icon-box"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><circle cx="8.5" cy="10.5" r="1" fill="currentColor" stroke="none"></circle><circle cx="15.5" cy="9.5" r="1" fill="currentColor" stroke="none"></circle><circle cx="11.5" cy="16" r="1" fill="currentColor" stroke="none"></circle></svg></div>
                <span class="mms-label">Privacy</span>
            </button>

            <button class="mms-item-btn" id="mms-btn-a11y" title="Accessibility Settings">
                <div class="mms-icon-box"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><path d="M12 8a2 2 0 1 0 0-4 2 2 0 0 0 0 4z"></path><path d="M6 10l6 1 6-1"></path><path d="M9 20l3-5 3 5"></path><path d="M12 11v4"></path></svg></div>
                <span class="mms-label">Access</span>
            </button>

            <button class="mms-item-btn" id="mms-btn-theme" title="Toggle Theme">
                <div class="mms-icon-box" id="mms-theme-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path></svg>
                </div>
                <span class="mms-label">Theme</span>
            </button>

            <button class="mms-item-btn" id="mms-btn-more" title="More Options">
                <div class="mms-icon-box"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M4 6h16M4 12h16M4 18h16"></path></svg></div>
                <span class="mms-label">Explore</span>
            </button>

            <button class="mms-item-btn" id="mms-btn-top" title="Back to Top">
                <div class="mms-icon-box"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="18 15 12 9 6 15"></polyline></svg></div>
                <span class="mms-label">Top</span>
            </button>
        </div>
    </div>

    {{-- Explorer Modal (Hotlinks & Resources) --}}
    <div id="mms-modal" class="mms-modal-wrap">
        <div class="mms-modal-content mms-glass">
            <div class="mms-modal-header">
                <h2 id="mms-modal-title">Hotlinks</h2>
                <div style="display:flex; gap:16px; align-items:center;">
                    <div class="mms-seg">
                        <button id="mms-view-hotlinks" class="active">Hotlinks</button>
                        <button id="mms-view-resources">Resources</button>
                    </div>
                    <button class="mms-modal-close" id="mms-close" aria-label="Close">
                        <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                    </button>
                </div>
            </div>
            <div class="mms-modal-body" id="mms-body-container"></div>
            <a href="{{ route('agency.talk-to-us') }}" id="mms-cart-float" title="Talk To Us">
                <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg>
            </a>
        </div>
    </div>

    {{-- Premium Accessibility Modal --}}
    <div id="mms-a11y-modal" class="mms-modal-wrap">
        <div class="mms-modal-content mms-glass">
            <div class="mms-modal-header">
                <h2>Accessibility</h2>
                <div style="display:flex; gap:16px; align-items:center;">
                    <button class="mms-modal-reset" id="mms-a11y-reset" title="Reset All Settings">
                        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M3 12a9 9 0 1 0 9-9.75 9.75 9.75 0 0 0-6.74 2.74L3 8"></path><path d="M3 3v5h5"></path></svg>
                    </button>
                    <button class="mms-modal-close" id="mms-a11y-close" aria-label="Close">
                        <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                    </button>
                </div>
            </div>
            <div class="mms-modal-body mms-a11y-panel" id="mms-a11y-container"></div>
        </div>
    </div>
</div>

<script>
(function () {
    // Server-rendered data: hotlinks map to this fork's real pages, resources are admin-editable.
    const categories = @json($mmsCategories);
    const resourcesData = @json($mmsResources);

    // DOM elements
    const hub = document.getElementById('mms-hub');
    const fab = document.getElementById('mms-fab');
    const modal = document.getElementById('mms-modal');
    const a11yModal = document.getElementById('mms-a11y-modal');
    const modalTitle = document.getElementById('mms-modal-title');
    const bodyContainer = document.getElementById('mms-body-container');
    const a11yContainer = document.getElementById('mms-a11y-container');
    const btnTop = document.getElementById('mms-btn-top');
    const btnTheme = document.getElementById('mms-btn-theme');
    const themeIcon = document.getElementById('mms-theme-icon');
    const btnHotlinks = document.getElementById('mms-view-hotlinks');
    const btnResources = document.getElementById('mms-view-resources');
    const cartFloat = document.getElementById('mms-cart-float');
    const readingGuide = document.getElementById('mms-reading-guide');

    const iconMoon = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path></svg>';
    const iconSun = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="5"></circle><line x1="12" y1="1" x2="12" y2="3"></line><line x1="12" y1="21" x2="12" y2="23"></line><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line><line x1="1" y1="12" x2="3" y2="12"></line><line x1="21" y1="12" x2="23" y2="12"></line><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"></line><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line></svg>';

    function renderExplorer(view) {
        bodyContainer.innerHTML = '';
        if (view === 'hotlinks') {
            modalTitle.textContent = 'Hotlinks';
            cartFloat.classList.remove('visible');
            let html = '';
            categories.forEach((cat) => {
                if (!cat.items || cat.items.length === 0) return;
                html += `<div class="mms-category-wrap"><div class="mms-category-title">${cat.name}</div><div class="mms-carousel">`;
                cat.items.forEach((item) => {
                    html += `
                        <a href="${item.link}" class="mms-hotlink-card">
                            <div class="mms-card-img-wrap"><img src="${item.image.startsWith('http') ? item.image : '/' + item.image}" alt="${item.title}" loading="lazy" /></div>
                            <div class="mms-card-content">
                                <div class="mms-card-title">${item.title}</div>
                                <div class="mms-card-desc">${item.description || ''}</div>
                                <div class="mms-card-cta">Explore <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg></div>
                            </div>
                        </a>`;
                });
                html += `</div></div>`;
            });
            bodyContainer.innerHTML = html || '<p style="padding:0 36px;color:var(--mms-text-sec);">Nothing here yet.</p>';
        } else if (view === 'resources') {
            modalTitle.textContent = 'Resources';
            cartFloat.classList.add('visible');
            if (resourcesData.length === 0) {
                bodyContainer.innerHTML = '<p style="padding:0 36px;color:var(--mms-text-sec);">No resources published yet — check back soon.</p>';
                return;
            }
            let html = '<div class="mms-resources-grid">';
            resourcesData.forEach((item) => {
                html += `
                    <a href="${item.link}" class="mms-resource-card" target="_blank" rel="noopener">
                        <div class="mms-resource-img">${item.image ? `<img src="${item.image}" alt="${item.title}" loading="lazy" />` : ''}</div>
                        <div class="mms-resource-info">${item.title}</div>
                        ${item.description ? `<div class="mms-resource-desc">${item.description}</div>` : ''}
                    </a>`;
            });
            html += '</div>';
            bodyContainer.innerHTML = html;
        }
    }
    renderExplorer('hotlinks');

    // --- NATIVE OS ACCESSIBILITY ENGINE ---
    const defaultA11y = {
        font: '1', hltitle: false, hllink: false, dyslexia: false,
        weight: false, letter: false, lineht: false, alignl: false,
        filter: 'none', guide: false, pause: false, cursor: false,
    };

    let a11yState;
    try { a11yState = JSON.parse(localStorage.getItem('mms-a11y-v1')) || { ...defaultA11y }; }
    catch (e) { a11yState = { ...defaultA11y }; }

    const a11yConfig = [
        { cat: 'Content Adjustments', items: [
            { id: 'font', label: 'Font Size', type: 'slider', min: 1, max: 1.4, step: 0.2, icon: '<path d="M4 19V5h4M16 19v-8h4"/>' },
            { id: 'hltitle', label: 'Highlight Titles', type: 'toggle', icon: '<path d="M12 20h9M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4Z"/>' },
            { id: 'hllink', label: 'Highlight Links', type: 'toggle', icon: '<path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/>' },
            { id: 'dyslexia', label: 'Dyslexia Friendly', type: 'toggle', icon: '<path d="M4 7V4h16v3M9 20h6M12 4v16"/>' },
            { id: 'weight', label: 'Font Weight', type: 'toggle', icon: '<path d="M6 4h8a4 4 0 0 1 4 4 4 4 0 0 1-4 4H6zM6 12h9a4 4 0 0 1 4 4 4 4 0 0 1-4 4H6z"/>' },
            { id: 'letter', label: 'Letter Spacing', type: 'toggle', icon: '<path d="M8 4l-4 16M20 4l-4 16"/>' },
            { id: 'lineht', label: 'Line Height', type: 'toggle', icon: '<path d="M12 22V12M12 2l-4 4M12 2l4 4M12 16l-4-4M12 16l4-4"/>' },
            { id: 'alignl', label: 'Align Left', type: 'toggle', icon: '<path d="M3 6h18M3 12h12M3 18h18"/>' },
        ]},
        { cat: 'Color Profiles', items: [
            { id: 'filter-dark', label: 'Dark Contrast', type: 'toggle-group', group: 'filter', val: 'dark', icon: '<circle cx="12" cy="12" r="10"/><path d="M12 2a10 10 0 0 0 0 20z"/>' },
            { id: 'filter-highsat', label: 'High Saturation', type: 'toggle-group', group: 'filter', val: 'high-sat', icon: '<circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="4"/>' },
            { id: 'filter-lowsat', label: 'Low Saturation', type: 'toggle-group', group: 'filter', val: 'low-sat', icon: '<circle cx="12" cy="12" r="10"/><path d="M12 8v8M8 12h8"/>' },
            { id: 'filter-monochrome', label: 'Monochrome', type: 'toggle-group', group: 'filter', val: 'monochrome', icon: '<circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/>' },
            { id: 'filter-highcont', label: 'High Contrast', type: 'toggle-group', group: 'filter', val: 'high-cont', icon: '<polygon points="12 2 22 22 2 22"/>' },
        ]},
        { cat: 'Navigation Adjustments', items: [
            { id: 'guide', label: 'Reading Guide', type: 'toggle', icon: '<rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><line x1="3" y1="12" x2="21" y2="12"/>' },
            { id: 'pause', label: 'Pause Animations', type: 'toggle', icon: '<rect x="6" y="4" width="4" height="16"/><rect x="14" y="4" width="4" height="16"/>' },
            { id: 'cursor', label: 'Big Cursor', type: 'toggle', icon: '<path d="M4 4l16 5.7-2 2.7-5.5 5.5-2 .5-2-.5L4 4z"/>' },
        ]},
    ];

    function renderA11yUI() {
        let html = '';
        a11yConfig.forEach((cat) => {
            html += `<div><div class="mms-a11y-section-title">${cat.cat}</div>`;
            cat.items.forEach((item) => {
                html += `<div class="mms-a11y-row">
                    <div class="mms-a11y-label"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">${item.icon}</svg> ${item.label}</div>`;

                if (item.type === 'slider') {
                    html += `<input type="range" class="mms-slider" data-id="${item.id}" min="${item.min}" max="${item.max}" step="${item.step}" value="${a11yState[item.id]}">`;
                } else if (item.type === 'toggle-group') {
                    const isActive = a11yState[item.group] === item.val;
                    html += `<div class="mms-toggle ${isActive ? 'active' : ''}" data-group="${item.group}" data-val="${item.val}"></div>`;
                } else {
                    html += `<div class="mms-toggle ${a11yState[item.id] ? 'active' : ''}" data-id="${item.id}"></div>`;
                }
                html += `</div>`;
            });
            html += `</div>`;
        });
        a11yContainer.innerHTML = html;
        attachA11yEvents();
    }

    function applyA11yEngine() {
        const root = document.documentElement;
        Object.keys(a11yState).forEach((key) => {
            if (key === 'filter') return;
            if (a11yState[key]) root.setAttribute(`data-a11y-${key}`, a11yState[key]);
            else root.removeAttribute(`data-a11y-${key}`);
        });

        root.classList.remove('a11y-filter-active');
        root.removeAttribute('data-a11y-filter');
        if (a11yState.filter !== 'none') {
            root.setAttribute('data-a11y-filter', a11yState.filter);
            root.classList.add('a11y-filter-active');
        }
        const map = {
            dark: { invert: 1, hue: '180deg', sat: '100%', cont: '100%', gray: '0%' },
            'high-sat': { invert: 0, hue: '0deg', sat: '200%', cont: '110%', gray: '0%' },
            'low-sat': { invert: 0, hue: '0deg', sat: '40%', cont: '100%', gray: '0%' },
            monochrome: { invert: 0, hue: '0deg', sat: '100%', cont: '100%', gray: '100%' },
            'high-cont': { invert: 0, hue: '0deg', sat: '100%', cont: '150%', gray: '0%' },
        };
        const m = map[a11yState.filter];
        if (m) {
            root.style.setProperty('--a11y-invert', m.invert);
            root.style.setProperty('--a11y-hue', m.hue);
            root.style.setProperty('--a11y-sat', m.sat);
            root.style.setProperty('--a11y-cont', m.cont);
            root.style.setProperty('--a11y-gray', m.gray);
        }

        try { localStorage.setItem('mms-a11y-v1', JSON.stringify(a11yState)); } catch (e) { /* storage blocked */ }
    }

    function attachA11yEvents() {
        document.querySelectorAll('.mms-toggle[data-id]').forEach((t) => {
            t.addEventListener('click', function () {
                const id = this.getAttribute('data-id');
                a11yState[id] = !a11yState[id];
                this.classList.toggle('active', a11yState[id]);
                applyA11yEngine();
            });
        });

        document.querySelectorAll('.mms-toggle[data-group]').forEach((t) => {
            t.addEventListener('click', function () {
                const group = this.getAttribute('data-group');
                const val = this.getAttribute('data-val');
                if (a11yState[group] === val) {
                    a11yState[group] = 'none';
                    this.classList.remove('active');
                } else {
                    a11yState[group] = val;
                    document.querySelectorAll(`.mms-toggle[data-group="${group}"]`).forEach((el) => el.classList.remove('active'));
                    this.classList.add('active');
                }
                applyA11yEngine();
            });
        });

        document.querySelectorAll('.mms-slider[data-id]').forEach((s) => {
            s.addEventListener('input', function () {
                a11yState[this.getAttribute('data-id')] = this.value;
                applyA11yEngine();
            });
        });
    }

    // Reading Guide tracking (requestAnimationFrame)
    let cursorY = 0;
    window.addEventListener('pointermove', (e) => { cursorY = e.clientY; }, { passive: true });
    function trackGuide() {
        if (a11yState.guide) readingGuide.style.top = `${cursorY}px`;
        requestAnimationFrame(trackGuide);
    }
    trackGuide();

    renderA11yUI();
    applyA11yEngine();

    // --- MODAL & WIDGET BEHAVIOR ---
    let expanded = false;
    let isDragging = false;
    let hasMoved = false;
    let startX = 0, startY = 0, initialLeft = 0, initialTop = 0;

    hub.addEventListener('pointerdown', (e) => {
        if (e.target.closest('.mms-item-btn')) return;
        isDragging = true; hasMoved = false;
        startX = e.clientX; startY = e.clientY;
        const rect = hub.getBoundingClientRect();
        initialLeft = rect.left; initialTop = rect.top;
        hub.style.transition = 'none';
    });

    window.addEventListener('pointermove', (e) => {
        if (!isDragging) return;
        const dx = e.clientX - startX; const dy = e.clientY - startY;
        if (Math.abs(dx) > 5 || Math.abs(dy) > 5) {
            hasMoved = true;
            hub.style.left = `${initialLeft + dx}px`; hub.style.top = `${initialTop + dy}px`;
            hub.style.bottom = 'auto'; hub.style.right = 'auto';
        }
    }, { passive: true });

    window.addEventListener('pointerup', () => {
        if (!isDragging) return;
        isDragging = false;
        hub.style.transition = 'transform 0.3s var(--mms-ease), left 0.5s var(--mms-ease), top 0.5s var(--mms-ease)';
        if (hasMoved) {
            const rect = hub.getBoundingClientRect();
            const midX = rect.left + rect.width / 2;
            const marginX = window.innerWidth <= 768 ? 18 : 24;
            const destX = midX < window.innerWidth / 2 ? marginX : window.innerWidth - rect.width - marginX;
            const marginY = 20;
            const destY = Math.max(marginY, Math.min(rect.top, window.innerHeight - rect.height - marginY));
            hub.style.left = `${destX}px`; hub.style.top = `${destY}px`;
        }
    });

    fab.addEventListener('click', (e) => {
        if (hasMoved) return;
        expanded = !expanded;
        hub.classList.toggle('mms-expanded', expanded);
        e.stopPropagation();
    });

    document.getElementById('mms-btn-more').addEventListener('click', (e) => {
        e.stopPropagation(); modal.classList.add('active'); a11yModal.classList.remove('active');
    });
    document.getElementById('mms-close').addEventListener('click', () => modal.classList.remove('active'));

    document.getElementById('mms-btn-a11y').addEventListener('click', (e) => {
        e.stopPropagation(); a11yModal.classList.add('active'); modal.classList.remove('active');
    });
    document.getElementById('mms-a11y-close').addEventListener('click', () => a11yModal.classList.remove('active'));

    document.getElementById('mms-a11y-reset').addEventListener('click', () => {
        a11yState = { ...defaultA11y };
        renderA11yUI(); applyA11yEngine();
    });

    modal.addEventListener('click', (e) => { if (e.target === modal) modal.classList.remove('active'); });
    a11yModal.addEventListener('click', (e) => { if (e.target === a11yModal) a11yModal.classList.remove('active'); });

    btnHotlinks.addEventListener('click', (e) => { e.target.classList.add('active'); btnResources.classList.remove('active'); renderExplorer('hotlinks'); });
    btnResources.addEventListener('click', (e) => { e.target.classList.add('active'); btnHotlinks.classList.remove('active'); renderExplorer('resources'); });

    btnTheme.addEventListener('click', (e) => {
        e.stopPropagation();
        const html = document.documentElement;
        const isDark = html.classList.toggle('dark');
        try { localStorage.setItem('theme', isDark ? 'dark' : 'light'); } catch (err) { /* storage blocked */ }
        themeIcon.innerHTML = isDark ? iconSun : iconMoon;
    });
    themeIcon.innerHTML = document.documentElement.classList.contains('dark') ? iconSun : iconMoon;

    document.getElementById('mms-btn-cookies').addEventListener('click', (e) => {
        e.stopPropagation();
        if (typeof window.ckyDisplayConsent !== 'undefined') { window.ckyDisplayConsent(); }
        else { const b = document.querySelector('.cky-btn-revisit-wrapper button, .cky-btn-revisit'); if (b) b.click(); }
    });

    btnTop.addEventListener('click', (e) => { e.stopPropagation(); window.scrollTo({ top: 0, behavior: 'smooth' }); });
    window.addEventListener('scroll', () => { btnTop.classList.toggle('v', window.scrollY > 250); }, { passive: true });

    document.addEventListener('click', (e) => {
        if (expanded && !hub.contains(e.target)) { expanded = false; hub.classList.remove('mms-expanded'); }
    });
})();
</script>
