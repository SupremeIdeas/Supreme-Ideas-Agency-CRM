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
    $blueprint = [
        ['img' => 'blueprint-why-fail', 'title' => 'Why Businesses Fail Online', 'cta' => 'Explore Insights', 'href' => route('agency.coming-soon', 'guides')],
        ['img' => 'blueprint-how-it-works', 'title' => 'How Integrated Growth Works', 'cta' => 'View Framework', 'href' => route('agency.on-demand')],
        ['img' => 'blueprint-revenue-growth', 'title' => 'Revenue & Conversion Growth', 'cta' => 'See Results', 'href' => route('agency.our-work')],
        ['img' => 'blueprint-real-transformation', 'title' => 'Real Transformation', 'cta' => 'Discover Impact', 'href' => route('agency.growth-accelerator')],
        ['img' => 'blueprint-accelerator', 'title' => 'Growth Accelerator', 'cta' => 'Apply Now', 'href' => route('agency.growth-accelerator')],
    ];
@endphp
<x-layouts.agency description="Build your brand. Be seen. Be understood. Be chosen. Supreme Ideas Agency builds the structure that powers business growth.">

    {{-- Hero --}}
    <section class="relative overflow-hidden bg-navy text-white">
        <div class="mx-auto grid max-w-7xl items-center gap-10 px-4 py-20 sm:px-6 lg:grid-cols-2 lg:py-28">
            <div>
                <span class="inline-flex rounded-full bg-white/10 px-4 py-1.5 text-xs font-bold uppercase tracking-wider text-accent">Build Your Brand</span>
                <h1 class="mt-5 text-4xl font-black leading-tight sm:text-5xl">Be Seen. Be Understood. Be Chosen.</h1>
                <p class="mt-4 text-lg font-semibold text-slate-200">Your Brand Isn't Weak — It's Not Translating.</p>
                <p class="mt-4 max-w-lg text-slate-400">Most businesses don't lose customers because their product is weak. They lose them because their website, brand and marketing never add up to one clear story — so visitors leave confused instead of convinced. We fix that in under 72 hours of strategic transformation.</p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ route('agency.coming-soon', 'guides') }}" class="rounded-full border border-white/20 px-6 py-3 text-sm font-bold text-white transition hover:border-white/40">Growth Overview</a>
                    <a href="{{ route('agency.growth-accelerator') }}" class="rounded-full bg-accent px-6 py-3 text-sm font-bold text-navy transition hover:brightness-110">Apply Now</a>
                </div>
            </div>
            <img src="{{ asset('images/agency/home/hero-72-hours.webp') }}" alt="72 Hours of Strategic Transformation" class="w-full rounded-2xl">
        </div>
    </section>

    {{-- Interstitial --}}
    <section class="bg-white py-16 dark:bg-[#0A1420]">
        <div class="mx-auto max-w-4xl px-4 text-center sm:px-6">
            <h2 class="text-2xl font-bold text-slate-900 dark:text-white sm:text-3xl">This might look familiar… two different struggles… same problem underneath. Now watch what changes.</h2>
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

    {{-- Services intro + grid --}}
    <section id="services" class="scroll-mt-20 bg-white py-20 dark:bg-[#0A1420]">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
            <div class="mx-auto max-w-2xl text-center">
                <h2 class="text-3xl font-bold text-slate-900 dark:text-white">Websites Are Just the Surface. We Build What Actually Grows the Business.</h2>
                <p class="mt-4 text-slate-500 dark:text-slate-400">Everything we design is built around one goal — turning attention into revenue. Website, branding and marketing aren't separate projects here; they're one connected system.</p>
            </div>
            <div class="mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($services as $s)
                    <div id="{{ $s['id'] }}" class="scroll-mt-24 overflow-hidden rounded-2xl border border-slate-200/70 bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-lg dark:border-white/10 dark:bg-white/5">
                        <img src="{{ asset('images/agency/home/'.$s['img'].'.webp') }}" alt="{{ $s['title'] }}" class="h-36 w-full object-cover">
                        <div class="p-4">
                            <h3 class="text-sm font-bold text-slate-900 dark:text-white">{{ $s['title'] }}</h3>
                            <p class="mt-1.5 text-xs text-slate-500 dark:text-slate-400">{{ $s['desc'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="mt-10 text-center">
                <a href="{{ route('agency.coming-soon', 'guides') }}" class="inline-flex items-center gap-2 rounded-full bg-primary px-7 py-3.5 text-sm font-bold text-white transition hover:bg-primary-dark">Explore Our Growth Overview <x-icon name="arrow-right" class="h-4 w-4" /></a>
            </div>
        </div>
    </section>

    {{-- Growth Blueprint --}}
    <section class="bg-slate-50 py-20 dark:bg-white/5">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
            <div class="mx-auto max-w-2xl text-center">
                <h2 class="text-3xl font-bold text-slate-900 dark:text-white">The Growth Blueprint</h2>
                <p class="mt-3 text-slate-500 dark:text-slate-400">Explore how our integrated systems drive real results.</p>
            </div>
            <div class="mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-5">
                @foreach ($blueprint as $b)
                    <a href="{{ $b['href'] }}" class="group overflow-hidden rounded-2xl border border-slate-200/70 bg-white transition hover:-translate-y-1 hover:shadow-lg dark:border-white/10 dark:bg-[#0A1420]">
                        <img src="{{ asset('images/agency/home/'.$b['img'].'.webp') }}" alt="{{ $b['title'] }}" class="h-28 w-full object-cover">
                        <div class="p-4">
                            <h3 class="text-sm font-bold text-slate-900 dark:text-white">{{ $b['title'] }}</h3>
                            <span class="mt-2 inline-flex items-center gap-1 text-xs font-bold text-primary">{{ $b['cta'] }} <x-icon name="arrow-right" class="h-3 w-3 transition group-hover:translate-x-0.5" /></span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Founder / mission --}}
    <section class="bg-white py-20 dark:bg-[#0A1420]">
        <div class="mx-auto max-w-3xl px-4 text-center sm:px-6">
            <h2 class="text-2xl font-bold text-slate-900 dark:text-white sm:text-3xl">Welcome to the Future with Supreme Ideas Agency!</h2>
            <p class="mt-4 text-slate-500 dark:text-slate-400">We help founders and established businesses turn a confusing online presence into one clear, connected system — brand, website and marketing working together instead of fighting each other. That's digital transformation that actually shows up in revenue.</p>
        </div>
    </section>

    {{-- Start A Project banner --}}
    <section class="bg-navy py-16">
        <div class="mx-auto max-w-5xl px-4 text-center sm:px-6">
            <img src="{{ asset('images/agency/home/start-a-project-banner.webp') }}" alt="Start A Project" class="mx-auto rounded-2xl shadow-2xl">
            <a href="{{ route('agency.talk-to-us') }}" class="mt-8 inline-flex items-center gap-2 rounded-full bg-accent px-8 py-4 text-sm font-bold text-navy transition hover:brightness-110">Start A Project <x-icon name="arrow-right" class="h-4 w-4" /></a>
        </div>
    </section>
</x-layouts.agency>
