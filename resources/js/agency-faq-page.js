// Agency /frequently-asked-question page (owner feedback, 2026-12-13: match
// the inherited /faq page's premium interaction design): topic switch, live
// search with highlighting, solo-open accordion, mobile scrubber reveal,
// back-to-top. Mounted per `root` (the `[data-agency-faq-page]` wrapper) so
// a Livewire SPA re-navigation gets a fresh, non-duplicated set of
// listeners — same destroyer contract as faq-page.js / timed-tab-switcher.js.
export function mountAgencyFaqPage(root) {
    const searchInput = root.querySelector('[data-agency-faq-search]');
    const allItems = root.querySelectorAll('.af-faq-item');
    const emptyState = root.querySelector('[data-agency-faq-empty]');
    const sections = root.querySelectorAll('.af-section');
    const navLinks = root.querySelectorAll('.af-sidebar-link, .scrubf-node');
    const scrubber = root.querySelector('.af-scrubber');
    const faqRoot = root.querySelector('[data-agency-faq-root]');
    const ctaSection = root.querySelector('[data-agency-faq-cta]');
    const bttBtn = root.querySelector('[data-agency-faq-btt]');

    allItems.forEach((item) => {
        const q = item.querySelector('.af-faq-q');
        const a = item.querySelector('.af-faq-answer');
        if (q) q.dataset.orig = q.innerHTML;
        if (a) a.dataset.orig = a.innerHTML;
    });

    function escRx(s) { return s.replace(/[.*+?^${}()|[\]\\]/g, '\\$&'); }
    function highlight(html, term) {
        if (!term) return html;
        const rx = new RegExp(`(${escRx(term)})`, 'gi');
        return html.split(/(<[^>]*>)/g)
            .map((segment) => (segment.startsWith('<') ? segment : segment.replace(rx, '<mark class="af-mark">$1</mark>')))
            .join('');
    }

    function switchSection(targetId, scroll) {
        if (!targetId) return;
        sections.forEach((s) => { s.classList.remove('active-section'); s.style.display = 'none'; });
        const target = root.querySelector(`#${CSS.escape(targetId)}`);
        if (target) {
            target.style.display = 'block';
            void target.offsetWidth;
            target.classList.add('active-section');
            if (scroll) {
                const layout = root.querySelector('.af-layout');
                if (layout) {
                    const top = layout.getBoundingClientRect().top + window.pageYOffset - 100;
                    if (window.scrollY > top) window.scrollTo({ top, behavior: 'smooth' });
                }
            }
        }
        navLinks.forEach((link) => link.classList.toggle('active', link.dataset.target === targetId));
        const activeNode = root.querySelector('.scrubf-node.active');
        const track = root.querySelector('[data-scrubf-track]');
        if (activeNode && track) track.scrollTo({ top: activeNode.offsetTop - (track.clientHeight - activeNode.offsetHeight) / 2, behavior: 'smooth' });
    }

    const onNavClick = (e) => {
        const link = e.target.closest('.af-sidebar-link, .scrubf-node');
        if (!link) return;
        e.preventDefault();
        if (searchInput && searchInput.value) {
            searchInput.value = '';
            searchInput.dispatchEvent(new Event('input'));
        }
        switchSection(link.dataset.target, true);
    };
    root.addEventListener('click', onNavClick);

    if (sections.length > 0) switchSection(sections[0].id, false);

    const onSearchInput = (e) => {
        const term = e.target.value.trim().toLowerCase();
        let count = 0;

        if (term.length > 0) {
            sections.forEach((s) => { s.classList.remove('active-section'); s.style.display = 'none'; });
        } else {
            const active = root.querySelector('.af-sidebar-link.active');
            if (active) switchSection(active.dataset.target, false);
        }

        allItems.forEach((item) => {
            const q = item.querySelector('.af-faq-q');
            const a = item.querySelector('.af-faq-answer');
            if (!q || !a) return;
            const searchable = (q.dataset.orig + ' ' + a.dataset.orig).toLowerCase();

            if (searchable.includes(term)) {
                item.style.display = '';
                if (term) {
                    q.innerHTML = highlight(q.dataset.orig, term);
                    a.innerHTML = highlight(a.dataset.orig, term);
                    const parent = item.closest('.af-section');
                    if (parent) { parent.style.display = 'block'; parent.classList.add('active-section'); }
                } else {
                    q.innerHTML = q.dataset.orig;
                    a.innerHTML = a.dataset.orig;
                }
                if (term.length > 3) item.setAttribute('open', true);
                count++;
            } else {
                item.style.display = 'none';
            }
        });

        if (emptyState) emptyState.style.display = count === 0 ? 'block' : 'none';
    };
    if (searchInput) searchInput.addEventListener('input', onSearchInput);

    const toggleHandlers = [];
    allItems.forEach((item) => {
        const onToggle = () => {
            if (item.open) {
                allItems.forEach((other) => { if (other !== item && other.open) other.removeAttribute('open'); });
                setTimeout(() => {
                    const rect = item.getBoundingClientRect();
                    if (rect.top < 110 || rect.bottom > window.innerHeight) {
                        window.scrollTo({ top: rect.top + window.pageYOffset - 130, behavior: 'smooth' });
                    }
                }, 55);
            }
        };
        item.addEventListener('toggle', onToggle);
        toggleHandlers.push([item, onToggle]);
    });

    let onScroll = null;
    let onBttClick = null;
    if (bttBtn) {
        onScroll = () => bttBtn.classList.toggle('show', window.scrollY > 700);
        onBttClick = () => window.scrollTo({ top: 0, behavior: 'smooth' });
        window.addEventListener('scroll', onScroll);
        bttBtn.addEventListener('click', onBttClick);
    }

    let scrubberObserver = null;
    let ctaObserver = null;
    let onScrubberScroll = null;
    if (scrubber && faqRoot) {
        let inFaqArea = false;
        let inCta = false;
        const applyScrubberVisibility = () => scrubber.classList.toggle('is-visible', inFaqArea && !inCta && window.scrollY > 200);

        scrubberObserver = new IntersectionObserver((entries) => {
            entries.forEach((entry) => { inFaqArea = entry.isIntersecting; });
            applyScrubberVisibility();
        }, { root: null, threshold: 0, rootMargin: '-80px 0px 0px 0px' });
        scrubberObserver.observe(faqRoot);

        if (ctaSection) {
            ctaObserver = new IntersectionObserver((entries) => {
                entries.forEach((entry) => { inCta = entry.isIntersecting; });
                applyScrubberVisibility();
            }, { root: null, threshold: 0, rootMargin: '-40% 0px -40% 0px' });
            ctaObserver.observe(ctaSection);
        }

        onScrubberScroll = applyScrubberVisibility;
        window.addEventListener('scroll', onScrubberScroll, { passive: true });
    }

    return function destroy() {
        root.removeEventListener('click', onNavClick);
        if (searchInput) searchInput.removeEventListener('input', onSearchInput);
        toggleHandlers.forEach(([item, handler]) => item.removeEventListener('toggle', handler));
        if (onScroll) window.removeEventListener('scroll', onScroll);
        if (bttBtn && onBttClick) bttBtn.removeEventListener('click', onBttClick);
        if (scrubberObserver) scrubberObserver.disconnect();
        if (ctaObserver) ctaObserver.disconnect();
        if (onScrubberScroll) window.removeEventListener('scroll', onScrubberScroll);
    };
}
