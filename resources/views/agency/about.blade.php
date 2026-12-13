@php
    $logos = ['logo-essential-farm' => 'Essential Farm', 'logo-meshtom' => 'Meshtom', 'logo-ndundu' => 'Ndundu', 'logo-sparkin' => 'Sparkin', 'logo-anaconder' => 'Anaconder'];
    $principles = [
        ['title' => 'Brutally Honest', 'desc' => "We tell clients what their brand needs to hear, not what's easy to say."],
        ['title' => 'Restlessly Sharp', 'desc' => 'Every deliverable gets pushed until it earns its place, not just fills a slot.'],
        ['title' => 'We Actually Care', 'desc' => "A client's growth is treated like our own — because their win is ours too."],
    ];
    $audience = [
        ['img' => 'audience-founders', 'title' => 'Founders & Startups', 'desc' => 'Early-stage teams who need a credible brand and system fast.'],
        ['img' => 'audience-established', 'title' => "Businesses Who Aren't Done", 'desc' => 'Established operators ready to rebuild what no longer converts.'],
        ['img' => 'audience-nonprofits', 'title' => 'Non-Profits That Give a Damn', 'desc' => 'Mission-driven organisations that need their story told well.'],
    ];
    $industries = ['Healthcare & Wellness', 'Agriculture & Food', 'Printing & Manufacturing', 'E-Commerce', 'Fitness & Lifestyle', 'Luxury & Retail', 'Non-Profits & Charities', 'Professional Services'];
    $process = [
        ['img' => 'process-01-discovery', 'title' => 'Discovery'], ['img' => 'process-02-deep-dive', 'title' => 'Deep Dive'],
        ['img' => 'process-03-strategy', 'title' => 'Strategy'], ['img' => 'process-04-execution', 'title' => 'Execution'],
        ['img' => 'process-05-launch', 'title' => 'Launch'], ['img' => 'process-06-measure', 'title' => 'Measure & Improve'],
    ];
    $culture = [
        ['img' => 'culture-be-an-adult', 'title' => 'Be a Damn Adult'],
        ['img' => 'culture-creativity', 'title' => 'Creativity is the Business'],
        ['img' => 'culture-celebrate-wins', 'title' => 'We Celebrate Every Win'],
    ];
    $countries = ['United Kingdom', 'United States', 'Canada', 'Australia', 'Germany', 'United Arab Emirates', 'Nigeria (home base)'];
    $subNav = [
        ['label' => 'Our Story', 'href' => '#story'],
        ['label' => 'Principles', 'href' => '#principles'],
        ['label' => 'Our Process', 'href' => '#process'],
        ['label' => 'Culture', 'href' => '#culture'],
        ['label' => 'Global Reach', 'href' => '#global'],
    ];
