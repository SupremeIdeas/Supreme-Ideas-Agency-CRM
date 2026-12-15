import './bootstrap';
import './client-errors';
import './field-glow';
import { registerNxUpload } from './nx-upload';
import { registerNxLayers } from './nx-layers';
import './motion';
import './tours/engine';
import './lottie';
import './cookie-consent';
import './review-moments';
registerNxUpload();
registerNxLayers();
import { initImageCompression } from './image-compress';
import { registerVoiceRecorder } from './support-voice';
import { registerNiaChat } from './nia-chat';
import { registerStorytellingCarousel } from './storytelling-carousel';
import { registerUsageCharts } from './usage-chart';
import { registerLinesAnalyticsCharts } from './lines-analytics-charts';
import { registerEmailComposer } from './email-composer';
import { registerEmojiPicker } from './emoji-picker';
import { registerComposer } from './composer/index.js';
import { registerAppearance } from './nx-appearance';
import { registerNotificationSound } from './notification-sound';
import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

// Browser-side image compression on every upload surface (BUILD-11 §2). Bound
// once at document level, so it survives SPA navigation without re-binding.
initImageCompression();

// Real in-browser voice-note recording for NaaraCare chat (BUILD-3 §3).
registerVoiceRecorder();

// Nia 3-phase human-conversation pacing for NaaraCare chat (BUILD-3 §5).
registerNiaChat();

// The one platform-wide emoji picker (Help Center / Nia overhaul).
registerEmojiPicker();
registerComposer();

// Per-account appearance (skins x accent x mode x dials): live-apply a just-saved choice (Prompt 20).
registerAppearance();
registerNotificationSound();

// MASTER-ONLY marketing components (the White Label video player and its admin uploader). Present only where resources/js/master-marketing exists;
// on an install without it the glob is empty, so nothing is imported and the build still works.
import.meta.glob('./master-marketing/*.js', { eager: true });

// Storytelling Carousel (BLUEPRINT-batch1-sections §3) — Alpine component +
// shared section-nav store, registered on alpine:init before Livewire boots it.
registerStorytellingCarousel();

// Per-eSIM usage chart on My Line (Connectivity Analytics blueprint Part A
// §2.6) — registers window.NaaraUsageCharts.mount(); Chart.js itself is only
// dynamic-imported the first time a user actually opens a usage panel.
registerUsageCharts();

// "My Analytics" panel on My Line (Connectivity Analytics blueprint Part A
// §2.4/2.7) — registers window.NaaraLinesAnalytics.mountAll(); shares the
// same lazy Chart.js chunk as the per-eSIM usage chart above.
registerLinesAnalyticsCharts();

// Rich email broadcast composer (content/billing/hot-menu blueprint Phase C) —
// registers the `emailComposer` Alpine component; Trix itself is dynamic-
// imported only when that component actually mounts (Admin\EmailBroadcast).
registerEmailComposer();

// Alpine is provided by Livewire 3's bundled build (do not start a second
// Alpine instance here — Livewire injects and starts it globally).

