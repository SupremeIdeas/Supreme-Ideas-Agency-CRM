<?php

namespace Database\Seeders;

use App\Models\AgencyResource;
use Illuminate\Database\Seeder;

/**
 * Seeds the one real resource confirmed from the live site (owner-supplied
 * Global Widget reference, 2026-12-13): the real cover image was fetched
 * from supremeideas.agency and the destination URL verified live (HTTP 200)
 * before seeding — never fabricated. The widget's reference data also listed
 * two Unsplash stock-photo placeholders with dead "#" links; those are not
 * real content and were deliberately NOT seeded. Add real resources (brand
 * books, swipe files, etc.) via Admin > Resource Library instead.
 */
class AgencyResourceSeeder extends Seeder
{
    public function run(): void
    {
        AgencyResource::updateOrCreate(
            ['title' => 'The Supreme Ideas Growth Blueprint'],
            [
                'description' => 'A step-by-step framework for scaling your brand, built from the agency\'s own playbook.',
                'image' => 'images/agency/resources/growth-blueprint.webp',
                'link_type' => 'url',
                'link_url' => 'https://www.supremeideas.agency/the-supreme-ideas-growth-blueprint/',
                'sort_order' => 1,
                'published' => true,
            ]
        );
    }
}
