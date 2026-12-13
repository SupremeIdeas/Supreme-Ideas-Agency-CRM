{{-- Premium /frequently-asked-question page (owner feedback, 2026-12-13:
     "check naara.app... how premium the general FAQ UI/UX and behavior
     looks like") — ports the inherited NaaraSim /faq page's interaction
     design (glass hero, sticky sidebar, mobile topic scrubber, solo-open
     accordion, live search with highlighting, floating back-to-top,
     glowing gradient CTA — resources/views/marketing/faq.blade.php +
     resources/js/faq-page.js), reskinned to Supreme Ideas Agency's own
     real brand (agency-faq.css / agency-faq-page.js) instead of
     NaaraSim's teal/gold. That page is master's own dedicated SaaS-app
     FAQ for eSIM/Numbers customers and stays untouched — this is a
     separate feature for the public marketing site. --}}
@php
    $totalAnswers = \App\Support\AgencyFaqContent::totalAnswerCount();

    $scrubLabels = [
        'website-design' => 'Web', 'content-creation' => 'Content', 'authentic-branding' => 'Brand',
        'video-creation' => 'Video', 'digital-marketing' => 'Market', 'business-planning' => 'Plan',
        'social-media' => 'Social', 'ai-integration' => 'AI', 'on-demand' => 'Demand',
    ];
    $serviceTags = [
        'website-design' => ['route' => 'agency.service.web-design', 'label' => 'See our Website Design service'],
        'content-creation' => ['route' => 'agency.service.content-creation', 'label' => 'See our Content Creation service'],
        'authentic-branding' => ['route' => 'agency.service.authentic-branding', 'label' => 'See our Branding service'],
        'video-creation' => ['route' => 'agency.service.video-creation', 'label' => 'See our Video Creation service'],
        'digital-marketing' => ['route' => 'agency.service.digital-marketing', 'label' => 'See our Digital Marketing service'],
        'business-planning' => ['route' => 'agency.service.business-planning', 'label' => 'See our Business Planning service'],
        'social-media' => ['route' => 'agency.service.social-media-management', 'label' => 'See our Social Media service'],
        'ai-integration' => ['route' => 'agency.service.ai-integration', 'label' => 'See our AI Integration service'],
        'on-demand' => ['route' => 'agency.on-demand', 'label' => 'See Supreme Ideas On-Demand'],
    ];
@endphp
<x-layouts.agency title="Frequently Asked Questions" description="Real answers to the questions clients actually ask — website design, branding, marketing, video, AI and more.">
    <div class="agency-faq-page" data-agency-faq-page>
        <header class="af-hero">
            <div class="af-hero-glow"></div>
            <div class="af-hero-glow-gold"></div>
            <div class="af-hero-content">
                <div class="af-hero-copy">
                    <span class="af-badge"><span class="af-badge-dot"></span>Supreme Knowledge Base</span>
                    <h1 class="af-hero-title">How can we help you?</h1>
                    <hr class="af-hero-rule">
                    <p class="af-hero-desc">Real, blunt answers to the questions clients actually ask us — no corporate fluff, just what you need to know before we start.</p>
                </div>
                <div class="af-hero-stats">
                    <div class="af-stat"><span class="af-stat-icon"><x-icon name="layers" class="h-4 w-4" /></span><span><strong>{{ $categories->count() }}</strong> Topics</span></div>
                    <div class="af-stat-divider"></div>
                    <div class="af-stat"><span class="af-stat-icon"><x-icon name="message-circle" class="h-4 w-4" /></span><span><strong>{{ $totalAnswers }}</strong> Real Answers</span></div>
                    <div class="af-stat-divider"></div>
                    <div class="af-stat"><span class="af-stat-icon"><x-icon name="zap" class="h-4 w-4" /></span><span><strong>100%</strong> No Fluff</span></div>
                </div>
                <div class="af-search-wrap">
                    <div class="af-search-inner">
                        <x-icon name="search" class="h-4 w-4" />
                        <input type="text" data-agency-faq-search placeholder="Search the knowledge base…" aria-label="Search the FAQ">
                        <button type="button" class="af-search-btn">Search</button>
                    </div>
                </div>
            </div>
        </header>

        <div class="af-overlap">
            <div class="af-layout" data-agency-faq-root>
                <aside class="af-sidebar">
                    <nav class="af-sidebar-nav" aria-label="FAQ Topics">
                        <p class="af-nav-title">Topics</p>
                        @foreach ($categories as $i => $cat)
                            <a href="#{{ $cat->slug }}" class="af-sidebar-link {{ $i === 0 ? 'active' : '' }}" data-target="{{ $cat->slug }}">
                                {{ $cat->title }} <span class="chip">{{ $cat->items->count() }}</span>
                            </a>
                        @endforeach
                        <div class="af-sidebar-services">
                            <p>Explore</p>
                            <a href="{{ route('about') }}" class="af-service-link">About Us</a>
                            <a href="{{ route('agency.our-work') }}" class="af-service-link">Our Work</a>
                            <a href="{{ route('agency.blog.index') }}" class="af-service-link">Blog &amp; Insights</a>
                            <a href="{{ route('agency.talk-to-us') }}" class="af-service-link">Talk To Us</a>
                        </div>
                    </nav>
                </aside>

                <div class="af-scrubber" role="navigation" aria-label="Jump to topic">
                    <span class="scrubf-hint" aria-hidden="true">Swipe topics</span>
                    <div class="scrubf-track" data-scrubf-track tabindex="-1">
                    @foreach ($categories as $i => $cat)
                        <a href="#{{ $cat->slug }}" class="scrubf-node {{ $i === 0 ? 'active' : '' }}" data-target="{{ $cat->slug }}" title="{{ $cat->title }}">{{ $scrubLabels[$cat->slug] ?? \Illuminate\Support\Str::limit($cat->title, 6, '') }}</a>
                    @endforeach
                    </div>
                </div>

                <main class="af-main">
                    <div class="af-empty" data-agency-faq-empty>
                        <h3>No answers found</h3>
                        <p>We couldn't find anything matching your search. Try a different word, or just ask us directly.</p>
                        <a href="{{ route('agency.talk-to-us') }}" class="agency-btn-glow inline-flex rounded-full px-6 py-3 text-sm font-bold">Talk To Us</a>
                    </div>

                    @foreach ($categories as $i => $cat)
                        <section id="{{ $cat->slug }}" class="af-section {{ $i === 0 ? 'active-section' : '' }}" data-category="{{ $cat->slug }}">
                            <header class="af-cat-header">
                                <p class="af-cat-eyebrow">Topic {{ $i + 1 }} of {{ $categories->count() }}</p>
                                <h2>{{ $cat->title }}</h2>
                                @if ($cat->blurb)<p>{{ $cat->blurb }}</p>@endif
                                @php($tag = $serviceTags[$cat->slug] ?? null)
                                @if ($tag && \Illuminate\Support\Facades\Route::has($tag['route']))
                                    <a href="{{ route($tag['route']) }}" wire:navigate class="af-service-tag">
                                        <x-icon name="chevron-right" class="h-3 w-3" />
                                        {{ $tag['label'] }}
                                    </a>
                                @endif
                            </header>
                            <div class="af-accordion">
                                @foreach ($cat->items as $item)
                                    <details class="af-faq-item">
                                        <summary class="af-faq-summary"><span class="af-faq-q">{{ $item->question }}</span><div class="af-toggle"></div></summary>
                                        <div class="af-faq-answer">{{ $item->answer }}</div>
                                    </details>
                                @endforeach
                            </div>
                        </section>
                    @endforeach
                </main>
            </div>

            <section class="af-cta-section" data-agency-faq-cta>
                <div class="af-cta-content">
                    <p class="af-cta-eyebrow">Still stuck?</p>
                    <h2 class="af-cta-title">Let's talk it through<br><em class="af-grad-text" style="font-style: normal;">— no sales pitch, promise.</em></h2>
                    <p class="af-cta-desc">If your question isn't answered above, message us directly. A real person replies, not a bot.</p>
                    <div class="af-cta-actions">
                        <a href="{{ route('agency.talk-to-us') }}" class="af-cta-btn-main">Talk To Us <x-icon name="chevron-right" class="h-4 w-4" /></a>
                        <a href="{{ route('agency.our-work') }}" class="af-cta-btn-ghost">See Our Work</a>
                    </div>
                </div>
            </section>
        </div>

        <button type="button" class="af-btt" data-agency-faq-btt aria-label="Back to top">
            <x-icon name="chevron-right" class="h-4 w-4 -rotate-90" />
        </button>
    </div>
</x-layouts.agency>
