@php
    $agency = \App\Models\AgencyNavLink::group('mega_agency')->published()->ordered()->get();
    $communities = \App\Models\AgencyNavLink::group('mega_communities')->published()->ordered()->get();
    $more = \App\Models\AgencyNavLink::group('mega_more')->published()->ordered()->get();
@endphp

@if ($mobile ?? false)
    <div>
        <p class="mb-2 text-xs font-bold uppercase tracking-wider text-slate-400">Agency</p>
        <div class="space-y-1">
            @foreach ($agency->concat($communities) as $item)
                <a href="{{ $item->href }}" class="block rounded-lg px-2 py-2 font-medium text-slate-700 dark:text-slate-200">{{ $item->label }}</a>
            @endforeach
            @foreach ($more as $item)
                <a href="{{ $item->href }}" class="block rounded-lg px-2 py-2 text-sm text-slate-500 dark:text-slate-400">{{ $item->label }}</a>
            @endforeach
        </div>
    </div>
@else
    <div class="grid grid-cols-3 gap-6">
        <div>
            <p class="mb-2 px-2 text-[11px] font-semibold uppercase tracking-wider text-slate-400">Agency</p>
            @foreach ($agency as $item)
                <a href="{{ $item->href }}" class="group flex items-start gap-3 rounded-xl px-2 py-2 transition hover:bg-agency-sky/5 dark:hover:bg-white/5">
                    @if ($item->icon_url)<img src="{{ $item->icon_url }}" alt="" class="mt-0.5 h-8 w-8 shrink-0 rounded-lg object-cover">@endif
                    <span class="min-w-0">
                        <span class="block text-sm font-semibold text-slate-900 group-hover:text-agency-sky dark:text-slate-100">{{ $item->label }}</span>
                        @if ($item->description)<span class="line-clamp-2 block text-xs text-slate-500 dark:text-slate-400">{{ $item->description }}</span>@endif
                    </span>
                </a>
            @endforeach
        </div>
        <div>
            <p class="mb-2 px-2 text-[11px] font-semibold uppercase tracking-wider text-slate-400">Communities</p>
            @foreach ($communities as $item)
                <a href="{{ $item->href }}" class="group flex items-center gap-3 rounded-xl px-2 py-2 transition hover:bg-agency-sky/5 dark:hover:bg-white/5">
                    @if ($item->icon_url)<img src="{{ $item->icon_url }}" alt="" class="h-8 w-8 shrink-0 rounded-lg object-cover">@endif
                    <span class="text-sm font-semibold text-slate-900 group-hover:text-agency-sky dark:text-slate-100">{{ $item->label }}</span>
                </a>
            @endforeach
        </div>
        <div>
            <p class="mb-2 px-2 text-[11px] font-semibold uppercase tracking-wider text-slate-400">More</p>
            @foreach ($more as $item)
                <a href="{{ $item->href }}" class="block rounded-lg px-2 py-1.5 text-sm font-medium text-slate-500 transition hover:bg-agency-sky/5 hover:text-agency-sky dark:text-slate-400 dark:hover:bg-white/5">{{ $item->label }}</a>
            @endforeach
        </div>
    </div>
    <a href="{{ route('agency.talk-to-us') }}" class="mt-4 inline-flex items-center gap-1 rounded-full bg-agency-sky px-4 py-2 text-xs font-bold text-white transition hover:bg-agency-blue">Contact us</a>
@endif
