{{-- Shared "More" sheet (extracted from app-shell.blade.php, behavior-
     preserving): the same bottom sheet the main dashboard's mobile "More"
     button and the Numbers section header's grid-icon button both open.
     Requires an ancestor Alpine scope with `moreOpen` (bool) and
     `moreLayout` ('grid'|'list') — app-shell.blade.php's root x-data
     already provides these; any other shell (e.g. the Help Center layout)
     must declare the same two properties before rendering this. --}}
@props(['more' => [], 'promo' => false, 'always' => false, 'all' => [], 'brandRoute' => null])
@php($isActive = fn ($route) => request()->routeIs($route))
@php($menuIcons = class_exists(\App\Support\MasterMarketing\MenuIcons::class))
@php($menuSurface = $menuIcons ? \App\Support\MasterMarketing\MenuIcons::surface() : 'app')
{{-- Skin-system More sheet (Prompt 20 §4.6): the wireframe's sheet + list/grid rows, same markup in every skin. Solid, no blur.
     $always = true (the main nav instance): the identical markup becomes a docked, resizable side pane from 1024px up
     (menu upgrade, owner request 2026-12-15) via the .ns-more--pane class below — mobile stays this exact bottom sheet,
     the CSS for the pane treatment only takes effect under @media (min-width: 1024px). See resources/css/nx-layout.css
     and window.nxPageShift/nxPaneResize in resources/js/app.js. --}}
