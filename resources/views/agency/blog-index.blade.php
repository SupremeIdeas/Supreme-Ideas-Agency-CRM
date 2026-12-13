@php
    $allCategories = \App\Models\AgencyBlogPost::CATEGORY_LABELS;
    $usedSlugs = $posts->flatMap(fn ($p) => $p->categories ?? [])->unique();
    $filterOptions = collect($allCategories)->only($usedSlugs->all());
    $featuredPosts = $posts->where('featured', true)->values();
    $gridPosts = $posts->where('featured', false)->values();
    $searchIndex = $posts->map(fn ($p) => [
        'slug' => $p->slug,
        'text' => mb_strtolower($p->title.' '.$p->excerpt),
    ])->values();
@endphp
<x-layouts.agency title="Blog & Insights" description="Blunt, real-world advice on growth, branding, marketing and running a business that actually survives.">

    <section class="relative overflow-hidden bg-agency-ink py-24 text-white">
        <div class="pointer-events-none absolute -top-24 right-0 h-96 w-96 rounded-full bg-agency-sky/20 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-32 left-0 h-96 w-96 rounded-full bg-agency-yellow/10 blur-3xl"></div>
        <div class="relative mx-auto max-w-3xl px-4 text-center sm:px-6">
            <span class="inline-flex rounded-full bg-white px-4 py-1.5 text-xs font-bold uppercase tracking-wider text-agency-ink">Blog &amp; Insights</span>
            <h1 class="mt-5 text-4xl font-black leading-tight sm:text-6xl">Real Talk on Growth</h1>
            <p class="mt-4 text-slate-300">No fluff. Blunt, field-tested advice on branding, marketing, scaling and surviving as a founder — straight from the work we do every day.</p>
        </div>
    </section>

    <section class="bg-white py-20 dark:bg-[#0A1420]" x-data="{
        filter: 'all',
        query: '',
        index: {{ \Illuminate\Support\Js::from($searchIndex) }},
        matchesQuery(slug) {
            if (!this.query.trim()) return true;
            const row = this.index.find(r => r.slug === slug);
            return row && row.text.includes(this.query.trim().toLowerCase());
        },
    }">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">

            <div class="mx-auto mb-10 max-w-xl">
                <div class="relative">
                    <x-icon name="search" class="pointer-events-none absolute left-4 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" />
                    <input type="text" x-model="query" placeholder="Search articles…" aria-label="Search the blog"
                           class="w-full rounded-full border border-slate-200 bg-slate-50 py-3 pl-11 pr-4 text-sm text-slate-900 placeholder:text-slate-400 focus:border-agency-sky focus:outline-none focus:ring-2 focus:ring-agency-sky/30 dark:border-white/10 dark:bg-white/5 dark:text-white dark:placeholder:text-slate-500">
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-center gap-2.5">
                <button type="button" @click="filter = 'all'"
                        :class="filter === 'all' ? 'bg-agency-sky text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200 dark:bg-white/5 dark:text-slate-300 dark:hover:bg-white/10'"
                        class="rounded-full px-4 py-2 text-sm font-bold transition">All Posts</button>
                @foreach ($filterOptions as $slug => $label)
                    <button type="button" @click="filter = '{{ $slug }}'"
                            :class="filter === '{{ $slug }}' ? 'bg-agency-sky text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200 dark:bg-white/5 dark:text-slate-300 dark:hover:bg-white/10'"
                            class="rounded-full px-4 py-2 text-sm font-bold transition">{{ $label }}</button>
                @endforeach
            </div>

            @if ($featuredPosts->isNotEmpty())
                <div class="mt-14 grid gap-6 sm:grid-cols-3" x-data>
                    @foreach ($featuredPosts as $p)
                        <a href="{{ route('agency.blog.show', $p->slug) }}" wire:navigate
                           x-show="(filter === 'all' || {{ \Illuminate\Support\Js::from($p->categories ?? []) }}.includes(filter)) && matchesQuery('{{ $p->slug }}')"
                           class="group block overflow-hidden rounded-2xl border border-slate-200/70 bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-xl dark:border-white/10 dark:bg-white/5">
                            <div class="aspect-[16/10] w-full overflow-hidden bg-slate-100 dark:bg-white/10">
                                @if ($p->cover_url)
                                    <img src="{{ $p->cover_url }}" alt="{{ $p->title }}" loading="lazy" class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-105">
                                @endif
                            </div>
                            <div class="p-5">
                                @if ($p->primary_category_label)
                                    <span class="inline-flex items-center rounded-full bg-agency-sky/10 px-2.5 py-1 text-[11px] font-bold uppercase tracking-wide text-agency-sky">{{ $p->primary_category_label }}</span>
                                @endif
                                <h3 class="mt-3 text-lg font-black leading-snug text-slate-900 group-hover:text-agency-sky dark:text-white">{{ $p->title }}</h3>
                                @if ($p->published_at)<p class="mt-2 text-xs font-semibold text-slate-400">{{ $p->published_at->format('M j, Y') }}</p>@endif
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif

            <div class="mt-14 grid gap-7 sm:grid-cols-2 lg:grid-cols-3">
                @forelse ($gridPosts as $p)
                    <a href="{{ route('agency.blog.show', $p->slug) }}" wire:navigate
                       x-show="(filter === 'all' || {{ \Illuminate\Support\Js::from($p->categories ?? []) }}.includes(filter)) && matchesQuery('{{ $p->slug }}')"
                       class="group flex flex-col overflow-hidden rounded-2xl border border-slate-200/70 bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-xl dark:border-white/10 dark:bg-white/5">
                        <div class="aspect-[16/10] w-full overflow-hidden bg-slate-100 dark:bg-white/10">
                            @if ($p->cover_url)
                                <img src="{{ $p->cover_url }}" alt="{{ $p->title }}" loading="lazy" class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-105">
                            @endif
                        </div>
                        <div class="flex flex-1 flex-col p-5">
                            @if ($p->primary_category_label)
                                <span class="inline-flex w-fit items-center rounded-full bg-slate-100 px-2.5 py-1 text-[11px] font-bold uppercase tracking-wide text-slate-600 dark:bg-white/10 dark:text-slate-300">{{ $p->primary_category_label }}</span>
                            @endif
                            <h3 class="mt-3 text-base font-black leading-snug text-slate-900 group-hover:text-agency-sky dark:text-white">{{ $p->title }}</h3>
                            @if ($p->excerpt)<p class="mt-2 line-clamp-3 flex-1 text-sm leading-relaxed text-slate-500 dark:text-slate-400">{{ $p->excerpt }}</p>@endif
                            <div class="mt-4 flex items-center justify-between text-xs font-semibold text-slate-400">
                                <span>{{ optional($p->published_at)->format('M j, Y') }}</span>
                                <span class="inline-flex items-center gap-1 text-agency-sky">Read <x-icon name="arrow-right" class="h-3.5 w-3.5 transition-transform group-hover:translate-x-1" /></span>
                            </div>
                        </div>
                    </a>
                @empty
                    <div class="col-span-full rounded-2xl border border-dashed border-slate-300 p-16 text-center text-slate-400 dark:border-white/20">No posts published yet.</div>
                @endforelse
            </div>
        </div>
    </section>

    <section class="bg-slate-50 py-16 dark:bg-white/5">
        <div class="mx-auto max-w-3xl px-4 text-center sm:px-6">
            <h2 class="text-2xl font-bold text-slate-900 dark:text-white">Got a question we haven't answered yet?</h2>
            <p class="mt-3 text-sm text-slate-500 dark:text-slate-400">Let's talk about your business, not just theory.</p>
            <a href="{{ route('agency.talk-to-us') }}" class="agency-btn-glow mt-6 inline-flex rounded-full px-7 py-3.5 text-sm font-bold transition hover:-translate-y-0.5">Talk To Us</a>
        </div>
    </section>
</x-layouts.agency>
