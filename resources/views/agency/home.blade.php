@php
    // Real copy/structure sourced directly from the owner-supplied homepage
    // HTML/CSS/JS export (2026-12-13) — see PROGRESS.md entry "0e" for the
    // full section-by-section fidelity pass this file is built from.
    $services = [
        ['id' => 'svc-brand-identity', 'img' => 'svc-brand-identity', 'title' => 'Brand Identity & Positioning', 'desc' => "We help shape how people instantly see, understand, and remember your business. Together, we refine your brand's voice, visuals, and positioning so your audience immediately understands why you matter and why they should trust you over the competition."],
        ['id' => 'svc-website-design', 'img' => 'svc-website-design', 'title' => 'Website Design & Development', 'desc' => 'We create websites that do more than look good. Every page is designed to communicate trust, guide visitors clearly, and turn attention into real inquiries, customers, and opportunities.'],
        ['id' => 'svc-funnels', 'img' => 'svc-funnels', 'title' => 'Funnels & Landing Systems', 'desc' => 'We build focused landing pages and conversion funnels that remove confusion, guide people toward action, and help your business generate more consistent leads and sales online.'],
        ['id' => 'svc-full-funnel-marketing', 'img' => 'svc-full-funnel-marketing', 'title' => 'Full Funnel Marketing', 'desc' => 'We bring your marketing into one connected system — combining strategy, content, SEO, and campaigns to attract the right audience and move them smoothly toward becoming customers.'],
        ['id' => 'svc-paid-advertising', 'img' => 'svc-paid-advertising', 'title' => 'Paid Advertising Systems', 'desc' => 'We launch and optimize targeted advertising campaigns designed to help your business reach the right people faster, generate qualified leads, and scale revenue with clearer performance tracking.'],
        ['id' => 'svc-social-media', 'img' => 'svc-social-media', 'title' => 'Social Media Management', 'desc' => 'We help your brand stay visible, relevant, and professionally consistent through strategic content planning, audience engagement, and social systems built to strengthen long-term brand presence.'],
        ['id' => 'svc-content-creation', 'img' => 'svc-content-creation', 'title' => 'Content & Creative Production', 'desc' => 'We create strategic content and visuals that help people quickly understand your value, connect emotionally with your brand, and take action with confidence.'],
        ['id' => 'svc-sales-video', 'img' => 'svc-sales-video', 'title' => 'Sales Video Production', 'desc' => 'We produce engaging video content designed to capture attention quickly, strengthen your messaging, and improve performance across websites, campaigns, and social platforms.'],
        ['id' => 'svc-brand-design-systems', 'img' => 'svc-brand-design-systems', 'title' => 'Brand Design Systems', 'desc' => "We design the supporting visual assets your business needs — from pitch decks to campaign graphics — so everything feels consistent, polished, and aligned with your brand identity."],
        ['id' => 'svc-ai-agent-dev', 'img' => 'svc-ai-agent-dev', 'title' => 'AI Agent Development', 'desc' => 'We develop intelligent AI systems that help automate customer conversations, lead qualification, support workflows, and repetitive tasks — allowing your business to operate more efficiently at scale.'],
        ['id' => 'svc-workflow-automation', 'img' => 'svc-workflow-automation', 'title' => 'Workflow Automation', 'desc' => 'We help simplify and automate repetitive business processes so your team saves time, reduces manual work, and operates with better speed, structure, and consistency.'],
        ['id' => 'svc-analytics-tracking', 'img' => 'svc-analytics-tracking', 'title' => 'Analytics & Tracking Systems', 'desc' => "We implement smart tracking and analytics systems that help you clearly understand what's working, where opportunities exist, and how customers are interacting with your business online."],
        ['id' => 'svc-conversion-optimization', 'img' => 'svc-conversion-optimization', 'title' => 'Conversion Optimization', 'desc' => 'We continuously refine your website, funnels, and user experience to help more visitors take action — improving conversions without needing to constantly increase traffic.'],
        ['id' => 'svc-on-demand', 'img' => 'svc-on-demand', 'title' => 'Supreme Ideas On-Demand', 'desc' => 'We become an extension of your team, giving you ongoing access to creative, technical, and strategic support whenever your business needs design, development, or content execution.'],
        ['id' => 'svc-growth-retainer', 'img' => 'svc-growth-retainer', 'title' => 'Growth Retainer & Optimization', 'desc' => 'We work alongside your business long-term to continuously improve your marketing systems, digital assets, and growth performance as your company evolves and scales.'],
        ['id' => 'svc-managed-hosting', 'img' => 'svc-managed-hosting', 'title' => 'Managed Website Hosting', 'desc' => 'We handle the technical side of hosting for you — including maintenance, security, backups, monitoring, and performance optimization — so your website stays fast, secure, and reliable.'],
    ];
    // Real nav category grouping — 7 categories, confirmed against the eco-nav
    // source (not 6, and not the same grouping this file previously guessed).
    $serviceGroups = [
        'Brand Strategy' => ['svc-brand-identity'],
        'Digital Presence' => ['svc-website-design', 'svc-funnels'],
        'Marketing & Growth' => ['svc-full-funnel-marketing', 'svc-paid-advertising', 'svc-social-media'],
        'Content & Creative' => ['svc-content-creation', 'svc-sales-video', 'svc-brand-design-systems'],
        'Systems & Automation' => ['svc-ai-agent-dev', 'svc-workflow-automation', 'svc-analytics-tracking'],
        'Optimization & Scaling' => ['svc-conversion-optimization'],
        'Ongoing Growth Support' => ['svc-on-demand', 'svc-growth-retainer', 'svc-managed-hosting'],
    ];
    $servicesById = collect($services)->keyBy('id');
    $serviceIndexById = collect($services)->pluck('id')->flip();
    $subNav = collect($serviceGroups)->map(fn ($ids, $group) => ['label' => $group, 'href' => '#'.$ids[0]])->values()->all();
    $groupIndices = collect($serviceGroups)->map(fn ($ids) => collect($ids)->map(fn ($id) => $serviceIndexById[$id])->values()->all());

    $blueprint = [
        ['img' => 'blueprint-why-fail', 'title' => 'Why Businesses Fail Online', 'body' => "Your business isn't failing… it's being ignored. Poor positioning, slow websites, and unclear messaging silently push customers away.", 'cta' => 'Explore Insights', 'theme' => 'white', 'glow' => 'agency-bg-navysky', 'icon' => 'target', 'modal' => 'why-fail'],
        ['img' => 'blueprint-how-it-works', 'title' => 'How Integrated Growth Works', 'body' => 'Growth happens when everything works together. Your brand, website, and marketing must function as one connected system.', 'cta' => 'View Framework', 'theme' => 'white', 'glow' => 'agency-bg-navysky', 'icon' => 'layers', 'modal' => 'integrated-growth'],
        ['img' => 'blueprint-revenue-growth', 'title' => 'Revenue & Conversion Growth', 'body' => 'Clarity attracts. Speed converts. Structure scales. Visitors turn into leads—and leads into predictable revenue.', 'cta' => 'See Results', 'theme' => 'black', 'glow' => 'agency-bg-blackyellow', 'icon' => 'trending-up', 'modal' => 'revenue-conversion'],
        ['img' => 'blueprint-real-transformation', 'title' => 'Real Transformation', 'body' => 'Businesses move from confusion to absolute clarity, transitioning from low engagement to measurable, long-term growth.', 'cta' => 'Discover Impact', 'theme' => 'black', 'glow' => 'agency-bg-purpleyellow', 'icon' => 'sparkles', 'modal' => 'real-transformation'],
        ['img' => 'blueprint-accelerator', 'title' => 'Growth Accelerator', 'body' => 'A complete system to rebuild your brand, optimize your web presence, and unlock serious growth.', 'cta' => 'Apply Now', 'theme' => 'white', 'glow' => 'agency-bg-skypink', 'icon' => 'rocket', 'href' => route('agency.growth-accelerator')],
    ];
