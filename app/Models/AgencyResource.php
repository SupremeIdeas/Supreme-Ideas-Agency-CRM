<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Downloadable/linkable resources shown in the Global Widget's "Resources"
 * tab (brand books, guides, swipe files, etc.) — admin-manageable so adding
 * a new one is a CRUD action, not a code change (owner request, 2026-12-13).
 */
class AgencyResource extends Model
{
    protected $fillable = [
        'title', 'description', 'image', 'link_type', 'link_url', 'file_path', 'sort_order', 'published',
    ];

    protected $casts = [
        'published' => 'boolean',
    ];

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

    public function getImageUrlAttribute(): ?string
    {
        return self::resolveUrl($this->image);
    }

    /** The URL this resource actually links to: the uploaded file when present, otherwise the external URL. */
    public function getLinkAttribute(): ?string
    {
        return $this->link_type === 'file'
            ? self::resolveUrl($this->file_path)
            : $this->link_url;
    }
}
