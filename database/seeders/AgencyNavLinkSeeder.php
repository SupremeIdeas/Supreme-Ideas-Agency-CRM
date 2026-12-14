<?php

namespace Database\Seeders;

use App\Models\AgencyNavLink;
use Illuminate\Database\Seeder;

/**
 * Seeds the exact link content the agency site shipped with before the mega
 * menu/footer became admin-editable (owner request, 2026-12-13), so behavior
 * is unchanged until an admin edits something in Admin > Agency Navigation.
 *
 * Note: the mega-menu's "Supreme Ideas On Demand" and "Apply For The Growth
 * Accelerator" promo banners (with their own image + "Explore"/CTA styling)
 * are deliberately NOT rows here — they stay hardcoded in the mega-menu
 * partials as a one-off promo card, not a generic link-list item.
 */
class AgencyNavLinkSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [];

        // services — mega-menu "What We Do" column + footer "What We Do" column.
        foreach ([
            ['Website Design/Dev', '/#svc-website-design', 'Sites built for conversion and user flow.', 'images/agency/shared/menu-website-dev.webp'],
            ['Digital Branding', '/#svc-brand-identity', 'Brand identity built from the ground up.', 'images/agency/shared/menu-branding.webp'],
            ['Digital Marketing', '/#svc-full-funnel-marketing', 'Campaigns to reach and convert an audience.', 'images/agency/shared/menu-digital-marketing.webp'],
            ['Social Media Management', '/#svc-social-media', 'Strategic content for authority and reach.', 'images/agency/shared/menu-social-media.webp'],
            ['Content Creation', '/#svc-content-creation', 'Copy and articles that educate and convert.', 'images/agency/shared/menu-content-creation.webp'],
            ['Video Creation', '/#svc-sales-video', 'Video designed to stop the scroll.', 'images/agency/shared/menu-video-creation.webp'],
            ['Business Planning', '/#services', 'Marketing and growth vision brought to life.', 'images/agency/shared/menu-business-planning.webp'],
            ['Ai Integration', '/#svc-ai-agent-dev', 'Tuning digital assets for performance.', 'images/agency/shared/menu-ai-integration.webp'],
            ['Website Maintenance', '/#services', 'Ongoing updates, uptime, and support after launch.', 'images/agency/shared/menu-managed-hosting.webp'],
        ] as $i => [$label, $href, $desc, $icon]) {
            $rows[] = ['group' => 'services', 'label' => $label, 'href' => $href, 'description' => $desc, 'icon' => $icon, 'sort_order' => $i + 1];
        }

        // legal — mega-menu "Resources" column + footer "Resources" column.
        foreach ([
            ['Guides', 'guides'],
            ['Terms And Condition', 'terms-and-condition'],
            ['Privacy And Policy', 'privacy-and-policy'],
            ['Cookie And Consent', 'cookie-and-consent'],
            ['Cancellation And Refund Policy', 'cancellation-and-refund-policy'],
            ['The Honest Disclaimer', 'the-honest-disclaimer'],
            ['Security And Compliance Policy', 'security-and-compliance-policy'],
            ['Intellectual Property (IP) & DMCA Policy', 'intellectual-property-ip-dmca-policy'],
            ['Acceptable Use Policy', 'acceptable-use-policy'],
        ] as $i => [$label, $slug]) {
            $rows[] = ['group' => 'legal', 'label' => $label, 'href' => '/resources/'.$slug, 'description' => null, 'icon' => null, 'sort_order' => $i + 1];
        }

        // mega_agency — mega-menu "Agency" column, "Agency" sub-group.
        foreach ([
            ['About Us', '/about', "See why we do what we do (and why we're better than the other guys).", 'images/agency/shared/menu-about-us.webp'],
            ['Blogs And Insights', '/blog-insights', null, 'images/agency/shared/menu-blogs.webp'],
            ['FAQ', '/frequently-asked-question', null, 'images/agency/shared/menu-faq.webp'],
            ['Career', '/resources/career', 'Wanna join the chaotic good team? See open spots.', 'images/agency/shared/menu-careers.webp'],
        ] as $i => [$label, $href, $desc, $icon]) {
            $rows[] = ['group' => 'mega_agency', 'label' => $label, 'href' => $href, 'description' => $desc, 'icon' => $icon, 'sort_order' => $i + 1];
        }

        // mega_communities — mega-menu "Agency" column, "Communities" sub-group.
        foreach ([
            ['Contact us', '/talk-to-us', 'images/agency/shared/menu-contact.webp'],
            ['Client/Customer Stories', '/resources/client-stories', 'images/agency/shared/menu-client-stories.webp'],
            ['Become A Partner', '/resources/become-a-partner', 'images/agency/shared/menu-become-partner.webp'],
            ['Affiliate Program', '/resources/affiliate-program', 'images/agency/shared/menu-affiliate.webp'],
        ] as $i => [$label, $href, $icon]) {
            $rows[] = ['group' => 'mega_communities', 'label' => $label, 'href' => $href, 'description' => null, 'icon' => $icon, 'sort_order' => $i + 1];
        }

        // mega_more — mega-menu "Agency" column, "More" sub-group (text-only).
        foreach ([
            ['Publishing Principles', 'publishing-principles'],
            ['Feedback Policy', 'feedback-policy'],
            ['Staffing Report', 'diversity-report'],
            ['Ownership & Funding', 'ownership-funding'],
            ['Corrections Policy', 'corrections-policy'],
            ['Ethics Policy', 'ethics-policy'],
            ['Diversity Policy', 'diversity-policy'],
        ] as $i => [$label, $slug]) {
            $rows[] = ['group' => 'mega_more', 'label' => $label, 'href' => '/resources/'.$slug, 'description' => null, 'icon' => null, 'sort_order' => $i + 1];
        }

        // footer_agency — footer's own "Agency" column (a different curation than mega_agency+mega_communities).
        foreach ([
            ['About', '/about'],
            ['Contacts', '/talk-to-us'],
            ['Become A Partners', '/resources/become-a-partner'],
            ['Blog & Insights', '/blog-insights'],
            ['FAQ', '/frequently-asked-question'],
            ['Career', '/resources/career'],
            ['Client & Customer Story', '/resources/client-stories'],
            ['Affiliate program', '/resources/affiliate-program'],
        ] as $i => [$label, $href]) {
            $rows[] = ['group' => 'footer_agency', 'label' => $label, 'href' => $href, 'description' => null, 'icon' => null, 'sort_order' => $i + 1];
        }

        // social — footer social icons (icon = icon-sprite name, not an uploaded image).
        foreach ([
            ['X', 'https://x.com/supremeideasx', 'brand-x'],
            ['Instagram', 'https://www.instagram.com/supreme_ideas_creative_agency', 'brand-instagram'],
            ['Facebook', 'https://web.facebook.com/profile.php?id=61566572903173', 'brand-facebook'],
            ['LinkedIn', 'https://www.linkedin.com/in/frank-charles-ebubedike-1b5205376', 'brand-linkedin'],
            ['TikTok', 'https://www.tiktok.com/@iamfrankcharles', 'brand-tiktok'],
        ] as $i => [$label, $href, $icon]) {
            $rows[] = ['group' => 'social', 'label' => $label, 'href' => $href, 'description' => null, 'icon' => $icon, 'sort_order' => $i + 1];
        }

        foreach ($rows as $row) {
            AgencyNavLink::updateOrCreate(
                ['group' => $row['group'], 'label' => $row['label']],
                $row + ['published' => true]
            );
        }
    }
}
