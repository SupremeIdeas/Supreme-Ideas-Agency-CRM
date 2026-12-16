@php
    $description = trim(strip_tags($page->intro ?? ''));
    $description = $description ? \Illuminate\Support\Str::limit($description, 160) : ($page->title_line_1.' '.$page->title_line_2);
@endphp
<x-layouts.agency :title="$page->title_line_1.' '.$page->title_line_2" :description="$description">

    <section class="bg-agency-ink py-20 text-white sm:py-28">
        <div class="mx-auto max-w-3xl px-4 sm:px-6">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-slate-300 transition hover:text-white">
                <x-icon name="chevron-right" class="h-3.5 w-3.5 rotate-180" /> Back home
            </a>

            @if ($page->eyebrow)
                <x-nx.pill class="mt-6">{{ $page->eyebrow }}</x-nx.pill>
            @endif

            <h1 class="mt-4 text-4xl font-black leading-[1.05] sm:text-6xl">
                {{ $page->title_line_1 }}@if($page->title_line_2)<br>{{ $page->title_line_2 }}@endif
            </h1>

            @foreach (\App\Models\AgencyLegalPage::bodyBlocks($page->intro) as $block)
                @if ($block['type'] === 'p')
                    <p class="mt-4 max-w-xl text-lg leading-relaxed text-slate-300 first:italic">{{ $block['text'] }}</p>
                @else
                    <ul class="mt-4 max-w-xl list-disc space-y-1 pl-5 text-slate-300">
                        @foreach ($block['items'] as $item)<li>{{ $item }}</li>@endforeach
                    </ul>
                @endif
            @endforeach

            @if ($page->last_updated || $page->contact_email)
                <div class="mt-8 flex flex-wrap gap-x-8 gap-y-2 border-t border-white/10 pt-6 text-xs font-semibold uppercase tracking-wider text-slate-400">
                    @if ($page->last_updated)<span>Last updated: {{ $page->last_updated }}</span>@endif
                    @if ($page->contact_email)<span>Contact: {{ $page->contact_email }}</span>@endif
                </div>
            @endif
        </div>
    </section>

    <section class="-mt-8 rounded-t-[30px] bg-white py-16 dark:bg-[#0A1420] sm:py-20">
        <div class="mx-auto max-w-3xl px-4 sm:px-6">
            @if ($page->quote)
                <blockquote class="border-l-4 border-agency-sky pl-5 text-lg italic leading-relaxed text-slate-600 dark:text-slate-300">
                    &ldquo;{{ $page->quote }}&rdquo;
                </blockquote>
            @endif

            <div class="mt-12 space-y-12">
                @foreach ($page->sections as $section)
                    <div class="flex gap-5">
                        <div class="flex-shrink-0">
                            <span class="flex h-10 w-10 items-center justify-center rounded-full bg-agency-ink text-sm font-bold text-white dark:bg-white/10">
                                {{ $section['number'] }}
                            </span>
                        </div>
                        <div class="min-w-0 flex-1">
                            @if (!empty($section['code']))
                                <x-nx.pill variant="gold" class="mb-2">{{ $section['code'] }}</x-nx.pill>
                            @endif
                            <h2 class="text-xl font-bold text-agency-ink dark:text-white">{{ $section['heading'] }}</h2>
                            <div class="prose-legal mt-3 max-w-none text-slate-600 dark:text-slate-300">
                                @foreach (\App\Models\AgencyLegalPage::bodyBlocks($section['body'] ?? null) as $block)
                                    @if ($block['type'] === 'p')
                                        <p class="mb-4 leading-relaxed last:mb-0">{{ $block['text'] }}</p>
                                    @else
                                        <ul class="mb-4 list-disc space-y-1 pl-5 last:mb-0">
                                            @foreach ($block['items'] as $item)<li>{{ $item }}</li>@endforeach
                                        </ul>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    @if ($page->closing_heading || $page->closing_body || $page->closing_statement)
        <section class="-mt-8 rounded-t-[30px] bg-slate-50 py-16 text-center dark:bg-white/5 sm:py-20">
            <div class="mx-auto max-w-2xl px-4 sm:px-6">
                @if ($page->closing_eyebrow)<x-nx.pill>{{ $page->closing_eyebrow }}</x-nx.pill>@endif
                @if ($page->closing_heading)<h2 class="mt-4 text-2xl font-bold text-agency-ink dark:text-white sm:text-3xl">{{ $page->closing_heading }}</h2>@endif
                @if ($page->closing_body)<p class="mt-4 text-lg leading-relaxed text-slate-600 dark:text-slate-300">{{ $page->closing_body }}</p>@endif
                @if ($page->closing_statement)<p class="mt-6 text-sm font-bold uppercase tracking-wider text-agency-sky">{{ $page->closing_statement }}</p>@endif

                @if ($page->contact_email)
                    <a href="mailto:{{ $page->contact_email }}" class="agency-btn-glow mt-8 inline-flex items-center gap-2 rounded-full px-7 py-3.5 text-sm font-bold transition hover:-translate-y-0.5">
                        <x-icon name="mail" class="h-4 w-4" /> {{ $page->contact_email }}
                    </a>
                @endif
            </div>
        </section>
    @endif

    <section class="bg-white py-14 dark:bg-[#0A1420]">
        <div class="mx-auto max-w-4xl px-4 sm:px-6">
            <h3 class="text-sm font-bold uppercase tracking-wider text-slate-400">More legal &amp; governance pages</h3>
            <div class="mt-4 flex flex-wrap gap-2">
                @foreach ($index as $row)
                    @php $isCurrent = $row->slug === $page->slug; @endphp
                    <a href="{{ route('agency.legal.'.$row->slug) }}"
                       class="rounded-full px-4 py-2 text-xs font-semibold transition {{ $isCurrent ? 'bg-agency-ink text-white dark:bg-white dark:text-agency-ink' : 'bg-slate-100 text-slate-600 hover:bg-slate-200 dark:bg-white/5 dark:text-slate-300 dark:hover:bg-white/10' }}">
                        {{ $row->title_line_1 }} {{ $row->title_line_2 }}
                    </a>
                @endforeach
            </div>
        </div>
    </section>
</x-layouts.agency>
