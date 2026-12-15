@php
    // Literal Tailwind class strings only live here (never in
    // App\Support\AgencyServices) because app/**/*.php is not in
    // tailwind.config.js's content globs — a class string stored there would
    // silently never compile. See AgencyServices' class docblock.
    //
    // Per-service accent cycles through the real Supreme Ideas Agency 5-colour
    // system (owner correction, 2026-12-13 — see resources/css/agency-brand.css)
    // instead of Tailwind's generic palette. "pill" is a SOLID fill (PILL RULE,
    // CLAUDE.md) — never a tinted/translucent one.
    $accent = match ($slug) {
        'web-design' => ['icon' => 'code', 'pill' => 'bg-agency-sky text-white', 'blur1' => 'bg-agency-sky/20', 'blur2' => 'bg-agency-blue/10', 'text' => 'text-agency-sky'],
        'authentic-branding' => ['icon' => 'palette', 'pill' => 'bg-agency-red text-white', 'blur1' => 'bg-agency-red/20', 'blur2' => 'bg-agency-yellow/10', 'text' => 'text-agency-red'],
        'digital-marketing' => ['icon' => 'trending-up', 'pill' => 'bg-agency-blue text-white', 'blur1' => 'bg-agency-blue/20', 'blur2' => 'bg-agency-sky/10', 'text' => 'text-agency-blue'],
        'social-media-management' => ['icon' => 'smartphone', 'pill' => 'bg-agency-green text-white', 'blur1' => 'bg-agency-green/20', 'blur2' => 'bg-agency-sky/10', 'text' => 'text-agency-green'],
        'content-creation' => ['icon' => 'file-text', 'pill' => 'bg-agency-yellow text-agency-ink', 'blur1' => 'bg-agency-yellow/20', 'blur2' => 'bg-agency-red/10', 'text' => 'text-agency-blue'],
        'video-creation' => ['icon' => 'film', 'pill' => 'bg-agency-red text-white', 'blur1' => 'bg-agency-red/20', 'blur2' => 'bg-agency-blue/10', 'text' => 'text-agency-red'],
        'business-planning' => ['icon' => 'compass', 'pill' => 'bg-agency-green text-white', 'blur1' => 'bg-agency-green/20', 'blur2' => 'bg-agency-yellow/10', 'text' => 'text-agency-green'],
        'ai-integration' => ['icon' => 'sparkles', 'pill' => 'bg-agency-blue text-white', 'blur1' => 'bg-agency-blue/20', 'blur2' => 'bg-agency-red/10', 'text' => 'text-agency-blue'],
        'managed-website-hosting' => ['icon' => 'shield-check', 'pill' => 'bg-agency-sky text-white', 'blur1' => 'bg-agency-sky/20', 'blur2' => 'bg-agency-green/10', 'text' => 'text-agency-sky'],
        'growth-overview' => ['icon' => 'layers', 'pill' => 'bg-agency-yellow text-agency-ink', 'blur1' => 'bg-agency-yellow/20', 'blur2' => 'bg-agency-sky/10', 'text' => 'text-agency-blue'],
        default => ['icon' => 'star', 'pill' => 'bg-agency-yellow text-agency-ink', 'blur1' => 'bg-agency-yellow/20', 'blur2' => 'bg-agency-sky/10', 'text' => 'text-agency-blue'],
    };

    $relatedCases = \App\Models\Portfolio::published()
        ->when(! empty($service['portfolio_tags'] ?? []), function ($q) use ($service) {
            $q->where(function ($q2) use ($service) {
                foreach ($service['portfolio_tags'] as $tag) {
                    $q2->orWhereJsonContains('tags', $tag);
                }
            });
        })
        ->ordered()->limit(3)->get();
