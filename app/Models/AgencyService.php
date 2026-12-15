<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * DB-backed replacement for the hardcoded `App\Support\AgencyServices`
 * catalog (owner request, 2026-12-13: "make everything editable in admin
 * panel were we can add and remove service"). `App\Support\AgencyServices`
 * is kept as a thin compatibility shim over this model — every existing
 * caller (`AgencyHotlinks`, the `/{slug}` service routes) still calls
 * `AgencyServices::all()`/`::find()` and gets back the exact same nested
 * array shape the old static class returned, so none of them needed to
 * change.
 */
class AgencyService extends Model
{
    protected $fillable = [
        'slug', 'nav_title', 'eyebrow', 'title', 'subtitle', 'cta_title',
        'portfolio_tags', 'faqs', 'content', 'sort_order', 'published',
    ];

    protected $casts = [
        'portfolio_tags' => 'array',
        'faqs' => 'array',
        'content' => 'array',
        'published' => 'boolean',
    ];

    /**
     * The variable-shape keys that live in the `content` JSON column, in the
     * order the show page expects them. Kept here (not duplicated in the
     * admin Livewire component) so both stay in sync.
     */
    public const CONTENT_KEYS = [
        'manifesto_lead', 'manifesto_accent', 'manifesto_body', 'manifesto_highlight',
        'problem_title', 'problem_body', 'solution_body',
        'differentiator', 'specs', 'process', 'stats',
        'closer_title', 'closer_items',
    ];

    /**
     * Keys `agency/services/show.blade.php` accesses unconditionally (no
     * `!empty()`/`isset()` guard) — these MUST always be present in
     * toContentArray()'s output, even for a brand-new service created with
     * some fields left blank, or the public page throws an "Undefined array
     * key" error. Caught exactly this way once already (see PROGRESS.md):
     * a service created via the admin form with blank manifesto/problem/
     * solution fields 500'd its own live page.
     */
    private const REQUIRED_CONTENT_KEYS = [
        'manifesto_lead', 'manifesto_accent', 'manifesto_body',
        'problem_title', 'problem_body', 'solution_body',
    ];

    public function scopePublished($query)
    {
        return $query->where('published', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    public function plans(): HasMany
    {
        return $this->hasMany(ServicePlan::class);
    }

    /**
     * Reconstructs the exact nested array shape `AgencyServices::catalog()`
     * used to return for one service, for `agency/services/show.blade.php`
     * and `AgencyHotlinks` to consume unchanged. Omits an optional `content`
     * key entirely when it was never set, matching the old array's shape
     * (the show page's `!empty($service['process'])` etc. checks work
     * either way, but this keeps a var_dump of the array looking the same).
     */
    public function toContentArray(): array
    {
        $content = $this->content ?? [];

        $out = [
            'nav_title' => $this->nav_title,
            'eyebrow' => $this->eyebrow,
            'title' => $this->title,
            'subtitle' => $this->subtitle,
        ];

        foreach (self::CONTENT_KEYS as $key) {
            if (array_key_exists($key, $content) && $content[$key] !== null && $content[$key] !== '') {
                $out[$key] = $content[$key];
            }
        }

        foreach (self::REQUIRED_CONTENT_KEYS as $key) {
            if (! array_key_exists($key, $out)) {
                $out[$key] = $key === 'manifesto_body' ? [] : '';
            }
        }

        $out['portfolio_tags'] = $this->portfolio_tags ?? [];
        $out['faqs'] = $this->faqs ?? [];
        $out['cta_title'] = $this->cta_title ?? '';
        $out['plans'] = $this->relationLoaded('plans')
            ? $this->plans->sortBy('sort_order')->values()->all()
            : $this->plans()->active()->ordered()->get()->all();

        return $out;
    }
}
