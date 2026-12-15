<?php

namespace App\Support;

use App\Models\AgencyService;

/**
 * Thin compatibility shim over the DB-backed `App\Models\AgencyService`
 * (owner request, 2026-12-13: "make everything editable in admin panel were
 * we can add and remove service"). Every existing caller
 * (`AgencyHotlinks::categories()`, the `/{slug}` service routes in
 * routes/web.php) calls `AgencyServices::all()`/`::find()` and expects back
 * the exact nested array shape the old hardcoded `catalog()` method used to
 * return — this class reproduces that shape from the DB so neither caller
 * needed to change. The real content now lives in the `agency_services`
 * table (seeded from the original catalog by `AgencyServiceSeeder`) and is
 * editable at Admin → More Apps → Agency Services
 * (`App\Livewire\Admin\AgencyServiceManager`).
 */
class AgencyServices
{
    /** @return array<string, array> slug => content array, published + ordered */
    public static function all(): array
    {
        try {
            return AgencyService::published()->ordered()->get()
                ->mapWithKeys(fn (AgencyService $s) => [$s->slug => $s->toContentArray()])
                ->all();
        } catch (\Throwable) {
            return [];
        }
    }

    public static function find(string $slug): ?array
    {
        try {
            return AgencyService::published()->where('slug', $slug)
                ->with(['plans' => fn ($q) => $q->active()->ordered()])
                ->first()?->toContentArray();
        } catch (\Throwable) {
            return null;
        }
    }

    /**
     * @return list<string> published service slugs, in display order — drives
     *                       the /{slug} route registration in routes/web.php.
     *                       Swallows a missing-table error so a fresh install
     *                       (migrations not yet run) can still boot and `artisan
     *                       migrate` itself doesn't deadlock on this query.
     */
    public static function slugs(): array
    {
        try {
            return AgencyService::published()->ordered()->pluck('slug')->all();
        } catch (\Throwable) {
            return [];
        }
    }
}
