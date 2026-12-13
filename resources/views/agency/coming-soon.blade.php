@php
    $titles = [
        'guides' => 'Guides', 'terms-and-condition' => 'Terms And Condition', 'privacy-and-policy' => 'Privacy And Policy',
        'cookie-and-consent' => 'Cookie And Consent', 'cancellation-and-refund-policy' => 'Cancellation And Refund Policy',
        'the-honest-disclaimer' => 'The Honest Disclaimer', 'security-and-compliance-policy' => 'Security And Compliance Policy',
        'intellectual-property-ip-dmca-policy' => 'Intellectual Property (IP) & DMCA Policy', 'acceptable-use-policy' => 'Acceptable Use Policy',
        'blog' => 'Blogs And Insights', 'faq' => 'Frequently Asked Questions', 'general-faq' => 'Frequently Asked Questions',
        'career' => 'Careers', 'client-stories' => 'Client & Customer Stories', 'become-a-partner' => 'Become A Partner',
        'affiliate-program' => 'Affiliate Program', 'publishing-principles' => 'Publishing Principles', 'feedback-policy' => 'Feedback Policy',
        'diversity-report' => 'Staffing Report', 'ownership-funding' => 'Ownership & Funding', 'corrections-policy' => 'Corrections Policy',
        'ethics-policy' => 'Ethics Policy', 'diversity-policy' => 'Diversity Policy',
    ];
    $title = $titles[$slug] ?? \Illuminate\Support\Str::title(str_replace('-', ' ', $slug));
@endphp
<x-layouts.agency :title="$title">
    <div class="mx-auto flex min-h-[60vh] max-w-2xl flex-col items-center justify-center px-4 py-24 text-center">
        <span class="flex h-16 w-16 items-center justify-center rounded-full bg-agency-sky/10 text-agency-sky dark:bg-agency-sky/20"><x-icon name="clock" class="h-8 w-8" /></span>
        <h1 class="mt-6 text-2xl font-bold text-slate-900 dark:text-white sm:text-3xl">{{ $title }}</h1>
        <p class="mt-3 text-slate-500 dark:text-slate-400">This page is being rebuilt on our new platform and will be back shortly. In the meantime, talk to us directly.</p>
        <a href="{{ route('agency.talk-to-us') }}" class="agency-btn-glow mt-6 inline-flex items-center gap-2 rounded-full px-6 py-3 text-sm font-bold transition hover:-translate-y-0.5">Talk To Us <x-icon name="arrow-right" class="h-4 w-4" /></a>
    </div>
</x-layouts.agency>
