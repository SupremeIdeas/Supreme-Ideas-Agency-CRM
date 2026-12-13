{{-- Real agency "Frequently Asked Question" knowledge base (owner request, 2026-12-13:
     "please this our general FAQ in supremeideas.agency"). Content: 9 topics, 92 real
     Q&A, scraped verbatim from the live site's own embedded HTML — AgencyFaqCategory/
     AgencyFaqItem, admin-editable at Admin > Agency FAQ. --}}
@php
    $subNav = $categories->map(fn ($cat) => ['label' => $cat->title, 'href' => '#'.$cat->slug])->all();

    $searchIndex = [];
    foreach ($categories as $cat) {
        foreach ($cat->items as $item) {
            $searchIndex[] = ['topic' => $cat->slug, 'text' => mb_strtolower($item->question.' '.$item->answer)];
        }
    }
@endphp
<x-layouts.agency title="Frequently Asked Questions" description="Everything you need to know about working with Supreme Ideas Agency — our process, pricing, timelines, and why some things are just a dumb idea." :sub-nav="$subNav">

    <div x-data="{
            query: '',
            index: {{ \Illuminate\Support\Js::from($searchIndex) }},
            get activeTopics() {
                if (this.query.trim() === '') return null;
                const q = this.query.trim().toLowerCase();
                return [...new Set(this.index.filter(i => i.text.includes(q)).map(i => i.topic))];
            },
            topicVisible(slug) { return this.activeTopics === null || this.activeTopics.includes(slug); },
            itemVisible(text) { return this.query.trim() === '' || text.includes(this.query.trim().toLowerCase()); },
            get noResults() { return this.activeTopics !== null && this.activeTopics.length === 0; },
         }">

        {{-- Hero --}}
        <section class="bg-agency-ink py-20 text-white">
            <div class="mx-auto max-w-2xl px-4 text-center sm:px-6">
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-agency-sky">Supreme Knowledge Base</p>
                <h1 class="mt-3 text-4xl font-black leading-tight sm:text-5xl">How can we help you?</h1>
                <p class="mt-4 text-slate-300">Everything you need to know about working with us, our process, and why some things are just a dumb idea. Let some thoughts run wild here.</p>
                <div class="relative mt-8">
                    <x-icon name="search" class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400" />
                    <input type="search" x-model="query" aria-label="Search the FAQ" placeholder="Search a question..."
                           class="w-full rounded-full border border-white/10 bg-white/5 py-3.5 pl-12 pr-4 text-sm text-white placeholder:text-slate-400 focus:border-agency-sky focus:outline-none focus:ring-2 focus:ring-agency-sky/40">
                </div>
            </div>
        </section>

        {{-- Topic quick-jump pills --}}
        <section class="border-b border-slate-200/70 bg-white py-10 dark:border-white/10 dark:bg-[#0A1420]">
            <div class="mx-auto max-w-5xl px-4 sm:px-6">
                <div class="flex flex-wrap justify-center gap-2">
                    @foreach ($categories as $cat)
                        <a href="#{{ $cat->slug }}" x-show="topicVisible('{{ $cat->slug }}')"
                           class="inline-flex items-center gap-1.5 rounded-full bg-slate-100 px-4 py-2 text-sm font-semibold text-agency-ink transition hover:-translate-y-0.5 focus:outline-none focus:ring-2 focus:ring-agency-sky/50 dark:bg-white/10 dark:text-white">
                            {{ $cat->title }} <span class="text-xs font-normal opacity-60">{{ $cat->items->count() }}</span>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>

        <p x-show="noResults" x-cloak class="py-16 text-center text-sm text-slate-500 dark:text-slate-400">
            We couldn't find anything for that. Lol. Nope.
            <button type="button" @click="query = ''" class="ml-1 font-semibold text-agency-sky hover:underline focus:outline-none focus:ring-2 focus:ring-agency-sky/50 rounded">Clear search</button>
        </p>

        {{-- Topics --}}
        @foreach ($categories as $cat)
            <section id="{{ $cat->slug }}" x-show="topicVisible('{{ $cat->slug }}')" x-cloak
                     class="scroll-mt-32 border-b border-slate-200/70 py-16 dark:border-white/10 {{ $loop->odd ? 'bg-slate-50 dark:bg-white/5' : 'bg-white dark:bg-[#0A1420]' }}">
                <div class="mx-auto max-w-3xl px-4 sm:px-6" x-data="{ openFaq: null }">
                    <h2 class="text-2xl font-bold text-slate-900 dark:text-white">{{ $cat->title }}</h2>
                    @if ($cat->blurb)
                        <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">{{ $cat->blurb }}</p>
                    @endif
                    <div class="mt-6 divide-y divide-slate-200/70 rounded-2xl border border-slate-200/70 bg-white px-5 dark:divide-white/10 dark:border-white/10 dark:bg-[#0A1420]">
                        @foreach ($cat->items as $i => $item)
                            @php $itemText = mb_strtolower($item->question.' '.$item->answer); @endphp
                            <div class="py-4" x-show="itemVisible({{ \Illuminate\Support\Js::from($itemText) }})">
                                <button type="button" class="flex w-full items-center justify-between gap-4 rounded text-left font-semibold text-slate-800 focus:outline-none focus:ring-2 focus:ring-agency-sky/50 dark:text-slate-100"
                                        :aria-expanded="openFaq === {{ $i }} ? 'true' : 'false'"
                                        @click="openFaq = openFaq === {{ $i }} ? null : {{ $i }}">
                                    {{ $item->question }}
                                    <x-icon name="chevron-right" class="h-4 w-4 shrink-0 transition" x-bind:class="openFaq === {{ $i }} && 'rotate-90'" />
                                </button>
                                <p class="mt-2 text-sm leading-relaxed text-slate-500 dark:text-slate-400" x-show="openFaq === {{ $i }}" x-cloak>{{ $item->answer }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>
        @endforeach

        {{-- CTA --}}
        <section class="bg-agency-ink py-16 text-center text-white">
            <h2 class="text-2xl font-bold sm:text-3xl">Still stuck? We're real people, not a bot.</h2>
            <a href="{{ route('agency.talk-to-us') }}" wire:navigate class="agency-btn-glow mt-6 inline-flex items-center gap-2 rounded-full px-8 py-3.5 text-sm font-bold transition hover:-translate-y-0.5">
                Talk To Us <x-icon name="arrow-right" class="h-4 w-4" />
            </a>
        </section>
    </div>

</x-layouts.agency>
