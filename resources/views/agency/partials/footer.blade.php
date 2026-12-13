@php
    $agencyCol = \App\Models\AgencyNavLink::group('footer_agency')->published()->ordered()->get();
    $whatWeDoOnDemand = ['label' => 'Supreme Ideas On Demand', 'href' => route('agency.on-demand')];
    $whatWeDo = \App\Models\AgencyNavLink::group('services')->published()->ordered()->get();
    $resources = \App\Models\AgencyNavLink::group('legal')->published()->ordered()->get();
    $socials = \App\Models\AgencyNavLink::group('social')->published()->ordered()->get();
@endphp

{{-- "Welcome to the Future" statement — real site keeps this inside the global
     footer template (confirmed on both the homepage and /about-us/ live), with
     the real 3D tunnel/portal graphic bleeding behind the heading and the real
     door illustration beneath the body copy. Pulled up as a rounded "sheet"
     over whatever section precedes the footer on any given page. --}}
<section class="relative isolate -mt-8 overflow-hidden rounded-t-[30px] bg-agency-ink pb-14 pt-8 text-center sm:pb-20">
    <img src="{{ asset('images/agency/footer/welcome-tunnel.webp') }}" alt=""
         aria-hidden="true" class="pointer-events-none mx-auto block w-full max-w-xl select-none sm:max-w-2xl lg:max-w-3xl">
    <div class="relative z-10 -mt-16 px-4 sm:-mt-24 sm:px-6 lg:-mt-32">
        <h2 class="font-agency text-2xl font-extrabold leading-tight text-white sm:text-4xl lg:text-5xl">{{ \App\Support\AgencyContent::get('footer.welcome_title') }}</h2>
        <p class="mx-auto mt-6 max-w-2xl text-sm text-slate-300 sm:text-base">{{ \App\Support\AgencyContent::get('footer.welcome_body') }}</p>
        <img src="{{ asset('images/agency/footer/welcome-door.webp') }}" alt=""
             class="mx-auto mt-10 w-40 sm:w-48 lg:w-56" loading="lazy" width="563" height="571">
    </div>
</section>

{{-- "Start A Project" CTA — the real image itself carries the "Click To Start
     A Project" copy baked in; the live DOM has no link wrapper on it, so this
     wraps it in a real click target instead of leaving it inert.
     dark:bg-[#0A1420] (owner feedback, 2026-12-13: a stark bg-white sheet with
     no dark variant, sandwiched between two bg-agency-ink sections, read as a
     jarring white gap in dark mode) — the site's real global dark surface, kept
     distinct from the agency-ink sections above/below it so the rounded-corner
     seam still has two different colours to reveal, per the THEME VISUAL
     REBUILD seam rule. --}}
<section class="relative isolate -mt-8 rounded-t-[30px] bg-white py-14 dark:bg-[#0A1420] sm:py-20">
    <div class="mx-auto max-w-4xl px-4 sm:px-6">
        <a href="{{ route('agency.talk-to-us') }}"
           class="group block overflow-hidden rounded-[28px] shadow-xl shadow-slate-900/10 transition hover:shadow-2xl hover:shadow-slate-900/20 focus:outline-none focus-visible:ring-4 focus-visible:ring-agency-sky/40">
            <img src="{{ asset('images/agency/footer/start-a-project.webp') }}"
                 alt="{{ \App\Support\AgencyContent::get('footer.start_project_label') }}"
                 class="w-full transition duration-500 group-hover:scale-[1.02]" loading="lazy" width="1000" height="653">
        </a>
    </div>
</section>

<footer class="relative isolate -mt-8 overflow-hidden rounded-t-[30px] border-t border-white/10 bg-agency-ink text-slate-300">
    {{-- real rainbow-ring 3D loop, muted/behind the nav columns, same treatment
         as the real live footer's own video background --}}
    <div class="pointer-events-none absolute inset-0 overflow-hidden opacity-25">
        <video class="h-full w-full object-cover" autoplay loop muted playsinline preload="metadata"
               poster="{{ asset('images/agency/footer/rainbow-ring-poster.webp') }}">
            <source src="{{ asset('images/agency/footer/rainbow-ring.mp4') }}" type="video/mp4">
        </video>
    </div>
    <div class="pointer-events-none absolute inset-0 bg-gradient-to-b from-agency-ink/30 via-agency-ink/80 to-agency-ink"></div>
    <div class="relative mx-auto max-w-7xl px-4 py-14 sm:px-6">
        <div class="grid gap-10 md:grid-cols-5">
            <div class="md:col-span-2">
                <img src="{{ asset('images/agency/shared/logo-landscape.webp') }}" alt="Supreme Ideas Agency" class="h-8 w-auto brightness-0 invert">
                <p class="mt-4 max-w-xs text-sm text-slate-400">{{ \App\Support\AgencyContent::get('footer.tagline') }}</p>
                <div class="mt-5 space-y-1 text-sm text-slate-400">
                    <p>{{ \App\Support\AgencyContent::get('footer.address_1') }}</p>
                    <p>{{ \App\Support\AgencyContent::get('footer.address_2') }}</p>
                    <p>{{ \App\Support\AgencyContent::get('footer.address_3') }}</p>
                </div>
                <div class="mt-5 flex gap-2">
                    @foreach ($socials as $s)
                        <a href="{{ $s->href }}" target="_blank" rel="noopener" aria-label="{{ $s->label }}"
                           class="flex h-9 w-9 items-center justify-center rounded-full border border-white/10 text-slate-300 transition hover:border-agency-sky hover:text-agency-sky"><x-icon name="{{ $s->icon }}" class="h-4 w-4" /></a>
                    @endforeach
                </div>
            </div>
            <div>
                <p class="mb-3 text-xs font-bold uppercase tracking-wider text-slate-500">Agency</p>
                <ul class="space-y-2 text-sm">
                    @foreach ($agencyCol as $l)<li><a href="{{ $l->href }}" class="text-slate-400 transition hover:text-agency-sky">{{ $l->label }}</a></li>@endforeach
                </ul>
            </div>
            <div>
                <p class="mb-3 text-xs font-bold uppercase tracking-wider text-slate-500">What We Do</p>
                <ul class="space-y-2 text-sm">
                    @foreach ($whatWeDo as $l)<li><a href="{{ $l->href }}" class="text-slate-400 transition hover:text-agency-sky">{{ $l->label }}</a></li>@endforeach
                    <li><a href="{{ $whatWeDoOnDemand['href'] }}" class="text-slate-400 transition hover:text-agency-sky">{{ $whatWeDoOnDemand['label'] }}</a></li>
                </ul>
            </div>
            <div>
                <p class="mb-3 text-xs font-bold uppercase tracking-wider text-slate-500">Resources</p>
                <ul class="space-y-2 text-sm">
                    @foreach ($resources as $l)<li><a href="{{ $l->href }}" class="text-slate-400 transition hover:text-agency-sky">{{ $l->label }}</a></li>@endforeach
                </ul>
            </div>
        </div>
        <div class="mt-12 flex flex-col items-center justify-between gap-3 border-t border-white/10 pt-6 text-xs text-slate-500 sm:flex-row">
            <p>{{ \App\Support\AgencyContent::get('footer.operator_line') }}</p>
            <p>&copy; 2019–{{ date('Y') }} {{ \App\Support\AgencyContent::get('footer.copyright_suffix') }}</p>
        </div>
    </div>
</footer>
