@php
    $items = \App\Models\AgencyNavLink::group('services')->published()->ordered()->get();
    $more = ['label' => 'Supreme Ideas On Demand', 'desc' => 'Partnership plan for ongoing core business needs.', 'icon' => 'menu-on-demand', 'href' => route('agency.on-demand')];
@endphp

@if ($mobile ?? false)
    <div>
        <p class="mb-2 text-xs font-bold uppercase tracking-wider text-slate-400">What We Do</p>
        <div class="space-y-1">
            @foreach ($items as $item)
                <a href="{{ $item->href }}" class="block rounded-lg px-2 py-2 font-medium text-slate-700 dark:text-slate-200">{{ $item->label }}</a>
            @endforeach
            <a href="{{ $more['href'] }}" class="block rounded-lg px-2 py-2 font-medium text-slate-700 dark:text-slate-200">{{ $more['label'] }}</a>
        </div>
    </div>
@else
    <div class="grid grid-cols-2 gap-x-6 gap-y-1">
        @foreach ($items as $item)
            <a href="{{ $item->href }}" class="group flex items-start gap-3 rounded-xl px-2 py-2.5 transition hover:bg-agency-sky/5 dark:hover:bg-white/5">
                @if ($item->icon_url)<img src="{{ $item->icon_url }}" alt="" class="mt-0.5 h-9 w-9 shrink-0 rounded-lg object-cover">@endif
                <span class="min-w-0">
                    <span class="block text-sm font-semibold text-slate-900 group-hover:text-agency-sky dark:text-slate-100">{{ $item->label }}</span>
                    @if ($item->description)<span class="line-clamp-2 block text-xs text-slate-500 dark:text-slate-400">{{ $item->description }}</span>@endif
                </span>
            </a>
        @endforeach
    </div>
    <a href="{{ $more['href'] }}" class="mt-3 flex items-center gap-3 rounded-xl border border-agency-sky/15 bg-agency-sky/5 px-3 py-3 transition hover:bg-agency-sky/10 dark:border-white/10 dark:bg-white/5">
        <img src="{{ asset('images/agency/shared/menu-promo-on-demand.webp') }}" alt="" class="h-12 w-16 shrink-0 rounded-lg object-cover">
        <span class="min-w-0">
            <span class="block text-sm font-bold text-slate-900 dark:text-slate-100">{{ $more['label'] }}</span>
            <span class="block text-xs text-slate-500 dark:text-slate-400">{{ $more['desc'] }}</span>
        </span>
        <span class="ml-auto shrink-0 rounded-full bg-agency-sky px-3 py-1.5 text-xs font-bold text-white">Explore</span>
    </a>
@endif
