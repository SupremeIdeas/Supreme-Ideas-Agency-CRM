@php
    $logos = ['logo-sparkin' => 'Sparkin', 'logo-flip-kodes' => 'Flip Kodes', 'logo-essential-farm' => 'Essential Farm', 'logo-destiny-furniture' => 'Destiny Furniture', 'logo-ndundu' => 'Ndundu', 'logo-goodness' => 'Goodness', 'logo-anaconder' => 'Anaconder', 'logo-2warrior-hub' => '2Warrior Hub'];
    $architecture = ['Brand Foundation Architecture', 'Conversion-Focused Web Infrastructure', 'Intelligent Marketing Engine', 'Content Authority Layer', 'Automation & AI Optimization'];
    $roadmap = ['Strategic Discovery', 'Ecosystem Blueprint', 'Infrastructure Development', 'Market Activation', 'Optimization & Expansion'];
    $advantage = ['Faster Market Positioning', 'Stronger Customer Trust', 'Higher Conversion Potential', 'Scalable Growth Infrastructure'];
    $cases = [
        ['img' => 'case-essential-farm', 'name' => 'Essential Farm', 'n' => '01', 'url' => 'https://essential-farm.com', 'stat' => null],
        ['img' => 'case-stomenka-bright-creative', 'name' => 'Stomenka', 'n' => '02', 'url' => 'https://stomenka.online', 'stat' => 'Accelerated — Customer Acquisition Velocity'],
        ['img' => 'case-stomenka-bright-creative', 'name' => 'Bright Creative', 'n' => '03', 'url' => 'https://brightcreative.site', 'stat' => null],
    ];
    $steps = [
        ['img' => 'step-01-submit', 'title' => 'Submit Your Application'],
        ['img' => 'step-02-validation', 'title' => 'Slot Validation'],
        ['img' => 'step-03-onboarding', 'title' => 'Accelerator Onboarding'],
        ['img' => 'step-04-development', 'title' => 'Digital Infrastructure Development'],
    ];
    $faqs = [
        ['What does the full suite service include?', 'Brand foundation, a conversion-ready website, a marketing engine, content, and automation — built as one connected system rather than separate add-ons.'],
        ['Why are these packages priced much lower than the normal market cost?', "A comparable bundle from separate specialists typically runs £30,000–£80,000. The Accelerator exists to make that same infrastructure reachable for growing businesses, at a scale the team can actually deliver well."],
        ['Is the website built from a template or fully custom?', "Fully custom to your brand and conversion goals — not a reskinned template."],
        ['How does the AI customer support system work?', 'An AI agent trained on your business handles first-line questions and hands off to your team when it should.'],
        ['How long does it take to complete the project?', 'Launch Suite: about 3–5 weeks. Growth Suite: about 5–7 weeks. Business Accelerator: about 7–9 weeks. Enterprise Domination: about 9–12 weeks.'],
        ['What is Supreme Ideas On Demand?', 'An optional ongoing partnership for continued design, dev and content work after your core build ships — see the On Demand page.'],
        ['Do I fully own my website and assets after the project?', 'Yes — full ownership of the final assets once the project is delivered.'],
        ['What kind of support do I receive after the website launches?', '6 or 12 months of maintenance is included, depending on the suite.'],
    ];
    $suites = ['Launch Suite', 'Growth Suite', 'Business Accelerator', 'Enterprise Domination'];
