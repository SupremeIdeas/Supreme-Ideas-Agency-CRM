<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Real Supreme Ideas Agency blog posts (public "Blogs & Insights" section).
 * Distinct from the inherited, unrelated NaaraSim `blog_posts`/`Blog`/`Posts`
 * (40 eSIM-flavored marketing posts at /blog) — untouched by this model.
 */
class AgencyBlogPost extends Model
{
    use HasFactory;

    /**
     * WP taxonomy slug => humanized display name, for the category filter
     * pills and badges. Excludes the umbrella ("startup-and-growth-architecture")
     * and WP-default-noise ("uncategorized") slugs, which are stored on posts
     * but never shown as a filterable category of their own.
     */
    public const CATEGORY_LABELS = [
        'launch-and-validation-secrets' => 'Launch & Validation Secrets',
        'scaling-and-automation' => 'Scaling & Automation',
        'financial-legal-exit' => 'Financial, Legal & Exit',
        'customer-loyalty-and-crm' => 'Customer Loyalty & CRM',
        'survival-and-crisis-management' => 'Survival & Crisis Management',
        'operations-and-productivity' => 'Operations & Productivity',
        'exit-strategies-franchising' => 'Exit Strategies & Franchising',
        'branding-and-identity' => 'Branding & Identity',
        'sales-mastery-and-closing' => 'Sales Mastery & Closing',
    ];

    protected $fillable = [
        'slug', 'title', 'excerpt', 'body', 'cover_image', 'categories',
        'author', 'published_at', 'featured', 'sort_order', 'published',
    ];

    protected $casts = [
        'categories' => 'array',
        'published_at' => 'date',
        'featured' => 'boolean',
        'published' => 'boolean',
    ];

    public function scopePublished($query)
    {
        return $query->where('published', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderByDesc('featured')->orderByDesc('published_at')->orderByDesc('id');
    }

    /** Same normalization as Portfolio::resolveUrl — seeded rows store app-relative paths, admin uploads store full URLs. */
    public static function resolveUrl(?string $value): ?string
    {
        if (! $value) {
            return null;
        }

        return str_starts_with($value, 'http') ? $value : asset(ltrim($value, '/'));
    }

    public function getCoverUrlAttribute(): ?string
    {
        return self::resolveUrl($this->cover_image);
    }

    /** First specific (non-umbrella, non-noise) category's humanized label, for the card badge. */
    public function getPrimaryCategoryLabelAttribute(): ?string
    {
        foreach ($this->categories ?? [] as $slug) {
            if (isset(self::CATEGORY_LABELS[$slug])) {
                return self::CATEGORY_LABELS[$slug];
            }
        }

        return null;
    }

    public function getCategoryLabelsAttribute(): array
    {
        return array_values(array_filter(array_map(
            fn ($slug) => self::CATEGORY_LABELS[$slug] ?? null,
            $this->categories ?? []
        )));
    }
}
