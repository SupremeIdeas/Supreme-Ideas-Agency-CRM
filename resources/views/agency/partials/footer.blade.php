@php
    $agencyCol = \App\Models\AgencyNavLink::group('footer_agency')->published()->ordered()->get();
    $whatWeDoOnDemand = ['label' => 'Supreme Ideas On Demand', 'href' => route('agency.on-demand')];
    $whatWeDo = \App\Models\AgencyNavLink::group('services')->published()->ordered()->get();
    $resources = \App\Models\AgencyNavLink::group('legal')->published()->ordered()->get();
    $socials = \App\Models\AgencyNavLink::group('social')->published()->ordered()->get();
    // Real site's "Sector Spotlight" footer column: 2 real blog teasers, not filler.
    // Same scope as AgencyBlogPost::ordered() (featured, then newest) but id ASC as
    // the final tiebreak — matches the real site's exact order for same-day posts
    // (screenshotted live, 2026-12-14: "Membership Mastery" before "Surprise &
    // Delight", both featured + same published_at).
    $spotlightPosts = \App\Models\AgencyBlogPost::published()
        ->orderByDesc('featured')->orderByDesc('published_at')->orderBy('id')
        ->take(2)->get();
@endphp

{{-- "Welcome to the Future" statement — real site keeps this inside the global
     footer template (confirmed on both the homepage and /about-us/ live), with
     the real 3D tunnel/portal graphic bleeding behind the heading and the real
     door illustration beneath the body copy. Pulled up as a rounded "sheet"
     over whatever section precedes the footer on any given page.
     The 3D graphic's own platform/disc already bleeds to its canvas edges
     (verified against the source asset), so a plain `w-full` with no max-width
     cap is what makes it reach the true screen edge at every breakpoint —
     mobile, tablet and desktop alike (owner correction, 2026-12-15: the prior
     max-w-xl/2xl/3xl caps left visible dark margin either side on wider
     screens). The heading used to be pulled up with a large negative margin
     so it overlapped the bottom of the graphic; the owner flagged that as
     text "climbing on top" of the art (confirmed against the real site's own
     footer, where the heading sits cleanly below the art with no overlap),
     so it now sits in normal flow below the full image instead.
     The section background is the graphic's own bottom-edge colour
     (sampled directly from the asset: rgb(9,10,48)), not the generic
     `agency-ink` near-black — the owner flagged the mismatch as a visible
     seam where the image's dark-navy bottom edge met a different-toned
     section background underneath it. --}}
<section class="relative isolate -mt-8 overflow-hidden rounded-t-[30px] bg-[#090a30] pb-14 pt-8 text-center sm:pb-20">
    <img src="{{ asset('images/agency/footer/welcome-tunnel.webp') }}" alt=""
         aria-hidden="true" class="pointer-events-none mx-auto block w-full select-none">
    <div class="relative z-10 mt-8 px-4 sm:mt-10 sm:px-6">
        <h2 class="font-agency text-2xl font-extrabold leading-tight text-white sm:text-4xl lg:text-5xl">{{ \App\Support\AgencyContent::get('footer.welcome_title') }}</h2>
        <p class="mx-auto mt-6 max-w-2xl text-sm text-slate-300 sm:text-base">{{ \App\Support\AgencyContent::get('footer.welcome_body') }}</p>
        <img src="{{ asset('images/agency/footer/welcome-door.webp') }}" alt=""
             class="mx-auto mt-10 w-40 sm:w-48 lg:w-56" loading="lazy" width="563" height="571">
    </div>
</section>

{{-- Real site (screenshotted live, 2026-12-14): "Start A Project" → a giant
     oversized wordmark banner → the nav-columns block are ONE continuous
     light surface with no seams between them — only the ink "Welcome"
     section above and the black copyright bar below are visually distinct.
     dark:bg-[#0A1420] throughout (owner feedback, 2026-12-13: a stark
     bg-white sheet with no dark variant, sandwiched between dark sections,
     read as a jarring white gap) — the site's real global dark surface, kept
     distinct from the agency-ink sections above/below so the rounded-corner
     seams still have two different colours to reveal, per the THEME VISUAL
     REBUILD seam rule. --}}