// --- GSAP premium motion (Module 27.5) ---------------------------------------
// Bundled into our own JS via npm (no CDN, CSP-safe). Everything respects
// prefers-reduced-motion and degrades to the IntersectionObserver reveals.
function initGsapCraft() {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    // 1. Apple-style hero media: slow parallax scale as you scroll away.
    const heroMedia = document.querySelector('[data-hero-media]');
    if (heroMedia) {
        gsap.fromTo(heroMedia, { scale: 1.06, yPercent: 0 }, {
            scale: 1, yPercent: 8, ease: 'none',
            scrollTrigger: { trigger: heroMedia, start: 'top top', end: 'bottom top', scrub: true },
        });
    }

    // 2. Dynamic content switch on scroll: the products section pins while its
    //    panels crossfade in sequence. Pinning + scrub is expensive and janky on
    //    mobile, so it is DESKTOP-ONLY (>=1024px); phones/tablets get a cheap
    //    IntersectionObserver reveal per panel instead — no scroll-jacking.
    const pin = document.querySelector('[data-products-pin]');
    if (pin) {
        const panels = pin.querySelectorAll('[data-product-panel]');
        if (panels.length > 1) {
            if (window.matchMedia('(min-width: 1024px)').matches) {
                pin.classList.add('gsap-pin'); // overlap panels only once GSAP owns them
                gsap.set(panels, { autoAlpha: 0, y: 24 });
                gsap.set(panels[0], { autoAlpha: 1, y: 0 });

                const tl = gsap.timeline({
                    scrollTrigger: {
                        trigger: pin,
                        start: 'top top',
                        end: () => '+=' + panels.length * 90 + '%',
                        pin: true,
                        scrub: 0.4,
                    },
                });
                panels.forEach((panel, i) => {
                    if (i === 0) return;
                    tl.to(panels[i - 1], { autoAlpha: 0, y: -24, duration: 1 }, i)
                      .fromTo(panel, { autoAlpha: 0, y: 24 }, { autoAlpha: 1, y: 0, duration: 1 }, i + 0.15);
                });
            } else {
                // Mobile: light reveal, no pin/scrub.
                const io = new IntersectionObserver((entries) => {
                    entries.forEach((e) => {
                        if (e.isIntersecting) {
                            gsap.fromTo(e.target, { autoAlpha: 0, y: 20 }, { autoAlpha: 1, y: 0, duration: 0.5, ease: 'power2.out' });
                            io.unobserve(e.target);
                        }
                    });
                }, { threshold: 0.2 });
                panels.forEach((p) => io.observe(p));
            }
        }
    }

    // 3. Timeline draw: the progress rail fills as steps pass.
    const timeline = document.querySelector('[data-timeline]');
    if (timeline) {
        const rail = timeline.querySelector('[data-timeline-rail]');
        if (rail) {
            gsap.fromTo(rail, { scaleY: 0 }, {
                scaleY: 1, transformOrigin: 'top center', ease: 'none',
                scrollTrigger: { trigger: timeline, start: 'top 70%', end: 'bottom 55%', scrub: true },
            });
        }
    }

    // 4. Stat count-up (hero stats row).
    document.querySelectorAll('[data-countup]').forEach((el) => {
        const target = parseFloat(el.dataset.countup);
        if (Number.isNaN(target)) return;
        const suffix = el.dataset.suffix || '';
        gsap.fromTo(el, { innerText: 0 }, {
            innerText: target, duration: 1.6, ease: 'power2.out', snap: { innerText: 1 },
            onUpdate() { el.textContent = Math.round(parseFloat(el.textContent || '0')) + suffix; },
            scrollTrigger: { trigger: el, start: 'top 88%', once: true },
        });
    });
}

document.addEventListener('DOMContentLoaded', initGsapCraft);
document.addEventListener('livewire:navigated', () => {
    ScrollTrigger.getAll().forEach((t) => t.kill());
    initGsapCraft();
});

// --- Marketing scroll-craft (Module 27) -------------------------------------
// Three tiny IntersectionObservers, no external libraries (CSP-safe):
//  1. [data-reveal]        -> .is-revealed  (text/image reveal on scroll)
//  2. [data-bg="..."]      -> swaps a scene class on the .mkt-bg wrapper
//                             (background colour change on scroll)
//  3. [data-hero-sentinel] -> shows the sticky CTA once the hero scrolls away
function initScrollCraft() {
    const revealables = document.querySelectorAll('[data-reveal]:not(.is-revealed)');
    if (revealables.length) {
        const io = new IntersectionObserver((entries) => {
            entries.forEach((e) => {
                if (e.isIntersecting) {
                    e.target.classList.add('is-revealed');
                    io.unobserve(e.target);
                }
            });
        }, { threshold: 0.15 });
        revealables.forEach((el) => io.observe(el));
    }

    const bgWrapper = document.querySelector('.mkt-bg');
    const scenes = document.querySelectorAll('[data-bg]');
    if (bgWrapper && scenes.length) {
        const sceneClasses = ['bg-navy-scene', 'bg-teal-scene'];
        const bgIo = new IntersectionObserver((entries) => {
            entries.forEach((e) => {
                if (e.isIntersecting) {
                    sceneClasses.forEach((c) => bgWrapper.classList.remove(c));
                    const scene = e.target.dataset.bg;
                    if (scene && scene !== 'light') bgWrapper.classList.add(`bg-${scene}-scene`);
                }
            });
        }, { threshold: 0.4 });
        scenes.forEach((el) => bgIo.observe(el));
    }

}

