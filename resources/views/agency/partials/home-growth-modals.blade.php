{{-- The 4 "premium modal" bodies behind the Growth Blueprint carousel's first
     four cards (owner-supplied real homepage source, 2026-12-13) — real
     long-form marketing copy, verbatim, not paraphrased. Each is toggled by
     the parent section's `modal` Alpine state (`modal === '<key>'`). The 5th
     card ("Growth Accelerator") has no modal — it links straight to the real
     Growth Accelerator page instead, matching the reference. --}}
@php
    $highlight = 'font-semibold text-agency-ink dark:text-white';
    $accent = 'font-bold text-agency-sky';
    $body = 'mt-3 text-agency-inkSoft dark:text-slate-300';
    $h3 = 'font-agency mt-8 text-lg font-bold text-agency-ink dark:text-white';
    $ul = 'mt-3 list-disc space-y-1.5 pl-5 text-agency-inkSoft dark:text-slate-300';
    $injection = 'mt-8 rounded-2xl border border-agency-sky/30 bg-agency-sky/5 p-5 text-sm dark:bg-agency-sky/10';
    $ctaBox = 'mt-10 rounded-2xl bg-agency-ink p-6 text-center text-white sm:p-8';
@endphp

<div x-show="modal === 'why-fail'" x-cloak>
    <img src="{{ asset('images/agency/home/blueprint-why-fail.webp') }}" alt="Why Businesses Fail Online" class="h-40 w-full rounded-2xl object-cover sm:h-56">
    <h2 class="font-agency mt-6 text-2xl font-black text-agency-ink dark:text-white sm:text-3xl">Why Businesses Fail Online</h2>

    <h3 class="{{ $h3 }}">Let's Be Honest</h3>
    <p class="{{ $body }}">Most businesses don't fail because they're bad. They fail because they're <strong class="{{ $highlight }}">ignored</strong>. Not seen. Not understood. Not remembered. And in today's market, being invisible is the fastest way to lose.</p>

    <h3 class="{{ $h3 }}">The Silent Problem No One Talks About</h3>
    <p class="{{ $body }}">You can have a great product, a solid service, and real value to offer, and still struggle to grow. Why? Because online, <strong class="{{ $highlight }}">perception happens before value</strong>. People don't experience your business first… They interpret it. And if that interpretation is weak, unclear, or slow — they're gone.</p>

    <h3 class="{{ $h3 }}">The 3 Core Reasons Businesses Get Ignored</h3>
    <p class="mt-3"><strong class="{{ $accent }}">1. Poor Positioning</strong></p>
    <p class="{{ $body }}">If people can't quickly understand what makes you different… You become just another option. And "just another option" is where price wars begin.</p>
    <ul class="{{ $ul }}">
        <li>Your message sounds generic.</li>
        <li>Your value isn't obvious.</li>
        <li>Your brand blends in with competitors.</li>
    </ul>
    <p class="{{ $body }}">So even if you're better… you're not chosen.</p>

    <p class="mt-6"><strong class="{{ $accent }}">2. Slow &amp; Friction-Filled Experience</strong></p>
    <p class="{{ $body }}">Speed is no longer optional. Every second your website delays or feels heavy, attention drops, trust weakens, and exit rates increase. It's not just loading speed. It's also confusing layouts, too much information at once, and no clear direction. People don't want to figure things out. They want it to feel easy.</p>

    <p class="mt-6"><strong class="{{ $accent }}">3. Unclear Messaging</strong></p>
    <p class="{{ $body }}">This is the biggest one. If your visitor has to think too hard to understand what you do, who it's for, and why it matters, you've already lost them. Clarity is what drives action. Without it, nothing moves.</p>

    <div class="{{ $injection }}">
        <p class="font-bold text-agency-ink dark:text-white">Want to dig deeper?</p>
        <p class="mt-1 text-agency-inkSoft dark:text-slate-300">Discover exactly how we rebuild broken digital foundations into profitable frameworks.</p>
        <a href="{{ route('agency.coming-soon', 'guides') }}" class="mt-2 inline-flex items-center gap-1 text-sm font-bold text-agency-sky">Read the Full Growth Overview <x-icon name="arrow-right" class="h-3 w-3" /></a>
    </div>

    <h3 class="{{ $h3 }}">What This Looks Like in Real Life</h3>
    <ul class="{{ $ul }}">
        <li>"We get visitors, but no real inquiries"</li>
        <li>"People ask too many basic questions before buying"</li>
        <li>"We've redesigned before, but nothing changed"</li>
        <li>"Marketing works sometimes… but not consistently"</li>
    </ul>
    <p class="{{ $body }}">These are not random issues. They are symptoms of a deeper problem: <strong class="{{ $highlight }}">your system is not built to communicate clearly.</strong></p>

    <h3 class="{{ $h3 }}">The Cost of Being Ignored</h3>
    <p class="{{ $body }}">Every day your business is unclear or slow: potential clients choose competitors, marketing money gets wasted, opportunities disappear quietly. Not because you're not good enough… but because you're not understood fast enough.</p>

    <h3 class="{{ $h3 }}">The Shift That Changes Everything</h3>
    <p class="{{ $body }}">When these three problems are fixed, your positioning becomes sharp and obvious. Your experience becomes smooth and effortless. Your messaging becomes instantly clear. Something powerful happens: people stop hesitating. They understand. They trust. They act.</p>

    <div class="{{ $ctaBox }}">
        <p class="font-agency text-xl font-bold">Ready to Stop Being Ignored?</p>
        <p class="mt-2 text-sm text-slate-300">See how clarity and structure directly translate into revenue and conversion growth.</p>
        <a href="{{ route('agency.growth-accelerator') }}" class="agency-btn-glow mt-5 inline-flex rounded-full px-7 py-3 text-xs font-bold uppercase tracking-wide transition hover:-translate-y-0.5">Apply For Growth Accelerator</a>
    </div>
