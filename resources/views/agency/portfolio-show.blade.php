@php
    $galleryUrls = $portfolio->gallery_urls;
@endphp
<x-layouts.agency :title="$portfolio->title" :description="$portfolio->summary" :og-image="$portfolio->cover_url">

    <section class="relative flex min-h-[70vh] items-end overflow-hidden bg-agency-ink text-white">
        @if ($portfolio->cover_url)
            <img src="{{ $portfolio->cover_url }}" alt="{{ $portfolio->title }}" class="absolute inset-0 h-full w-full object-cover opacity-50">
        @endif
        <div class="absolute inset-0 bg-gradient-to-t from-agency-ink via-agency-ink/60 to-agency-ink/20"></div>
        <div class="relative mx-auto w-full max-w-5xl px-4 pb-16 pt-32 sm:px-6">
            <a href="{{ route('agency.our-work') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-slate-300 transition hover:text-white"><x-icon name="chevron-right" class="h-3.5 w-3.5 rotate-180" /> Our Work</a>
            <div class="mt-5 flex flex-wrap gap-2">
                @foreach (($portfolio->tags ?? []) as $tag)<span class="rounded-full bg-white px-3 py-1 text-xs font-bold uppercase tracking-wide text-agency-ink">{{ $tag }}</span>@endforeach
            </div>
            <h1 class="mt-4 max-w-3xl text-4xl font-black leading-tight sm:text-6xl">{{ $portfolio->title }}</h1>
            @if ($portfolio->client_name)<p class="mt-3 text-slate-300">Client: {{ $portfolio->client_name }}</p>@endif
            @if ($portfolio->external_url)
                <a href="{{ $portfolio->external_url }}" target="_blank" rel="noopener" class="agency-btn-glow mt-6 inline-flex items-center gap-2 rounded-full px-6 py-3 text-sm font-bold transition hover:-translate-y-0.5">
                    Visit Live Site <x-icon name="arrow-up-right" class="h-4 w-4" />
                </a>
            @endif
        </div>
    </section>

    <section class="bg-white py-20 dark:bg-[#0A1420]">
        <div class="mx-auto max-w-4xl space-y-14 px-4 sm:px-6">
            @if ($portfolio->challenge)
                <div class="grid gap-4 sm:grid-cols-[140px_1fr]">
                    <h2 class="text-sm font-bold uppercase tracking-wider text-agency-sky">The Challenge</h2>
                    <p class="text-lg leading-relaxed text-slate-600 dark:text-slate-300">{{ $portfolio->challenge }}</p>
                </div>
            @endif
            @if ($portfolio->strategy)
                <div class="grid gap-4 sm:grid-cols-[140px_1fr]">
                    <h2 class="text-sm font-bold uppercase tracking-wider text-agency-sky">The Strategy</h2>
                    <p class="text-lg leading-relaxed text-slate-600 dark:text-slate-300">{{ $portfolio->strategy }}</p>
                </div>
            @endif
            @if ($portfolio->outcome)
                <div class="grid gap-4 sm:grid-cols-[140px_1fr]">
                    <h2 class="text-sm font-bold uppercase tracking-wider text-agency-sky">The Outcome</h2>
                    <p class="text-lg leading-relaxed text-slate-600 dark:text-slate-300">{{ $portfolio->outcome }}</p>
                </div>
            @endif
        </div>
    </section>

    @if (! empty($galleryUrls))
        <section class="bg-slate-50 py-16 dark:bg-white/5">
            <div class="mx-auto max-w-6xl columns-1 gap-4 px-4 sm:columns-2 sm:px-6 lg:columns-3 [&>*]:mb-4">
                @foreach ($galleryUrls as $url)
                    <img src="{{ $url }}" alt="{{ $portfolio->title }}" loading="lazy" class="w-full rounded-2xl shadow-sm transition hover:shadow-xl">
                @endforeach
            </div>
        </section>
    @endif

    <section class="bg-white py-10 dark:bg-[#0A1420]">
        <div class="mx-auto flex max-w-5xl items-center justify-between gap-4 border-t border-slate-200/70 px-4 pt-10 sm:px-6 dark:border-white/10">
            @if ($prev)
                <a href="{{ route('agency.portfolio.show', $prev->slug) }}" class="group flex items-center gap-2 text-sm font-semibold text-slate-500 transition hover:text-agency-sky dark:text-slate-400">
                    <x-icon name="chevron-right" class="h-4 w-4 rotate-180 transition group-hover:-translate-x-1" /> {{ $prev->title }}
                </a>
            @else
                <span></span>
            @endif
            @if ($next)
                <a href="{{ route('agency.portfolio.show', $next->slug) }}" class="group flex items-center gap-2 text-sm font-semibold text-slate-500 transition hover:text-agency-sky dark:text-slate-400">
                    {{ $next->title }} <x-icon name="chevron-right" class="h-4 w-4 transition group-hover:translate-x-1" />
                </a>
            @endif
        </div>
    </section>

    <section class="bg-agency-ink py-16 text-center text-white">
        <h2 class="text-2xl font-bold">Want a project like this?</h2>
        <a href="{{ route('agency.talk-to-us') }}" class="agency-btn-glow mt-6 inline-flex rounded-full px-7 py-3.5 text-sm font-bold transition hover:-translate-y-0.5">Start A Project</a>
    </section>
</x-layouts.agency>
