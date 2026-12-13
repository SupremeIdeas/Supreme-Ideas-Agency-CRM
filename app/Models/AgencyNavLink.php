<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Repeatable link-list rows behind the public agency site's mega menu and
 * footer (owner request, 2026-12-13 — see App\Support\AgencyContent for the
 * sibling key/value copy store). One generic table + GROUPS metadata instead
 * of a bespoke table per column: the blade partials that used to hold a
 * hardcoded PHP array now just query `AgencyNavLink::group('services')`.
 *
 * `services` and `legal` are each rendered in TWO places (the matching
 * mega-menu column, and the matching footer column) on purpose — the live
 * site duplicated those same lists in both spots, so sharing one group here
 * means an admin adding a new service only edits it once.
 */
class AgencyNavLink extends Model
{
    protected $fillable = [
        'group', 'label', 'href', 'description', 'icon', 'sort_order', 'published',
    ];

    protected $casts = [
        'published' => 'boolean',
    ];

    /**
     * @return array<string, array{label: string, has_description: bool, icon_type: 'image'|'sprite'|'none'}>
     */
    public const GROUPS = [
        'services' => ['label' => 'Services (mega-menu "What We Do" + footer "What We Do")', 'has_description' => true, 'icon_type' => 'image'],
        'legal' => ['label' => 'Legal & resources (mega-menu "Resources" + footer "Resources")', 'has_description' => false, 'icon_type' => 'none'],
        'mega_agency' => ['label' => 'Mega menu — Agency column, "Agency" group', 'has_description' => true, 'icon_type' => 'image'],
        'mega_communities' => ['label' => 'Mega menu — Agency column, "Communities" group', 'has_description' => false, 'icon_type' => 'image'],
        'mega_more' => ['label' => 'Mega menu — Agency column, "More" group', 'has_description' => false, 'icon_type' => 'none'],
        'footer_agency' => ['label' => 'Footer — "Agency" column', 'has_description' => false, 'icon_type' => 'none'],
        'social' => ['label' => 'Footer — social icons', 'has_description' => false, 'icon_type' => 'sprite'],
    ];

    public function scopeGroup($query, string $group)
    {
        return $query->where('group', $group);
    }

    public function scopePublished($query)
    {
        return $query->where('published', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    /** Same normalization as Portfolio::resolveUrl() — seeded rows store app-relative paths, admin uploads store full URLs. */
    public static function resolveUrl(?string $value): ?string
    {
        if (! $value) {
            return null;
        }

        return str_starts_with($value, 'http') ? $value : asset(ltrim($value, '/'));
    }

    public function getIconUrlAttribute(): ?string
    {
        return self::resolveUrl($this->icon);
    }
}
