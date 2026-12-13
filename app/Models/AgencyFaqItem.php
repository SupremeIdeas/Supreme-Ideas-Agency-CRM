<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * A single question/answer pair under an AgencyFaqCategory on the public
 * agency site's "Frequently Asked Question" page. `answer` is admin-authored
 * plain text rendered escaped (unlike the inherited FaqItem::answer, this one
 * carries no inline HTML by convention).
 */
class AgencyFaqItem extends Model
{
    protected $fillable = ['agency_faq_category_id', 'question', 'answer', 'sort_order', 'published'];

    protected function casts(): array
    {
        return ['published' => 'boolean'];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(AgencyFaqCategory::class, 'agency_faq_category_id');
    }

    public function scopePublished($query)
    {
        return $query->where('published', true);
    }
}
