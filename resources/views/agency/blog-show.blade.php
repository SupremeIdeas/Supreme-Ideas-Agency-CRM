<x-layouts.agency :title="$post->title" :description="$post->excerpt" :og-image="$post->cover_url">

    <section class="relative flex min-h-[55vh] items-end overflow-hidden bg-agency-ink text-white">
        @if ($post->cover_url)
            <img src="{{ $post->cover_url }}" alt="{{ $post->title }}" class="absolute inset-0 h-full w-full object-cover opacity-50">
        @endif
        <div class="absolute inset-0 bg-gradient-to-t from-agency-ink via-agency-ink/60 to-agency-ink/20"></div>
        <div class="relative mx-auto w-full max-w-3xl px-4 pb-16 pt-32 sm:px-6">
            <a href="{{ route('agency.blog.index') }}" wire:navigate class="inline-flex items-center gap-1.5 text-sm font-semibold text-slate-300 transition hover:text-white"><x-icon name="chevron-right" class="h-3.5 w-3.5 rotate-180" /> Blog &amp; Insights</a>
            <div class="mt-5 flex flex-wrap gap-2">
                @foreach ($post->category_labels as $label)<span class="rounded-full bg-white px-3 py-1 text-xs font-bold uppercase tracking-wide text-agency-ink">{{ $label }}</span>@endforeach
            </div>
            <h1 class="mt-4 max-w-3xl text-3xl font-black leading-tight sm:text-5xl">{{ $post->title }}</h1>
            <p class="mt-4 text-sm font-semibold text-slate-300">
                By {{ $post->author }}
                @if ($post->published_at) &middot; {{ $post->published_at->format('F j, Y') }} @endif
            </p>
        </div>
    </section>

    <section class="bg-white py-16 dark:bg-[#0A1420]">
        <article class="blog-article mx-auto max-w-3xl px-4 sm:px-6">
            {!! $post->body !!}
        </article>
    </section>

    @if ($related->isNotEmpty())
        <section class="bg-slate-50 py-16 dark:bg-white/5">
            <div class="mx-auto max-w-5xl px-4 sm:px-6">
                <h2 class="text-sm font-bold uppercase tracking-wider text-agency-sky">More like this</h2>
                <div class="mt-6 grid gap-6 sm:grid-cols-3">
                    @foreach ($related as $r)
                        <a href="{{ route('agency.blog.show', $r->slug) }}" wire:navigate class="group block overflow-hidden rounded-2xl border border-slate-200/70 bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-xl dark:border-white/10 dark:bg-white/5">
                            <div class="aspect-[16/10] w-full overflow-hidden bg-slate-100 dark:bg-white/10">
                                @if ($r->cover_url)<img src="{{ $r->cover_url }}" alt="{{ $r->title }}" loading="lazy" class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-105">@endif
                            </div>
                            <div class="p-4">
                                <h3 class="text-sm font-black leading-snug text-slate-900 group-hover:text-agency-sky dark:text-white">{{ $r->title }}</h3>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section class="bg-white py-10 dark:bg-[#0A1420]">
        <div class="mx-auto flex max-w-3xl items-center justify-between gap-4 border-t border-slate-200/70 px-4 pt-10 sm:px-6 dark:border-white/10">
            @if ($prev)
                <a href="{{ route('agency.blog.show', $prev->slug) }}" wire:navigate class="group flex items-center gap-2 text-sm font-semibold text-slate-500 transition hover:text-agency-sky dark:text-slate-400">
                    <x-icon name="chevron-right" class="h-4 w-4 rotate-180 transition group-hover:-translate-x-1" /> {{ $prev->title }}
                </a>
            @else
                <span></span>
            @endif
            @if ($next)
                <a href="{{ route('agency.blog.show', $next->slug) }}" wire:navigate class="group flex items-center gap-2 text-right text-sm font-semibold text-slate-500 transition hover:text-agency-sky dark:text-slate-400">
                    {{ $next->title }} <x-icon name="chevron-right" class="h-4 w-4 transition group-hover:translate-x-1" />
                </a>
            @endif
        </div>
    </section>

    <section class="bg-agency-ink py-16 text-center text-white">
        <h2 class="text-2xl font-bold">Want results like this for your brand?</h2>
        <a href="{{ route('agency.talk-to-us') }}" class="agency-btn-glow mt-6 inline-flex rounded-full px-7 py-3.5 text-sm font-bold transition hover:-translate-y-0.5">Start A Project</a>
    </section>
</x-layouts.agency>