</div>

<div x-show="modal === 'integrated-growth'" x-cloak>
    <img src="{{ asset('images/agency/home/blueprint-how-it-works.webp') }}" alt="How Integrated Growth Works" class="h-40 w-full rounded-2xl object-cover sm:h-56">
    <h2 class="font-agency mt-6 text-2xl font-black text-agency-ink dark:text-white sm:text-3xl">How Integrated Growth Works</h2>

    <h3 class="{{ $h3 }}">The Truth Most Businesses Miss</h3>
    <p class="{{ $body }}">Growth doesn't come from having a website. It doesn't come from running ads. And it definitely doesn't come from posting randomly on social media. Growth happens when <strong class="{{ $highlight }}">everything works together</strong>.</p>
    <p class="{{ $body }}">Right now, most businesses are operating with disconnected parts:</p>
    <ul class="{{ $ul }}">
        <li>A website that looks decent but doesn't convert.</li>
        <li>Marketing that brings traffic but no results.</li>
        <li>A brand that exists… but doesn't communicate clearly.</li>
    </ul>
    <p class="{{ $body }}">Each piece may work on its own. But together, they fail. And that's where the problem starts.</p>

    <h3 class="{{ $h3 }}">The Hidden Problem: Disconnection</h3>
    <p class="{{ $body }}">When your brand, website, and marketing are not aligned, your audience experiences confusion. And confusion kills decisions. A visitor lands on your page and subconsciously asks: <em>What exactly do you do? Is this for me? Why should I trust you?</em> If those answers aren't clear within seconds, they leave. Not because your business is bad… but because your system is broken.</p>

    <div class="{{ $injection }}">
        <p class="font-bold text-agency-ink dark:text-white">Explore the architecture.</p>
        <p class="mt-1 text-agency-inkSoft dark:text-slate-300">See how we seamlessly connect brand identity, digital presence, and active marketing into one unstoppable machine.</p>
        <a href="{{ route('agency.coming-soon', 'guides') }}" class="mt-2 inline-flex items-center gap-1 text-sm font-bold text-agency-sky">View the Growth Overview <x-icon name="arrow-right" class="h-3 w-3" /></a>
    </div>

    <h3 class="{{ $h3 }}">What Integrated Growth Actually Means</h3>
    <p class="{{ $body }}">Integrated growth is not about adding more tools. It's about <strong class="{{ $highlight }}">connecting what already exists into one clear system</strong>. At Supreme Ideas Agency, we structure your business into a unified flow:</p>
    <ul class="{{ $ul }}">
        <li><strong class="{{ $accent }}">Your Brand Creates Clarity</strong> — We define your positioning so people instantly understand your value without thinking twice.</li>
        <li><strong class="{{ $accent }}">Your Website Converts Attention</strong> — We design pages that guide visitors step-by-step, removing friction and increasing trust.</li>
        <li><strong class="{{ $accent }}">Your Marketing Feeds the System</strong> — Every campaign, message, and piece of content drives traffic into a system built to convert.</li>
    </ul>

    <h3 class="{{ $h3 }}">From Scattered Effort to Structured Flow</h3>
    <p class="{{ $body }}">Instead of guessing what works, your business begins to function like a system. Visitors arrive with curiosity, your message captures attention instantly, your structure builds trust naturally, and your funnel guides them toward action.</p>
    <p class="{{ $body }}"><strong class="{{ $highlight }}">No pressure. No confusion. No wasted traffic.</strong> Just a clear path from attention → understanding → decision.</p>

    <h3 class="{{ $h3 }}">Why This Changes Everything</h3>
    <p class="{{ $body }}">When your growth is integrated, you stop losing potential clients due to poor messaging. You stop wasting money on traffic that doesn't convert. You stop relying on trial and error. Instead, you gain a predictable lead flow, higher conversion rates, and a brand that actually communicates.</p>

    <div class="{{ $ctaBox }}">
        <p class="font-agency text-xl font-bold">Experience The System</p>
        <p class="mt-2 text-sm text-slate-300">If you're ready to stop guessing and start operating with clarity, apply today.</p>
        <a href="{{ route('agency.growth-accelerator') }}" class="agency-btn-glow mt-5 inline-flex rounded-full px-7 py-3 text-xs font-bold uppercase tracking-wide transition hover:-translate-y-0.5">Apply For Growth Accelerator</a>
    </div>
