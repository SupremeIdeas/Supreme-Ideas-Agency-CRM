@php
    $agencyCol = [
        ['label' => 'About', 'href' => route('about')],
        ['label' => 'Contacts', 'href' => route('agency.talk-to-us')],
        ['label' => 'Become A Partners', 'href' => route('agency.coming-soon', 'become-a-partner')],
        ['label' => 'Blog & Insights', 'href' => route('agency.coming-soon', 'blog')],
        ['label' => 'FAQ', 'href' => route('agency.coming-soon', 'general-faq')],
        ['label' => 'Career', 'href' => route('agency.coming-soon', 'career')],
        ['label' => 'Client & Customer Story', 'href' => route('agency.coming-soon', 'client-stories')],
        ['label' => 'Affiliate program', 'href' => route('agency.coming-soon', 'affiliate-program')],
    ];
    $whatWeDo = [
        ['label' => 'Website Design/Dev', 'href' => route('home').'#svc-website-design'],
        ['label' => 'Digital Branding', 'href' => route('home').'#svc-brand-identity'],
        ['label' => 'Digital Marketing', 'href' => route('home').'#svc-full-funnel-marketing'],
        ['label' => 'Social Media Management', 'href' => route('home').'#svc-social-media'],
        ['label' => 'Content Creation', 'href' => route('home').'#svc-content-creation'],
        ['label' => 'Video Creation', 'href' => route('home').'#svc-sales-video'],
        ['label' => 'Business Planning', 'href' => route('home').'#services'],
        ['label' => 'Ai Integration', 'href' => route('home').'#svc-ai-agent-dev'],
        ['label' => 'Supreme Ideas On Demand', 'href' => route('agency.on-demand')],
    ];
    $resources = [
        ['label' => 'Terms And Condition', 'slug' => 'terms-and-condition'],
        ['label' => 'Privacy And Policy', 'slug' => 'privacy-and-policy'],
        ['label' => 'Cookie And Consent', 'slug' => 'cookie-and-consent'],
        ['label' => 'Cancellation And Refund Policy', 'slug' => 'cancellation-and-refund-policy'],
        ['label' => 'The Honest Disclaimer', 'slug' => 'the-honest-disclaimer'],
        ['label' => 'Security And Compliance Policy', 'slug' => 'security-and-compliance-policy'],
        ['label' => 'Intellectual Property (IP) & DMCA Policy', 'slug' => 'intellectual-property-ip-dmca-policy'],
        ['label' => 'Acceptable Use Policy', 'slug' => 'acceptable-use-policy'],
    ];
    $socials = [
        ['label' => 'X', 'href' => 'https://x.com/supremeideasx', 'icon' => 'at-sign'],
        ['label' => 'Instagram', 'href' => 'https://www.instagram.com/supreme_ideas_creative_agency', 'icon' => 'camera'],
        ['label' => 'Facebook', 'href' => 'https://web.facebook.com/profile.php?id=61566572903173', 'icon' => 'globe'],
        ['label' => 'LinkedIn', 'href' => 'https://www.linkedin.com/in/frank-charles-ebubedike-1b5205376', 'icon' => 'briefcase'],
        ['label' => 'TikTok', 'href' => 'https://www.tiktok.com/@iamfrankcharles', 'icon' => 'film'],
    ];
@endphp
<footer class="border-t border-white/10 bg-navy text-slate-300">
    <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6">
        <div class="grid gap-10 md:grid-cols-5">
            <div class="md:col-span-2">
                <img src="{{ asset('images/agency/shared/logo-landscape.webp') }}" alt="Supreme Ideas Agency" class="h-8 w-auto brightness-0 invert">
                <p class="mt-4 max-w-xs text-sm text-slate-400">Your trusted Revolutionary Creative &amp; Digital Agency.</p>
                <div class="mt-5 space-y-1 text-sm text-slate-400">
                    <p>N0. 3 New American Street, Onitsha, Nigeria</p>
                    <p>307 Euston Rd, London, NW1 3AD</p>
                    <p>4th Floor Imperial House, 15 Kingsway, London, WC2B 6UN</p>
                </div>
                <div class="mt-5 flex gap-2">
                    @foreach ($socials as $s)
                        <a href="{{ $s['href'] }}" target="_blank" rel="noopener" aria-label="{{ $s['label'] }}"
                           class="flex h-9 w-9 items-center justify-center rounded-full border border-white/10 text-slate-300 transition hover:border-primary hover:text-primary"><x-icon name="{{ $s['icon'] }}" class="h-4 w-4" /></a>
                    @endforeach
                </div>
            </div>
            <div>
                <p class="mb-3 text-xs font-bold uppercase tracking-wider text-slate-500">Agency</p>
                <ul class="space-y-2 text-sm">
                    @foreach ($agencyCol as $l)<li><a href="{{ $l['href'] }}" class="text-slate-400 transition hover:text-primary">{{ $l['label'] }}</a></li>@endforeach
                </ul>
            </div>
            <div>
                <p class="mb-3 text-xs font-bold uppercase tracking-wider text-slate-500">What We Do</p>
                <ul class="space-y-2 text-sm">
                    @foreach ($whatWeDo as $l)<li><a href="{{ $l['href'] }}" class="text-slate-400 transition hover:text-primary">{{ $l['label'] }}</a></li>@endforeach
                </ul>
            </div>
            <div>
                <p class="mb-3 text-xs font-bold uppercase tracking-wider text-slate-500">Resources</p>
                <ul class="space-y-2 text-sm">
                    @foreach ($resources as $l)<li><a href="{{ route('agency.coming-soon', $l['slug']) }}" class="text-slate-400 transition hover:text-primary">{{ $l['label'] }}</a></li>@endforeach
                </ul>
            </div>
        </div>
        <div class="mt-12 flex flex-col items-center justify-between gap-3 border-t border-white/10 pt-6 text-xs text-slate-500 sm:flex-row">
            <p>Supreme Ideas is a Revolutionary Creative Agency operated by Frank Charles.</p>
            <p>&copy; 2019–{{ date('Y') }} Supreme Ideas Agency — All Rights Reserved.</p>
        </div>
    </div>
</footer>
