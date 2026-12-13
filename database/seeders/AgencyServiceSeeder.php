<?php

namespace Database\Seeders;

use App\Models\AgencyService;
use Illuminate\Database\Seeder;

/**
 * Seeds the real, verbatim content that used to live in the hardcoded
 * `App\Support\AgencyServices::catalog()` array (see PROGRESS.md "0b" for
 * where that content came from — a direct read of every live
 * supremeideas.agency service page). Running this after the table is empty
 * reproduces the exact same 10 pages with zero content regression; it is
 * safe to re-run (updateOrCreate by slug).
 */
class AgencyServiceSeeder extends Seeder
{
    public function run(): void
    {
        foreach ($this->catalog() as $i => $row) {
            AgencyService::updateOrCreate(
                ['slug' => $row['slug']],
                [
                    'nav_title' => $row['nav_title'],
                    'eyebrow' => $row['eyebrow'],
                    'title' => $row['title'],
                    'subtitle' => $row['subtitle'],
                    'cta_title' => $row['cta_title'] ?? '',
                    'portfolio_tags' => $row['portfolio_tags'] ?? [],
                    'faqs' => $row['faqs'] ?? [],
                    'content' => $row['content'],
                    'sort_order' => ($i + 1) * 10,
                    'published' => true,
                ]
            );
        }
    }