@endphp
<x-layouts.agency description="Build your brand. Be seen. Be understood. Be chosen. Supreme Ideas Agency builds the structure that powers business growth." :sub-nav="$subNav">

    {{-- Hero — real site: a white Apple-HIG surface with a literal two-part
         H1 split (gradient word + solid word), a flanking-bar sub-tag line,
         a second gradient-highlighted headline, and two CTA buttons that
         cross-fade in one slot next to a small "72 hours" chip image. --}}
    <section class="relative overflow-hidden bg-white dark:bg-[#0A1420]">
        <div aria-hidden="true" class="pointer-events-none absolute -right-24 -top-24 h-96 w-96 rounded-full bg-agency-sky/20 blur-3xl"></div>
        <div aria-hidden="true" class="pointer-events-none absolute -bottom-32 -left-24 h-96 w-96 rounded-full bg-agency-yellow/20 blur-3xl"></div>
        <div class="relative mx-auto grid max-w-7xl items-center gap-10 px-4 py-20 sm:px-6 lg:grid-cols-[minmax(0,0.85fr)_1.15fr] lg:gap-16 lg:py-28">
            <div>
                <h1 class="font-agency flex flex-col text-5xl font-black leading-[0.95] sm:text-6xl lg:text-7xl">
                    <span class="agency-gradient-text">{{ \App\Support\AgencyContent::get('home.hero.title_gradient') }}</span>
                    <span class="text-agency-ink dark:text-white">{{ \App\Support\AgencyContent::get('home.hero.title_solid') }}</span>
                </h1>

                <div class="mt-5 flex items-center gap-3">
                    <span class="h-0.5 w-10 shrink-0 rounded-full bg-gradient-to-r from-agency-red to-agency-yellow"></span>
                    <span class="whitespace-nowrap text-xs font-bold uppercase tracking-[0.2em] text-agency-ink dark:text-white">{{ \App\Support\AgencyContent::get('home.hero.subtag') }}</span>
                    <span class="h-0.5 flex-1 rounded-full bg-gradient-to-r from-agency-sky to-agency-blue"></span>
                </div>

                <h2 class="font-agency mt-6 max-w-lg text-2xl font-bold leading-snug text-agency-ink dark:text-white sm:text-3xl">
                    {{ \App\Support\AgencyContent::get('home.hero.secondary_title_line1') }}<br>
                    <span class="agency-gradient-text">{{ \App\Support\AgencyContent::get('home.hero.secondary_title_line2') }}</span>
                </h2>

                <p class="mt-4 max-w-md text-agency-inkSoft dark:text-slate-400">{{ \App\Support\AgencyContent::get('home.hero.body') }}</p>

                <div class="agency-cta-swap-container mt-8 flex max-w-md items-center gap-3">
                    <img src="{{ asset('images/agency/home/hero-72-hours.webp') }}" alt="72 Hours of Strategic Transformation" class="w-[68%] rounded-xl shadow-lg">
                    <div class="relative h-14 w-[32%]">
                        <a href="{{ route('agency.coming-soon', 'guides') }}" aria-label="Enter Growth Overview"
                           class="agency-cta-swap-1 absolute inset-0 flex items-center justify-center rounded-full agency-btn-glow px-2 text-center text-xs font-bold leading-tight transition">
                            {{ \App\Support\AgencyContent::get('home.hero.cta_primary_label') }}
                        </a>
                        <a href="{{ route('agency.growth-accelerator') }}" aria-label="Explore Accelerator"
                           class="agency-cta-swap-2 absolute inset-0 flex items-center justify-center rounded-full agency-btn-glass px-2 text-center text-xs font-bold leading-tight transition">
                            {{ \App\Support\AgencyContent::get('home.hero.cta_secondary_label') }}
                        </a>
                    </div>
                </div>
            </div>

            <div class="relative">
                <div aria-hidden="true" class="pointer-events-none absolute inset-0 -z-10 rounded-full bg-gradient-to-br from-agency-sky/25 via-agency-green/10 to-agency-blue/20 blur-3xl"></div>
                <img src="{{ asset('images/agency/home/interstitial-brand-system.webp') }}" alt="Integrated Brand System Overview" class="relative mx-auto w-full max-w-xl">
            </div>
        </div>
    </section>

    {{-- Cinematic / video trigger — real site: a white "sheet" pulled up over
         the hero with rounded top corners, a 4-line heading, a static
         play-button-over-thumbnail that opens the real explainer video in a
         modal, then a diamond-separated brand marquee. --}}
    <section class="relative bg-white dark:bg-[#0A1420]">
        <div class="relative z-10 -mt-6 rounded-t-[30px] bg-white py-20 shadow-[0_-10px_30px_-15px_rgba(0,0,0,0.08)] dark:bg-white/5">
            <div class="mx-auto max-w-4xl px-4 text-center sm:px-6">
                <h2 class="font-agency text-2xl font-bold leading-snug text-agency-ink dark:text-white sm:text-3xl">{!! nl2br(e(\App\Support\AgencyContent::get('home.cinematic.title'))) !!}</h2>

                <div x-data="{ open: false }" class="mx-auto mt-10 max-w-3xl">
                    <button type="button" @click="open = true" aria-label="Play cinematic video"
                            class="group relative block w-full overflow-hidden rounded-2xl shadow-2xl transition hover:-translate-y-1">
                        <img src="{{ asset('images/agency/home/marquee-video-thumb.webp') }}" alt="Cinematic Video Thumbnail" class="w-full" loading="lazy">
                        <span class="absolute inset-0 flex items-center justify-center bg-black/10 transition group-hover:bg-black/20">
                            <span class="flex h-16 w-16 items-center justify-center rounded-full bg-white/90 text-agency-ink shadow-lg transition group-hover:scale-105">
                                <x-icon name="play" class="h-6 w-6 translate-x-0.5" />
                            </span>
                        </span>
                    </button>

                    <div x-show="open" x-cloak x-transition.opacity
                         @keydown.escape.window="open = false"
                         x-effect="document.body.style.overflow = open ? 'hidden' : ''"
                         class="fixed inset-0 z-[200] flex items-center justify-center bg-black/90 p-4 backdrop-blur-sm" role="dialog" aria-modal="true" aria-label="Cinematic video">
                        <div @click="open = false" class="absolute inset-0"></div>
                        <button type="button" @click="open = false" aria-label="Close video"
                                class="absolute right-4 top-4 z-10 flex h-11 w-11 items-center justify-center rounded-full bg-white/10 text-white transition hover:bg-white/20 sm:right-8 sm:top-8">
                            <x-icon name="x" class="h-5 w-5" />
                        </button>
                        <div class="relative z-10 w-full max-w-4xl overflow-hidden rounded-2xl bg-black shadow-2xl" @click.stop>
                            {{-- Lazily mounted only on open, so the 55MB file
                                 never loads until explicitly requested; not
                                 committed to the repo (asset-size exception,
                                 see PROGRESS.md) — referenced from the
                                 owner's own production CDN, same origin the
                                 thumbnail/poster images were sourced from. --}}
                            <template x-if="open">
                                <video class="aspect-video w-full" controls autoplay playsinline
                                       controlsList="nodownload noremoteplayback noplaybackrate"
                                       oncontextmenu="return false"
                                       src="https://www.supremeideas.agency/wp-content/uploads/2026/08/Supreme-Ideas-Agency-Explainer-Video.mp4"></video>
                            </template>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-16 overflow-hidden border-y border-slate-200/70 py-6 dark:border-white/10">
                <div class="flex animate-[marquee_28s_linear_infinite] gap-3 whitespace-nowrap">
                    @for ($i = 0; $i < 8; $i++)
                        <span class="text-xl font-bold text-slate-300 dark:text-slate-600">Supreme Ideas Agency — We Build the Structure That Powers Business Growth</span>
                        <span class="text-xl text-agency-sky/60" aria-hidden="true">◆</span>
                    @endfor
                </div>
            </div>
        </div>
    </section>
    <style>@keyframes marquee { from { transform: translateX(0); } to { transform: translateX(-50%); } }</style>

    {{-- Solution statement — real site: "Websites Are Just the Surface",
         paired with a looping muted background video, not a static image. --}}
    <section class="bg-white py-20 dark:bg-[#0A1420]">
        <div class="mx-auto grid max-w-7xl items-center gap-12 px-4 sm:px-6 lg:grid-cols-2">
            <div>
                <h2 class="font-agency text-3xl font-bold text-agency-ink dark:text-white">{{ \App\Support\AgencyContent::get('home.solution.title') }}</h2>
                <p class="mt-4 text-agency-inkSoft dark:text-slate-400">{{ \App\Support\AgencyContent::get('home.solution.body1') }}</p>
                <p class="mt-4 text-agency-inkSoft dark:text-slate-400">{{ \App\Support\AgencyContent::get('home.solution.body2') }}</p>
            </div>
            <div class="relative overflow-hidden rounded-[30px] border border-slate-200/70 bg-slate-50 p-3 shadow-xl dark:border-white/10 dark:bg-white/5">
                {{-- Background video hotlinked from the owner's production CDN
                     (12MB — too large to commit per the image-asset discipline;
                     poster image IS committed so there is never a blank area
                     while/if the video fails to load). --}}
                <video class="w-full rounded-2xl" autoplay loop muted playsinline preload="metadata"
                       poster="{{ asset('images/agency/home/solution-video-poster.webp') }}"
                       src="https://www.supremeideas.agency/wp-content/uploads/2026/04/Supreme-Ideas-Home-Video-we-build-growth-sytems-1.mp4"></video>
            </div>
        </div>
    </section>

    {{-- Interactive Ecosystem — real site: a dark panel with a 7-category
         sidebar and 16 auto-advancing slides (11s each), a horizontal
         progress bar + countdown, and a vertical progress bar beside the
         slide content. Pauses while scrolled off-screen. --}}
    <section id="services" class="scroll-mt-20 bg-slate-50 py-20 dark:bg-white/5"
              x-data="{
                  active: 0,
                  total: {{ count($services) }},
                  duration: 11000,
                  progress: 0,
                  remaining: 11,
                  visible: true,
                  raf: null,
                  startTime: null,
                  isCat(indices) { return indices.includes(this.active); },
                  init() {
                      const hash = location.hash.replace('#', '');
                      const ids = {{ \Illuminate\Support\Js::from(array_column($services, 'id')) }};
                      const fromHash = ids.indexOf(hash);
                      if (fromHash !== -1) this.active = fromHash;
                      this.startTime = performance.now();
                      this.tick();
                      const io = new IntersectionObserver((entries) => {
                          entries.forEach((entry) => {
                              this.visible = entry.isIntersecting;
                              if (this.visible) {
                                  this.startTime = performance.now() - (this.progress / 100) * this.duration;
                                  this.tick();
                              } else {
                                  cancelAnimationFrame(this.raf);
                              }
                          });
                      }, { threshold: 0.1 });
                      io.observe(this.$el);
                  },
                  tick() {
                      if (!this.visible) return;
                      const elapsed = performance.now() - this.startTime;
                      this.progress = Math.min(100, (elapsed / this.duration) * 100);
                      this.remaining = Math.max(0, Math.ceil((this.duration - elapsed) / 1000));
                      if (elapsed >= this.duration) {
                          this.goTo((this.active + 1) % this.total);
                      } else {
                          this.raf = requestAnimationFrame(() => this.tick());
                      }
                  },
                  goTo(i) {
                      cancelAnimationFrame(this.raf);
                      this.active = i;
                      this.progress = 0;
                      this.remaining = Math.ceil(this.duration / 1000);
                      this.startTime = performance.now();
                      if (this.visible) this.tick();
                  }
              }">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
            <div class="mx-auto max-w-2xl text-center">
                <h2 class="font-agency text-3xl font-bold text-agency-ink dark:text-white">The Supreme Ideas Growth Ecosystem</h2>
                <p class="mt-4 text-agency-inkSoft dark:text-slate-400">One connected system — not sixteen separate services. Explore how each piece fits.</p>
            </div>

            <div class="relative mt-14 overflow-hidden rounded-[40px] p-6 text-white shadow-2xl sm:p-10 lg:p-14" style="background: radial-gradient(120% 120% at 50% 100%, #040d21 0%, #000000 100%);">
                <div aria-hidden="true" class="pointer-events-none absolute -right-32 -top-32 h-[400px] w-[400px] rounded-full bg-agency-sky/30 blur-[100px]"></div>
                <div aria-hidden="true" class="pointer-events-none absolute -bottom-20 -left-20 h-80 w-80 rounded-full bg-agency-red/20 blur-[100px]"></div>

                <div class="relative z-10 flex flex-col gap-10 lg:flex-row lg:items-start">
                    {{-- nav sidebar: on mobile, category pills only (matches
                         the real site's own mobile behavior — sub-items are
                         hidden under 1024px there too, not just here) --}}
                    <nav class="flex gap-2 overflow-x-auto pb-2 [-ms-overflow-style:none] [scrollbar-width:none] [&::-webkit-scrollbar]:hidden lg:w-[260px] lg:shrink-0 lg:flex-col lg:gap-0 lg:overflow-visible lg:pb-0">
                        @foreach ($serviceGroups as $group => $ids)
                            @php($indices = $groupIndices[$group])
                            <div class="shrink-0 lg:border-b lg:border-white/10 lg:py-5 lg:first:pt-0 lg:last:border-0 lg:last:pb-0">
                                <button type="button" @click="goTo({{ $indices[0] }})"
                                        :class="isCat({{ \Illuminate\Support\Js::from($indices) }}) ? 'bg-white/15 text-white lg:bg-transparent' : 'bg-white/5 text-slate-400 hover:text-slate-200 lg:bg-transparent'"
                                        class="w-full whitespace-nowrap rounded-full px-4 py-2 text-left text-xs font-bold transition lg:w-auto lg:rounded-none lg:px-0 lg:py-0 lg:text-base lg:font-semibold">
                                    {{ $group }}
                                </button>
                                <div class="mt-3 hidden flex-col gap-2 lg:flex" x-show="isCat({{ \Illuminate\Support\Js::from($indices) }})">
                                    @foreach ($ids as $id)
                                        @php($s = $servicesById[$id])
                                        @php($idx = $serviceIndexById[$id])
                                        <button type="button" id="{{ $s['id'] }}" @click.stop="goTo({{ $idx }})"
                                                :class="active === {{ $idx }} ? 'border-agency-sky text-white' : 'border-white/10 text-slate-400 hover:text-slate-200'"
                                                class="border-l-2 py-1 pl-4 text-left text-sm font-medium transition">
                                            {{ $s['title'] }}
                                        </button>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </nav>

                    <div class="min-w-0 flex-1">
                        <div class="flex items-center gap-4">
                            <div class="h-1 flex-1 overflow-hidden rounded-full bg-white/10">
                                <div class="agency-progress-gradient h-full rounded-full" :style="'width: ' + progress + '%'"></div>
                            </div>
                            <span class="shrink-0 font-mono text-sm font-bold text-agency-sky">Next in: <span x-text="remaining"></span>s</span>
                        </div>

                        <div class="mt-8 flex gap-6">
                            <div class="relative min-h-[460px] flex-1 sm:min-h-[380px]">
                                @foreach ($services as $i => $s)
                                    <div x-show="active === {{ $i }}" x-cloak x-transition.opacity.duration.500ms
                                         class="absolute inset-0 flex flex-col gap-8 sm:flex-row sm:items-center">
                                        <div class="sm:w-1/2">
                                            <h3 class="font-agency text-2xl font-black sm:text-3xl">{{ $s['title'] }}</h3>
                                            <p class="mt-4 max-w-md text-slate-300">{{ $s['desc'] }}</p>
                                        </div>
                                        <div class="overflow-hidden rounded-[30px] border-2 border-white/15 bg-white/[0.03] p-3 sm:w-1/2">
                                            <img src="{{ asset('images/agency/home/'.$s['img'].'.webp') }}" alt="{{ $s['title'] }}" class="aspect-video w-full rounded-2xl object-cover" loading="lazy">
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            <div class="hidden w-1 shrink-0 overflow-hidden rounded-full bg-white/10 sm:block">
                                <div class="agency-progress-gradient-v w-full" :style="'height: ' + progress + '%'"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="relative z-10 mt-10 text-center">
                <a href="{{ route('agency.coming-soon', 'guides') }}" class="agency-btn-glass inline-flex rounded-full px-7 py-3 text-xs font-bold uppercase tracking-wide transition hover:-translate-y-0.5">Explore Our Growth Overview</a>
            </div>
        </div>
    </section>

    {{-- Growth Blueprint — real site: 5 themed cards, 4 of which open a
         full "premium modal" with real long-form copy; the 5th links
         straight to the Growth Accelerator. --}}
    <section class="relative bg-white py-20 dark:bg-[#0A1420]"
              x-data="{ scrollTrack(dir) { this.$refs.blueprintTrack.scrollBy({ left: dir * this.$refs.blueprintTrack.clientWidth * 0.8, behavior: 'smooth' }); }, modal: null }"
              @keydown.escape.window="modal = null">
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
                    <article class="group flex w-[82%] shrink-0 snap-start flex-col overflow-hidden rounded-3xl border p-6 transition hover:-translate-y-1 hover:shadow-xl sm:w-[48%] lg:w-[23%]
                        {{ $b['theme'] === 'black' ? 'border-white/10 bg-agency-ink' : 'border-slate-200/70 bg-white dark:border-white/10 dark:bg-white/5' }}">
                        <span class="flex h-12 w-12 items-center justify-center rounded-2xl {{ $b['glow'] }} text-white shadow-lg">
                            <x-icon name="{{ $b['icon'] }}" class="h-6 w-6" />
                        </span>
                        <img src="{{ asset('images/agency/home/'.$b['img'].'.webp') }}" alt="{{ $b['title'] }}" class="mt-5 h-36 w-full rounded-xl object-cover">
                        <h3 class="mt-4 text-lg font-bold {{ $b['theme'] === 'black' ? 'text-white' : 'text-agency-ink dark:text-white' }}">{{ $b['title'] }}</h3>
                        <p class="mt-2 flex-1 text-sm {{ $b['theme'] === 'black' ? 'text-slate-300' : 'text-agency-inkSoft dark:text-slate-400' }}">{{ $b['body'] }}</p>
                        @if (isset($b['modal']))
                            <button type="button" @click="modal = '{{ $b['modal'] }}'"
                                    class="mt-4 inline-flex items-center gap-1 self-start text-xs font-bold text-agency-sky">
                                {{ $b['cta'] }} <x-icon name="arrow-right" class="h-3 w-3 transition group-hover:translate-x-0.5" />
                            </button>
                        @else
                            <a href="{{ $b['href'] }}" class="mt-4 inline-flex items-center gap-1 self-start text-xs font-bold text-agency-sky">
                                {{ $b['cta'] }} <x-icon name="arrow-right" class="h-3 w-3 transition group-hover:translate-x-0.5" />
                            </a>
                        @endif
                    </article>
                @endforeach
            </div>
        </div>

        {{-- Premium modal shell — shared backdrop, content swapped via
             home-growth-modals.blade.php's 4 x-show blocks. --}}
        <div x-show="modal" x-cloak x-transition.opacity
             x-effect="document.body.style.overflow = modal ? 'hidden' : ''"
             class="fixed inset-0 z-[200] flex items-start justify-center overflow-y-auto bg-black/70 p-4 py-10 backdrop-blur-sm sm:p-6" role="dialog" aria-modal="true">
            <div @click="modal = null" class="fixed inset-0"></div>
            <div class="relative z-10 w-full max-w-3xl rounded-3xl bg-white p-6 shadow-2xl dark:bg-[#0A1420] sm:p-10" @click.stop>
                <button type="button" @click="modal = null" aria-label="Close"
                        class="absolute right-4 top-4 flex h-10 w-10 items-center justify-center rounded-full bg-slate-100 text-agency-ink transition hover:bg-slate-200 dark:bg-white/10 dark:text-white dark:hover:bg-white/20">
                    <x-icon name="x" class="h-5 w-5" />
                </button>
                @include('agency.partials.home-growth-modals')
            </div>
        </div>
    </section>
</x-layouts.agency>
