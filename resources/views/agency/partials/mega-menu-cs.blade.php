@php
    $work = route('agency.our-work');
    $items = [
        ['label' => 'Bright Creative', 'href' => route('agency.portfolio.show', 'bright-creative')],
        ['label' => 'Sparkin', 'href' => route('agency.portfolio.show', 'sparkin')],
        ['label' => 'Nexa Link', 'href' => null],
        ['label' => 'Promxy Demure Store', 'href' => route('agency.portfolio.show', 'promxy-demure-store')],
        ['label' => 'Essential Farm', 'href' => route('agency.portfolio.show', 'essential-farm')],
        ['label' => 'Essential Image', 'href' => route('agency.portfolio.show', 'essential-image')],
        ['label' => 'Whyte Nation', 'href' => route('agency.portfolio.show', 'whyte-nation')],
    ];
@endphp

@if ($mobile ?? false)
    <div>
        <p class="mb-2 text-xs font-bold uppercase tracking-wider text-slate-400">Case Studies</p>
        <div class="space-y-1">
            @foreach ($items as $item)
                @if ($item['href'])
                    <a href="{{ $item['href'] }}" class="block rounded-lg px-2 py-2 font-medium text-slate-700 dark:text-slate-200">{{ $item['label'] }}</a>
                @else
                    <span class="block px-2 py-2 font-medium text-slate-400">{{ $item['label'] }}</span>
                @endif
            @endforeach
            <a href="{{ $work }}" class="block rounded-lg px-2 py-2 font-bold text-agency-sky">More Case Studies →</a>
        </div>
    </div>
@else
    <p class="mb-2 px-2 text-[11px] font-semibold uppercase tracking-wider text-slate-400">See More Of Our Work</p>
    <div class="grid grid-cols-2 gap-1">
        @foreach ($items as $item)
            @if ($item['href'])
                <a href="{{ $item['href'] }}" class="rounded-lg px-2 py-2 text-sm font-semibold text-slate-700 transition hover:bg-agency-sky/5 hover:text-agency-sky dark:text-slate-200 dark:hover:bg-white/5">{{ $item['label'] }}</a>
            @else
                <span class="rounded-lg px-2 py-2 text-sm font-semibold text-slate-400">{{ $item['label'] }}</span>
            @endif
        @endforeach
    </div>
    <a href="{{ $work }}" class="mt-3 inline-flex items-center gap-1 rounded-full bg-agency-sky px-4 py-2 text-xs font-bold text-white transition hover:bg-agency-blue">More Case Studies <x-icon name="arrow-right" class="h-3.5 w-3.5" /></a>
@endif
