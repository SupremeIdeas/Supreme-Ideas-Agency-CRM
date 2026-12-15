@php
    $logos = ['logo-sparkin' => 'Sparkin', 'logo-flip-kodes' => 'Flip Kodes', 'logo-essential-farm' => 'Essential Farm', 'logo-destiny-furniture' => 'Destiny Furniture', 'logo-ndundu' => 'Ndundu', 'logo-goodness' => 'Goodness', 'logo-anaconder' => 'Anaconder', 'logo-2warrior-hub' => '2Warrior Hub'];
    $onDemandPlans = \App\Models\ServicePlan::whereHas('agencyService', fn ($q) => $q->where('slug', 'on-demand'))->active()->ordered()->get();
    $toolkit = [
        'Design' => ['Social Media Assets', 'Marketing Collateral', 'Slide Decks & Presentations', 'Digital Ads & Banners', '...and more'],
        'Development' => ['Website Updates & Fixes', 'New Landing Page Builds', 'Technical SEO Audits', 'Speed Tuning', '...and more'],
        'Content' => ['Blog Posts & Articles', 'Website Copywriting', 'Email Newsletters', 'Keyword Strategy', '...and more'],
    ];
    $faqs = [
        ["What exactly is 'capacity'? How much work can I actually get done in a month?", 'Capacity is the realistic amount of design, dev and content work our team can complete for you each month on your plan — scoped during onboarding so expectations match reality.'],
        ['What is your typical turnaround time?', 'Most individual requests move in a few business days; larger builds are scheduled into the month\'s capacity up front.'],
        ['Can I pause or cancel my subscription?', 'Yes — On Demand is a monthly partnership, not a locked-in contract.'],
        ['Who are the people actually doing the work? Are they random freelancers?', 'A dedicated, vetted Supreme Ideas team — the same people across your engagement, not a rotating freelancer pool.'],
        ['What if I need unlimited revisions?', 'Revisions are built into each request; we iterate until it is right within your plan\'s capacity.'],
        ["What happens if I don't use up all my capacity this month?", "Unused capacity doesn't roll over — plans are sized to what most clients actually use each month."],
    ];
