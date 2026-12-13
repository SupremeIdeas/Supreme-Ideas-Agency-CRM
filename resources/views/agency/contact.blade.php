@php
    $steps = [
        ['n' => '01', 'title' => 'Send Your Project Details', 'desc' => 'Share a short overview: your business, the problem, and the goal.'],
        ['n' => '02', 'title' => 'Strategy Conversation', 'desc' => 'A 30-minute strategy call, usually over WhatsApp.'],
        ['n' => '03', 'title' => 'Your Project Roadmap', 'desc' => 'A roadmap within 48 hours — solution, phases, timeline and investment.'],
        ['n' => '04', 'title' => 'Project Kickoff', 'desc' => 'Work starts once the 50% deposit is confirmed.'],
    ];
    $timelines = [
        ['label' => 'Brand Identity', 'value' => '2–4 weeks'],
        ['label' => 'Website Infrastructure', 'value' => '4–8 weeks'],
        ['label' => 'AI & Intelligent Systems', 'value' => '6–12 weeks'],
        ['label' => 'Strategic Infrastructure Projects', 'value' => 'Custom timeline'],
    ];
@endphp
<x-layouts.agency title="Talk To Us" description="Ready to transform your brand? AI agents, infrastructure overhauls and brand work all start here.">

    <section class="bg-agency-ink py-20 text-white">
        <div class="mx-auto max-w-3xl px-4 text-center sm:px-6">
            <h1 class="text-4xl font-black sm:text-5xl">{{ \App\Support\AgencyContent::get('contact.hero.title') }}</h1>
            <p class="mt-4 text-slate-300">{{ \App\Support\AgencyContent::get('contact.hero.body') }}</p>
            <a href="#project-form" class="agency-btn-glow mt-8 inline-flex rounded-full px-7 py-3.5 text-sm font-bold transition hover:-translate-y-0.5">{{ \App\Support\AgencyContent::get('contact.hero.cta_label') }}</a>
        </div>
    </section>

    <section class="bg-white py-16 dark:bg-[#0A1420]">
        <div class="mx-auto max-w-5xl px-4 sm:px-6">
            <span class="text-xs font-bold uppercase tracking-wider text-agency-sky">Process &amp; Logistics</span>
            <h2 class="mt-2 text-2xl font-bold text-slate-900 dark:text-white">How Our Onboarding Works</h2>
            <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($steps as $s)
                    <div class="rounded-2xl border border-slate-200/70 p-5 dark:border-white/10">
                        <span class="text-2xl font-black text-agency-sky/30">{{ $s['n'] }}</span>
                        <h3 class="mt-2 font-bold text-slate-900 dark:text-white">{{ $s['title'] }}</h3>
                        <p class="mt-1.5 text-sm text-slate-500 dark:text-slate-400">{{ $s['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="bg-slate-50 py-16 dark:bg-white/5">
        <div class="mx-auto max-w-4xl px-4 sm:px-6">
            <h2 class="text-center text-2xl font-bold text-slate-900 dark:text-white">Typical Project Timelines</h2>
            <div class="mt-8 divide-y divide-slate-200/70 rounded-2xl border border-slate-200/70 bg-white dark:divide-white/10 dark:border-white/10 dark:bg-[#0A1420]">
                @foreach ($timelines as $t)
                    <div class="flex items-center justify-between px-6 py-4"><span class="font-semibold text-slate-700 dark:text-slate-200">{{ $t['label'] }}</span><span class="font-bold text-agency-sky">{{ $t['value'] }}</span></div>
                @endforeach
            </div>
        </div>
    </section>

    <section id="project-form" class="scroll-mt-20 bg-white py-16 dark:bg-[#0A1420]">
        <div class="mx-auto grid max-w-5xl gap-10 px-4 sm:px-6 md:grid-cols-2">
            <div>
                <h2 class="text-2xl font-bold text-slate-900 dark:text-white">Official Contact Channel</h2>
                <p class="mt-3 text-sm text-slate-500 dark:text-slate-400">We respond within 24–48 hours. We don't take project inquiries through social media — use the form or the channel below.</p>
                <dl class="mt-6 space-y-3 text-sm">
                    <div class="flex items-center gap-3"><x-icon name="mail" class="h-4 w-4 text-agency-sky" /><span class="text-slate-600 dark:text-slate-300">{{ config('naara.support.email', 'support@supremeideasagency.com') }}</span></div>
                    <div class="flex items-center gap-3"><x-icon name="clock" class="h-4 w-4 text-agency-sky" /><span class="text-slate-600 dark:text-slate-300">Mon–Thu, 10:00 AM–4:00 PM (WAT) · Friday is an internal dev day · Weekends closed</span></div>
                </dl>
            </div>
            <form class="rounded-2xl border border-slate-200/70 bg-slate-50 p-6 dark:border-white/10 dark:bg-white/5">
                <div class="space-y-4">
                    <input type="text" placeholder="Your name" class="w-full rounded-lg border border-slate-200 bg-white px-4 py-2.5 text-sm dark:border-white/10 dark:bg-[#0A1420] dark:text-white" disabled>
                    <input type="email" placeholder="Email address" class="w-full rounded-lg border border-slate-200 bg-white px-4 py-2.5 text-sm dark:border-white/10 dark:bg-[#0A1420] dark:text-white" disabled>
                    <textarea placeholder="Tell us about your project" rows="4" class="w-full rounded-lg border border-slate-200 bg-white px-4 py-2.5 text-sm dark:border-white/10 dark:bg-[#0A1420] dark:text-white" disabled></textarea>
                    <button type="button" class="agency-btn-glow w-full rounded-full px-6 py-3 text-sm font-bold opacity-60" disabled>Start Your Project — coming soon</button>
                    <p class="text-center text-xs text-slate-400">Form submission is being wired up. Email us directly in the meantime.</p>
                </div>
            </form>
        </div>
    </section>
</x-layouts.agency>
