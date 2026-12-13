@php
    $agencyCol = \App\Models\AgencyNavLink::group('footer_agency')->published()->ordered()->get();
    $whatWeDoOnDemand = ['label' => 'Supreme Ideas On Demand', 'href' => route('agency.on-demand')];
    $whatWeDo = \App\Models\AgencyNavLink::group('services')->published()->ordered()->get();
    $resources = \App\Models\AgencyNavLink::group('legal')->published()->ordered()->get();
    $socials = \App\Models\AgencyNavLink::group('social')->published()->ordered()->get();
@endphp
<footer class="border-t border-white/10 bg-agency-ink text-slate-300">
    <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6">
        <div class="grid gap-10 md:grid-cols-5">
            <div class="md:col-span-2">
                <img src="{{ asset('images/agency/shared/logo-landscape.webp') }}" alt="Supreme Ideas Agency" class="h-8 w-auto brightness-0 invert">
                <p class="mt-4 max-w-xs text-sm text-slate-400">{{ \App\Support\AgencyContent::get('footer.tagline') }}</p>
                <div class="mt-5 space-y-1 text-sm text-slate-400">
                    <p>{{ \App\Support\AgencyContent::get('footer.address_1') }}</p>
                    <p>{{ \App\Support\AgencyContent::get('footer.address_2') }}</p>
                    <p>{{ \App\Support\AgencyContent::get('footer.address_3') }}</p>
                </div>
                <div class="mt-5 flex gap-2">
                    @foreach ($socials as $s)
                        <a href="{{ $s->href }}" target="_blank" rel="noopener" aria-label="{{ $s->label }}"
                           class="flex h-9 w-9 items-center justify-center rounded-full border border-white/10 text-slate-300 transition hover:border-agency-sky hover:text-agency-sky"><x-icon name="{{ $s->icon }}" class="h-4 w-4" /></a>
                    @endforeach
                </div>
            </div>
            <div>
                <p class="mb-3 text-xs font-bold uppercase tracking-wider text-slate-500">Agency</p>
                <ul class="space-y-2 text-sm">
                    @foreach ($agencyCol as $l)<li><a href="{{ $l->href }}" class="text-slate-400 transition hover:text-agency-sky">{{ $l->label }}</a></li>@endforeach
                </ul>
            </div>
            <div>
                <p class="mb-3 text-xs font-bold uppercase tracking-wider text-slate-500">What We Do</p>
                <ul class="space-y-2 text-sm">
                    @foreach ($whatWeDo as $l)<li><a href="{{ $l->href }}" class="text-slate-400 transition hover:text-agency-sky">{{ $l->label }}</a></li>@endforeach
                    <li><a href="{{ $whatWeDoOnDemand['href'] }}" class="text-slate-400 transition hover:text-agency-sky">{{ $whatWeDoOnDemand['label'] }}</a></li>
                </ul>
            </div>
            <div>
                <p class="mb-3 text-xs font-bold uppercase tracking-wider text-slate-500">Resources</p>
                <ul class="space-y-2 text-sm">
                    @foreach ($resources as $l)<li><a href="{{ $l->href }}" class="text-slate-400 transition hover:text-agency-sky">{{ $l->label }}</a></li>@endforeach
                </ul>
            </div>
        </div>
        <div class="mt-12 flex flex-col items-center justify-between gap-3 border-t border-white/10 pt-6 text-xs text-slate-500 sm:flex-row">
            <p>{{ \App\Support\AgencyContent::get('footer.operator_line') }}</p>
            <p>&copy; 2019–{{ date('Y') }} {{ \App\Support\AgencyContent::get('footer.copyright_suffix') }}</p>
        </div>
    </div>
</footer>
