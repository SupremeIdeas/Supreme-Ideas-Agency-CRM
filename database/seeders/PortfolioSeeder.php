<?php

namespace Database\Seeders;

use App\Models\Portfolio;
use Illuminate\Database\Seeder;

/**
 * Real Supreme Ideas Agency case studies, pulled from www.supremeideas.agency
 * (owner request, 2026-12-13). Every "Strategic Impact Projection" stat on
 * the live site reads "0%" — a template placeholder, not a measured result —
 * so none of those numbers are seeded here. Idempotent on slug.
 */
class PortfolioSeeder extends Seeder
{
    public function run(): void
    {
        $base = 'images/agency/portfolio';

        $items = [
            [
                'slug' => 'bright-creative',
                'title' => 'Bright Creative',
                'client_name' => 'BrightCreative',
                'tags' => ['Website', 'Branding', 'Digital Marketing'],
                'summary' => "A full brand ecosystem built end to end — positioning, identity and a website that finally matches the name.",
                'challenge' => "The brand name promised ambition, but its visuals and website didn't show it yet. The goal: make \"Bright\" feel intentional and \"Creative\" feel premium.",
                'strategy' => "A perception-shift project covering positioning, identity, digital experience and service presentation — a custom build taking visitors through a visual hook, brand story, services, a curated creative showcase and a clear call to action, backed by a restraint-led identity (visual rhythm, white space, typography and colour discipline) and an SEO-ready, performance-tuned backend.",
                'outcome' => "A structured, refined and scalable creative platform that finally matches the name.",
                'cover_image' => "$base/bright-creative/hero.webp",
                'gallery' => ["$base/bright-creative/mockup-desktop.webp", "$base/bright-creative/mockup-mobile-1.webp", "$base/bright-creative/mockup-mobile-2.webp"],
                'external_url' => 'https://brightcreative.site/',
                'featured' => true,
                'sort_order' => 1,
            ],
            [
                'slug' => 'sparkin',
                'title' => 'Sparkin',
                'client_name' => 'Sparkin',
                'tags' => ['Website', 'Branding', 'AI Integration', 'Video'],
                'summary' => "A digital platform for the \"Glow Inside Out\" lifestyle — clarity over another burnout-inducing wellness routine.",
                'challenge' => "Burnout from constant pressure and \"perfect lifestyle\" advice. Sparkin's philosophy is clarity on the few things that actually move the needle — not a full life overhaul.",
                'strategy' => "Positioned as a lifestyle philosophy platform, not a typical wellness site — guiding visitors through Clarity, Simplicity and Consistency via the \"Spark-In Principles\" framework (Alignment Check, Energy Accounting, Tiny Habit Stacks, Gut Glow), with testimonial moments built into the experience itself.",
                'outcome' => "A burnout-recovery platform and digital guide to sustainable habits, built on a \"Zero Shame Zone\" philosophy.",
                'cover_image' => "$base/sparkin/hero.webp",
                'gallery' => ["$base/sparkin/challenge.webp", "$base/sparkin/mockup-desktop.webp", "$base/sparkin/mockup-mobile-1.webp", "$base/sparkin/mockup-mobile-2.webp"],
                'external_url' => 'https://sparkin.space/',
                'featured' => true,
                'sort_order' => 2,
            ],
            [
                'slug' => 'essential-farm',
                'title' => 'Essential Farm',
                'client_name' => 'Essential Farm',
                'tags' => ['WebApp', 'Branding', 'Digital Marketing'],
                'summary' => "A clear digital brand for an agricultural business — from local farm presence to agricultural authority.",
                'challenge' => "Operationally strong, but its online positioning didn't show it. The goal: move from a local farm presence to agricultural authority.",
                'strategy' => "A positioning project built around a four-pillar framework — Farm Management, Biosecurity, Nutrition and Genetics — with process-driven service pages, an educational blog, FAQs and an SEO-ready, clean backend built to grow.",
                'outcome' => "Positioned as a poultry-systems authority and a structured agricultural educator.",
                'cover_image' => "$base/essential-farm/mockup-desktop.webp",
                'gallery' => ["$base/essential-farm/mockup-mobile-1.webp", "$base/essential-farm/mockup-mobile-2.webp"],
                'external_url' => 'https://essential-farm.com/',
                'featured' => true,
                'sort_order' => 3,
            ],
            [
                'slug' => 'essential-image',
                'title' => 'Essential Image',
                'client_name' => 'Essential Image',
                'tags' => ['Website', 'AI Integration', 'Digital Marketing'],
                'summary' => "A technical infrastructure partnership — the engineering layer behind another growth agency's client work.",
                'challenge' => "Essential Image's client projects grew more complex and needed deeper infrastructure — a strategic execution partnership, not a redesign.",
                'strategy' => "Essential Image leads client-facing strategy and design; Supreme Ideas provides the technical layer — core development, architecture, API integrations, AI implementation and backend performance.",
                'outcome' => "Greater technical depth and integration access, with Supreme Ideas as the silent infrastructure partner.",
                'cover_image' => "$base/essential-image/mockup-desktop.webp",
                'gallery' => ["$base/essential-image/mockup-mobile-1.webp", "$base/essential-image/mockup-mobile-2.webp", "$base/essential-image/screenshot-wide.webp"],
                'external_url' => 'https://essentialimage.agency/',
                'featured' => false,
                'sort_order' => 4,
            ],
            [
                'slug' => 'whyte-nation',
                'title' => 'Whyte Nation',
                'client_name' => 'WhyteNation',
                'tags' => ['Website', 'Branding', 'Video'],
                'summary' => "A founder's sound, built into a movement — not just another artist link page.",
                'challenge' => "A founder-led artistic extension of identity, framed as brand expansion rather than a typical client project.",
                'strategy' => "Identity-first positioning built for creative independence, cultural storytelling and direct connection with listeners — a release hub, storytelling space and fan-engagement platform with a bold, controlled visual tone.",
                'outcome' => "A founder-led music platform built for longevity, not a link hub.",
                'cover_image' => "$base/whyte-nation/hero.webp",
                'gallery' => ["$base/whyte-nation/platform.webp", "$base/whyte-nation/mockup-desktop.webp", "$base/whyte-nation/mockup-mobile-1.webp", "$base/whyte-nation/mockup-mobile-2.webp", "$base/whyte-nation/sections.webp"],
                'external_url' => 'https://whytenation.cc/',
                'featured' => false,
                'sort_order' => 5,
            ],
            [
                'slug' => 'afo-market',
                'title' => 'Afo Market',
                'client_name' => 'Afia Onitsha Amaka',
                'tags' => ['Website', 'AI Integration', 'Digital Marketing'],
                'summary' => "Digitizing one of Africa's most powerful trade ecosystems — a multivendor marketplace for Onitsha Main Market.",
                'challenge' => "The market moves enormous trade volume but operates entirely through physical structures — no digital storefronts, no remote trust, no way to trade beyond market hours.",
                'strategy' => "Treated as digital economic infrastructure, not an ecommerce site — a multivendor marketplace with vendor verification, buyer protection, logistics and mobile-first performance, built with regional expansion (Aba, Lagos, Accra, Nairobi) in mind.",
                'outcome' => "A digital evolution of the market, built as a borderless trade network.",
                'cover_image' => "$base/afo-market/mockup-desktop.webp",
                'gallery' => ["$base/afo-market/mockup-mobile-1.webp", "$base/afo-market/mockup-mobile-2.webp", "$base/afo-market/screenshot-wide.webp"],
                'external_url' => null,
                'featured' => false,
                'sort_order' => 6,
            ],
            [
                'slug' => 'st-omenka',
                'title' => 'St Omenka',
                'client_name' => 'Stomenka',
                'tags' => ['Website', 'Branding', 'Video', 'AI Integration'],
                'summary' => "Transforming a print brand into a digital creative force — visibility, distinction and momentum.",
                'challenge' => "Strong print and design capability, but a digital presence that didn't reflect the creative depth behind it.",
                'strategy' => "A full creative identity expansion — sharper brand positioning, a mobile-first creative platform with a structured portfolio layout, animated brand content for social visibility, and an automation-ready backend.",
                'outcome' => "A sharper, design-led identity with a mobile-first creative platform built for visibility.",
                'cover_image' => "$base/st-omenka/hero.webp",
                'gallery' => ["$base/st-omenka/mockup-desktop.webp", "$base/st-omenka/mockup-mobile-1.webp", "$base/st-omenka/mockup-mobile-2.webp"],
                'external_url' => 'https://stomenka.online/',
                'featured' => false,
                'sort_order' => 7,
            ],
            [
                'slug' => 'promxy-demure-store',
                'title' => 'Promxy Demure Store',
                'client_name' => 'PromxyDemure',
                'tags' => ['Website', 'Branding', 'Digital Marketing'],
                'summary' => 'Curated jewelry, intentional identity, elevated digital experience.',
                'challenge' => "A strong boutique identity whose digital presence didn't reflect its value — the goal was to turn curated confidence into a real digital experience.",
                'strategy' => "A brand refinement and digital-experience project built to feel like a styling authority, not just a store — curated categories, trust signals and a mobile-optimised shop.",
                'outcome' => 'A curated jewelry destination built around a confidence-driven shopping experience.',
                'cover_image' => "$base/promxy-demure-store/mockup-desktop.webp",
                'gallery' => ["$base/promxy-demure-store/screenshot-wide.webp"],
                'external_url' => 'https://promxydemure.store/',
                'featured' => false,
                'sort_order' => 8,
            ],
        ];

        foreach ($items as $item) {
            Portfolio::updateOrCreate(['slug' => $item['slug']], $item + ['published' => true]);
        }
    }
}