@endphp
<x-layouts.agency title="On Demand" description="Your creative partner, on demand. An integrated team of designers, developers and storytellers.">

    <section class="bg-agency-ink py-20 text-white">
        <div class="mx-auto grid max-w-6xl items-center gap-10 px-4 sm:px-6 lg:grid-cols-2">
            <div>
                <h1 class="text-4xl font-black leading-tight sm:text-5xl">{{ \App\Support\AgencyContent::get('on_demand.hero.title') }}</h1>
                <p class="mt-4 text-slate-300">{{ \App\Support\AgencyContent::get('on_demand.hero.body') }}</p>
            </div>
            <img src="{{ asset('images/agency/on-demand/hero-integration.webp') }}" alt="Integration not isolation" class="rounded-2xl">
        </div>
    </section>

    <section class="overflow-hidden border-y border-slate-200/70 bg-slate-50 py-10 dark:border-white/10 dark:bg-white/5">
        <p class="mb-5 text-center text-xs font-bold uppercase tracking-wider text-slate-400">Transformed Businesses</p>
        <div class="flex flex-wrap items-center justify-center gap-10 px-4 grayscale">
            @foreach ($logos as $file => $name)
                <img src="{{ asset('images/agency/on-demand/'.$file.'.webp') }}" alt="{{ $name }}" class="h-7 w-auto opacity-70">
            @endforeach
        </div>
    </section>

    <section class="bg-white py-16 dark:bg-[#0A1420]">
        <div class="mx-auto max-w-3xl px-4 text-center sm:px-6">
            <h2 class="text-2xl font-bold text-slate-900 dark:text-white sm:text-3xl">We Don't Just Work For You. We Work With You.</h2>
            <div class="mt-6 grid gap-4 text-left sm:grid-cols-3">
                <p class="rounded-xl bg-slate-50 p-4 text-sm text-slate-600 dark:bg-white/5 dark:text-slate-300">Years of cross-industry experience behind every brief.</p>
                <p class="rounded-xl bg-slate-50 p-4 text-sm text-slate-600 dark:bg-white/5 dark:text-slate-300">Flexible capacity that flexes with what you need that month.</p>
                <p class="rounded-xl bg-slate-50 p-4 text-sm text-slate-600 dark:bg-white/5 dark:text-slate-300">Brand integrity held consistently across every deliverable.</p>
            </div>
        </div>
    </section>

    <section class="bg-slate-50 py-16 dark:bg-white/5">
        <div class="mx-auto max-w-5xl px-4 sm:px-6">
            <h2 class="text-center text-2xl font-bold text-slate-900 dark:text-white">Any Agency Can Sell You Hours. You Partner With Us For The Way We Think.</h2>
            <div class="mt-10 grid gap-6 sm:grid-cols-2">
                @foreach (['An Extension, Not An Outsourcer', 'One Team, Many Talents', 'Radical Transparency', 'Integration, Not Isolation'] as $h)
                    <div class="rounded-xl border border-slate-200/70 p-5 dark:border-white/10"><h3 class="font-bold text-slate-900 dark:text-white">{{ $h }}</h3></div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="bg-white py-16 dark:bg-[#0A1420]">
        <div class="mx-auto max-w-5xl px-4 sm:px-6">
            <h2 class="text-center text-2xl font-bold text-slate-900 dark:text-white">A Plan To Fit Your Ambition.</h2>
            <div class="mt-10 grid gap-6 sm:grid-cols-3">
                @foreach ($onDemandPlans as $plan)
                    <div class="relative rounded-2xl border border-slate-200/70 p-6 text-center dark:border-white/10" x-data="{ loading: false }">
                        @if ($plan->badge)
                            <x-nx.pill variant="gold" class="absolute -top-3 left-1/2 -translate-x-1/2">{{ $plan->badge }}</x-nx.pill>
                        @endif
                        <h3 class="font-bold text-slate-900 dark:text-white">{{ $plan->name }}</h3>
                        <p class="mt-2 text-3xl font-black text-agency-sky">£{{ number_format((float) $plan->price, 0) }}<span class="text-base font-bold">/mo</span></p>
                        @if ($plan->description)
                            <x-nx.pill class="mt-2">{{ $plan->description }}</x-nx.pill>
                        @endif
                        @auth
                            <form method="POST" action="{{ route('agency.subscriptions.checkout', ['plan' => $plan->id, 'gateway' => 'stripe']) }}" @submit="loading = true">
                                @csrf
                                <button type="submit" :disabled="loading" class="agency-btn-glow mt-5 flex w-full items-center justify-center gap-2 rounded-full py-2.5 text-sm font-bold transition hover:-translate-y-0.5 disabled:pointer-events-none disabled:opacity-60">
                                    <svg x-show="loading" x-cloak class="h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 0 1 8-8V0C5.37 0 0 5.37 0 12h4Z"/></svg>
                                    <span x-show="!loading">Subscribe</span>
                                    <span x-show="loading" x-cloak>Redirecting…</span>
                                </button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="agency-btn-glow mt-5 block rounded-full py-2.5 text-sm font-bold transition hover:-translate-y-0.5">Sign in to subscribe</a>
                        @endauth
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="bg-slate-50 py-16 dark:bg-white/5">
        <div class="mx-auto max-w-5xl px-4 sm:px-6">
            <h2 class="text-center text-2xl font-bold text-slate-900 dark:text-white">One Team, Many Talents.</h2>
            <div class="mt-10 grid gap-8 sm:grid-cols-3">
                @foreach ($toolkit as $col => $items)
                    <div>
                        <h3 class="font-bold text-agency-sky">{{ $col }}</h3>
                        <ul class="mt-3 space-y-2 text-sm text-slate-600 dark:text-slate-300">
                            @foreach ($items as $i)<li>{{ $i }}</li>@endforeach
                        </ul>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="bg-agency-ink py-16 text-center text-white">
        <h2 class="text-2xl font-bold">Let's Make Your Work Beautiful.</h2>
        <a href="{{ route('agency.talk-to-us') }}" class="agency-btn-glow mt-6 inline-flex rounded-full px-7 py-3.5 text-sm font-bold transition hover:-translate-y-0.5">Explore Partnership</a>
    </section>

    <section class="bg-white py-16 dark:bg-[#0A1420]">
        <div class="mx-auto max-w-3xl px-4 sm:px-6">
            <h2 class="text-center text-2xl font-bold text-slate-900 dark:text-white">Got Questions? We've Got Answers!</h2>
            <div class="mt-8 divide-y divide-slate-200/70 dark:divide-white/10" x-data="{ openFaq: null }">
                @foreach ($faqs as $i => $f)
                    <div class="py-4">
                        <button type="button" class="flex w-full items-center justify-between text-left font-semibold text-slate-800 dark:text-slate-100" @click="openFaq = openFaq === {{ $i }} ? null : {{ $i }}">
                            {{ $f[0] }}
                            <x-icon name="chevron-right" class="h-4 w-4 shrink-0 transition" x-bind:class="openFaq === {{ $i }} && 'rotate-90'" />
                        </button>
                        <p class="mt-2 text-sm text-slate-500 dark:text-slate-400" x-show="openFaq === {{ $i }}" x-cloak>{{ $f[1] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="bg-slate-50 py-16 dark:bg-white/5">
        <div class="mx-auto max-w-3xl px-4 text-center sm:px-6">
            <h2 class="text-2xl font-bold text-slate-900 dark:text-white">Ready to Transform Your Brand?</h2>
            <ul class="mx-auto mt-5 flex max-w-md flex-col gap-2 text-left text-sm text-slate-500 dark:text-slate-400">
                <li class="flex items-center gap-2"><x-icon name="check-circle" class="h-4 w-4 text-agency-sky" /> Real-time project tracking</li>
                <li class="flex items-center gap-2"><x-icon name="check-circle" class="h-4 w-4 text-agency-sky" /> Personalized dashboard access</li>
                <li class="flex items-center gap-2"><x-icon name="check-circle" class="h-4 w-4 text-agency-sky" /> Full transparency &amp; collaboration</li>
            </ul>
            <a href="{{ route('agency.talk-to-us') }}" class="agency-btn-glow mt-6 inline-flex rounded-full px-7 py-3.5 text-sm font-bold transition hover:-translate-y-0.5">Start A Project</a>
        </div>
    </section>
</x-layouts.agency>
