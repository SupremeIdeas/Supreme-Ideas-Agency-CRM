@php
    $agency = [
        ['label' => 'About Us', 'desc' => "See why we do what we do (and why we're better than the other guys).", 'icon' => 'menu-about-us', 'href' => route('about')],
        ['label' => 'Blogs And Insights', 'desc' => null, 'icon' => 'menu-blogs', 'href' => route('agency.coming-soon', 'blog')],
        ['label' => 'FAQ', 'desc' => null, 'icon' => 'menu-faq', 'href' => route('agency.coming-soon', 'faq')],
        ['label' => 'Career', 'desc' => 'Wanna join the chaotic good team? See open spots.', 'icon' => 'menu-careers', 'href' => route('agency.coming-soon', 'career')],
    ];
    $communities = [
        ['label' => 'Contact us', 'icon' => 'menu-contact', 'href' => route('agency.talk-to-us')],
        ['label' => 'Client/Customer Stories', 'icon' => 'menu-client-stories', 'href' => route('agency.coming-soon', 'client-stories')],
        ['label' => 'Become A Partner', 'icon' => 'menu-become-partner', 'href' => route('agency.coming-soon', 'become-a-partner')],
        ['label' => 'Affiliate Program', 'icon' => 'menu-affiliate', 'href' => route('agency.coming-soon', 'affiliate-program')],
    ];
    $more = [
        ['label' => 'Publishing Principles', 'slug' => 'publishing-principles'],
        ['label' => 'Feedback Policy', 'slug' => 'feedback-policy'],
        ['label' => 'Staffing Report', 'slug' => 'diversity-report'],
        ['label' => 'Ownership & Funding', 'slug' => 'ownership-funding'],
        ['label' => 'Corrections Policy', 'slug' => 'corrections-policy'],
        ['label' => 'Ethics Policy', 'slug' => 'ethics-policy'],
        ['label' => 'Diversity Policy', 'slug' => 'diversity-policy'],
    ];
@endphp

@if ($mobile ?? false)
    <div>
        <p class="mb-2 text-xs font-bold uppercase tracking-wider text-slate-400">Agency</p>
        <div class="space-y-1">
            @foreach (array_merge($agency, $communities) as $item)
                <a href="{{ $item['href'] }}" class="block rounded-lg px-2 py-2 font-medium text-slate-700 dark:text-slate-200">{{ $item['label'] }}</a>
            @endforeach
            @foreach ($more as $item)
                <a href="{{ route('agency.coming-soon', $item['slug']) }}" class="block rounded-lg px-2 py-2 text-sm text-slate-500 dark:text-slate-400">{{ $item['label'] }}</a>
            @endforeach
        </div>
    </div>
@else
    <div class="grid grid-cols-3 gap-6">
        <div>
            <p class="mb-2 px-2 text-[11px] font-semibold uppercase tracking-wider text-slate-400">Agency</p>
            @foreach ($agency as $item)
                <a href="{{ $item['href'] }}" class="group flex items-start gap-3 rounded-xl px-2 py-2 transition hover:bg-primary/5 dark:hover:bg-white/5">
                    <img src="{{ asset('images/agency/shared/'.$item['icon'].'.webp') }}" alt="" class="mt-0.5 h-8 w-8 shrink-0 rounded-lg object-cover">
                    <span class="min-w-0">
                        <span class="block text-sm font-semibold text-slate-900 group-hover:text-primary dark:text-slate-100">{{ $item['label'] }}</span>
                        @if ($item['desc'])<span class="line-clamp-2 block text-xs text-slate-500 dark:text-slate-400">{{ $item['desc'] }}</span>@endif
                    </span>
                </a>
            @endforeach
        </div>
        <div>
            <p class="mb-2 px-2 text-[11px] font-semibold uppercase tracking-wider text-slate-400">Communities</p>
            @foreach ($communities as $item)
                <a href="{{ $item['href'] }}" class="group flex items-center gap-3 rounded-xl px-2 py-2 transition hover:bg-primary/5 dark:hover:bg-white/5">
                    <img src="{{ asset('images/agency/shared/'.$item['icon'].'.webp') }}" alt="" class="h-8 w-8 shrink-0 rounded-lg object-cover">
                    <span class="text-sm font-semibold text-slate-900 group-hover:text-primary dark:text-slate-100">{{ $item['label'] }}</span>
                </a>
            @endforeach
        </div>
        <div>
            <p class="mb-2 px-2 text-[11px] font-semibold uppercase tracking-wider text-slate-400">More</p>
            @foreach ($more as $item)
                <a href="{{ route('agency.coming-soon', $item['slug']) }}" class="block rounded-lg px-2 py-1.5 text-sm font-medium text-slate-500 transition hover:bg-primary/5 hover:text-primary dark:text-slate-400 dark:hover:bg-white/5">{{ $item['label'] }}</a>
            @endforeach
        </div>
    </div>
    <a href="{{ route('agency.talk-to-us') }}" class="mt-4 inline-flex items-center gap-1 rounded-full bg-primary px-4 py-2 text-xs font-bold text-white transition hover:bg-primary-dark">Contact us</a>
@endif