@endphp
<x-layouts.agency title="Mid-Year Growth Accelerator" description="The complete digital engine your business needs to scale. Turn your online presence into a scalable client and customer-generation system.">

    <section class="bg-agency-ink py-20 text-white">
        <div class="mx-auto max-w-4xl px-4 text-center sm:px-6">
            <h1 class="text-4xl font-black leading-tight sm:text-5xl">{{ \App\Support\AgencyContent::get('growth_accelerator.hero.title') }}</h1>
            <p class="mt-4 text-lg text-slate-300">{{ \App\Support\AgencyContent::get('growth_accelerator.hero.body') }}</p>
            <div class="mt-8 grid grid-cols-3 gap-6">
                <div><p class="agency-gradient-text text-3xl font-black">{{ \App\Support\AgencyContent::get('growth_accelerator.hero.stat1_value') }}</p><p class="text-xs text-slate-400">{{ \App\Support\AgencyContent::get('growth_accelerator.hero.stat1_label') }}</p></div>
                <div><p class="agency-gradient-text text-3xl font-black">{{ \App\Support\AgencyContent::get('growth_accelerator.hero.stat2_value') }}</p><p class="text-xs text-slate-400">{{ \App\Support\AgencyContent::get('growth_accelerator.hero.stat2_label') }}</p></div>
                <div><p class="agency-gradient-text text-3xl font-black">{{ \App\Support\AgencyContent::get('growth_accelerator.hero.stat3_value') }}</p><p class="text-xs text-slate-400">{{ \App\Support\AgencyContent::get('growth_accelerator.hero.stat3_label') }}</p></div>
            </div>
            <a href="#apply" class="agency-btn-glow mt-8 inline-flex rounded-full px-7 py-3.5 text-sm font-bold transition hover:-translate-y-0.5">{{ \App\Support\AgencyContent::get('growth_accelerator.hero.cta_label') }}</a>
        </div>
    </section>

    <section class="overflow-hidden border-y border-slate-200/70 bg-slate-50 py-10 dark:border-white/10 dark:bg-white/5">
        <p class="mb-5 text-center text-xs font-bold uppercase tracking-wider text-slate-400">Transformed Businesses</p>
        <div class="flex flex-wrap items-center justify-center gap-10 px-4 grayscale">
            @foreach ($logos as $file => $name)
                <img src="{{ asset('images/agency/on-demand/'.$file.'.webp') }}" alt="{{ $name }}" class="h-7 w-auto opacity-70">
            @endforeach
        </div>
    </section>

    <section class="bg-white py-16 dark:bg-[#0A1420]">
        <div class="mx-auto max-w-3xl px-4 text-center sm:px-6">
            <h2 class="text-2xl font-bold text-slate-900 dark:text-white sm:text-3xl">Most businesses don't have a traffic problem. They have a disconnected system.</h2>
            <img src="{{ asset('images/agency/accelerator/video-thumb.webp') }}" alt="Growth Accelerator Strategy Video" class="mx-auto mt-8 max-w-2xl rounded-2xl shadow-xl">
        </div>
    </section>

    <section class="bg-slate-50 py-16 dark:bg-white/5">
        <div class="mx-auto max-w-4xl px-4 sm:px-6">
            <h2 class="text-center text-2xl font-bold text-slate-900 dark:text-white">The Architecture Behind a True Digital Growth Ecosystem</h2>
            <img src="{{ asset('images/agency/accelerator/architecture.webp') }}" alt="Midyear Growth Accelerator" class="mx-auto mt-6 max-w-xl rounded-2xl">
            <div class="mt-8 grid gap-3 sm:grid-cols-2">
                @foreach ($architecture as $a)<div class="rounded-lg border border-slate-200/70 px-4 py-3 text-sm font-semibold text-slate-700 dark:border-white/10 dark:text-slate-200">{{ $a }}</div>@endforeach
            </div>
            <p class="mt-6 text-center font-bold text-slate-800 dark:text-white">Build your synchronized growth engine.</p>
            <div class="mt-4 text-center"><a href="#apply" class="agency-btn-glow inline-flex rounded-full px-6 py-3 text-sm font-bold transition hover:-translate-y-0.5">Apply for Accelerator</a></div>
        </div>
    </section>

    <section class="bg-white py-16 dark:bg-[#0A1420]">
        <div class="mx-auto max-w-4xl px-4 sm:px-6">
            <h2 class="text-center text-2xl font-bold text-slate-900 dark:text-white">The Transformation Roadmap</h2>
            <div class="mt-8 flex flex-wrap justify-center gap-3">
                @foreach ($roadmap as $i => $r)<span class="rounded-full border border-slate-200/70 px-4 py-2 text-sm font-semibold text-slate-700 dark:border-white/10 dark:text-slate-200">{{ $i + 1 }}. {{ $r }}</span>@endforeach
            </div>
            <div class="mt-6 text-center"><a href="#apply" class="agency-btn-glow inline-flex rounded-full px-6 py-3 text-sm font-bold transition hover:-translate-y-0.5">Start Your Acceleration</a></div>
        </div>
    </section>

    <section class="bg-slate-50 py-16 dark:bg-white/5">
        <div class="mx-auto max-w-4xl px-4 sm:px-6">
            <h2 class="text-center text-2xl font-bold text-slate-900 dark:text-white">The Strategic Advantage</h2>
            <div class="mt-8 grid gap-4 sm:grid-cols-2">
                @foreach ($advantage as $a)<div class="rounded-xl bg-white p-4 text-center text-sm font-bold text-slate-700 shadow-sm dark:bg-[#0A1420] dark:text-slate-200">{{ $a }}</div>@endforeach
            </div>
        </div>
    </section>

    <section class="bg-white py-16 dark:bg-[#0A1420]">
        <div class="mx-auto max-w-5xl px-4 sm:px-6">
            <h2 class="text-center text-2xl font-bold text-slate-900 dark:text-white">Proof in Motion: Real Businesses. Real Transformation.</h2>
            <p class="mx-auto mt-2 max-w-md text-center text-xs text-slate-400">Individual results vary by business, market and execution.</p>
            <div class="mt-10 grid gap-6 sm:grid-cols-3">
                @foreach ($cases as $c)
                    <a href="{{ $c['url'] }}" target="_blank" rel="noopener" class="overflow-hidden rounded-2xl border border-slate-200/70 bg-slate-50 transition hover:-translate-y-1 hover:shadow-lg dark:border-white/10 dark:bg-white/5">
                        <img src="{{ asset('images/agency/accelerator/'.$c['img'].'.webp') }}" alt="{{ $c['name'] }} Proof Thumbnail" class="h-32 w-full object-cover">
                        <div class="p-4"><p class="text-xs font-bold text-agency-sky">Case {{ $c['n'] }}</p><h3 class="font-bold text-slate-900 dark:text-white">{{ $c['name'] }}</h3>@if($c['stat'])<p class="mt-1 text-xs text-slate-500 dark:text-slate-400">{{ $c['stat'] }}</p>@endif</div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <section class="bg-slate-50 py-16 dark:bg-white/5">
        <div class="mx-auto max-w-4xl px-4 sm:px-6">
            <h2 class="text-center text-2xl font-bold text-slate-900 dark:text-white">Growth Suites</h2>
            <p class="text-center text-sm text-slate-500 dark:text-slate-400">Flexible Digital Growth Infrastructure</p>
            <div class="mt-8 flex flex-wrap justify-center gap-3">
                @foreach ($suites as $s)<span class="rounded-full bg-white px-4 py-2 text-sm font-bold text-slate-700 shadow-sm dark:bg-[#0A1420] dark:text-slate-200">{{ $s }}</span>@endforeach
            </div>
            <div class="mt-8 grid gap-3 sm:grid-cols-4">
                @foreach (['Strategic Positioning', 'Conversion Infrastructure', 'Intelligent Marketing', 'Growth Advisory'] as $v)
                    <div class="rounded-lg bg-white p-3 text-center text-xs font-bold text-slate-600 dark:bg-[#0A1420] dark:text-slate-300">{{ $v }}</div>
                @endforeach
            </div>
            <p class="mt-6 text-center text-xs font-bold uppercase tracking-wider text-agency-blue">Strategic Initiative — Limited Access Growth Engineering</p>
        </div>
    </section>

    <section class="bg-white py-16 dark:bg-[#0A1420]">
        <div class="mx-auto max-w-5xl px-4 sm:px-6">
            <h2 class="text-center text-2xl font-bold text-slate-900 dark:text-white">What Happens After You Apply</h2>
            <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($steps as $i => $s)
                    <div class="overflow-hidden rounded-2xl border border-slate-200/70 dark:border-white/10">
                        <img src="{{ asset('images/agency/accelerator/'.$s['img'].'.webp') }}" alt="{{ $s['title'] }}" class="h-28 w-full object-cover">
                        <div class="p-4"><p class="text-xs font-bold text-agency-sky">Step {{ $i + 1 }}</p><p class="text-sm font-bold text-slate-900 dark:text-white">{{ $s['title'] }}</p>
                        @if ($i === 1)<ul class="mt-2 space-y-1 text-xs text-slate-500 dark:text-slate-400"><li>Review the application and business model</li><li>Confirm slot availability</li><li>Check the project fits the infrastructure</li></ul>@endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="bg-slate-50 py-16 dark:bg-white/5">
        <div class="mx-auto max-w-3xl px-4 sm:px-6">
            <h2 class="text-center text-xl font-bold text-slate-900 dark:text-white">A Quick Note From the Founder</h2>
            <blockquote class="mt-6 rounded-2xl border border-slate-200/70 bg-white p-6 text-center italic text-slate-600 dark:border-white/10 dark:bg-[#0A1420] dark:text-slate-300">
                "Slots are limited each round, and the form closes once they fill. We look forward to learning more about your business."
            </blockquote>
            <p class="mt-3 text-center text-sm font-bold text-slate-700 dark:text-slate-200">— Frank Charles Ebubedike, CEO &amp; Managing Director</p>
        </div>
    </section>

    <section class="bg-white py-16 dark:bg-[#0A1420]">
        <div class="mx-auto max-w-3xl px-4 sm:px-6">
            <h2 class="text-center text-2xl font-bold text-slate-900 dark:text-white">Got Questions? We've Got Answers!</h2>
            <div class="mt-8 divide-y divide-slate-200/70 dark:divide-white/10" x-data="{ openFaq: null }">
                @foreach ($faqs as $i => $f)
                    <div class="py-4">
                        <button type="button" class="flex w-full items-center justify-between text-left font-semibold text-slate-800 dark:text-slate-100" @click="openFaq = openFaq === {{ $i }} ? null : {{ $i }}">
                            {{ $f[0] }}
                            <x-icon name="chevron-right" class="h-4 w-4 shrink-0 transition" x-bind:class="openFaq === {{ $i }} && 'rotate-90'" />
                        </button>
                        <p class="mt-2 text-sm text-slate-500 dark:text-slate-400" x-show="openFaq === {{ $i }}" x-cloak>{{ $f[1] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section id="apply" class="scroll-mt-20 bg-agency-ink py-20 text-white">
        <div class="mx-auto max-w-4xl px-4 text-center sm:px-6">
            <h2 class="text-3xl font-black">Apply For The Growth Accelerator</h2>
            <p class="mt-3 text-sm text-slate-300">Slots are limited each round, and the form closes once they fill. Tell us about your business below.</p>
        </div>
        <div class="mx-auto mt-10 max-w-4xl px-4 sm:px-6">
            @livewire('forms.form-renderer', ['slug' => 'midyear-growth-accelerator'])
        </div>
    </section>
</x-layouts.agency>