    private function catalog(): array
    {
        return [
            [
                'slug' => 'web-design',
                'nav_title' => 'Website Design/Dev',
                'eyebrow' => 'Website Design / Dev',
                'title' => 'Websites Built For Serious Growth.',
                'subtitle' => "A website isn't a brochure — it's the hardest-working employee in the business, converting visitors into customers 24 hours a day.",
                'cta_title' => 'Ready to build something that actually works?',
                'portfolio_tags' => ['Website', 'WebApp'],
                'faqs' => [
                    ['q' => 'How long does a typical website build take?', 'a' => 'Most marketing sites land in the 4–8 week range from kickoff to launch, depending on page count and how much content is ready on your side. A full platform or web app runs longer — we scope that on the strategy call.'],
                    ['q' => 'Do I own the website once it launches?', 'a' => "Yes. Once the project is paid in full, the final site is yours. We retain our own internal tools and frameworks, but the output — the thing your customers see — belongs to you."],
                    ['q' => 'Will I be able to update the site myself?', 'a' => "Every site ships on a CMS your team can use without touching code — text, images and new pages included. We'll walk you through it before handover."],
                    ['q' => 'What happens if something breaks after launch?', 'a' => "You get a 60-day window where we fix any code issue at no extra cost. After that, we offer ongoing care plans if you'd rather not think about it again."],
                    ['q' => 'Can you redesign an existing site instead of building from scratch?', 'a' => 'Often, yes — if the underlying structure is sound we can rebuild around it rather than starting over. We\'ll tell you honestly which approach actually saves you money.'],
                ],
                'content' => [
                    'manifesto_lead' => "Pretty isn't the job.",
                    'manifesto_accent' => 'Converting is.',
                    'manifesto_body' => [
                        "We don't measure a site by how many awards it could win. We measure it by how many visitors become leads.",
                        'Every page is built around one question: what does this person need to do next?',
                    ],
                    'problem_title' => "Most Websites Are Digital Brochures. (And Brochures Don't Convert.)",
                    'problem_body' => "A slow, cluttered, confusing site is worse than no site at all — it costs the business money every single day it's live. Loading speed, mobile experience and a clear path to action matter more than how many animations a page has.",
                    'solution_body' => "We build fast, conversion-structured sites on a foundation that scales: clean code, a clear content hierarchy, and a path to action on every single page.",
                    'differentiator' => [
                        'type' => 'cards',
                        'title' => "What Makes It Different.",
                        'items' => [
                            ['title' => 'Conversion-first layout', 'sub' => 'structure before style.', 'body' => 'Every page is wireframed around the one action it needs a visitor to take before a single pixel gets designed.', 'tag' => 'UX architecture'],
                            ['title' => 'Built to load fast', 'sub' => 'speed is a feature.', 'body' => 'Image optimization, lean code and smart caching — because every extra second of load time costs real conversions.', 'tag' => 'Performance'],
                            ['title' => 'Mobile is the default', 'sub' => 'not an afterthought.', 'body' => 'Most traffic arrives on a phone. We design for that screen first, then scale up — never the other way round.', 'tag' => 'Mobile-first'],
                            ['title' => 'CMS you can actually use', 'sub' => 'no developer required.', 'body' => "Update copy, swap images and publish new pages yourself. We build the engine; you don't need us for every typo.", 'tag' => 'Self-managed'],
                        ],
                    ],
                    'specs' => [
                        'type' => 'list',
                        'title' => "What's Included.",
                        'items' => [
                            'Custom design — no drag-and-drop templates',
                            'Mobile-first, fully responsive build',
                            'On-page SEO foundation (speed, schema, metadata)',
                            'Analytics and conversion tracking wired in from day one',
                            'A CMS your team can actually edit',
                            '60-day post-launch bug window',
                        ],
                    ],
                ],
            ],
            [
                'slug' => 'authentic-branding',
                'nav_title' => 'Authentic Branding',
                'eyebrow' => 'Authentic Branding',
                'title' => 'Crafting Brand Identity For Businesses That Truly Connect.',
                'subtitle' => "Your brand isn't your logo. It's the story people tell about you when you're not in the room — we build that story on purpose, instead of leaving it to chance.",
                'cta_title' => 'Ready for a brand that does the talking for you?',
                'portfolio_tags' => ['Branding'],
                'faqs' => [
                    ['q' => 'We already have a logo — do we need all of this?', 'a' => "A logo is one piece of an identity. If your voice, positioning and visuals aren't working together yet, we can build around what you already have rather than replace it wholesale."],
                    ['q' => 'How long does a branding project take?', 'a' => 'Typically 2–4 weeks for a full identity, depending on how many rounds of feedback and how many collateral pieces are in scope.'],
                    ['q' => 'Do you only design, or do you also handle the strategy behind it?', 'a' => "Strategy comes first, always. We won't hand you a pretty logo built on a position that doesn't actually differentiate the business."],
                    ['q' => 'Can you apply the new brand to our existing website and socials?', 'a' => "Yes — a rebrand is only finished once it's actually live everywhere a customer sees it. We can handle the rollout or hand off a guide for your team to apply it."],
                    ['q' => 'What if we don\'t like the first direction?', 'a' => "We present strategic rationale with every concept, not just visuals, which makes revisions sharper and faster. One structured revision round is built into every project."],
                ],
                'content' => [
                    'manifesto_lead' => 'A logo is a symbol.',
                    'manifesto_accent' => 'A brand is a decision.',
                    'manifesto_body' => [
                        "Most businesses treat branding as decoration — a color, a font, a nice mark. We treat it as the single decision that everything else in the business has to agree with.",
                        "Get the identity right once, and every website, ad and piece of content gets easier to make from then on.",
                    ],
                    'problem_title' => "If Your Brand Needs Explaining, It's Not Working Yet.",
                    'problem_body' => "A visitor decides whether to trust a business in seconds, long before they've read a single word of copy. If your visuals, voice and positioning don't agree with each other, that decision goes against you.",
                    'solution_body' => "We build identity from the ground up — positioning, voice, visual system — so every touchpoint says the same thing, instantly, without a word of explanation.",
                    'differentiator' => [
                        'type' => 'phases',
                        'title' => 'How We Build It.',
                        'items' => [
                            ['n' => '01', 'title' => 'Discovery', 'body' => "We dig into the business, the competitors, and the customer's real decision-making — not just a brand questionnaire."],
                            ['n' => '02', 'title' => 'Positioning', 'body' => 'We define the one thing the brand owns in the market that nobody else can honestly claim.'],
                            ['n' => '03', 'title' => 'Visual System', 'body' => 'Logo, color, type and imagery rules — built as a system that scales across every surface, not a one-off design.'],
                            ['n' => '04', 'title' => 'Brand Guide & Rollout', 'body' => "A living guide your team (and ours) uses on every future asset, so the identity stays consistent long after launch."],
                        ],
                    ],
                    'specs' => [
                        'type' => 'list',
                        'title' => "What's Included.",
                        'items' => [
                            'Brand strategy & positioning workshop',
                            'Logo, color palette and typography system',
                            'Brand voice & messaging guide',
                            'Social, print and digital collateral templates',
                            'A full brand guidebook your team can hand to anyone',
                        ],
                    ],
                ],
            ],
            [
                'slug' => 'digital-marketing',
                'nav_title' => 'Digital Marketing',
                'eyebrow' => 'Digital Marketing',
                'title' => 'Turn Strategy Into Sales.',
                'subtitle' => "We don't do marketing for marketing's sake — that's a dumb idea. We build digital systems that convert curious visitors into lifetime customers, making your investment work harder, smarter, and more intentionally. Period.",
                'cta_title' => 'Ready to build something measurable?',
                'portfolio_tags' => ['Digital Marketing'],
                'faqs' => [
                    ['q' => 'How fast will we see results?', 'a' => 'Paid channels can show early signal within weeks; organic SEO and content compounding is a multi-month commitment. We\'ll tell you honestly which timeline applies to your goal before we start.'],
                    ['q' => 'Do you manage the ad spend, or just the strategy?', 'a' => "Both — we manage campaigns day-to-day inside your ad accounts, with transparent reporting on where every dollar goes."],
                    ['q' => 'What platforms do you run campaigns on?', 'a' => 'Primarily Meta and Google, with email and SEO running underneath as the system that keeps earned traffic converting, not just paid.'],
                    ['q' => 'Is there a minimum ad budget to work with you?', 'a' => "It depends on the engine stage — a pilot phase needs less than a full scaling campaign. We'll recommend a realistic number on the strategy call, not an arbitrary minimum."],
                    ['q' => 'How do you report on performance?', 'a' => "Reporting cadence scales with the engagement, from a monthly overview up to a weekly strategic dashboard — always focused on ROI and profit, not vanity metrics."],
                ],
                'content' => [
                    'manifesto_lead' => 'The story is the spark.',
                    'manifesto_accent' => 'Digital is the fuel.',
                    'manifesto_body' => [
                        "We aren't another \"full-service\" agency trying to be okay at everything. We specialize in building measurable, profitable digital funnels and systems.",
                    ],
                    'manifesto_highlight' => "Content without a delivery system is just noise. Systems without a story are just hollow shells. We unite the two.",
                    'problem_title' => "Because Noise Isn't Strategy (And Most Teams Are Stuck Just Shouting).",
                    'problem_body' => "Random SEO tactics, boosting a few posts, a sad email blast that felt like a waste of time — it's exhausting. Most agencies focus on isolated tasks, selling clicks or impressions instead of a cohesive strategy. They focus on the noise.",
                    'solution_body' => "At Supreme Ideas, we treat digital marketing like a beautiful, messy and highly effective machine. We connect the dots between awareness (SEO, Ads), connection (Email, Nurturing) and conversion (Funnels, Landing Pages). We build a growth engine you can rely on.",
                    'differentiator' => [
                        'type' => 'cards',
                        'title' => "...And Here's The Difference.",
                        'items' => [
                            ['title' => 'Empathy-driven SEO', 'sub' => 'stop chasing keywords.', 'body' => "Traditional SEO stuffs keywords into robotic text. We find the emotional need and the real question behind those keywords.", 'tag' => 'Human-first ranking'],
                            ['title' => 'Holistic funnel design', 'sub' => 'connect the dots.', 'body' => "Your digital presence shouldn't look scattered. We guide the user from curiosity to trust — the right message, for the right person, at the right time.", 'tag' => 'Smart engineering'],
                            ['title' => 'Relationship-first email', 'sub' => 'inbox conversation.', 'body' => 'Most companies treat email like a megaphone. We treat it like a conversation — so when we make an offer, it feels like a recommendation.', 'tag' => 'Long-term nurture'],
                            ['title' => 'Connection-first ads', 'sub' => 'ads as content.', 'body' => "We're tired of cringey, hard-sell ads. Yours should feel like helpful, interesting content — it lowers acquisition cost and builds a better brand.", 'tag' => 'Low-pressure high-value'],
                        ],
                    ],
                    'process' => [
                        'title' => 'From Data To Decision. (A Loop That Never Stops.)',
                        'body' => 'We build your digital engine using a disciplined, iterative loop that continuously optimizes for better results.',
                        'items' => [
                            ['n' => '01', 'title' => 'The blueprint', 'body' => 'Auditing your SEO, funnels and conversion rates to find weak spots. We create a bespoke plan with clear, measurable goals.'],
                            ['n' => '02', 'title' => 'Construction', 'body' => 'Building landing pages, integrating CRMs, launching ads, and mapping nurture sequences. No broken Zaps allowed.'],
                            ['n' => '03', 'title' => 'The ignition', 'body' => 'Ruthlessly testing headlines, ad creative and CTAs with small budgets. Gather real data fast, then double-down.'],
                            ['n' => '04', 'title' => 'The scale', 'body' => 'Automating success. We scale the budget and provide transparent reports that focus on ROI and profit.'],
                        ],
                    ],
                    'specs' => [
                        'type' => 'list',
                        'title' => 'The Growth Engine Specs.',
                        'items' => [
                            'Full-stack funnel architecture',
                            'Direct response copywriting',
                            'Paid media management (Meta/Google)',
                            'Email marketing automation',
                            'SEO & content strategy',
                        ],
                    ],
                    'closer_title' => 'Reliable Machines.',
                    'closer_items' => [
                        ['title' => 'Data-driven, but human', 'body' => "We follow the numbers, but we interpret them through the lens of human behavior and storytelling. It's the only way to get sustainable results."],
                        ['title' => 'Radical transparency', 'body' => "No hidden fees or confusing jargon. We tell you the truth, even if it's dumb — like if your ad sucks. You get full access to everything."],
                        ['title' => 'Owned media focus', 'body' => 'We build assets you own — your list, your content, your site — not just rented attention on someone else\'s platform.'],
                    ],
                ],
            ],
            [
                'slug' => 'social-media-management',
                'nav_title' => 'Social Media Management',
                'eyebrow' => 'Social Media Management',
                'title' => "Let's Build A Community, Not Just A Following.",
                'subtitle' => "Social media isn't a megaphone to shout your message. It's a living room to host a conversation. We help you build a digital space where people don't just follow you — they feel like they belong.",
                'cta_title' => 'Stop managing accounts. Start leading a movement.',
                'portfolio_tags' => ['Digital Marketing', 'Video'],
                'faqs' => [
                    ['q' => 'Why do you spend the first two weeks not posting?', 'a' => "Posting before we understand your audience and voice just produces more noise. The audit phase is what makes everything after it actually land."],
                    ['q' => 'Which platforms do you manage?', 'a' => 'We prioritize wherever your actual audience lives rather than running every platform badly — that gets decided together during onboarding.'],
                    ['q' => 'Do you reply to comments and DMs as us?', 'a' => "Yes, within the voice and boundaries set in your Brand Voice Handbook, with anything sensitive escalated to your team immediately."],
                    ['q' => 'Can we approve content before it goes live?', 'a' => 'Always — content is produced in monthly batches for your sign-off, never posted without approval unless we agree otherwise for time-sensitive replies.'],
                    ['q' => 'What does success look like after a few months?', 'a' => 'Less vanity-metric growth, more real conversation volume and a measurable lift in the referrals and repeat business that come from an engaged community.'],
                ],
                'content' => [
                    'manifesto_lead' => 'Followers are a vanity metric.',
                    'manifesto_accent' => 'Community is the business.',
                    'manifesto_body' => [
                        "A following that doesn't talk back is just an audience. We build channels where people actually respond — because that's what turns into referrals, repeat customers and real brand loyalty.",
                    ],
                    'problem_title' => "Posting Isn't A Strategy. Showing Up Consistently, On Purpose, Is.",
                    'problem_body' => "Most brands post when they remember to, with no real voice and no plan for what happens when someone actually comments. That's how accounts go quiet for months and lose whatever momentum they had.",
                    'solution_body' => "We run a disciplined onboarding loop before a single post goes out, then take the keys: content produced in batches for your approval, community management happening in real time.",
                    'differentiator' => [
                        'type' => 'phases',
                        'title' => 'The Onboarding Loop.',
                        'items' => [
                            ['n' => '01', 'title' => 'Deep immersion', 'body' => "The first 14 days are silent. We don't post — we listen. We study your past successes, your competitors' failures, and your customers' secret desires.", 'output' => ['Brand Voice Handbook', 'Channel Audit Report', '90-Day Attention Roadmap']],
                            ['n' => '02', 'title' => 'Active guardianship', 'body' => 'We take the keys. Content is produced in batches for your approval, while community management happens in real time. You focus on the business; we focus on the crowd.', 'stats' => [['value' => '30+', 'label' => 'Assets monthly'], ['value' => '24h', 'label' => 'Response goal']]],
                            ['n' => '03', 'title' => 'Growth & reporting', 'body' => 'Monthly performance reviews that show what actually moved — engagement, reach, and the conversations that turned into business.'],
                        ],
                    ],
                    'specs' => [
                        'type' => 'list',
                        'title' => "What's Included.",
                        'items' => [
                            'Content calendar across your priority platforms',
                            'Community management & comment/DM response',
                            'Monthly content batch produced and scheduled',
                            'Brand voice handbook so every post sounds like you',
                            'Monthly performance reporting',
                        ],
                    ],
                ],
            ],
            [
                'slug' => 'content-creation',
                'nav_title' => 'Content Creation',
                'eyebrow' => 'Content Creation',
                'title' => 'Your Story, Told With Heart.',
                'subtitle' => "Content isn't just about feeding the algorithm beast or hitting some random word count. It's the generous act of sharing your real value — creating moments of inspiration, help, and connection that people will genuinely welcome. That's the whole point.",
                'cta_title' => 'Ready for content that actually earns attention?',
                'portfolio_tags' => ['Digital Marketing'],
                'faqs' => [
                    ['q' => 'Do you write in our voice, or your own house style?', 'a' => "Yours — every content project starts from (or builds) a Brand Voice Handbook so everything we write sounds like it came from inside the business."],
                    ['q' => 'How much content do we get each month?', 'a' => 'Volume is scoped to the goal rather than a fixed arbitrary number — we\'d rather ship four pieces that convert than twelve that don\'t.'],
                    ['q' => 'Can you work from our existing content and just improve it?', 'a' => "Yes — an audit of what you already have, keeping what works, is often the faster and cheaper path than starting from zero."],
                    ['q' => 'Do you handle content design, or just writing?', 'a' => 'Both — copy is paired with layout and visual treatment where it needs it (sales pages, social carousels, email templates), not handed off as a plain document.'],
                    ['q' => 'How do you measure if the content is working?', 'a' => "Against the goal it was built for — traffic and rankings for SEO content, open/click rates for email, conversion rate for sales copy. We report on the metric that actually matters per piece."],
                ],
                'content' => [
                    'manifesto_lead' => 'Content without a point',
                    'manifesto_accent' => 'is just noise with good grammar.',
                    'manifesto_body' => [
                        "We write, shoot and design content that does a job — educate, build trust, or move someone one step closer to a decision. If a piece doesn't do one of those things, it doesn't go out.",
                    ],
                    'problem_title' => "Most Agencies Produce Volume. We Produce Value.",
                    'problem_body' => "Churning out generic posts to hit a quota trains an audience to scroll past you. Every piece we make earns the attention it gets, instead of hoping nobody notices it's filler.",
                    'solution_body' => "We build a real content system — copy, articles, social captions and email sequences — all pulling from the same brand voice and strategy, so nothing feels bolted on.",
                    'differentiator' => [
                        'type' => 'cards',
                        'title' => 'The Content Pillars.',
                        'items' => [
                            ['title' => 'Strategic copywriting', 'sub' => 'words that sell.', 'body' => 'Website copy, ad copy and sales pages written to move a specific reader toward a specific action.', 'tag' => 'Conversion copy'],
                            ['title' => 'Long-form articles', 'sub' => 'build real authority.', 'body' => 'Blog and resource content that earns search traffic and positions you as the obvious choice before the first call.', 'tag' => 'SEO content'],
                            ['title' => 'Social captions', 'sub' => 'voice, not filler.', 'body' => 'Platform-native writing that sounds like a person, not a press release — built from your Brand Voice Handbook.', 'tag' => 'Social copy'],
                            ['title' => 'Email sequences', 'sub' => 'nurture, don\'t nag.', 'body' => 'Welcome, nurture and launch sequences that read like a helpful note from a person, not a blast from a brand.', 'tag' => 'Lifecycle email'],
                        ],
                    ],
                    'specs' => [
                        'type' => 'list',
                        'title' => "What's Included.",
                        'items' => [
                            'A documented content strategy tied to real business goals',
                            'Website, ad and sales-page copywriting',
                            'Blog and long-form article production',
                            'Social captions in your brand voice',
                            'Email nurture and launch sequences',
                        ],
                    ],
                ],
            ],
            [
                'slug' => 'video-creation',
                'nav_title' => 'Video Creation',
                'eyebrow' => 'Video Creation',
                'title' => 'Animation That Builds Awareness And Drives Sales.',
                'subtitle' => 'Attention-grabbing animated and live-action content crafted to connect, convince, and convert across social and web platforms.',
                'cta_title' => 'Ready to stop the scroll?',
                'portfolio_tags' => ['Video'],
                'faqs' => [
                    ['q' => 'Do you do live-action, animation, or both?', 'a' => "Both — the right format depends on the message and budget, and we'll recommend one honestly rather than defaulting to whichever we prefer making."],
                    ['q' => 'How long does a video project take?', 'a' => 'A single social cut can turn around in under two weeks; a full sales or brand film runs longer once scripting and revisions are factored in.'],
                    ['q' => 'Can one video be cut for multiple platforms?', 'a' => "Yes, and we'd recommend it — a single hero shoot or animation can be re-cut into platform-specific versions instead of paying for a reshoot per channel."],
                    ['q' => 'Do you write the script too?', 'a' => "Scripting is part of every project — a great visual with the wrong message still doesn't convert, so the two get built together."],
                    ['q' => 'How do you know if a video is actually working?', 'a' => 'We tie it to the goal it was built for — watch-through rate and click-through for a sales video, reach and shares for a brand film — and report against that, not generic view counts.'],
                ],
                'content' => [
                    'manifesto_lead' => 'Attention is earned',
                    'manifesto_accent' => 'in the first three seconds.',
                    'manifesto_body' => [
                        "Most video gets scrolled past before the message even starts. We design for the scroll-stop first, then build the story and the sell around it.",
                    ],
                    'problem_title' => "A Beautiful Video Nobody Finishes Watching Is A Wasted Budget.",
                    'problem_body' => "Polished production values don't matter if the hook doesn't land in the first beat. We build video that earns a finished watch, not just a nice render.",
                    'solution_body' => "From high-impact sales videos to platform-native social cuts, every piece is built to stop the scroll and carry a real message — not just look good on a reel.",
                    'differentiator' => [
                        'type' => 'cards',
                        'title' => 'What We Build.',
                        'items' => [
                            ['title' => 'Sales video production', 'sub' => 'the hook that converts.', 'body' => 'High-impact videos built around a single clear offer and a reason to act now.', 'tag' => 'Direct response'],
                            ['title' => 'Motion & animation', 'sub' => 'explain the complex, fast.', 'body' => "Animated explainers that make a product or system genuinely clear in under a minute.", 'tag' => 'Animation'],
                            ['title' => 'Social-native cuts', 'sub' => 'built for the feed.', 'body' => 'Platform-specific edits — captioned, vertical, fast-paced — not one video force-fit everywhere.', 'tag' => 'Short-form'],
                            ['title' => 'Brand storytelling', 'sub' => 'the long game.', 'body' => "Documentary-style brand films that build trust over time, for the audience that isn't ready to buy yet.", 'tag' => 'Brand film'],
                        ],
                    ],
                    'specs' => [
                        'type' => 'list',
                        'title' => "What's Included.",
                        'items' => [
                            'Scripting & storyboard before a single frame is shot',
                            'Motion graphics and/or live-action production',
                            'Platform-specific cuts (feed, story, reel, landing page)',
                            'Captioning and accessibility pass',
                            'Performance review against the goal the video was built for',
                        ],
                    ],
                ],
            ],
            [
                'slug' => 'business-planning',
                'nav_title' => 'Business Planning',
                'eyebrow' => 'Business Planning',
                'title' => "That Big Idea? Let's Give It A Roadmap.",
                'subtitle' => 'Because a vision without a plan is just a dream. We walk with you, ask the deep questions, and build the beautiful, actionable strategy that turns your "what if" into "what\'s next."',
                'cta_title' => "Ready to give the big idea a roadmap?",
                'portfolio_tags' => [],
                'faqs' => [
                    ['q' => 'Is this a one-off project or an ongoing engagement?', 'a' => "It starts as a focused project — the roadmap itself — and many clients move into an ongoing Growth Retainer once it's time to execute."],
                    ['q' => 'What if we already have a plan but it isn\'t working?', 'a' => "We'll audit what exists honestly before building anything new — sometimes the plan is fine and the execution is the real gap."],
                    ['q' => 'Do you help with pricing specifically?', 'a' => 'Yes — pricing and offer design is a core part of the roadmap, not a separate add-on.'],
                    ['q' => 'Who actually uses the roadmap once it\'s delivered?', 'a' => "Whoever runs the business day to day — it's written to be handed to your team, not just filed as a strategy document."],
                    ['q' => 'How long does the engagement take?', 'a' => 'Typically a few weeks for the audit and roadmap itself, depending on how much of the business needs mapping.'],
                ],
                'content' => [
                    'manifesto_lead' => 'Ideas are cheap.',
                    'manifesto_accent' => 'Execution is the business.',
                    'manifesto_body' => [
                        "Most businesses don't fail from a lack of good ideas — they stall because nobody turned the idea into a sequenced, fundable, buildable plan.",
                    ],
                    'problem_title' => "A Plan Nobody Can Act On Isn't A Plan.",
                    'problem_body' => "A 40-page strategy deck that sits in a drawer helps nobody. We build plans sized to be used the Monday after the engagement ends, not admired once and forgotten.",
                    'solution_body' => "We audit the business as it actually operates today, then build a clear roadmap covering offers, pricing, audience and long-term direction — in language your whole team can act on.",
                    'differentiator' => [
                        'type' => 'phases',
                        'title' => 'How We Build The Roadmap.',
                        'items' => [
                            ['n' => '01', 'title' => 'Discovery audit', 'body' => 'An honest look at the business as it stands today — offers, pricing, audience, and where growth is actually stuck.'],
                            ['n' => '02', 'title' => 'Strategic roadmap', 'body' => 'A sequenced plan with clear priorities — what to fix first, what to build next, and what to leave for later.'],
                            ['n' => '03', 'title' => 'Offer & pricing design', 'body' => "Making the core offer easier to say yes to, and priced in a way that's actually profitable."],
                            ['n' => '04', 'title' => 'Execution plan', 'body' => 'A practical, dated plan your team (or ours) can start executing the day the engagement wraps.'],
                        ],
                    ],
                    'specs' => [
                        'type' => 'list',
                        'title' => "What's Included.",
                        'items' => [
                            'Full business and market audit',
                            'Offer and pricing strategy',
                            'A sequenced, prioritized growth roadmap',
                            'Audience and positioning clarity',
                            'A plan built to be executed, not filed away',
                        ],
                    ],
                ],
            ],
            [
                'slug' => 'ai-integration',
                'nav_title' => 'Ai Integration',
                'eyebrow' => 'AI Integration',
                'title' => 'Your Team, Amplified By AI With A Soul.',
                'subtitle' => "Let's be honest, most AI is just a dumb script in a fancy wrapper. It's time to stop chasing trends and start building intelligent partners — AI agents that actually understand your business, empower your people, and feel like part of the crew from day one.",
                'cta_title' => 'Ready for AI that actually understands the business?',
                'portfolio_tags' => ['AI Integration'],
                'faqs' => [
                    ['q' => 'Will an AI agent replace our support team?', 'a' => "No — it handles the repetitive first-line volume and escalates anything that needs a human, so your team spends time on what actually needs them."],
                    ['q' => 'Is our data safe if we integrate AI?', 'a' => "We prioritize setups with zero data retention, so your proprietary business logic doesn't become training data for a third-party model."],
                    ['q' => 'Will customers know they\'re talking to AI?', 'a' => "Always — a Supreme agent never hides what it is. Transparency is non-negotiable in how we build these."],
                    ['q' => 'What systems can an AI agent connect to?', 'a' => 'Most CRMs, inboxes, scheduling tools and internal databases — we scope the exact integration during the audit.'],
                    ['q' => 'What if the AI gets something wrong?', 'a' => "Every build includes human-in-the-loop escalation for anything outside its confidence — it's a tool for your team, not a total replacement for judgment."],
                ],
                'content' => [
                    'manifesto_lead' => 'A chatbot answers questions.',
                    'manifesto_accent' => 'An agent does work.',
                    'manifesto_body' => [
                        "We don't build novelty bots that recite a script. We build agents wired into your real tools and data, that handle real tasks — support, qualification, scheduling — end to end.",
                    ],
                    'problem_title' => "Bolted-On AI Is Obvious. Integrated AI Is Invisible.",
                    'problem_body' => "A chatbot that can't actually look anything up just frustrates customers faster. We fine-tune your digital assets for peak performance and user experience, letting the tech do the heavy lifting where it genuinely helps.",
                    'solution_body' => "We design and integrate bespoke AI agents and automation — wired into your CRM, your inbox, your workflows — so the system actually understands your business instead of guessing at it.",
                    'differentiator' => [
                        'type' => 'cards',
                        'title' => 'What We Build.',
                        'items' => [
                            ['title' => 'Custom AI agents', 'sub' => 'that know your business.', 'body' => 'Agents trained on your actual docs, policies and tone — not a generic model guessing at your answers.', 'tag' => 'AI agents'],
                            ['title' => 'Workflow automation', 'sub' => 'remove the busywork.', 'body' => 'Connecting the tools you already use so repetitive tasks run themselves, reliably, in the background.', 'tag' => 'Automation'],
                            ['title' => 'CRM & tool integration', 'sub' => 'one source of truth.', 'body' => 'AI that reads and writes to your actual systems, so it acts on real data instead of operating blind.', 'tag' => 'Integration'],
                            ['title' => 'Human-in-the-loop safety', 'sub' => 'never hide the handoff.', 'body' => "An agent is always honest that it's an agent, and escalates to a human the moment a conversation needs one.", 'tag' => 'Transparency'],
                        ],
                    ],
                    'specs' => [
                        'type' => 'list',
                        'title' => "What's Included.",
                        'items' => [
                            'An audit of where AI actually helps (and where it genuinely doesn\'t)',
                            'Custom agent design and training on your real business data',
                            'Integration with your existing CRM, inbox and tools',
                            'Human-in-the-loop escalation paths',
                            'Isolated data handling — your proprietary logic never becomes public training data',
                        ],
                    ],
                ],
            ],
            [
                'slug' => 'managed-website-hosting',
                'nav_title' => 'Managed Website Hosting',
                'eyebrow' => 'Managed Website Hosting',
                'title' => 'Hosting That Never Sleeps, So You Don\'t Have To.',
                'subtitle' => "A website is only as good as the infrastructure underneath it. We provide reliable, hands-on managed hosting — partnered with Hostinger — including security, backups, performance optimization and ongoing maintenance.",
                'cta_title' => 'Ready to stop worrying about uptime?',
                'portfolio_tags' => [],
                'faqs' => [
                    ['q' => 'What happens if the site goes down?', 'a' => "We monitor uptime continuously and act immediately — that's the entire point of managed hosting over a plain hosting plan."],
                    ['q' => 'Do you handle backups?', 'a' => 'Yes — automated, multi-region backups, so a single server issue never means losing the site.'],
                    ['q' => 'Can you host a site you didn\'t build?', 'a' => "In most cases, yes — we'll audit the existing setup first to confirm it's a clean migration."],
                    ['q' => 'Is this more expensive than regular hosting?', 'a' => "It costs more than the cheapest shared hosting plan and far less than the cost of a breach, extended downtime, or a weekend spent firefighting it yourself."],
                    ['q' => 'What\'s the difference between this and your Supreme Ideas On-Demand plan?', 'a' => 'This is infrastructure only — keeping the site fast, secure and online. On-Demand is the creative team on top of it, for ongoing design, dev and content work.'],
                ],
                'content' => [
                    'manifesto_lead' => "Uptime isn't luck.",
                    'manifesto_accent' => "It's maintenance.",
                    'manifesto_body' => [
                        "Most sites go down from a neglected plugin, an expired certificate, or a server nobody's watching. We watch it so you never have to find out the hard way.",
                    ],
                    'problem_title' => "Cheap Hosting Is Expensive The Day It Goes Down.",
                    'problem_body' => "An unmanaged host leaves security patching, backups and uptime entirely on you. One missed update is how a site gets compromised — or simply disappears.",
                    'solution_body' => "We handle it end to end: security hardening, automatic backups, performance tuning and real-time malware scanning, on infrastructure we actually manage, not just resell.",
                    'specs' => [
                        'type' => 'list',
                        'title' => "What's Included.",
                        'items' => [
                            'Daily automated backups, multi-region',
                            'Security patching and hardening on every update',
                            'Real-time malware scanning on every file change',
                            'Performance monitoring and tuning',
                            'A human to call when something goes wrong — not a ticket queue',
                        ],
                    ],
                ],
            ],
            [
                'slug' => 'growth-overview',
                'nav_title' => 'Growth Overview',
                'eyebrow' => 'Digital Growth Engine For Modern Brands',
                'title' => 'Where Strategy Actually Becomes Revenue.',
                'subtitle' => 'Everything we build connects — brand, website, funnels, traffic, content, automation. This is the full picture.',
                'cta_title' => 'Ready to see the whole picture?',
                'portfolio_tags' => [],
                'faqs' => [
                    ['q' => 'Do we have to buy every service to work with you?', 'a' => "No — most engagements start with one priority area. The point of the overview is showing how it connects to everything else, not requiring you to buy it all at once."],
                    ['q' => 'How is this different from your On-Demand plan?', 'a' => 'On-Demand is ongoing embedded capacity across disciplines. Growth Overview is the strategic lens we use to decide what actually needs building first.'],
                    ['q' => 'Where do we start if we\'re not sure what we need?', 'a' => "That's exactly what the strategy call is for — we'll tell you honestly which piece is the actual bottleneck, not just sell you everything."],
                    ['q' => 'Are the 800% and 211x figures typical?', 'a' => "They're real results from specific engagements, not an average or a guarantee — every business starts from a different baseline."],
                    ['q' => 'How long until we see the full system working together?', 'a' => 'It depends on how much already exists versus needs building — the roadmap from your strategy call will lay out a realistic timeline.'],
                ],
                'content' => [
                    'manifesto_lead' => 'Most agencies sell parts.',
                    'manifesto_accent' => 'We build the whole machine.',
                    'manifesto_body' => [
                        "A great website with no traffic strategy is a beautiful empty room. A great ad campaign pointed at a weak site burns budget. Brand, site, marketing and systems only work when they're built as one connected engine — that's the entire reason Supreme Ideas exists as one agency instead of ten freelancers.",
                    ],
                    'problem_title' => "Disconnected Vendors Produce Disconnected Results.",
                    'problem_body' => "A designer who's never seen the ad strategy. A copywriter who's never seen the brand guide. Every handoff between disconnected vendors is where momentum — and money — quietly leaks out of the business.",
                    'solution_body' => 'We run every discipline — branding, web, marketing, content, video, AI, hosting — as one accountable system, so nothing gets lost in a handoff that never should have existed.',
                    'stats' => [
                        ['value' => '800%', 'label' => 'Average organic growth across client campaigns'],
                        ['value' => '211x', 'label' => 'Return on investment, best-performing engagement'],
                    ],
                    'specs' => [
                        'type' => 'list',
                        'title' => 'Everything Connects.',
                        'items' => [
                            'Brand Identity & Positioning',
                            'Website Design & Development',
                            'Digital Marketing & Paid Advertising',
                            'Social Media & Content Creation',
                            'AI Agent Development & Automation',
                            'Analytics, Optimization & Managed Hosting',
                        ],
                    ],
                ],
            ],
        ];
    }
}