document.addEventListener('DOMContentLoaded', initScrollCraft);
document.addEventListener('livewire:navigated', initScrollCraft);

// --- Premium WebGL login scene (lazy) ---------------------------------------
// Three.js is dynamic-imported ONLY when the auth panel canvas is present, so it
// never lands in the main bundle. Skipped for reduced-motion, where the CSS orb
// fallback stays. Cleaned up on SPA navigation.
let _loginSceneDestroy = null;
function initLoginScene() {
    if (_loginSceneDestroy) { _loginSceneDestroy(); _loginSceneDestroy = null; }
    const canvas = document.querySelector('[data-webgl="login"]');
    if (!canvas) return;
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    import('./webgl/login-scene.js')
        .then(({ mountLoginScene }) => {
            _loginSceneDestroy = mountLoginScene(canvas);
            canvas.classList.add('is-live'); // fades the canvas in over the fallback
        })
        .catch(() => { /* bundle/WebGL failure → CSS fallback stays */ });
}

document.addEventListener('DOMContentLoaded', initLoginScene);
document.addEventListener('livewire:navigated', initLoginScene);

// --- Marketing page WebGL heroes (lazy) -------------------------------------
// One scene per page: each hero canvas carries data-webgl-hero="<variant>".
// Three.js is dynamic-imported (shared with the login chunk), skipped for
// reduced-motion, and torn down on SPA navigation. Each scene self-pauses when
// it scrolls off-screen, so it costs nothing once you've scrolled past it.
let _heroDestroyers = [];
function initHeroScenes() {
    _heroDestroyers.forEach((d) => d());
    _heroDestroyers = [];
    const canvases = document.querySelectorAll('[data-webgl-hero]');
    if (!canvases.length) return;
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    import('./webgl/hero-scene.js')
        .then(({ mountHeroScene }) => {
            canvases.forEach((canvas) => {
                const destroy = mountHeroScene(canvas, canvas.dataset.webglHero);
                _heroDestroyers.push(destroy);
                canvas.classList.add('is-live'); // fades the canvas in over the fallback
            });
        })
        .catch(() => { /* bundle/WebGL failure → CSS fallback stays */ });
}

document.addEventListener('DOMContentLoaded', initHeroScenes);
document.addEventListener('livewire:navigated', initHeroScenes);

// --- In-browser dialer (Live Voice — Part B, lazy) --------------------------
// The Twilio Voice SDK is heavy + only needed on the dialer page, so the module
// (and the SDK it imports) is dynamic-imported only when [data-dialer] is on the
// page. Bundled via Vite — never a CDN — and re-initialised on SPA navigation.
function initDialer() {
    const root = document.querySelector('[data-dialer]');
    if (!root || root.dataset.dialerMounted) return;
    root.dataset.dialerMounted = '1';

    import('./dialer.js')
        .then(({ mountDialer }) => mountDialer(root))
        .catch(() => { /* SDK/bundle failure → the money path is untouched */ });
}

document.addEventListener('DOMContentLoaded', initDialer);
document.addEventListener('livewire:navigated', initDialer);

