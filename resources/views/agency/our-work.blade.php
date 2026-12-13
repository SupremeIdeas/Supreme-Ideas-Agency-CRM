@php
    $allTags = $portfolios->flatMap(fn ($p) => $p->tags ?? [])->unique()->values();
@endphp
<x-layouts.agency title="Our Work" description="Strategy, creativity and execution across web design, branding, marketing and video.">

    <section class="relative overflow-hidden bg-navy py-24 text-white">
        <div class="pointer-events-none absolute -top-24 right-0 h-96 w-96 rounded-full bg-primary/20 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-32 left-0 h-96 w-96 rounded-full bg-accent/10 blur-3xl"></div>
        <div class="relative mx-auto max-w-3xl px-4 text-center sm:px-6">
            <span class="inline-flex rounded-full bg-white/10 px-4 py-1.5 text-xs font-bold uppercase tracking-wider text-accent">Our Work</span>
            <h1 class="mt-5 text-4xl font-black leading-tight sm:text-6xl">Our Work Speaks for Itself</h1>
            <p class="mt-4 text-slate-300">Strategy, creativity and execution across web design, branding, marketing and video — real projects, built end to end.</p>
            <div class="mt-8 flex flex-wrap justify-center gap-3">
                <a href="{{ route('about') }}" class="rounded-full border border-white/20 px-6 py-3 text-sm font-bold text-white transition hover:border-white/40">About Us</a>
                <a href="{{ route('agency.talk-to-us') }}" class="rounded-full bg-accent px-6 py-3 text-sm font-bold text-navy transition hover:brightness-110">Talk To Us</a>
            </div>
        </div>
    </section>

    <section class="bg-white py-20 dark:bg-[#0A1420]" x-data="{ filter: 'all' }">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
            <div class="flex flex-wrap items-center justify-center gap-2.5">
                <button type="button" @click="filter = 'all'"
                        :class="filter === 'all' ? 'bg-primary text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200 dark:bg-white/5 dark:text-slate-300 dark:hover:bg-white/10'"
                        class="rounded-full px-4 py-2 text-sm font-bold transition">All Work</button>
                @foreach ($allTags as $tag)
                    <button type="button" @click="filter = '{{ $tag }}'"
                            :class="filter === '{{ $tag }}' ? 'bg-primary text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200 dark:bg-white/5 dark:text-slate-300 dark:hover:bg-white/10'"
                            class="rounded-full px-4 py-2 text-sm font-bold transition">{{ $tag }}</button>
                @endforeach
            </div>

            <div class="mt-12 grid gap-7 sm:grid-cols-2 lg:grid-cols-3">
                @forelse ($portfolios as $i => $p)
                    <a href="{{ route('agency.portfolio.show', $p->slug) }}" wire:navigate
                       x-show="filter === 'all' || {{ \Illuminate\Support\Js::from($p->tags ?? []) }}.includes(filter)"
                       x-data="{ shown: false }"
                       x-init="const io = new IntersectionObserver(([e]) => { if (e.isIntersecting) { shown = true; io.disconnect(); } }, { threshold: 0.1 }); io.observe($el)"
                       :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-4'"
                       class="group relative block overflow-hidden rounded-3xl bg-slate-100 shadow-sm transition-all duration-500 hover:-translate-y-2 hover:shadow-2xl hover:shadow-primary/20 dark:bg-white/5 {{ $i === 0 ? 'sm:col-span-2 lg:col-span-2' : '' }}">
                        <div class="aspect-[4/3] {{ $i === 0 ? 'sm:aspect-[16/9]' : '' }} w-full overflow-hidden">
                            @if ($p->cover_url)
                                <img src="{{ $p->cover_url }}" alt="{{ $p->title }}" loading="lazy"
                                     class="h-full w-full object-cover transition-transform duration-700 ease-out group-hover:scale-110">
                            @else
                                <div class="flex h-full w-full items-center justify-center bg-gradient-to-br from-primary/20 to-navy/40 text-4xl font-black text-white/20">{{ $p->title }}</div>
                            @endif
                        </div>
                        <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-navy/90 via-navy/10 to-transparent opacity-80 transition-opacity duration-500 group-hover:opacity-95"></div>
                        <div class="absolute inset-x-0 bottom-0 translate-y-2 p-6 transition-transform duration-500 group-hover:translate-y-0">
                            <div class="flex flex-wrap gap-1.5">
                                @foreach (($p->tags ?? []) as $tag)<span class="rounded-full bg-white/15 px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wide text-white backdrop-blur-sm">{{ $tag }}</span>@endforeach
                            </div>
                            <h3 class="mt-2 text-xl font-bold text-white sm:text-2xl">{{ $p->title }}</h3>
                            <p class="mt-1 max-w-md text-sm text-slate-300 opacity-0 transition-opacity delay-100 duration-500 group-hover:opacity-100">{{ $p->summary }}</p>
                            <span class="mt-3 inline-flex items-center gap-1.5 text-sm font-bold text-accent opacity-0 transition-opacity delay-150 duration-500 group-hover:opacity-100">View Case Study <x-icon name="arrow-right" class="h-4 w-4 transition-transform group-hover:translate-x-1" /></span>
                        </div>
                    </a>
                @empty
                    <div class="col-span-full rounded-2xl border border-dashed border-slate-300 p-16 text-center text-slate-400 dark:border-white/20">No projects published yet.</div>
                @endforelse
            </div>

            <div class="mt-16 rounded-3xl border border-dashed border-slate-300 bg-slate-50 p-8 text-center dark:border-white/15 dark:bg-white/5">
                <h3 class="font-bold text-slate-700 dark:text-slate-200">Nexa Link</h3>
                <p class="mt-1 text-sm text-slate-400">Case study write-up coming soon.</p>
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
