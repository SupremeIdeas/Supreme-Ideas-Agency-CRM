<?php

namespace Database\Seeders;

use App\Models\AgencyBlogPost;
use Illuminate\Database\Seeder;

/**
 * Real Supreme Ideas Agency blog posts for the public site's "Blogs &
 * Insights" section (owner request, 2026-12-13: "make sure all our blog and
 * articles are exactly context" — crawled all 3 pages of the live
 * supremeideas.agency/blog archive, cross-referenced against known non-post
 * slugs, and confirmed exactly 29 real posts). Each post is an HTML file
 * with a small front-matter block in `database/seeders/agency_blog_posts/`,
 * same shape as `MasterMarketingBlogSeeder`'s markdown-file convention — the
 * body itself is the post's real, scraped HTML (clean semantic markup
 * extracted from the live Elementor/WP post templates), not markdown.
 *
 * One post (`rebranding-redefined-...`) has no real featured image on the
 * live site — its only available fallback was a generic screenshot of the
 * site's own homepage used as the default og:image, not a real photo
 * relevant to the article. Its cover reuses an already-committed, genuinely
 * on-brand asset instead (`images/agency/home/interstitial-brand-system.webp`,
 * a real branding/positioning infographic — a strong fit for that one post).
 */
class AgencyBlogSeeder extends Seeder
{
    private const COVER_OVERRIDES = [
        'rebranding-redefined-why-strategic-transformation-is-your-greatest-growth-move' => 'images/agency/home/interstitial-brand-system.webp',
    ];

    public function run(): void
    {
        $op = config('seed.only_missing') ? 'firstOrCreate' : 'updateOrCreate';

        $sortOrder = 0;
        foreach (glob(__DIR__.'/agency_blog_posts/*.md') ?: [] as $file) {
            $slug = basename($file, '.md');
            $post = self::parse((string) file_get_contents($file));
            if ($post === null) {
                continue;
            }

            $post['cover_image'] = self::COVER_OVERRIDES[$slug]
                ?? (is_file(public_path("images/agency/blog/{$slug}.webp"))
                    ? "images/agency/blog/{$slug}.webp"
                    : null);
            $post['sort_order'] = $sortOrder++;

            AgencyBlogPost::{$op}(['slug' => $slug], $post + ['slug' => $slug, 'published' => true]);
        }
    }

    /** @return array<string,mixed>|null */
    public static function parse(string $raw): ?array
    {
        if (! preg_match('/\A---\R(.*?)\R---\R(.*)\z/s', $raw, $m)) {
            return null;
        }

        $meta = [];
        foreach (preg_split('/\R/', trim($m[1])) as $line) {
            if (str_contains($line, ':')) {
                [$k, $v] = explode(':', $line, 2);
                $meta[trim($k)] = trim($v);
            }
        }

        foreach (['title', 'categories', 'published', 'excerpt'] as $required) {
            if (($meta[$required] ?? '') === '') {
                return null;
            }
        }

        return [
            'title' => $meta['title'],
            'categories' => array_values(array_filter(array_map('trim', explode(',', $meta['categories'])))),
            'author' => $meta['author'] ?? 'Supreme Ideas',
            'published_at' => $meta['published'],
            'featured' => ($meta['featured'] ?? 'false') === 'true',
            'excerpt' => $meta['excerpt'],
            'body' => trim($m[2]),
        ];
    }
}