<section class="relative isolate -mt-8 overflow-hidden rounded-t-[30px] bg-white pb-14 pt-14 dark:bg-[#0A1420] sm:pb-20">
    {{-- "Start A Project" CTA — the real image itself carries the "Click To
         Start A Project" copy baked in; the live DOM has no link wrapper on
         it, so this wraps it in a real click target instead of leaving it
         inert. --}}
    <div class="mx-auto max-w-4xl px-4 sm:px-6">
        <a href="{{ route('agency.talk-to-us') }}"
           class="group block overflow-hidden rounded-[28px] shadow-xl shadow-slate-900/10 transition hover:shadow-2xl hover:shadow-slate-900/20 focus:outline-none focus-visible:ring-4 focus-visible:ring-agency-sky/40">
            <img src="{{ asset('images/agency/footer/start-a-project.webp') }}"
                 alt="{{ \App\Support\AgencyContent::get('footer.start_project_label') }}"
                 class="w-full transition duration-500 group-hover:scale-[1.02]" loading="lazy" width="1000" height="653">
        </a>
    </div>

    {{-- Oversized cropped wordmark banner — real site (screenshotted live,
         2026-12-14): the glyphs are genuinely taller than their wrapper, so the
         top and bottom of every letter is clipped off — not just a big heading.
         A fixed-height flex wrapper + a font-size well past that height does
         the actual clipping; a merely-large text-size with overflow-hidden on
         an auto-height wrapper (the previous version) never clips anything. --}}
    <div class="my-10 flex h-24 items-center justify-center overflow-hidden sm:my-14 sm:h-36 lg:h-48" aria-hidden="true">
        <p class="font-agency -mx-2 whitespace-nowrap bg-gradient-to-r from-agency-sky to-agency-blue bg-clip-text text-center text-[7rem] font-black leading-none text-transparent sm:text-[10.5rem] lg:text-[14rem]">
            {{ \App\Support\AgencyContent::get('footer.wordmark_text') }}
        </p>
    </div>

    {{-- Nav columns — real site: this whole block sits on the SAME light
         surface as the CTA/wordmark above (not the dark footer), with the
         rainbow-ring graphic bleeding in from the left behind the logo
         column. --}}
    <div class="relative mx-auto max-w-7xl px-4 sm:px-6">
        <img src="{{ asset('images/agency/footer/rainbow-ring-poster.webp') }}" alt="" aria-hidden="true"
             class="pointer-events-none absolute -left-24 -top-10 w-[34rem] max-w-none opacity-60 mix-blend-normal dark:opacity-40 sm:-left-16">
        <div class="relative grid gap-10 md:grid-cols-6">
            <div class="md:col-span-2">
                <img src="{{ asset('images/agency/shared/logo-landscape.webp') }}" alt="Supreme Ideas Agency" class="h-8 w-auto dark:brightness-0 dark:invert">
                <p class="mt-4 max-w-xs text-sm text-agency-inkSoft dark:text-slate-400">{{ \App\Support\AgencyContent::get('footer.tagline') }}</p>
                <div class="mt-5 space-y-1 text-sm text-agency-inkSoft dark:text-slate-400">
                    <p>{{ \App\Support\AgencyContent::get('footer.address_1') }}</p>
                    <p>{{ \App\Support\AgencyContent::get('footer.address_2') }}</p>
                    <p>{{ \App\Support\AgencyContent::get('footer.address_3') }}</p>
                </div>
            </div>
            <div>
                <p class="mb-3 text-xs font-bold uppercase tracking-wider text-agency-sky">Agency</p>
                <ul class="space-y-2 text-sm">
                    @foreach ($agencyCol as $l)<li><a href="{{ $l->href }}" class="text-agency-inkSoft transition hover:text-agency-sky dark:text-slate-400">{{ $l->label }}</a></li>@endforeach
                </ul>
            </div>
            <div>
                <p class="mb-3 text-xs font-bold uppercase tracking-wider text-agency-sky">What We Do</p>
                <ul class="space-y-2 text-sm">
                    @foreach ($whatWeDo as $l)<li><a href="{{ $l->href }}" class="text-agency-inkSoft transition hover:text-agency-sky dark:text-slate-400">{{ $l->label }}</a></li>@endforeach
                    <li><a href="{{ $whatWeDoOnDemand['href'] }}" class="text-agency-inkSoft transition hover:text-agency-sky dark:text-slate-400">{{ $whatWeDoOnDemand['label'] }}</a></li>
                </ul>
            </div>
            <div>
                <p class="mb-3 text-xs font-bold uppercase tracking-wider text-agency-sky">Resources</p>
                <ul class="space-y-2 text-sm">
                    @foreach ($resources as $l)<li><a href="{{ $l->href }}" class="text-agency-inkSoft transition hover:text-agency-sky dark:text-slate-400">{{ $l->label }}</a></li>@endforeach
                </ul>
            </div>
            {{-- Sector Spotlight — real site's 4th footer column: 2 real blog
                 teasers (thumbnail + title), not a placeholder. --}}
            @if ($spotlightPosts->isNotEmpty())
                <div>
                    <p class="mb-3 text-xs font-bold uppercase tracking-wider text-agency-sky">Sector Spotlight</p>
                    <ul class="space-y-3">
                        @foreach ($spotlightPosts as $post)
                            <li>
                                <a href="{{ route('agency.blog.show', $post->slug) }}" class="group flex items-start gap-2.5">
                                    <img src="{{ $post->cover_url }}" alt="" class="h-11 w-11 shrink-0 rounded-lg object-cover">
                                    <span class="text-sm font-semibold leading-snug text-agency-ink transition group-hover:text-agency-sky dark:text-white">{{ $post->title }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    </div>
</section>

{{-- Final copyright bar — real site (screenshotted live, 2026-12-14): the
     watermark is a SOLID, dominant white wordmark filling most of the band's
     height, not a faint ghost — the previous text-white/[0.06] treatment read
     as "just an empty black box" (owner feedback: "funny black and white").
     Paired with two low-opacity brand-colour blooms (same restrained
     corner-bloom pattern as the FAQ hero / about-us flat-ink sections) since
     the real site's own crystal/prism product photo isn't an asset we have
     rights to reuse here — gives the band some depth instead of flat black. --}}
<footer class="relative isolate -mt-8 overflow-hidden rounded-t-[30px] border-t border-white/10 bg-agency-ink text-slate-300">
    <div aria-hidden="true" class="pointer-events-none absolute -right-20 -top-24 h-80 w-80 rounded-full bg-agency-sky/20 blur-[90px] mix-blend-screen"></div>
    <div aria-hidden="true" class="pointer-events-none absolute -bottom-24 -left-10 h-72 w-72 rounded-full bg-agency-yellow/10 blur-[90px] mix-blend-screen"></div>
    <p aria-hidden="true" class="font-agency pointer-events-none relative -mb-6 select-none text-center text-[5.5rem] font-black leading-none text-white sm:-mb-10 sm:text-[9rem] lg:text-[12rem]">
        {{ \App\Support\AgencyContent::get('footer.watermark_initials') }}
    </p>
    <div class="relative mx-auto max-w-7xl px-4 py-10 sm:px-6">
        <div class="flex flex-col items-center gap-6 text-center sm:flex-row sm:justify-between sm:text-left">
            <p class="text-xs text-slate-500">{{ \App\Support\AgencyContent::get('footer.operator_line') }}</p>
            <div class="flex gap-2">
                @foreach ($socials as $s)
                    <a href="{{ $s->href }}" target="_blank" rel="noopener" aria-label="{{ $s->label }}"
                       class="flex h-9 w-9 items-center justify-center rounded-full border border-white/10 text-slate-300 transition hover:border-agency-sky hover:text-agency-sky"><x-icon name="{{ $s->icon }}" class="h-4 w-4" /></a>
                @endforeach
            </div>
            <p class="text-xs text-slate-500">&copy; 2019–{{ date('Y') }} {{ \App\Support\AgencyContent::get('footer.copyright_suffix') }}</p>
        </div>
    </div>
</footer>
