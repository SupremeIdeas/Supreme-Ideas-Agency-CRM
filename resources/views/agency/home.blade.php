@php
    $services = [
        ['id' => 'svc-brand-identity', 'img' => 'svc-brand-identity', 'title' => 'Brand Identity & Positioning', 'desc' => 'A clear identity and positioning that makes the business instantly recognizable.'],
        ['id' => 'svc-website-design', 'img' => 'svc-website-design', 'title' => 'Website Design & Development', 'desc' => 'Fast, conversion-led websites built around how customers actually decide.'],
        ['id' => 'svc-funnels', 'img' => 'svc-funnels', 'title' => 'Funnels & Landing Systems', 'desc' => 'Landing pages and funnels engineered to turn traffic into leads.'],
        ['id' => 'svc-full-funnel-marketing', 'img' => 'svc-full-funnel-marketing', 'title' => 'Full Funnel Marketing', 'desc' => 'Awareness to retention, mapped as one connected growth system.'],
        ['id' => 'svc-paid-advertising', 'img' => 'svc-paid-advertising', 'title' => 'Paid Advertising Systems', 'desc' => 'Ad accounts structured and tested for a real return, not vanity reach.'],
        ['id' => 'svc-social-media', 'img' => 'svc-social-media', 'title' => 'Social Media Management', 'desc' => 'Strategic content calendars built for authority and reach.'],
        ['id' => 'svc-content-creation', 'img' => 'svc-content-creation', 'title' => 'Content & Creative Production', 'desc' => 'Copy, articles and visuals that educate an audience and convert.'],
        ['id' => 'svc-sales-video', 'img' => 'svc-sales-video', 'title' => 'Sales Video Production', 'desc' => 'Video built to stop the scroll and carry a real sales message.'],
        ['id' => 'svc-brand-design-systems', 'img' => 'svc-brand-design-systems', 'title' => 'Brand Design Systems', 'desc' => 'Collateral and graphic design that keeps every touchpoint on-brand.'],
        ['id' => 'svc-ai-agent-dev', 'img' => 'svc-ai-agent-dev', 'title' => 'AI Agent Development', 'desc' => 'AI agents and integrations tuned for real operational performance.'],
        ['id' => 'svc-workflow-automation', 'img' => 'svc-workflow-automation', 'title' => 'Workflow Automation', 'desc' => 'Automation systems that remove repetitive work from the business.'],
        ['id' => 'svc-analytics-tracking', 'img' => 'svc-analytics-tracking', 'title' => 'Analytics & Tracking Systems', 'desc' => 'Tracking that tells the truth about what is actually working.'],
        ['id' => 'svc-conversion-optimization', 'img' => 'svc-conversion-optimization', 'title' => 'Conversion Optimization', 'desc' => 'Continuous testing to lift conversion without more ad spend.'],
        ['id' => 'svc-on-demand', 'img' => 'svc-on-demand', 'title' => 'Supreme Ideas On-Demand', 'desc' => 'An embedded creative team on a flat monthly retainer.'],
        ['id' => 'svc-growth-retainer', 'img' => 'svc-growth-retainer', 'title' => 'Growth Retainer & Optimization', 'desc' => 'Ongoing optimization once the core infrastructure is live.'],
        ['id' => 'svc-managed-hosting', 'img' => 'svc-managed-hosting', 'title' => 'Managed Website Hosting', 'desc' => 'Reliable, managed hosting, partnered with Hostinger.'],
    ];
    $serviceGroups = [
        'Brand Strategy' => ['svc-brand-identity'],
        'Digital Presence' => ['svc-website-design', 'svc-funnels'],
        'Marketing & Growth' => ['svc-full-funnel-marketing', 'svc-paid-advertising', 'svc-social-media'],
        'Content & Creative' => ['svc-content-creation', 'svc-sales-video', 'svc-brand-design-systems'],
        'Systems & Automation' => ['svc-ai-agent-dev', 'svc-workflow-automation', 'svc-analytics-tracking'],
        'Optimization & Scaling' => ['svc-conversion-optimization', 'svc-managed-hosting'],
        'Ongoing Growth Support' => ['svc-on-demand', 'svc-growth-retainer'],
    ];
    $servicesById = collect($services)->keyBy('id');
    $subNav = collect($serviceGroups)->map(fn ($ids, $group) => ['label' => $group, 'href' => '#'.$ids[0]])->values()->all();
    $blueprint = [
        ['img' => 'blueprint-why-fail', 'title' => 'Why Businesses Fail Online', 'cta' => 'Explore Insights', 'href' => route('agency.coming-soon', 'guides')],
        ['img' => 'blueprint-how-it-works', 'title' => 'How Integrated Growth Works', 'cta' => 'View Framework', 'href' => route('agency.on-demand')],
        ['img' => 'blueprint-revenue-growth', 'title' => 'Revenue & Conversion Growth', 'cta' => 'See Results', 'href' => route('agency.our-work')],
        ['img' => 'blueprint-real-transformation', 'title' => 'Real Transformation', 'cta' => 'Discover Impact', 'href' => route('agency.growth-accelerator')],
        ['img' => 'blueprint-accelerator', 'title' => 'Growth Accelerator', 'cta' => 'Apply Now', 'href' => route('agency.growth-accelerator')],
    ];