@endphp
<x-layouts.agency title="About Us" description="Supreme Ideas Agency — Est. 2019. A global creative agency founded in Onitsha, focused on clarity and growth." :sub-nav="$subNav">

    <section class="bg-agency-ink py-20 text-white">
        <div class="mx-auto max-w-6xl px-4 sm:px-6">
            <span class="inline-flex rounded-full bg-white px-4 py-1.5 text-xs font-bold uppercase tracking-wider text-agency-ink">{{ \App\Support\AgencyContent::get('about.hero.eyebrow') }}</span>
            <h1 class="font-agency mt-5 max-w-2xl text-4xl font-black leading-tight sm:text-5xl">{{ \App\Support\AgencyContent::get('about.hero.title') }}</h1>
            <p class="mt-4 max-w-xl text-slate-300">{{ \App\Support\AgencyContent::get('about.hero.body') }}</p>
            <div class="mt-8 grid max-w-xl grid-cols-4 gap-4 text-center">
                <div><p class="agency-gradient-text text-2xl font-black">{{ \App\Support\AgencyContent::get('about.hero.stat1_value') }}</p><p class="text-xs text-slate-400">{{ \App\Support\AgencyContent::get('about.hero.stat1_label') }}</p></div>
                <div><p class="agency-gradient-text text-2xl font-black">{{ \App\Support\AgencyContent::get('about.hero.stat2_value') }}</p><p class="text-xs text-slate-400">{{ \App\Support\AgencyContent::get('about.hero.stat2_label') }}</p></div>
                <div><p class="agency-gradient-text text-2xl font-black">{{ \App\Support\AgencyContent::get('about.hero.stat3_value') }}</p><p class="text-xs text-slate-400">{{ \App\Support\AgencyContent::get('about.hero.stat3_label') }}</p></div>
                <div><p class="agency-gradient-text text-2xl font-black">{{ \App\Support\AgencyContent::get('about.hero.stat4_value') }}</p><p class="text-xs text-slate-400">{{ \App\Support\AgencyContent::get('about.hero.stat4_label') }}</p></div>
            </div>
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ route('agency.talk-to-us') }}" class="agency-btn-glow rounded-full px-6 py-3 text-sm font-bold transition hover:-translate-y-0.5">{{ \App\Support\AgencyContent::get('about.hero.cta_primary_label') }}</a>
                <a href="{{ route('agency.our-work') }}" class="rounded-full border border-white/20 px-6 py-3 text-sm font-bold text-white transition hover:border-white/40">{{ \App\Support\AgencyContent::get('about.hero.cta_secondary_label') }}</a>
            </div>
        </div>
    </section>

    <section class="overflow-hidden border-y border-slate-200/70 bg-slate-50 py-10 dark:border-white/10 dark:bg-white/5">
        <p class="mb-5 text-center text-xs font-bold uppercase tracking-wider text-slate-400">Trusted by brands across industries</p>
        <div class="flex flex-wrap items-center justify-center gap-10 px-4 grayscale">
            @foreach ($logos as $file => $name)
                <img src="{{ asset('images/agency/about/'.$file.'.webp') }}" alt="{{ $name }}" class="h-7 w-auto opacity-70">
            @endforeach
        </div>
    </section>

    <section class="bg-white py-16 dark:bg-[#0A1420]">
        <div class="mx-auto max-w-3xl px-4 text-center sm:px-6">
            <h2 class="text-2xl font-bold text-slate-900 dark:text-white sm:text-3xl">What we stand for.</h2>
            <p class="mt-4 text-slate-500 dark:text-slate-400">A humble work ethic, real integrity, and results — built for smaller businesses going up against much bigger budgets.</p>
        </div>
    </section>

    <section id="story" class="scroll-mt-28 bg-slate-50 py-16 dark:bg-white/5">
        <div class="mx-auto grid max-w-5xl gap-10 px-4 sm:px-6 md:grid-cols-2 md:items-center">
            <div>
                <h2 class="text-2xl font-bold text-slate-900 dark:text-white">Built from a belief that clarity wins.</h2>
                <p class="mt-4 text-slate-500 dark:text-slate-400">Supreme Ideas started as a one-person operation in Onitsha. The belief hasn't changed since: a business that communicates clearly outperforms one with a bigger budget and a confusing story.</p>
                <span class="mt-4 inline-flex items-center gap-2 rounded-full bg-agency-ink px-4 py-1.5 text-xs font-bold text-white dark:bg-white dark:text-agency-ink">● Actively working — Onitsha · London · Global</span>
            </div>
            <img src="{{ asset('images/agency/about/hero-team-1.webp') }}" alt="Supreme Ideas Agency team" class="rounded-2xl">
        </div>
    </section>

    <section id="principles" class="scroll-mt-28 bg-white py-16 dark:bg-[#0A1420]">
        <div class="mx-auto max-w-5xl px-4 sm:px-6">
            <h2 class="text-center text-2xl font-bold text-slate-900 dark:text-white">The no-bullshit code.</h2>
            <div class="mt-10 grid gap-6 sm:grid-cols-3">
                @foreach ($principles as $p)
                    <div class="rounded-2xl border border-slate-200/70 bg-white p-6 dark:border-white/10 dark:bg-white/5">
                        <h3 class="font-bold text-slate-900 dark:text-white">{{ $p['title'] }}</h3>
                        <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">{{ $p['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="bg-slate-50 py-16 dark:bg-white/5">
        <div class="mx-auto max-w-6xl px-4 sm:px-6">
            <h2 class="text-center text-2xl font-bold text-slate-900 dark:text-white">We're not for everyone.</h2>
            <div class="mt-10 grid gap-6 sm:grid-cols-3">
                @foreach ($audience as $a)
                    <div class="overflow-hidden rounded-2xl border border-slate-200/70 bg-white dark:border-white/10 dark:bg-[#0A1420]">
                        <img src="{{ asset('images/agency/about/'.$a['img'].'.webp') }}" alt="{{ $a['title'] }}" class="h-40 w-full object-cover">
                        <div class="p-5"><h3 class="font-bold text-slate-900 dark:text-white">{{ $a['title'] }}</h3><p class="mt-1 text-sm text-slate-500 dark:text-slate-400">{{ $a['desc'] }}</p></div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="bg-white py-16 dark:bg-[#0A1420]">
        <div class="mx-auto max-w-4xl px-4 sm:px-6">
            <h2 class="text-center text-2xl font-bold text-slate-900 dark:text-white">We don't pick favourites.</h2>
            <div class="mt-10 grid grid-cols-2 gap-4 sm:grid-cols-4">
                @foreach ($industries as $i => $name)
                    <div class="rounded-xl border border-slate-200/70 p-4 text-sm font-semibold text-slate-700 dark:border-white/10 dark:text-slate-300"><span class="text-agency-sky">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span> {{ $name }}</div>
                @endforeach
            </div>
        </div>
    </section>

    <section id="process" class="scroll-mt-28 bg-slate-50 py-16 dark:bg-white/5">
        <div class="mx-auto max-w-6xl px-4 sm:px-6">
            <div class="flex flex-wrap items-end justify-between gap-3">
                <h2 class="text-2xl font-bold text-slate-900 dark:text-white">Six phases. Zero exceptions.</h2>
                <a href="{{ route('agency.coming-soon', 'guides') }}" class="text-sm font-bold text-agency-sky">See full details →</a>
            </div>
            <div class="mt-10 grid gap-5 sm:grid-cols-3 lg:grid-cols-6">
                @foreach ($process as $i => $p)
                    <div class="overflow-hidden rounded-2xl border border-slate-200/70 bg-white dark:border-white/10 dark:bg-[#0A1420]">
                        <img src="{{ asset('images/agency/about/'.$p['img'].'.webp') }}" alt="{{ $p['title'] }}" class="h-24 w-full object-cover">
                        <div class="p-3"><p class="text-xs font-bold text-agency-sky">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</p><p class="text-sm font-bold text-slate-900 dark:text-white">{{ $p['title'] }}</p></div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="bg-white py-20 dark:bg-[#0A1420]">
        <div class="mx-auto grid max-w-4xl gap-10 px-4 sm:px-6 md:grid-cols-[220px_1fr] md:items-center">
            <img src="{{ asset('images/agency/about/ceo-frank-charles.webp') }}" alt="Frank Charles Ebubedike — CEO of Supreme Ideas Agency" class="rounded-2xl">
            <div>
                <h2 class="text-2xl font-bold text-slate-900 dark:text-white">Frank Charles Ebubedike</h2>
                <p class="text-sm font-semibold text-agency-sky">Founder &amp; Chief Executive Officer</p>
                <blockquote class="mt-4 border-l-4 border-agency-sky pl-4 italic text-slate-600 dark:text-slate-300">"The most powerful force in business is not a clever tactic — it is a genuine connection."</blockquote>
                <p class="mt-4 text-sm font-bold text-slate-400">7+ Years Building Brands</p>
            </div>
        </div>
    </section>

    <section id="culture" class="scroll-mt-28 bg-slate-50 py-16 dark:bg-white/5">
        <div class="mx-auto max-w-5xl px-4 sm:px-6">
            <h2 class="text-center text-2xl font-bold text-slate-900 dark:text-white">Life at Supreme Ideas.</h2>
            <div class="mt-10 grid gap-6 sm:grid-cols-3">
                @foreach ($culture as $c)
                    <div class="overflow-hidden rounded-2xl border border-slate-200/70 bg-white dark:border-white/10 dark:bg-[#0A1420]">
                        <img src="{{ asset('images/agency/about/'.$c['img'].'.webp') }}" alt="{{ $c['title'] }}" class="h-56 w-full object-cover">
                        <p class="p-4 text-center font-bold text-slate-900 dark:text-white">{{ $c['title'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section id="global" class="scroll-mt-28 bg-white py-16 dark:bg-[#0A1420]">
        <div class="mx-auto max-w-5xl px-4 text-center sm:px-6">
            <h2 class="text-2xl font-bold text-slate-900 dark:text-white">We're not just local. We're everywhere.</h2>
            <img src="{{ asset('images/agency/about/global-footprint-map.webp') }}" alt="Global presence map" class="mx-auto mt-6 max-w-2xl">
            <div class="mt-4 flex flex-wrap justify-center gap-2 text-sm">
                @foreach ($countries as $c)<span class="rounded-full bg-agency-ink px-3 py-1 font-semibold text-white dark:bg-white dark:text-agency-ink">{{ $c }}</span>@endforeach
            </div>
            <a href="{{ route('agency.talk-to-us') }}" class="agency-btn-glow mt-6 inline-flex rounded-full px-6 py-3 text-sm font-bold transition hover:-translate-y-0.5">Work with us</a>
        </div>
    </section>

    <section class="bg-agency-ink py-16 text-center text-white">
        <div class="mx-auto max-w-2xl px-4 sm:px-6">
            <h2 class="text-3xl font-bold">Ready to begin.</h2>
            <p class="mt-3 text-slate-300">Your brand deserves better than average.</p>
            <div class="mt-6 flex flex-wrap justify-center gap-3">
                <a href="{{ route('agency.growth-accelerator') }}" class="agency-btn-glow rounded-full px-6 py-3 text-sm font-bold transition hover:-translate-y-0.5">Apply for the Accelerator</a>
                <a href="{{ route('agency.talk-to-us') }}" class="rounded-full border border-white/20 px-6 py-3 text-sm font-bold text-white transition hover:border-white/40">Just talk to us</a>
            </div>
        </div>
    </section>
</x-layouts.agency>
