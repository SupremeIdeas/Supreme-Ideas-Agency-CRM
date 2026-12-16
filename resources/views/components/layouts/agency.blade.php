{{-- Supreme Ideas Agency public site shell — rebuilt from www.supremeideas.agency
     (owner request, 2026-12-13: "rebuild all the landing pages there to this
     project... so that we have both backend and front end"). Deliberately a
     separate layout from `layouts.marketing` (NaaraSim's eSIM/Numbers shell,
     with its own Wizard widget, Naara-specific mega menu and SiteContent CMS
     fields) rather than retrofitting that eSIM-specific machinery for a
     creative agency's own site. Reuses `x-layouts.app` for the generic HTML
     shell (fonts, dark mode, PWA, favicon) only. --}}
@props(['title' => null, 'description' => null, 'ogImage' => null, 'subNav' => null])
@push('head')
    {{-- Real, live CookieYes consent banner — owner's own production client-data
         id (confirmed on www.supremeideas.agency via its own script tags),
         answers the "cookies by cookieyes if their infrastructure can be
         integrated" request. CookieYes requires its script to load before any
         other tracking script so it can gate consent-gated scripts. --}}
    <script id="cookieyes" type="text/javascript" src="{{ \App\Support\CookieYesWidget::SCRIPT_URL }}"></script>
@endpush
<x-layouts.app :title="($title ? $title.' — ' : '').'Supreme Ideas Agency'" page-type="marketing" :description="$description" :og-image="$ogImage">
    <div class="min-h-screen bg-white text-slate-700 dark:bg-[#0A1420] dark:text-slate-300"
         x-data="{ open: false, subNavShown: false }"
         @scroll.window="subNavShown = window.scrollY > 420">
        <header class="sticky top-0 z-50 border-b border-slate-200/70 bg-white/90 backdrop-blur dark:border-white/10 dark:bg-[#0A1420]/90">
            <nav class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-3 sm:px-6">
                <a href="{{ route('home') }}" wire:navigate class="shrink-0">
                    <img src="{{ asset('images/agency/shared/logo-landscape.webp') }}" alt="Supreme Ideas Agency" class="h-8 w-auto dark:hidden">
                    <img src="{{ asset('images/agency/shared/logo-landscape.webp') }}" alt="Supreme Ideas Agency" class="hidden h-8 w-auto dark:block dark:brightness-0 dark:invert">
                </a>

                <div class="hidden items-center gap-1 lg:flex">
                    @foreach (['What We Do' => 'wwd', 'Case Studies' => 'cs', 'Resources' => 'res', 'Agency' => 'ag'] as $label => $key)
                        <div class="relative" x-data="{ hover: false }" @mouseenter="hover = true" @mouseleave="hover = false">
                            <button type="button" class="flex items-center gap-1 rounded-lg px-3 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-100 hover:text-agency-sky dark:text-slate-200 dark:hover:bg-white/5">
                                {{ $label }}
                                <x-icon name="chevron-right" class="h-3.5 w-3.5 rotate-90 transition hover:rotate-[270deg]" />
                            </button>
                            <div x-show="hover" x-cloak x-transition.opacity.duration.150ms
                                 class="absolute left-1/2 top-full z-50 mt-1 w-screen max-w-3xl -translate-x-1/2 rounded-2xl border border-slate-200/70 bg-white p-5 shadow-2xl shadow-slate-900/10 ring-1 ring-black/5 dark:border-white/10 dark:bg-agency-ink dark:ring-white/10">
                                @include('agency.partials.mega-menu-'.$key)
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="flex items-center gap-2">
                    <x-theme-toggle />
                    <a href="{{ route('agency.talk-to-us') }}" wire:navigate class="agency-btn-glow hidden rounded-full px-5 py-2.5 text-sm font-bold transition hover:-translate-y-0.5 sm:inline-flex">Talk To Us</a>
                    <button type="button" @click="open = !open" :aria-expanded="open" aria-label="Open menu"
                            class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-slate-200 text-slate-700 lg:hidden dark:border-white/10 dark:text-slate-200">
                        <span class="relative block h-3.5 w-5" aria-hidden="true">
                            <span class="absolute left-0 top-0 h-0.5 w-5 rounded bg-current transition-all duration-300" :class="open && 'top-1.5 rotate-45'"></span>
                            <span class="absolute left-0 top-1.5 h-0.5 w-5 rounded bg-current transition-all duration-300" :class="open && 'opacity-0'"></span>
                            <span class="absolute left-0 top-3 h-0.5 w-5 rounded bg-current transition-all duration-300" :class="open && 'top-1.5 -rotate-45'"></span>
                        </span>
                    </button>
                </div>
            </nav>

            {{-- Mobile panel: flat list, same destinations as the mega menu. --}}
            <div x-show="open" x-cloak x-transition.origin.top @click.outside="open = false"
                 class="max-h-[calc(100dvh-4rem)] overflow-y-auto border-t border-slate-200/70 bg-white px-4 py-4 lg:hidden dark:border-white/10 dark:bg-[#0A1420]">
                <div class="space-y-5 text-sm">
                    @include('agency.partials.mega-menu-wwd', ['mobile' => true])
                    @include('agency.partials.mega-menu-cs', ['mobile' => true])
                    @include('agency.partials.mega-menu-res', ['mobile' => true])
                    @include('agency.partials.mega-menu-ag', ['mobile' => true])
                </div>
            </div>
        </header>

        @if ($subNav)
            {{-- Secondary in-page jump-link bar, revealed once scrolled past the
                 hero (real-site pattern confirmed via Playwright on supremeideas.agency
                 /about-us: a sticky sub-nav of section jump-links appears mid-scroll). --}}
            <div x-show="subNavShown" x-cloak x-transition.opacity.duration.200ms
                 class="sticky top-16 z-40 overflow-x-auto border-b border-slate-200/70 bg-white/95 backdrop-blur dark:border-white/10 dark:bg-[#0A1420]/95">
                <nav class="mx-auto flex max-w-7xl items-center gap-2 whitespace-nowrap px-4 py-2.5 text-xs font-bold uppercase tracking-wider sm:px-6">
                    @foreach ($subNav as $i => $item)
                        @if ($i > 0)<span class="text-slate-300 dark:text-slate-600">&middot;</span>@endif
                        <a href="{{ $item['href'] }}" class="shrink-0 text-slate-500 transition hover:text-agency-sky dark:text-slate-400 dark:hover:text-agency-sky">{{ $item['label'] }}</a>
                    @endforeach
                </nav>
            </div>
        @endif

        <main>{{ $slot }}</main>

        @include('agency.partials.footer')

        <x-agency-widget />
    </div>
</x-layouts.app>