</div>

<div x-show="modal === 'revenue-conversion'" x-cloak>
    <img src="{{ asset('images/agency/home/blueprint-revenue-growth.webp') }}" alt="Revenue & Conversion Growth" class="h-40 w-full rounded-2xl object-cover sm:h-56">
    <h2 class="font-agency mt-6 text-2xl font-black text-agency-ink dark:text-white sm:text-3xl">Revenue &amp; Conversion Growth</h2>

    <h3 class="{{ $h3 }}">What Growth Really Means</h3>
    <p class="{{ $body }}">Let's simplify it. Growth is not more website visitors, more impressions, or more random engagement. Growth is this: <strong class="{{ $highlight }}">turning attention into revenue.</strong> If your business is getting attention but not generating consistent income, then something in your system is breaking the flow.</p>

    <h3 class="{{ $h3 }}">The Missing Link in Most Businesses</h3>
    <p class="{{ $body }}">Most businesses focus heavily on getting traffic. But traffic alone doesn't pay you. There's a gap between people visiting and people buying. That gap is where most revenue is lost. And it comes down to three things: lack of clarity, lack of speed, and lack of structure.</p>

    <div class="{{ $injection }}">
        <p class="font-bold text-agency-ink dark:text-white">Scale intelligently.</p>
        <p class="mt-1 text-agency-inkSoft dark:text-slate-300">Traffic is only step one. Learn how we optimize systems to maximize your Return on Attention (ROA).</p>
        <a href="{{ route('agency.coming-soon', 'guides') }}" class="mt-2 inline-flex items-center gap-1 text-sm font-bold text-agency-sky">Explore our Growth Overview <x-icon name="arrow-right" class="h-3 w-3" /></a>
    </div>

    <h3 class="{{ $h3 }}">The Growth Equation</h3>
    <p class="{{ $body }}">When these three elements are aligned, results become predictable: clarity attracts attention, speed keeps people engaged, structure converts interest into action. This is not guesswork. It's a system.</p>

    <h3 class="{{ $h3 }}">The Power of Conversion Optimization</h3>
    <p class="{{ $body }}">Small improvements in conversion create massive impact. For example, if 100 visitors come to your site and only 1 converts, that's 1%. Now imagine improving that to 3%.</p>
    <p class="{{ $body }}"><strong class="{{ $highlight }}">That's 3x more revenue from the same traffic.</strong> No extra ads. No extra cost. Just a better system.</p>

    <h3 class="{{ $h3 }}">What We Do Differently</h3>
    <p class="{{ $body }}">We build your business as a <strong class="{{ $highlight }}">conversion-focused ecosystem</strong>. Every part has a purpose:</p>
    <ul class="{{ $ul }}">
        <li>Your message attracts the right audience.</li>
        <li>Your pages guide them step-by-step.</li>
        <li>Your structure removes friction from decision-making.</li>
    </ul>

    <h3 class="{{ $h3 }}">From Inconsistent Sales to Controlled Revenue</h3>
    <p class="{{ $body }}">Instead of good months and bad months, unpredictable results, and constant trial and error... You move into stable lead flow, consistent conversions, and clear growth patterns. That's what real scaling looks like.</p>

    <div class="{{ $ctaBox }}">
        <p class="font-agency text-xl font-bold">Fix Your Conversion Gap</p>
        <p class="mt-2 text-sm text-slate-300">Ready to fix what's actually holding your growth back? Start turning attention into predictable revenue.</p>
        <a href="{{ route('agency.growth-accelerator') }}" class="agency-btn-glow mt-5 inline-flex rounded-full px-7 py-3 text-xs font-bold uppercase tracking-wide transition hover:-translate-y-0.5">Apply For Growth Accelerator</a>
    </div>
