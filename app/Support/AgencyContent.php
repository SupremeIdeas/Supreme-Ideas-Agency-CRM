<?php

namespace App\Support;

use App\Models\AgencyContentBlock;
use Illuminate\Support\Facades\Cache;

/**
 * Admin-editable hero/section copy for the public agency site (owner request,
 * 2026-12-13: "make the mega menu, footer, and hero copy on the 6 static
 * pages admin-editable too"). Deliberately NOT NaaraSim's eSIM-specific
 * SiteContent CMS — this is a small key/value override store scoped to the
 * agency layout, matching the "don't retrofit layouts.marketing" rule in
 * CLAUDE.md.
 *
 * Every key has a hardcoded default here (the exact copy the live page
 * shipped with), so an unedited install renders identically to before this
 * system existed — the agency_content_blocks table only stores OVERRIDES.
 * `Admin\AgencyContentManager` renders one labeled field per FIELDS entry;
 * a new editable string anywhere on the agency site should be added here
 * first, then referenced via AgencyContent::get() in the view.
 */
class AgencyContent
{
    public const CACHE_KEY = 'agency.content_blocks';

    /**
     * @return array<string, array{label: string, group: string, type: 'text'|'textarea', default: string}>
     */
    public static function fields(): array
    {
        return [
            // Home — hero (real site, owner-supplied source: the H1 is a literal
            // two-part split — a gradient-text word and a solid-black word, not
            // one freeform headline — so those are two separate fields below.)
            'home.hero.title_gradient' => ['label' => 'Headline — gradient word(s)', 'group' => 'Home — Hero', 'type' => 'text', 'default' => 'Build Your'],
            'home.hero.title_solid' => ['label' => 'Headline — solid word(s)', 'group' => 'Home — Hero', 'type' => 'text', 'default' => 'Brand'],
            'home.hero.subtag' => ['label' => 'Sub-tag line (between gradient bars)', 'group' => 'Home — Hero', 'type' => 'text', 'default' => 'Be Seen. Be Understood. Be Chosen.'],
            'home.hero.secondary_title_line1' => ['label' => 'Secondary title — line 1 (plain)', 'group' => 'Home — Hero', 'type' => 'text', 'default' => "Your Brand Isn't Weak —"],
            'home.hero.secondary_title_line2' => ['label' => 'Secondary title — line 2 (gradient)', 'group' => 'Home — Hero', 'type' => 'text', 'default' => "It's Not Translating."],
            'home.hero.body' => ['label' => 'Body paragraph', 'group' => 'Home — Hero', 'type' => 'textarea', 'default' => "Most businesses don't fail because they lack value — they fail because their value isn't communicated clearly, instantly, and convincingly online. If people have to think too hard, you've already lost them."],
            'home.hero.cta_primary_label' => ['label' => 'Primary button label', 'group' => 'Home — Hero', 'type' => 'text', 'default' => 'Growth Overview'],
            'home.hero.cta_secondary_label' => ['label' => 'Secondary button label', 'group' => 'Home — Hero', 'type' => 'text', 'default' => 'Apply Now'],

            // Home — cinematic (video trigger) section
            'home.cinematic.title' => ['label' => 'Heading', 'group' => 'Home — Cinematic', 'type' => 'textarea', 'default' => "This might look familiar…\ntwo different struggles…\nsame problem underneath.\nnow watch what changes."],

            // Home — solution statement ("Websites Are Just the Surface")
            'home.solution.title' => ['label' => 'Heading', 'group' => 'Home — Solution', 'type' => 'text', 'default' => 'Websites Are Just the Surface. We Build What Actually Grows the Business.'],
            'home.solution.body1' => ['label' => 'Paragraph 1', 'group' => 'Home — Solution', 'type' => 'textarea', 'default' => 'At Supreme Ideas Agency, everything we design is built around one goal — turning attention into revenue.'],
            'home.solution.body2' => ['label' => 'Paragraph 2', 'group' => 'Home — Solution', 'type' => 'textarea', 'default' => 'Your website, branding, and marketing are no longer separate tools… they become one connected system.'],

            // About — hero
            'about.hero.eyebrow' => ['label' => 'Eyebrow badge', 'group' => 'About — Hero', 'type' => 'text', 'default' => 'Supreme Ideas Agency — Est. 2019'],
            'about.hero.title' => ['label' => 'Headline', 'group' => 'About — Hero', 'type' => 'text', 'default' => "We Don't Do Boring Work."],
            'about.hero.body' => ['label' => 'Body paragraph', 'group' => 'About — Hero', 'type' => 'textarea', 'default' => 'Founded in Onitsha, Supreme Ideas is a global creative agency focused on clarity and growth — helping businesses say what they actually do, clearly enough that customers choose them.'],
            'about.hero.stat1_value' => ['label' => 'Stat 1 value', 'group' => 'About — Hero', 'type' => 'text', 'default' => '7+'],
            'about.hero.stat1_label' => ['label' => 'Stat 1 label', 'group' => 'About — Hero', 'type' => 'text', 'default' => 'Years'],
            'about.hero.stat2_value' => ['label' => 'Stat 2 value', 'group' => 'About — Hero', 'type' => 'text', 'default' => '7'],
            'about.hero.stat2_label' => ['label' => 'Stat 2 label', 'group' => 'About — Hero', 'type' => 'text', 'default' => 'Countries'],
            'about.hero.stat3_value' => ['label' => 'Stat 3 value', 'group' => 'About — Hero', 'type' => 'text', 'default' => '98%'],
            'about.hero.stat3_label' => ['label' => 'Stat 3 label', 'group' => 'About — Hero', 'type' => 'text', 'default' => 'Satisfaction'],
            'about.hero.stat4_value' => ['label' => 'Stat 4 value', 'group' => 'About — Hero', 'type' => 'text', 'default' => '12+'],
            'about.hero.stat4_label' => ['label' => 'Stat 4 label', 'group' => 'About — Hero', 'type' => 'text', 'default' => 'Industries'],
            'about.hero.cta_primary_label' => ['label' => 'Primary button label', 'group' => 'About — Hero', 'type' => 'text', 'default' => 'Start a Project'],
            'about.hero.cta_secondary_label' => ['label' => 'Secondary button label', 'group' => 'About — Hero', 'type' => 'text', 'default' => 'See Our Work'],

            // Contact / Talk To Us — hero (one view serves both routes)
            'contact.hero.title' => ['label' => 'Headline', 'group' => 'Contact / Talk To Us — Hero', 'type' => 'text', 'default' => 'Ready to Transform Your Brand?'],
            'contact.hero.body' => ['label' => 'Body paragraph', 'group' => 'Contact / Talk To Us — Hero', 'type' => 'textarea', 'default' => 'AI agents, infrastructure overhauls, and brand work all start here.'],
            'contact.hero.cta_label' => ['label' => 'Button label', 'group' => 'Contact / Talk To Us — Hero', 'type' => 'text', 'default' => 'Start Your Project Onboarding'],

            // On Demand — hero
            'on_demand.hero.title' => ['label' => 'Headline', 'group' => 'On Demand — Hero', 'type' => 'text', 'default' => 'Your Creative Partner, On Demand.'],
            'on_demand.hero.body' => ['label' => 'Body paragraph', 'group' => 'On Demand — Hero', 'type' => 'textarea', 'default' => 'An integrated team of designers, developers and storytellers — embedded in your business on a flat monthly retainer.'],

            // Growth Accelerator — hero
            'growth_accelerator.hero.title' => ['label' => 'Headline', 'group' => 'Growth Accelerator — Hero', 'type' => 'text', 'default' => 'The Complete Digital Engine Your Business Needs to Scale.'],
            'growth_accelerator.hero.body' => ['label' => 'Body paragraph', 'group' => 'Growth Accelerator — Hero', 'type' => 'textarea', 'default' => 'Turn your online presence into a scalable client and customer-generation system.'],
            'growth_accelerator.hero.stat1_value' => ['label' => 'Stat 1 value', 'group' => 'Growth Accelerator — Hero', 'type' => 'text', 'default' => '3X'],
            'growth_accelerator.hero.stat1_label' => ['label' => 'Stat 1 label', 'group' => 'Growth Accelerator — Hero', 'type' => 'text', 'default' => 'Sales Growth Achieved'],
            'growth_accelerator.hero.stat2_value' => ['label' => 'Stat 2 value', 'group' => 'Growth Accelerator — Hero', 'type' => 'text', 'default' => '211%'],
            'growth_accelerator.hero.stat2_label' => ['label' => 'Stat 2 label', 'group' => 'Growth Accelerator — Hero', 'type' => 'text', 'default' => 'Average ROI'],
            'growth_accelerator.hero.stat3_value' => ['label' => 'Stat 3 value', 'group' => 'Growth Accelerator — Hero', 'type' => 'text', 'default' => '5X'],
            'growth_accelerator.hero.stat3_label' => ['label' => 'Stat 3 label', 'group' => 'Growth Accelerator — Hero', 'type' => 'text', 'default' => 'Faster Acquisition'],
            'growth_accelerator.hero.cta_label' => ['label' => 'Button label', 'group' => 'Growth Accelerator — Hero', 'type' => 'text', 'default' => 'Apply Now'],

            // Footer
            'footer.tagline' => ['label' => 'Tagline (under the logo)', 'group' => 'Footer', 'type' => 'text', 'default' => 'Your trusted Revolutionary Creative & Digital Agency.'],
            'footer.address_1' => ['label' => 'Address line 1', 'group' => 'Footer', 'type' => 'text', 'default' => 'N0. 3 New American Street, Onitsha, Nigeria'],
            'footer.address_2' => ['label' => 'Address line 2', 'group' => 'Footer', 'type' => 'text', 'default' => '307 Euston Rd, London, NW1 3AD'],
            'footer.address_3' => ['label' => 'Address line 3', 'group' => 'Footer', 'type' => 'text', 'default' => '4th Floor Imperial House, 15 Kingsway, London, WC2B 6UN'],
            'footer.operator_line' => ['label' => 'Operator credit line', 'group' => 'Footer', 'type' => 'text', 'default' => 'Supreme Ideas is a Revolutionary Creative Agency operated by Frank Charles.'],
            'footer.copyright_suffix' => ['label' => 'Copyright line (after the year)', 'group' => 'Footer', 'type' => 'text', 'default' => 'Supreme Ideas Agency — All Rights Reserved.'],

            // Footer — "Welcome to the Future" statement + "Start A Project" CTA
            // (real site: both live inside the shared global footer template, not the homepage)
            'footer.welcome_title' => ['label' => 'Welcome statement — heading', 'group' => 'Footer — Welcome/Start Project', 'type' => 'text', 'default' => 'Welcome to the Future with Supreme Ideas Agency!'],
            'footer.welcome_body' => ['label' => 'Welcome statement — body', 'group' => 'Footer — Welcome/Start Project', 'type' => 'textarea', 'default' => "As businesses step into the dynamic world of digital transformation with Supreme Ideas Agency, they are not just adapting to change-they are leading it. Our expert team harnesses the power of cutting-edge technologies to revolutionize every aspect of your business, ensuring you not only thrive in today's digital landscape but also dominate your market."],
            'footer.start_project_label' => ['label' => 'Start-a-project image alt text', 'group' => 'Footer — Welcome/Start Project', 'type' => 'text', 'default' => 'Click to start a project with Supreme Ideas Agency'],

            // Footer — real site's oversized wordmark banner between "Start A
            // Project" and the nav columns, and the bold watermark initials
            // behind the final black copyright bar.
            'footer.wordmark_text' => ['label' => 'Oversized wordmark banner text', 'group' => 'Footer — Welcome/Start Project', 'type' => 'text', 'default' => 'Supreme Ideas'],
            'footer.watermark_initials' => ['label' => 'Bottom-bar watermark initials', 'group' => 'Footer', 'type' => 'text', 'default' => 'SPA'],
        ];
    }

    /** @return array<string, string> key => current effective value (override or default) */
    public static function all(): array
    {
        $overrides = self::overrides();

        $out = [];
        foreach (self::fields() as $key => $field) {
            $out[$key] = $overrides[$key] ?? $field['default'];
        }

        return $out;
    }

    public static function get(string $key): string
    {
        return self::all()[$key] ?? '';
    }

    public static function set(string $key, string $value): void
    {
        AgencyContentBlock::updateOrCreate(['key' => $key], ['value' => $value]);
        Cache::forget(self::CACHE_KEY);
    }

    /** @return array<string, string> raw DB overrides only, keyed by field key */
    private static function overrides(): array
    {
        try {
            return Cache::remember(self::CACHE_KEY, 3600, function () {
                return AgencyContentBlock::query()
                    ->whereNotNull('value')
                    ->pluck('value', 'key')
                    ->all();
            });
        } catch (\Throwable $e) {
            // Table not migrated yet (pre-install) — fall back to defaults.
            return [];
        }
    }
}