@endphp
<x-layouts.agency description="Build your brand. Be seen. Be understood. Be chosen. Supreme Ideas Agency builds the structure that powers business growth." :sub-nav="$subNav">

    {{-- Hero — real site is a white, Apple-HIG-style surface (owner-supplied
         homepage source, 2026-12-13), not a dark navy block: near-black text,
         a rainbow gradient-text headline, and a soft blurred-orb glow behind
         the hero image, not a flat dark fill. --}}
    <section class="relative overflow-hidden bg-white dark:bg-[#0A1420]">
        <div aria-hidden="true" class="pointer-events-none absolute -right-24 -top-24 h-96 w-96 rounded-full bg-agency-sky/20 blur-3xl"></div>
        <div aria-hidden="true" class="pointer-events-none absolute -bottom-32 -left-24 h-96 w-96 rounded-full bg-agency-yellow/20 blur-3xl"></div>
        <div class="relative mx-auto grid max-w-7xl items-center gap-10 px-4 py-20 sm:px-6 lg:grid-cols-2 lg:py-28">
            <div>
                <span class="inline-flex rounded-full bg-agency-ink px-4 py-1.5 text-xs font-bold uppercase tracking-wider text-white">{{ \App\Support\AgencyContent::get('home.hero.eyebrow') }}</span>
                <h1 class="font-agency agency-gradient-text mt-5 text-4xl font-black leading-tight sm:text-5xl">{{ \App\Support\AgencyContent::get('home.hero.title') }}</h1>
                <p class="mt-4 text-lg font-semibold text-agency-ink dark:text-slate-200">{{ \App\Support\AgencyContent::get('home.hero.subtitle') }}</p>
                <p class="mt-4 max-w-lg text-agency-inkSoft dark:text-slate-400">{{ \App\Support\AgencyContent::get('home.hero.body') }}</p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ route('agency.coming-soon', 'guides') }}" class="agency-btn-glass rounded-full px-6 py-3 text-sm font-bold transition hover:-translate-y-0.5">{{ \App\Support\AgencyContent::get('home.hero.cta_primary_label') }}</a>
                    <a href="{{ route('agency.growth-accelerator') }}" class="agency-btn-glow rounded-full px-6 py-3 text-sm font-bold transition hover:-translate-y-0.5">{{ \App\Support\AgencyContent::get('home.hero.cta_secondary_label') }}</a>
                </div>
            </div>
            <img src="{{ asset('images/agency/home/hero-72-hours.webp') }}" alt="72 Hours of Strategic Transformation" class="relative w-full rounded-2xl">
        </div>
    </section>

    {{-- Interstitial --}}
    <section class="bg-white py-16 dark:bg-[#0A1420]">
        <div class="mx-auto max-w-4xl px-4 text-center sm:px-6">
            <h2 class="font-agency text-2xl font-bold text-agency-ink dark:text-white sm:text-3xl">This might look familiar… two different struggles… same problem underneath. Now watch what changes.</h2>
            <img src="{{ asset('images/agency/home/interstitial-brand-system.webp') }}" alt="Integrated Brand System Overview" class="mx-auto mt-8 max-w-2xl rounded-2xl shadow-xl">
        </div>
    </section>

    {{-- Marquee --}}
    <section class="overflow-hidden border-y border-slate-200/70 bg-slate-50 py-8 dark:border-white/10 dark:bg-white/5">
        <div class="relative flex gap-10 whitespace-nowrap">
            <div class="flex animate-[marquee_28s_linear_infinite] gap-10">
                @for ($i = 0; $i < 4; $i++)
                    <span class="text-xl font-bold text-slate-300 dark:text-slate-600">Supreme Ideas Agency — We Build the Structure That Powers Business Growth</span>
                @endfor
            </div>
        </div>
    </section>
    <style>@keyframes marquee { from { transform: translateX(0); } to { transform: translateX(-50%); } }</style>

    {{-- Services intro + sidebar/detail showcase --}}
    <section id="services" class="scroll-mt-20 bg-white py-20 dark:bg-[#0A1420]"
              x-data="{
                  ids: {{ \Illuminate\Support\Js::from(array_column($services, 'id')) }},
                  active: '{{ $services[0]['id'] }}',
                  init() {
                      const h = location.hash.replace('#', '');
                      if (h && this.ids.includes(h)) this.active = h;
                  }
              }">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
            <div class="mx-auto max-w-2xl text-center">
                <h2 class="font-agency text-3xl font-bold text-agency-ink dark:text-white">Websites Are Just the Surface. We Build What Actually Grows the Business.</h2>
                <p class="mt-4 text-agency-inkSoft dark:text-slate-400">Everything we design is built around one goal — turning attention into revenue. Website, branding and marketing aren't separate projects here; they're one connected system.</p>
            </div>

            <div class="mt-14 overflow-hidden rounded-3xl bg-agency-ink text-white lg:grid lg:grid-cols-[300px_1fr]">
                {{-- sidebar (desktop) --}}
                <div class="hidden border-r border-white/10 p-6 lg:block">
                    @foreach ($serviceGroups as $group => $ids)
                        <p class="mb-2 {{ $loop->first ? '' : 'mt-6' }} text-[11px] font-bold uppercase tracking-wider text-slate-400">{{ $group }}</p>
                        <div class="flex flex-col">
                            @foreach ($ids as $id)
                                @php($s = $servicesById[$id])
                                <button type="button" id="{{ $s['id'] }}" @click="active = '{{ $s['id'] }}'"
                                        :class="active === '{{ $s['id'] }}' ? 'border-agency-sky text-white' : 'border-transparent text-slate-400 hover:text-slate-200'"
                                        class="scroll-mt-24 border-l-2 py-2 pl-4 text-left text-sm font-semibold transition">{{ $s['title'] }}</button>
                            @endforeach
                        </div>
                    @endforeach
                </div>

                {{-- tab strip (mobile) --}}
                <div class="flex gap-2 overflow-x-auto border-b border-white/10 p-4 lg:hidden">
                    @foreach ($services as $s)
                        <button type="button" @click="active = '{{ $s['id'] }}'"
                                :class="active === '{{ $s['id'] }}' ? 'agency-btn-glow' : 'bg-white/10 text-slate-300'"
                                class="shrink-0 whitespace-nowrap rounded-full px-4 py-2 text-xs font-bold transition">{{ $s['title'] }}</button>
                    @endforeach
                </div>

                {{-- detail panel — fixed min-height + absolute-stacked panels so the
                     container's height never depends on Alpine having mounted yet
                     (keeps a mega-menu #svc-* anchor landing stable, not shifting
                     once JS reveals the matching panel) --}}
                <div class="relative min-h-[460px] sm:min-h-[420px]">
                    @foreach ($services as $s)
                        <div x-show="active === '{{ $s['id'] }}'" x-cloak x-transition.opacity.duration.300ms
                             class="absolute inset-0 grid items-center gap-10 p-8 sm:p-12 lg:grid-cols-2">
                            <div>
                                <h3 class="font-agency text-2xl font-black sm:text-3xl">{{ $s['title'] }}</h3>
                                <p class="mt-4 max-w-md text-slate-300">{{ $s['desc'] }}</p>
                                <a href="{{ route('agency.coming-soon', 'guides') }}" class="agency-btn-glow mt-6 inline-flex rounded-full px-6 py-3 text-xs font-bold uppercase tracking-wide transition hover:-translate-y-0.5">Explore Our Growth Overview</a>
                            </div>
                            <div class="overflow-hidden rounded-2xl bg-white/5 ring-1 ring-white/10">
                                <img src="{{ asset('images/agency/home/'.$s['img'].'.webp') }}" alt="{{ $s['title'] }}" class="h-64 w-full object-cover sm:h-80" loading="lazy">
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- Growth Blueprint — real-site pattern (confirmed via Playwright): a
         horizontal arrow-nav carousel with a partial next card peeking at the
         edge, not a static 5-across row. --}}
    <section class="bg-slate-50 py-20 dark:bg-white/5"
              x-data="{ scrollTrack(dir) { this.$refs.blueprintTrack.scrollBy({ left: dir * this.$refs.blueprintTrack.clientWidth * 0.8, behavior: 'smooth' }); } }">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div class="max-w-2xl">
                    <h2 class="font-agency text-3xl font-bold text-agency-ink dark:text-white">The Growth Blueprint</h2>
                    <p class="mt-3 text-agency-inkSoft dark:text-slate-400">Explore how our integrated systems drive real results.</p>
                </div>
                <div class="flex gap-2">
                    <button type="button" @click="scrollTrack(-1)" aria-label="Previous"
                            class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-slate-300 text-slate-500 transition hover:border-agency-sky hover:text-agency-sky dark:border-white/20 dark:text-slate-300">
                        <x-icon name="arrow-left" class="h-4 w-4" />
                    </button>
                    <button type="button" @click="scrollTrack(1)" aria-label="Next"
                            class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-slate-300 text-slate-500 transition hover:border-agency-sky hover:text-agency-sky dark:border-white/20 dark:text-slate-300">
                        <x-icon name="arrow-right" class="h-4 w-4" />
                    </button>
                </div>
            </div>
            <div x-ref="blueprintTrack"
                 class="[&::-webkit-scrollbar]:hidden mt-10 flex snap-x snap-mandatory gap-5 overflow-x-auto scroll-smooth pb-2 [-ms-overflow-style:none] [scrollbar-width:none]">
                @foreach ($blueprint as $b)
                    <a href="{{ $b['href'] }}" class="group w-[78%] shrink-0 snap-start overflow-hidden rounded-2xl border border-slate-200/70 bg-white transition hover:-translate-y-1 hover:shadow-lg dark:border-white/10 dark:bg-[#0A1420] sm:w-[46%] lg:w-[23%]">
                        <img src="{{ asset('images/agency/home/'.$b['img'].'.webp') }}" alt="{{ $b['title'] }}" class="h-36 w-full object-cover">
                        <div class="p-5">
                            <h3 class="font-bold text-agency-ink dark:text-white">{{ $b['title'] }}</h3>
                            <span class="mt-2 inline-flex items-center gap-1 text-xs font-bold text-agency-sky">{{ $b['cta'] }} <x-icon name="arrow-right" class="h-3 w-3 transition group-hover:translate-x-0.5" /></span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Founder / mission --}}
    <section class="bg-white py-20 dark:bg-[#0A1420]">
        <div class="mx-auto max-w-3xl px-4 text-center sm:px-6">
            <h2 class="font-agency text-2xl font-bold text-agency-ink dark:text-white sm:text-3xl">Welcome to the Future with Supreme Ideas Agency!</h2>
            <p class="mt-4 text-agency-inkSoft dark:text-slate-400">We help founders and established businesses turn a confusing online presence into one clear, connected system — brand, website and marketing working together instead of fighting each other. That's digital transformation that actually shows up in revenue.</p>
        </div>
    </section>

    {{-- Start A Project banner --}}
    <section class="bg-agency-ink py-16">
        <div class="mx-auto max-w-5xl px-4 text-center sm:px-6">
            <img src="{{ asset('images/agency/home/start-a-project-banner.webp') }}" alt="Start A Project" class="mx-auto rounded-2xl shadow-2xl">
            <a href="{{ route('agency.talk-to-us') }}" class="agency-btn-glow mt-8 inline-flex items-center gap-2 rounded-full px-8 py-4 text-sm font-bold transition hover:-translate-y-0.5">Start A Project <x-icon name="arrow-right" class="h-4 w-4" /></a>
        </div>
    </section>
</x-layouts.agency>