<div x-show="moreOpen" x-cloak @class(['fixed inset-0 z-[60]', 'lg:hidden' => ! $always, 'is-pane' => $always]) style="display:none;" role="dialog" aria-modal="true" aria-label="{{ __('nav.more') }}">
    {{-- HOTFIX §6: no backdrop-blur here — animating blur alongside the sheet's slide-up transform causes GPU-compositing
         artifacts on many Android builds. The dim alone is enough; the sheet is already opaque. This scrim is a true
         click-to-dismiss overlay on mobile (incl. the $always instance, which is still a full-screen bottom sheet
         below 1024px) — the docked-desktop case is handled in nx-layout.css (the whole .is-pane wrapper, including
         this scrim, must not swallow clicks on the main content column once docked). --}}
    <div x-show="moreOpen" x-transition.opacity @click="moreOpen = false" class="ns-scrim"></div>
    <div x-show="moreOpen"
         x-transition:enter="transition ease-out duration-200" x-transition:enter-start="translate-y-full" x-transition:enter-end="translate-y-0"
         x-transition:leave="transition ease-in duration-150" x-transition:leave-start="translate-y-0" x-transition:leave-end="translate-y-full"
         @class(['ns-sheet ns-sheet--short ns-more', 'ns-more--pane' => $always]) style="-webkit-overflow-scrolling: touch;">
        <div class="ns-handle"></div>
        @if ($always)
            {{-- Desktop only (see nx-layout.css): drag the edge or use the arrow keys to make the docked pane wider or narrower. --}}
            <div class="ns-more__grip" x-init="window.nxPaneResize && window.nxPaneResize($el)" role="separator" aria-orientation="vertical" tabindex="0" aria-label="Resize the side menu" aria-valuemin="260" aria-valuemax="520" title="Drag to resize"><i aria-hidden="true"></i></div>
            {{-- Desktop docked pane: the platform logo sits at the top of the menu (the old permanent sidebar carried it; a docked pane must too). --}}
            @php($paneBrand = \App\Support\BrandContext::headerLogo())
            <a href="{{ $brandRoute ?? (\Illuminate\Support\Facades\Route::has('dashboard') ? route('dashboard') : url('/')) }}" wire:navigate class="ns-more__brand" aria-label="{{ \App\Support\BrandSettings::name() }}">
                <x-brand-logo :variant="$paneBrand['variant']" :label="$paneBrand['label']" size="lg" />
            </a>
        @endif
        <div class="ns-sheet__head">
            <div class="ns-text"><b>{{ __('nav.more') }}</b></div>
            {{-- Grid / list display toggle, persisted per-user (BUILD-3 §6.7). --}}
            <span class="ns-seg ns-small" role="group" aria-label="{{ __('nav.layout') }}">
                <button type="button" @click="moreLayout = 'grid'" aria-label="{{ __('nav.grid_view') }}" :class="moreLayout === 'grid' ? 'is-on' : ''" :aria-pressed="moreLayout === 'grid'"><x-nx.icon name="grid" /></button>
                <button type="button" @click="moreLayout = 'list'" aria-label="{{ __('nav.list_view') }}" :class="moreLayout === 'list' ? 'is-on' : ''" :aria-pressed="moreLayout === 'list'"><x-nx.icon name="list" /></button>
            </span>
            <button type="button" class="ns-sheet__close" style="display:block" @click="moreOpen = false" aria-label="{{ __('common.close') }}"><x-nx.icon name="x" /></button>
        </div>

        <div class="ns-sheet__body">
            @if ($promo)
                @php($menuBanners = \App\Support\Banners::for('menu_sheet'))
                @if ($menuBanners->isNotEmpty())
                    <x-banner-zone placement="menu_sheet" class="mb-4" />
                @else
                    {{-- nx:allow:start Default promo (Module 32 pick, rebuilt on brand): fixed brand artwork, shown until the admin publishes a banner for this zone. --}}
                    <div class="nx-float-card mb-4" aria-hidden="true">
                        <span class="nx-float-card__light"></span>
                        <span class="nx-float-card__ring"></span>
                        <div class="relative">
                            <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-accent">{{ \App\Support\BrandSettings::name() }}</p>
                            <p class="mt-1.5 font-display text-lg font-bold leading-snug text-white">Stay Connected. No&nbsp;Borders. No&nbsp;Swaps.</p>
                            <p class="mt-1 text-xs text-slate-300">eSIM data + numbers for 190+ countries, in one wallet.</p>
                        </div>
                    </div>
                    {{-- nx:allow:end --}}
                @endif
            @endif

            <x-more-apps-carousel />

            {{-- Grid (4-col tiles) or list (stacked rows), per the §6.7 toggle. The active row is a surface step plus a left edge
                 (is-on), never a colour flood; hierarchy comes from the tokens, so every skin restyles it. --}}
            <div class="ns-list" data-more-main :class="moreLayout === 'grid' ? 'ns-list--grid' : ''">
                @foreach ($more as $item)
                    @continue(! empty($item['heading'])) {{-- headings are desktop-sidebar only --}}
                    <a href="{{ route($item['route']) }}" wire:navigate @click="moreOpen = false"
                       @class(['ns-list__row', 'is-on' => $isActive($item['route'])]) @if ($isActive($item['route'])) aria-current="page" @endif>
                        <span class="ns-tile">@if ($menuIcons)<x-master-marketing.menu-icon :route="$item['route']" :surface="$menuSurface" :fallback="$item['icon']" nx />@else<x-nx.icon :name="$item['icon']" />@endif</span>
                        @if ($menuIcons)<span title="{{ $item['label'] }}"><span class="ns-lbl ns-lbl--full">{{ $item['label'] }}</span><span class="ns-lbl ns-lbl--short" aria-hidden="true">{{ \App\Support\MasterMarketing\MenuIcons::short($item['label']) }}</span></span>@else<span>{{ $item['label'] }}</span>@endif
                        <x-nx.icon name="chevron-right" class="ns-chevron" />
                    </a>
                @endforeach
            </div>

            @if ($all)
                {{-- Desktop (menu upgrade, owner request 2026-12-15): the complete menu, grouped under its headings —
                     what the permanent sidebar used to hold. CSS swaps this in for the list above from 1024px up. --}}
                <div class="ns-list" data-more-all :class="moreLayout === 'grid' ? 'ns-list--grid' : ''">
                    @foreach ($all as $item)
                        @if (! empty($item['heading']))
                            <p class="ns-more__group">{{ $item['heading'] }}</p>
                            @continue
                        @endif
                        <a href="{{ route($item['route']) }}" wire:navigate @click="moreOpen = false"
                           @class(['ns-list__row', 'is-on' => $isActive($item['route'])]) @if ($isActive($item['route'])) aria-current="page" @endif>
                            <span class="ns-tile">@if ($menuIcons)<x-master-marketing.menu-icon :route="$item['route']" :surface="$menuSurface" :fallback="$item['icon']" nx />@else<x-nx.icon :name="$item['icon']" />@endif</span>
                            @if ($menuIcons)<span title="{{ $item['label'] }}"><span class="ns-lbl ns-lbl--full">{{ $item['label'] }}</span><span class="ns-lbl ns-lbl--short" aria-hidden="true">{{ \App\Support\MasterMarketing\MenuIcons::short($item['label']) }}</span></span>@else<span>{{ $item['label'] }}</span>@endif
                            <x-nx.icon name="chevron-right" class="ns-chevron" />
                        </a>
                    @endforeach
                </div>
            @endif

            @if (\Illuminate\Support\Facades\Route::has('cookie-preferences'))<a href="{{ route('cookie-preferences') }}" wire:navigate @click="moreOpen = false" class="ns-more__cookie" data-more-cookie>Cookie settings</a>@endif

            <form method="POST" action="{{ route('logout') }}" class="ns-more__logout">
                @csrf
                <button type="submit" class="ns-btn" style="width:100%;justify-content:center;height:46px"><x-nx.icon name="log-out" /> {{ __('nav.sign_out') }}</button>
            </form>
        </div>
    </div>
</div>