</div>

<div x-show="modal === 'real-transformation'" x-cloak>
    <img src="{{ asset('images/agency/home/blueprint-real-transformation.webp') }}" alt="Real Transformation" class="h-40 w-full rounded-2xl object-cover sm:h-56">
    <h2 class="font-agency mt-6 text-2xl font-black text-agency-ink dark:text-white sm:text-3xl">Real Transformation</h2>

    <h3 class="{{ $h3 }}">What Most Businesses Experience</h3>
    <p class="{{ $body }}">At some point, every business hits the same wall. You're putting in effort… you've invested in your website… you've tried marketing… but the results don't match the work. It feels like:</p>
    <ul class="{{ $ul }}">
        <li>People visit, but don't engage.</li>
        <li>You explain your offer over and over again.</li>
        <li>Growth comes in small, unpredictable bursts.</li>
    </ul>
    <p class="{{ $body }}">And over time, it creates one thing: <strong class="{{ $highlight }}">uncertainty.</strong> You don't know what's working. You don't know what's broken. And you don't know what to fix first.</p>

    <h3 class="{{ $h3 }}">The Reality Behind Low Performance</h3>
    <p class="{{ $body }}">Most businesses assume the problem is not enough traffic, not enough ads, or not enough exposure. But that's rarely true. The real issue is this: <strong class="{{ $highlight }}">your business is not clearly understood.</strong></p>

    <div class="mt-6 grid gap-4 sm:grid-cols-2">
        <div class="rounded-2xl border-t-4 border-agency-red bg-red-50/60 p-5 dark:bg-red-500/10">
            <p class="font-bold text-agency-ink dark:text-white">Before The Shift</p>
            <ul class="mt-3 space-y-1.5 text-sm text-agency-inkSoft dark:text-slate-300">
                <li>Your message feels scattered</li>
                <li>Your website doesn't guide decisions</li>
                <li>Your marketing feels inconsistent</li>
                <li>Your results are unpredictable</li>
            </ul>
        </div>
        <div class="rounded-2xl border-t-4 border-agency-green bg-green-50/60 p-5 dark:bg-green-500/10">
            <p class="font-bold text-agency-ink dark:text-white">After The Shift</p>
            <ul class="mt-3 space-y-1.5 text-sm text-agency-inkSoft dark:text-slate-300">
                <li>Your positioning becomes instantly clear</li>
                <li>Your website leads visitors with purpose</li>
                <li>Your messaging connects without effort</li>
                <li>Your growth becomes measurable</li>
            </ul>
        </div>
    </div>

    <div class="{{ $injection }}">
        <p class="font-bold text-agency-ink dark:text-white">Your next phase of growth.</p>
        <p class="mt-1 text-agency-inkSoft dark:text-slate-300">True transformation requires a systematic approach, not guesswork. See how we execute this exact transition.</p>
        <a href="{{ route('agency.coming-soon', 'guides') }}" class="mt-2 inline-flex items-center gap-1 text-sm font-bold text-agency-sky">Read the Growth Overview <x-icon name="arrow-right" class="h-3 w-3" /></a>
    </div>

    <h3 class="{{ $h3 }}">From Confusion to Clarity</h3>
    <p class="{{ $body }}">When a business becomes clear, everything changes. Visitors understand your value within seconds. Trust builds without needing long explanations. Decisions happen faster. Engagement increases naturally. <strong class="{{ $highlight }}">You're no longer trying to convince people. They already understand why they should choose you.</strong></p>

    <h3 class="{{ $h3 }}">The Compounding Effect</h3>
    <p class="{{ $body }}">This is where most people underestimate the impact. Clarity doesn't just improve one part of your business. It improves everything at once: your ads perform better, your website converts more, and your audience responds faster. Each improvement feeds the next. And that's how growth becomes consistent.</p>

    <h3 class="{{ $h3 }}">What We Do Differently</h3>
    <p class="{{ $body }}">We don't chase quick fixes. We create a transformation that is structured, measurable, and built for long-term growth. We take a business that feels uncertain and turn it into one that operates with clarity, direction, and confidence.</p>

    <div class="{{ $ctaBox }}">
        <p class="font-agency text-xl font-bold">Start Your Transformation</p>
        <p class="mt-2 text-sm text-slate-300">Growth is no longer forced. It becomes natural. See how this translates directly into revenue today.</p>
        <a href="{{ route('agency.growth-accelerator') }}" class="agency-btn-glow mt-5 inline-flex rounded-full px-7 py-3 text-xs font-bold uppercase tracking-wide transition hover:-translate-y-0.5">Apply For Growth Accelerator</a>
    </div>
</div>
