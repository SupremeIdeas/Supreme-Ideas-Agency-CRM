<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * A topic on the public agency site's "Frequently Asked Question" knowledge
 * base (/frequently-asked-question) — e.g. "Website Design", "AI Integration".
 * Distinct from App\Models\FaqCategory, which powers the unrelated, inherited
 * NaaraSim dedicated /faq page for the CRM's own SaaS-app customers.
 */
class AgencyFaqCategory extends Model
{
    protected $fillable = ['slug', 'title', 'blurb', 'sort_order', 'published'];

    protected function casts(): array
    {
        return ['published' => 'boolean'];
    }

    public function items(): HasMany
    {
        return $this->hasMany(AgencyFaqItem::class)->orderBy('sort_order');
    }

    public function scopePublished($query)
    {
        return $query->where('published', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }
}
