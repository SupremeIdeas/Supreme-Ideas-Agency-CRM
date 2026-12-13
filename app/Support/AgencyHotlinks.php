<?php

namespace App\Support;

/**
 * Hotlinks carousel content for the Global Widget's Explorer modal (owner
 * reference: the Global Widget PDF's `rawData`/`categories`). The reference
 * widget listed 22 granular sub-service cards across 7 categories; this fork
 * only has 10 real bespoke service pages (see AgencyServices) plus a handful
 * of other real pages, so rather than fabricate links to pages that don't
 * exist, each category here maps to the real pages we actually have. Images
 * are the same real, already-committed menu photos the mega-menu uses
 * (App\Models\AgencyNavLink seed data) — no new fabricated or stock photos.
 *
 * Deliberately plain content data — no Tailwind class strings (app/**\/*.php
 * is not in tailwind.config.js's content globs).
 */
class AgencyHotlinks
{
    public static function categories(): array
    {
        $services = AgencyServices::all();

        $svc = fn (string $slug, string $image) => [
            'title' => $services[$slug]['nav_title'] ?? $slug,
            'description' => $services[$slug]['subtitle'] ?? '',
            'image' => $image,
            'link' => route('agency.service.'.$slug),
        ];

        return [
            [
                'name' => 'Growth & Strategy',
                'items' => [
                    $svc('business-planning', 'images/agency/shared/menu-business-planning.webp'),
                    [
                        'title' => 'Growth Retainer & Optimization',
                        'description' => 'Continuously improves and scales your marketing, systems, and digital assets over time.',
                        'image' => 'images/agency/shared/menu-promo-accelerator.webp',
                        'link' => route('agency.growth-accelerator'),
                    ],
                ],
            ],
            [
                'name' => 'Branding & Creative',
                'items' => [
                    $svc('authentic-branding', 'images/agency/shared/menu-branding.webp'),
                ],
            ],
            [
                'name' => 'Websites & Funnels',
                'items' => [
                    $svc('web-design', 'images/agency/shared/menu-website-dev.webp'),
                ],
            ],
            [
                'name' => 'Marketing & Advertising',
                'items' => [
                    $svc('digital-marketing', 'images/agency/shared/menu-digital-marketing.webp'),
                    $svc('social-media-management', 'images/agency/shared/menu-social-media.webp'),
                    $svc('content-creation', 'images/agency/shared/menu-content-creation.webp'),
                    $svc('video-creation', 'images/agency/shared/menu-video-creation.webp'),
                ],
            ],
            [
                'name' => 'AI & Automation',
                'items' => [
                    $svc('ai-integration', 'images/agency/shared/menu-ai-integration.webp'),
                ],
            ],
            [
                'name' => 'Optimization & Scaling',
                'items' => [
                    $svc('growth-overview', 'images/agency/shared/menu-business-planning.webp'),
                ],
            ],
            [
                'name' => 'Support & Resources',
                'items' => [
                    [
                        'title' => 'Supreme Ideas On-Demand',
                        'description' => 'Gives you ongoing access to a creative team for design, development, and content needs.',
                        'image' => 'images/agency/shared/menu-promo-on-demand.webp',
                        'link' => route('agency.on-demand'),
                    ],
                    $svc('managed-website-hosting', 'images/agency/shared/menu-managed-hosting.webp'),
                    [
                        'title' => 'FAQ House',
                        'description' => 'Find answers to common questions about services, pricing, process, and project timelines.',
                        'image' => 'images/agency/shared/menu-faq.webp',
                        'link' => url('/frequently-asked-question'),
                    ],
                ],
            ],
        ];
    }
}
