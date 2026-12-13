@php
    $cases = [
        ['id' => 'essential-farm', 'title' => 'Essential Farm', 'tags' => 'WebApp, Branding', 'desc' => 'A clear digital brand for an agricultural business.'],
        ['id' => 'whyte-nation', 'title' => 'Whyte Nation', 'tags' => 'Website, Branding', 'desc' => 'An artist brand hub built for a growing fanbase.'],
        ['id' => 'afo-market', 'title' => 'Afo Market', 'tags' => 'Website, Branding', 'desc' => 'A digital trade platform concept.'],
        ['id' => 'st-omenka', 'title' => 'St Omenka', 'tags' => 'Website, Branding', 'desc' => 'A print and art brand site.'],
        ['id' => 'sparkin', 'title' => 'Sparkin', 'tags' => 'Website, Branding', 'desc' => 'A launch-ready brand with a growth stack behind it.'],
        ['id' => 'bright-creative', 'title' => 'Bright Creative', 'tags' => 'Website, Branding', 'desc' => 'A full brand ecosystem, built end to end.'],
        ['id' => 'essential-image', 'title' => 'Essential Image', 'tags' => 'Website, Branding', 'desc' => 'Partner-agency development support.'],
        ['id' => 'promxy-demure-store', 'title' => 'Promxy Demure Store', 'tags' => null, 'desc' => 'A jewelry platform built for direct sales.'],
    ];
@endphp
<x-layouts.agency title="Our Work" description="Strategy, creativity and execution across web design, branding, marketing and video.">

    <section class="bg-navy py-20 text-white">
        <div class="mx-auto max-w-3xl px-4 text-center sm:px-6">
            <h1 class="text-4xl font-black sm:text-5xl">Our Work Speaks for Itself</h1>
            <p class="mt-4 text-slate-300">Strategy, creativity and execution across web design, branding, marketing and video.</p>
            <div class="mt-8 flex flex-wrap justify-center gap-3">
                <a href="{{ route('about') }}" class="rounded-full border border-white/20 px-6 py-3 text-sm font-bold text-white transition hover:border-white/40">About Us</a>
                <a href="{{ route('agency.talk-to-us') }}" class="rounded-full bg-accent px-6 py-3 text-sm font-bold text-navy transition hover:brightness-110">Talk To Us</a>
            </div>
        </div>
    </section>

    <section class="bg-white py-16 dark:bg-[#0A1420]">
        <div class="mx-auto max-w-6xl px-4 sm:px-6">
            <div class="flex flex-wrap gap-3">
                <span class="inline-flex items-center gap-2 rounded-full border border-slate-200/70 px-4 py-2 text-sm font-semibold text-slate-600 dark:border-white/10 dark:text-slate-300"><img src="{{ asset('images/agency/shared/menu-website-dev.webp') }}" class="h-5 w-5 rounded object-cover" alt="">Website</span>
                <span class="inline-flex items-center gap-2 rounded-full border border-slate-200/70 px-4 py-2 text-sm font-semibold text-slate-600 dark:border-white/10 dark:text-slate-300"><img src="{{ asset('images/agency/shared/menu-branding.webp') }}" class="h-5 w-5 rounded object-cover" alt="">Branding</span>
            </div>
            <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($cases as $c)
                    <div id="{{ $c['id'] }}" class="scroll-mt-24 rounded-2xl border border-slate-200/70 bg-white p-6 transition hover:-translate-y-1 hover:shadow-lg dark:border-white/10 dark:bg-white/5">
                        <h3 class="text-lg font-bold text-slate-900 dark:text-white">{{ $c['title'] }}</h3>
                        <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">{{ $c['desc'] }}</p>
                        @if ($c['tags'])
                            <p class="mt-3 text-xs font-bold uppercase tracking-wider text-primary">{{ $c['tags'] }}</p>
                        @else
                            <a href="{{ route('agency.talk-to-us') }}" class="mt-3 inline-block text-xs font-bold uppercase tracking-wider text-primary">Let's Start Yours →</a>
                        @endif
                    </div>
                @endforeach
                <div class="rounded-2xl border border-dashed border-slate-300 p-6 text-center dark:border-white/20">
                    <h3 class="font-bold text-slate-400">Nexa Link</h3>
                    <p class="mt-2 text-sm text-slate-400">Case study write-up coming soon.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="bg-slate-50 py-16 dark:bg-white/5">
        <div class="mx-auto max-w-3xl px-4 text-center sm:px-6">
            <h2 class="text-2xl font-bold text-slate-900 dark:text-white">Ready to Transform Your Brand?</h2>
            <ul class="mx-auto mt-5 flex max-w-md flex-col gap-2 text-left text-sm text-slate-500 dark:text-slate-400">
                <li class="flex items-center gap-2"><x-icon name="check-circle" class="h-4 w-4 text-primary" /> Real-time project tracking</li>
                <li class="flex items-center gap-2"><x-icon name="check-circle" class="h-4 w-4 text-primary" /> Personalized dashboard access</li>
                <li class="flex items-center gap-2"><x-icon name="check-circle" class="h-4 w-4 text-primary" /> Full transparency &amp; collaboration</li>
            </ul>
            <p class="mt-4 font-semibold text-slate-700 dark:text-slate-200">Let's build something extraordinary — together.</p>
            <a href="{{ route('agency.talk-to-us') }}" class="mt-6 inline-flex rounded-full bg-primary px-7 py-3.5 text-sm font-bold text-white transition hover:bg-primary-dark">Start A Project</a>
        </div>
    </section>
</x-layouts.agency>
