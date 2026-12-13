@php
    $legal = \App\Models\AgencyNavLink::group('legal')->published()->ordered()->get();
@endphp

@if ($mobile ?? false)
    <div>
        <p class="mb-2 text-xs font-bold uppercase tracking-wider text-slate-400">Resources — Legal</p>
        <div class="space-y-1">
            @foreach ($legal as $item)
                <a href="{{ $item->href }}" class="block rounded-lg px-2 py-2 font-medium text-slate-700 dark:text-slate-200">{{ $item->label }}</a>
            @endforeach
        </div>
    </div>
@else
    <p class="mb-2 px-2 text-[11px] font-semibold uppercase tracking-wider text-slate-400">Legal</p>
    <div class="grid grid-cols-1 gap-0.5">
        @foreach ($legal as $item)
            <a href="{{ $item->href }}" class="rounded-lg px-2 py-1.5 text-sm font-medium text-slate-600 transition hover:bg-agency-sky/5 hover:text-agency-sky dark:text-slate-300 dark:hover:bg-white/5">{{ $item->label }}</a>
        @endforeach
    </div>
    <a href="{{ route('agency.growth-accelerator') }}" class="mt-3 flex items-center gap-3 rounded-xl border border-agency-yellow/30 bg-agency-yellow/10 px-3 py-3 transition hover:bg-agency-yellow/15 dark:border-white/10 dark:bg-white/5">
        <img src="{{ asset('images/agency/shared/menu-promo-accelerator.webp') }}" alt="" class="h-12 w-16 shrink-0 rounded-lg object-cover">
        <span class="min-w-0">
            <span class="block text-sm font-bold text-slate-900 dark:text-slate-100">Apply For The Growth Accelerator</span>
            <span class="block text-xs text-slate-500 dark:text-slate-400">Turn your online presence into a client-generation system.</span>
        </span>
    </a>
@endif