// --- Reusable timed tab/slide switcher (lazy) --------------------------------
// One mount routine handles every instance on the page (e.g. "Who Naara Is
// For" on the homepage, the How It Works steps switcher) — imported only
// when at least one is actually rendered, and re-mounted cleanly on SPA
// navigation so no timer ever doubles up.
let _timedTabSwitcherDestroyers = [];
function initTimedTabSwitchers() {
    _timedTabSwitcherDestroyers.forEach((destroy) => destroy());
    _timedTabSwitcherDestroyers = [];
    const roots = document.querySelectorAll('[data-timed-tab-switcher]');
    if (!roots.length) return;

    import('./timed-tab-switcher.js')
        .then(({ mountTimedTabSwitcher }) => {
            roots.forEach((root) => { _timedTabSwitcherDestroyers.push(mountTimedTabSwitcher(root)); });
        })
        .catch(() => { /* bundle failure → the first slide stays visible, no auto-advance */ });
}

document.addEventListener('DOMContentLoaded', initTimedTabSwitchers);
document.addEventListener('livewire:navigated', initTimedTabSwitchers);

// --- Homepage manifesto scroll-word-reveal (lazy) ---------------------------
let _manifestoDestroy = null;
function initManifesto() {
    if (_manifestoDestroy) { _manifestoDestroy(); _manifestoDestroy = null; }
    const root = document.querySelector('[data-manifesto]');
    if (!root) return;

    import('./manifesto.js')
        .then(({ mountManifesto }) => { _manifestoDestroy = mountManifesto(root); })
        .catch(() => { /* bundle failure → words render already-lit via the no-JS fallback */ });
}

document.addEventListener('DOMContentLoaded', initManifesto);
document.addEventListener('livewire:navigated', initManifesto);

// --- About page physics pills (Matter.js, lazy) -------------------------------
let _pillsDestroy = null;
function initPillPhysics() {
    if (_pillsDestroy) { _pillsDestroy(); _pillsDestroy = null; }
    const root = document.querySelector('[data-pill-physics]');
    if (!root) return;

    import('./pill-physics.js')
        .then(({ mountPillPhysics }) => { _pillsDestroy = mountPillPhysics(root); })
        .catch(() => { /* bundle failure → static pill layout stays */ });
}

document.addEventListener('DOMContentLoaded', initPillPhysics);
document.addEventListener('livewire:navigated', initPillPhysics);

// --- Homepage "Diagnosis / Architecture / Promise" bento block (lazy) ------
let _bentoDestroy = null;
function initBentoDiagnosis() {
    if (_bentoDestroy) { _bentoDestroy(); _bentoDestroy = null; }
    const root = document.querySelector('[data-bento-diagnosis]');
    if (!root) return;

    import('./bento-diagnosis.js')
        .then(({ mountBentoDiagnosis }) => { _bentoDestroy = mountBentoDiagnosis(root); })
        .catch(() => { /* bundle failure → cards render already-visible via the no-JS fallback */ });
}

document.addEventListener('DOMContentLoaded', initBentoDiagnosis);
document.addEventListener('livewire:navigated', initBentoDiagnosis);

// --- Dedicated /faq page: search, topic switch, scrubber (lazy) -----------
let _faqPageDestroy = null;
function initFaqPage() {
    if (_faqPageDestroy) { _faqPageDestroy(); _faqPageDestroy = null; }
    const root = document.querySelector('[data-faq-page]');
    if (!root) return;

    import('./faq-page.js')
        .then(({ mountFaqPage }) => { _faqPageDestroy = mountFaqPage(root); })
        .catch(() => { /* bundle failure → first topic still renders via CSS default */ });
}

document.addEventListener('DOMContentLoaded', initFaqPage);
document.addEventListener('livewire:navigated', initFaqPage);

// --- Agency /frequently-asked-question page: search, topic switch, scrubber (lazy) ---
let _agencyFaqPageDestroy = null;
function initAgencyFaqPage() {
    if (_agencyFaqPageDestroy) { _agencyFaqPageDestroy(); _agencyFaqPageDestroy = null; }
    const root = document.querySelector('[data-agency-faq-page]');
    if (!root) return;

    import('./agency-faq-page.js')
        .then(({ mountAgencyFaqPage }) => { _agencyFaqPageDestroy = mountAgencyFaqPage(root); })
        .catch(() => { /* bundle failure → first topic still renders via CSS default */ });
}

