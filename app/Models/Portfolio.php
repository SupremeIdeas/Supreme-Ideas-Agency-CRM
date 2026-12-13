<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Portfolio extends Model
{
    use HasFactory;

    protected $fillable = [
        'slug', 'title', 'client_name', 'tags', 'summary', 'challenge', 'strategy',
        'outcome', 'cover_image', 'gallery', 'external_url', 'featured', 'sort_order', 'published',
    ];

    protected $casts = [
        'tags' => 'array',
        'gallery' => 'array',
        'featured' => 'boolean',
        'published' => 'boolean',
    ];

    public function scopePublished($query)
    {
        return $query->where('published', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderByDesc('featured')->orderBy('sort_order')->orderByDesc('id');
    }

    /**
     * Admin-uploaded images (via MediaStorage::storePublic) are already full
     * URLs; seeded images are stored as app-relative paths (e.g.
     * "images/agency/portfolio/..."). Normalize both to a usable <img src>.
     */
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

    public function getGalleryUrlsAttribute(): array
    {
        return array_map(fn ($url) => self::resolveUrl($url), $this->gallery ?? []);
    }
}
