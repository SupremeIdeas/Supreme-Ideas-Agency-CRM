@php
    $items = [
        ['label' => 'Website Design/Dev', 'desc' => 'Sites built for conversion and user flow.', 'icon' => 'menu-website-dev', 'href' => route('home').'#svc-website-design'],
        ['label' => 'Authentic Branding', 'desc' => 'Brand identity built from the ground up.', 'icon' => 'menu-branding', 'href' => route('home').'#svc-brand-identity'],
        ['label' => 'Digital Marketing', 'desc' => 'Campaigns to reach and convert an audience.', 'icon' => 'menu-digital-marketing', 'href' => route('home').'#svc-full-funnel-marketing'],
        ['label' => 'Social Media Management', 'desc' => 'Strategic content for authority and reach.', 'icon' => 'menu-social-media', 'href' => route('home').'#svc-social-media'],
        ['label' => 'Content Creation', 'desc' => 'Copy and articles that educate and convert.', 'icon' => 'menu-content-creation', 'href' => route('home').'#svc-content-creation'],
        ['label' => 'Video Creation', 'desc' => 'Video designed to stop the scroll.', 'icon' => 'menu-video-creation', 'href' => route('home').'#svc-sales-video'],
        ['label' => 'Business Planning', 'desc' => 'Marketing and growth vision brought to life.', 'icon' => 'menu-business-planning', 'href' => route('home').'#services'],
        ['label' => 'Ai Integration', 'desc' => 'Tuning digital assets for performance.', 'icon' => 'menu-ai-integration', 'href' => route('home').'#svc-ai-agent-dev'],
    ];
    $more = ['label' => 'Supreme Ideas On Demand', 'desc' => 'Partnership plan for ongoing core business needs.', 'icon' => 'menu-on-demand', 'href' => route('agency.on-demand')];
@endphp

@if ($mobile ?? false)
    <div>
        <p class="mb-2 text-xs font-bold uppercase tracking-wider text-slate-400">What We Do</p>
        <div class="space-y-1">
            @foreach (array_merge($items, [$more]) as $item)
                <a href="{{ $item['href'] }}" class="block rounded-lg px-2 py-2 font-medium text-slate-700 dark:text-slate-200">{{ $item['label'] }}</a>
            @endforeach
        </div>
    </div>
@else
    <div class="grid grid-cols-2 gap-x-6 gap-y-1">
        @foreach ($items as $item)
            <a href="{{ $item['href'] }}" class="group flex items-start gap-3 rounded-xl px-2 py-2.5 transition hover:bg-primary/5 dark:hover:bg-white/5">
                <img src="{{ asset('images/agency/shared/'.$item['icon'].'.webp') }}" alt="" class="mt-0.5 h-9 w-9 shrink-0 rounded-lg object-cover">
                <span class="min-w-0">
                    <span class="block text-sm font-semibold text-slate-900 group-hover:text-primary dark:text-slate-100">{{ $item['label'] }}</span>
                    <span class="line-clamp-2 block text-xs text-slate-500 dark:text-slate-400">{{ $item['desc'] }}</span>
                </span>
            </a>
        @endforeach
    </div>
    <a href="{{ $more['href'] }}" class="mt-3 flex items-center gap-3 rounded-xl border border-primary/15 bg-primary/5 px-3 py-3 transition hover:bg-primary/10 dark:border-white/10 dark:bg-white/5">
        <img src="{{ asset('images/agency/shared/menu-promo-on-demand.webp') }}" alt="" class="h-12 w-16 shrink-0 rounded-lg object-cover">
        <span class="min-w-0">
            <span class="block text-sm font-bold text-slate-900 dark:text-slate-100">{{ $more['label'] }}</span>
            <span class="block text-xs text-slate-500 dark:text-slate-400">{{ $more['desc'] }}</span>
        </span>
        <span class="ml-auto shrink-0 rounded-full bg-primary px-3 py-1.5 text-xs font-bold text-white">Explore</span>
    </a>
@endif
