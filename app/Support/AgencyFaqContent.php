<?php

namespace App\Support;

use App\Models\AgencyFaqCategory;
use Illuminate\Support\Facades\Cache;

/**
 * Cached read path for the public agency site's "Frequently Asked Question"
 * page (/frequently-asked-question) — mirrors App\Support\FaqContent's cache
 * convention for the unrelated, inherited NaaraSim /faq page.
 */
class AgencyFaqContent
{
    private const CACHE_KEY = 'agency.faq.content.v1';

    /** @return \Illuminate\Support\Collection<int, AgencyFaqCategory> Published categories, each with its published items, in display order. */
    public static function categories()
    {
        return Cache::rememberForever(self::CACHE_KEY, function () {
            return AgencyFaqCategory::query()
                ->where('published', true)
                ->orderBy('sort_order')
                ->with(['items' => fn ($q) => $q->where('published', true)->orderBy('sort_order')])
                ->get()
                ->filter(fn (AgencyFaqCategory $c) => $c->items->isNotEmpty())
                ->values();
        });
    }

    public static function totalAnswerCount(): int
    {
        return self::categories()->sum(fn (AgencyFaqCategory $c) => $c->items->count());
    }

    public static function flush(): void
    {
        Cache::forget(self::CACHE_KEY);
    }
}