document.addEventListener('DOMContentLoaded', initAgencyFaqPage);
document.addEventListener('livewire:navigated', initAgencyFaqPage);


/* Desktop side pane (menu upgrade, owner request 2026-12-15): the page itself is
   pushed aside by the docked pane's width via a margin — never an overlay/scrim
   on desktop. One helper shared by every shell that renders <x-more-sheet>. */
window.nxPageShift = function (on, host) {
    host = host || document.querySelector('[data-nx-page]')?.parentElement?.parentElement;
    if (!host) { return; }
    Array.from(host.children).forEach((n) => {
        if (['SCRIPT', 'STYLE', 'TEMPLATE'].includes(n.tagName) || n.getAttribute('role') === 'dialog' || n.hasAttribute('data-nx-noshift')) { return; }
        n.classList.add('nx-pane-shifter');
        n.classList.toggle('nx-pane-on', !!on);
    });
};

/* Docked side pane width: the member's own, within limits that keep the page
   usable. Dragging the grip (or the arrow keys) changes --mp-w; remembered and
   re-clamped when the window changes. */
window.nxPaneLimits = function () {
    const max = Math.max(260, Math.min(520, Math.round(window.innerWidth * 0.34), window.innerWidth - 760));
    return [260, max];
};
window.nxPaneWidth = function (w, save) {
    if (window.innerWidth < 1024) { document.documentElement.style.removeProperty('--mp-w'); return; }
    const [lo, hi] = window.nxPaneLimits();
    const v = Math.round(Math.min(hi, Math.max(lo, w)));
    document.documentElement.style.setProperty('--mp-w', v + 'px');
    document.querySelectorAll('.ns-more__grip').forEach((g) => { g.setAttribute('aria-valuenow', v); g.setAttribute('aria-valuemax', hi); });
    if (save) { try { localStorage.setItem('nx_pane_w', String(v)); } catch (e) {} }
    return v;
};
window.nxPaneResize = function (grip) {
    const saved = () => { try { return parseInt(localStorage.getItem('nx_pane_w') || '', 10); } catch (e) { return NaN; } };
    const s = saved();
    if (!isNaN(s)) { window.nxPaneWidth(s, false); }
    if (!window.__nxPaneResizeBound) {
        window.__nxPaneResizeBound = true;
        window.addEventListener('resize', () => {
            const cur = parseInt(getComputedStyle(document.documentElement).getPropertyValue('--mp-w'), 10);
            const sv = saved();
            window.nxPaneWidth(isNaN(sv) ? (cur || 320) : sv, false);
        });
    }
    let drag = false;
    const html = document.documentElement;
    grip.addEventListener('pointerdown', (e) => { if (window.innerWidth < 1024) { return; } drag = true; html.classList.add('nx-pane-resizing'); grip.setPointerCapture(e.pointerId); e.preventDefault(); });
    grip.addEventListener('pointermove', (e) => { if (drag) { window.nxPaneWidth(e.clientX, false); } });
    const end = () => {
        if (!drag) { return; }
        drag = false;
        html.classList.remove('nx-pane-resizing');
        const cur = parseInt(getComputedStyle(html).getPropertyValue('--mp-w'), 10);
        if (cur) { window.nxPaneWidth(cur, true); }
    };
    grip.addEventListener('pointerup', end);
    grip.addEventListener('pointercancel', end);
    grip.addEventListener('dblclick', () => { try { localStorage.removeItem('nx_pane_w'); } catch (e) {} window.nxPaneWidth(320, false); });
    grip.addEventListener('keydown', (e) => {
        if (!['ArrowLeft', 'ArrowRight', 'Home', 'End'].includes(e.key)) { return; }
        e.preventDefault();
        const cur = parseInt(getComputedStyle(html).getPropertyValue('--mp-w'), 10) || 320;
        const [lo, hi] = window.nxPaneLimits();
        window.nxPaneWidth(e.key === 'ArrowLeft' ? cur - 24 : e.key === 'ArrowRight' ? cur + 24 : e.key === 'Home' ? lo : hi, true);
    });
};