@endphp
<x-layouts.agency :title="$service['nav_title']" :description="$service['subtitle']">

    {{-- Hero --}}
    <section class="relative overflow-hidden bg-agency-ink py-20 text-white">
        <div class="pointer-events-none absolute -top-24 right-0 h-96 w-96 rounded-full {{ $accent['blur1'] }} blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-32 left-10 h-96 w-96 rounded-full {{ $accent['blur2'] }} blur-3xl"></div>
        <div class="relative mx-auto max-w-4xl px-4 text-center sm:px-6">
            <span class="inline-flex items-center gap-2 rounded-full px-4 py-1.5 text-xs font-bold uppercase tracking-wider {{ $accent['pill'] }}">
                <x-icon :name="$accent['icon']" class="h-3.5 w-3.5" /> {{ $service['eyebrow'] }}
            </span>
            <h1 class="mt-5 text-4xl font-black leading-tight sm:text-6xl">{{ $service['title'] }}</h1>
            <p class="mx-auto mt-5 max-w-2xl text-slate-300">{{ $service['subtitle'] }}</p>
            <div class="mt-8 flex flex-wrap justify-center gap-3">
                <a href="{{ route('agency.talk-to-us') }}" class="agency-btn-glow rounded-full px-7 py-3.5 text-sm font-bold transition hover:-translate-y-0.5">Talk To Us</a>
                <a href="{{ route('agency.our-work') }}" class="rounded-full border border-white/20 px-7 py-3.5 text-sm font-bold text-white transition hover:border-white/40">See Our Work</a>
            </div>
        </div>
    </section>

    {{-- Manifesto --}}
    <section class="bg-white py-16 dark:bg-[#0A1420]">
        <div class="mx-auto grid max-w-5xl gap-10 px-4 sm:px-6 lg:grid-cols-2">
            <h2 class="text-3xl font-black leading-tight text-slate-900 dark:text-white sm:text-4xl">
                {{ $service['manifesto_lead'] }} <span class="{{ $accent['text'] }}">{{ $service['manifesto_accent'] }}</span>
            </h2>
            <div class="space-y-4">
                @foreach ($service['manifesto_body'] as $p)
                    <p class="text-slate-500 dark:text-slate-400">{{ $p }}</p>
                @endforeach
                @if (! empty($service['manifesto_highlight']))
                    <div class="rounded-2xl border border-slate-200/70 bg-slate-50 p-5 text-sm font-semibold text-slate-700 dark:border-white/10 dark:bg-white/5 dark:text-slate-200">
                        {{ $service['manifesto_highlight'] }}
                    </div>
                @endif
            </div>
        </div>
    </section>

    {{-- Problem / solution --}}
    <section class="bg-slate-50 py-16 dark:bg-white/5">
        <div class="mx-auto grid max-w-5xl gap-10 px-4 sm:px-6 lg:grid-cols-2">
            <h2 class="text-2xl font-bold text-slate-900 dark:text-white sm:text-3xl">{{ $service['problem_title'] }}</h2>
            <div class="space-y-4">
                <p class="text-slate-500 dark:text-slate-400">{{ $service['problem_body'] }}</p>
                <div class="rounded-2xl bg-agency-ink p-5 text-sm font-semibold text-white">{{ $service['solution_body'] }}</div>
            </div>
        </div>
    </section>

    {{-- Differentiator --}}
    @if (! empty($service['differentiator']))
        @php($d = $service['differentiator'])
        <section class="bg-white py-16 dark:bg-[#0A1420]">
            <div class="mx-auto max-w-6xl px-4 sm:px-6">
                <h2 class="text-center text-2xl font-bold text-slate-900 dark:text-white sm:text-3xl">{{ $d['title'] }}</h2>

                @if ($d['type'] === 'cards')
                    <div class="mt-10 grid gap-5 sm:grid-cols-2">
                        @foreach ($d['items'] as $item)
                            <div class="rounded-2xl border border-slate-200/70 p-6 dark:border-white/10">
                                <h3 class="text-lg font-bold text-slate-900 dark:text-white">{{ $item['title'] }} <span class="{{ $accent['text'] }} italic">{{ $item['sub'] }}</span></h3>
                                <p class="mt-3 text-sm text-slate-500 dark:text-slate-400">{{ $item['body'] }}</p>
                                <span class="mt-4 inline-block border-b-2 border-dotted {{ $accent['text'] }} text-xs font-bold">{{ $item['tag'] }}</span>
                            </div>
                        @endforeach
                    </div>
                @elseif ($d['type'] === 'phases')
                    <div class="mt-10 grid gap-5 sm:grid-cols-2 {{ count($d['items']) >= 4 ? 'lg:grid-cols-4' : 'lg:grid-cols-3' }}">
                        @foreach ($d['items'] as $item)
                            <div class="rounded-2xl bg-agency-ink p-6 text-white">
                                <span class="text-2xl font-black {{ $accent['text'] }}">{{ $item['n'] }}</span>
                                <h3 class="mt-2 font-bold">{{ $item['title'] }}</h3>
                                <p class="mt-2 text-sm text-slate-300">{{ $item['body'] }}</p>
                                @if (! empty($item['output']))
                                    <ul class="mt-4 space-y-1.5 border-t border-white/10 pt-4 text-xs text-slate-400">
                                        @foreach ($item['output'] as $o)
                                            <li class="flex items-center gap-2"><x-icon name="check" class="h-3 w-3 {{ $accent['text'] }}" /> {{ $o }}</li>
                                        @endforeach
                                    </ul>
                                @endif
                                @if (! empty($item['stats']))
                                    <div class="mt-4 flex gap-3 border-t border-white/10 pt-4">
                                        @foreach ($item['stats'] as $st)
                                            <div class="rounded-xl bg-white/5 px-3 py-2">
                                                <p class="text-lg font-black {{ $accent['text'] }}">{{ $st['value'] }}</p>
                                                <p class="text-[10px] text-slate-400">{{ $st['label'] }}</p>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>
    @endif

    {{-- Optional secondary process strip (digital-marketing) --}}
    @if (! empty($service['process']))
        <section class="bg-agency-ink py-16 text-white">
            <div class="mx-auto max-w-6xl px-4 sm:px-6">
                <h2 class="text-2xl font-bold sm:text-3xl">{{ $service['process']['title'] }}</h2>
                <p class="mt-3 max-w-2xl text-slate-300">{{ $service['process']['body'] }}</p>
                <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($service['process']['items'] as $item)
                        <div class="rounded-2xl bg-white/5 p-6 ring-1 ring-white/10">
                            <span class="text-xl font-black {{ $accent['text'] }}">{{ $item['n'] }}</span>
                            <h3 class="mt-2 font-bold">{{ $item['title'] }}</h3>
                            <p class="mt-2 text-sm text-slate-300">{{ $item['body'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Optional stats row (growth-overview) --}}
    @if (! empty($service['stats']))
        <section class="bg-white py-16 dark:bg-[#0A1420]">
            <div class="mx-auto grid max-w-4xl gap-5 px-4 sm:grid-cols-2 sm:px-6">
                @foreach ($service['stats'] as $st)
                    <div class="rounded-2xl border border-slate-200/70 p-8 text-center dark:border-white/10">
                        <p class="text-5xl font-black {{ $accent['text'] }}">{{ $st['value'] }}</p>
                        <p class="mt-2 text-sm font-semibold text-slate-500 dark:text-slate-400">{{ $st['label'] }}</p>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    {{-- Specs / what's included --}}
    @if (! empty($service['specs']))
        <section class="bg-slate-50 py-16 dark:bg-white/5">
            <div class="mx-auto max-w-3xl px-4 sm:px-6">
                <h2 class="text-center text-2xl font-bold text-slate-900 dark:text-white">{{ $service['specs']['title'] }}</h2>
                <ul class="mt-8 grid gap-3 sm:grid-cols-2">
                    @foreach ($service['specs']['items'] as $item)
                        <li class="flex items-start gap-3 rounded-xl border border-slate-200/70 bg-white p-4 text-sm font-semibold text-slate-700 dark:border-white/10 dark:bg-[#0A1420] dark:text-slate-200">
                            <x-icon name="check-circle" class="mt-0.5 h-4 w-4 shrink-0 {{ $accent['text'] }}" /> {{ $item }}
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>
    @endif

    {{-- Optional closer trust strip (digital-marketing) --}}
    @if (! empty($service['closer_title']))
        <section class="bg-agency-ink py-16 text-white">
            <div class="mx-auto max-w-5xl px-4 sm:px-6">
                <h2 class="text-center text-3xl font-black">{{ $service['closer_title'] }}</h2>
                <div class="mt-10 grid gap-5 sm:grid-cols-3">
                    @foreach ($service['closer_items'] as $item)
                        <div class="rounded-2xl bg-white/5 p-6 ring-1 ring-white/10">
                            <h3 class="font-bold {{ $accent['text'] }}">{{ $item['title'] }}</h3>
                            <p class="mt-2 text-sm text-slate-300">{{ $item['body'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Pricing plans (owner request, 2026-12-15). Primary gateway defaults by
         currency, Paystack for NGN, Stripe otherwise, with the other gateway
         offered as a plain secondary link, never two equal-weight buttons
         competing for the same decision. --}}
    @if (! empty($service['plans']))
        <section class="bg-agency-ink py-16 text-white">
            <div class="mx-auto max-w-6xl px-4 sm:px-6">
                <h2 class="text-center text-3xl font-black">Pricing</h2>
                <p class="mx-auto mt-3 max-w-xl text-center text-slate-300">Pick the plan that fits, pay securely, and your project appears in your dashboard the moment payment clears.</p>

                {{-- lg:grid-cols-1 lg:grid-cols-2 lg:grid-cols-3 (keeps Tailwind's scanner seeing these literal strings) --}}
                @php($planCount = count($service['plans']))
                @php($gridClass = $planCount >= 3 ? 'lg:grid-cols-3' : ($planCount === 2 ? 'lg:grid-cols-2' : 'lg:grid-cols-1'))
                <div class="mt-12 grid gap-6 sm:grid-cols-2 {{ $gridClass }}">
                    @foreach ($service['plans'] as $plan)
                        @php($primaryGateway = $plan->currency === 'NGN' ? 'paystack' : 'stripe')
                        @php($secondaryGateway = $primaryGateway === 'stripe' ? 'paystack' : 'stripe')
                        @php($symbol = ['USD' => '$', 'GBP' => '£', 'NGN' => '₦'][$plan->currency] ?? $plan->currency.' ')
                        @php($checkoutRoute = $plan->billing_type === 'subscription' ? 'agency.subscriptions.checkout' : 'agency.service-plans.checkout')
                        <div class="relative flex flex-col rounded-2xl bg-white/5 p-7 ring-1 ring-white/10 {{ $plan->badge ? 'ring-2 ring-agency-yellow/60' : '' }}">
                            @if ($plan->badge)
                                <x-nx.pill variant="gold" class="absolute -top-3 left-7">{{ $plan->badge }}</x-nx.pill>
                            @endif
                            <h3 class="text-lg font-bold">{{ $plan->name }}</h3>
                            @if ($plan->description)
                                <p class="mt-1 text-sm text-slate-300">{{ $plan->description }}</p>
                            @endif
                            <p class="mt-5">
                                <span class="text-4xl font-black">{{ $symbol }}{{ number_format((float) $plan->price, 0) }}</span>
                                @if ($plan->billing_type === 'subscription')
                                    <span class="text-sm text-slate-400">/{{ $plan->interval === 'monthly' ? 'mo' : ($plan->interval === 'quarterly' ? 'qtr' : 'yr') }}</span>
                                @elseif ($plan->deposit_percent)
                                    <span class="block text-xs text-slate-400">{{ $plan->deposit_percent }}% deposit, rest on completion</span>
                                @endif
                            </p>

                            @if (! empty($plan->features))
                                <ul class="mt-6 flex-1 space-y-2.5 text-sm text-slate-300">
                                    @foreach ($plan->features as $feature)
                                        <li class="flex items-start gap-2.5">
                                            <x-icon name="check" class="mt-0.5 h-4 w-4 shrink-0 {{ $accent['text'] }}" /> {{ $feature }}
                                        </li>
                                    @endforeach
                                </ul>
                            @else
                                <div class="flex-1"></div>
                            @endif

                            <div class="mt-7" x-data="{ loading: false }">
                                @auth
                                    <form method="POST" action="{{ route($checkoutRoute, ['plan' => $plan->id, 'gateway' => $primaryGateway]) }}" @submit="loading = true">
                                        @csrf
                                        <button type="submit" :disabled="loading"
                                                class="agency-btn-glow flex w-full items-center justify-center gap-2 rounded-full px-6 py-3.5 text-sm font-bold transition hover:-translate-y-0.5 disabled:pointer-events-none disabled:opacity-60">
                                            <svg x-show="loading" x-cloak class="h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 0 1 8-8V0C5.37 0 0 5.37 0 12h4Z"/></svg>
                                            <span x-show="!loading">{{ $plan->billing_type === 'subscription' ? 'Subscribe' : 'Get Started' }}</span>
                                            <span x-show="loading" x-cloak>Redirecting…</span>
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route($checkoutRoute, ['plan' => $plan->id, 'gateway' => $secondaryGateway]) }}" @submit="loading = true" class="mt-2">
                                        @csrf
                                        <button type="submit" :disabled="loading" class="w-full text-center text-xs font-semibold text-slate-400 underline decoration-dotted hover:text-white disabled:pointer-events-none">
                                            or pay with {{ ucfirst($secondaryGateway) }}
                                        </button>
                                    </form>
                                @else
                                    {{-- This app's login flow has no custom return-to-origin query param
                                         (checked: only redirect()->intended(), driven by the auth
                                         middleware's own session capture, not a URL param) — a guest signs
                                         in and lands on their dashboard, same as every other gated action
                                         on this site. --}}
                                    <a href="{{ route('login') }}"
                                       class="agency-btn-glow flex w-full items-center justify-center rounded-full px-6 py-3.5 text-sm font-bold transition hover:-translate-y-0.5">
                                        {{ $plan->billing_type === 'subscription' ? 'Sign in to subscribe' : 'Sign in to get started' }}
                                    </a>
                                @endauth
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Related case studies --}}
    @if ($relatedCases->isNotEmpty())
        <section class="bg-white py-16 dark:bg-[#0A1420]">
            <div class="mx-auto max-w-6xl px-4 sm:px-6">
                <h2 class="text-center text-2xl font-bold text-slate-900 dark:text-white">Related Case Studies</h2>
                <div class="mt-10 grid gap-5 sm:grid-cols-3">
                    @foreach ($relatedCases as $case)
                        <a href="{{ route('agency.portfolio.show', $case->slug) }}" class="group overflow-hidden rounded-2xl border border-slate-200/70 bg-white transition hover:-translate-y-1 hover:shadow-lg dark:border-white/10 dark:bg-white/5">
                            <div class="aspect-[16/10] overflow-hidden bg-slate-100 dark:bg-white/5">
                                <img src="{{ \App\Models\Portfolio::resolveUrl($case->cover_image) }}" alt="{{ $case->title }}" class="h-full w-full object-cover transition group-hover:scale-105" loading="lazy">
                            </div>
                            <div class="p-5">
                                <h3 class="font-bold text-slate-900 dark:text-white">{{ $case->title }}</h3>
                                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">{{ $case->client_name }}</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- FAQ --}}
    <section class="bg-slate-50 py-16 dark:bg-white/5">
        <div class="mx-auto max-w-3xl px-4 sm:px-6">
            <h2 class="text-center text-2xl font-bold text-slate-900 dark:text-white">Got Questions? We've Got Answers!</h2>
            <div class="mt-8 divide-y divide-slate-200/70 rounded-2xl border border-slate-200/70 bg-white px-5 dark:divide-white/10 dark:border-white/10 dark:bg-[#0A1420]" x-data="{ openFaq: null }">
                @foreach ($service['faqs'] as $i => $f)
                    <div class="py-4">
                        <button type="button" class="flex w-full items-center justify-between gap-4 text-left font-semibold text-slate-800 dark:text-slate-100" @click="openFaq = openFaq === {{ $i }} ? null : {{ $i }}">
                            {{ $f['q'] }}
                            <x-icon name="chevron-right" class="h-4 w-4 shrink-0 transition" x-bind:class="openFaq === {{ $i }} && 'rotate-90'" />
                        </button>
                        <p class="mt-2 text-sm text-slate-500 dark:text-slate-400" x-show="openFaq === {{ $i }}" x-cloak>{{ $f['a'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="bg-agency-ink py-16 text-center text-white">
        <h2 class="text-2xl font-bold sm:text-3xl">{{ $service['cta_title'] }}</h2>
        <a href="{{ route('agency.talk-to-us') }}" class="agency-btn-glow mt-6 inline-flex items-center gap-2 rounded-full px-8 py-3.5 text-sm font-bold transition hover:-translate-y-0.5">
            Start A Project <x-icon name="arrow-right" class="h-4 w-4" />
        </a>
    </section>

</x-layouts.agency>
