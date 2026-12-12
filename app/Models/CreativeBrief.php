<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

/** Supreme Ideas CRM Phase 3 §1/§2. The brief-intake flow's captured Q&A, structured. */
class CreativeBrief extends Model
{
    protected $fillable = ['workspace_id', 'structured_answers', 'ai_summary'];

    protected function casts(): array
    {
        return [
            'structured_answers' => 'array',
        ];
    }

    public function workspace(): BelongsTo
    {
        return $this->belongsTo(Workspace::class);
    }

    public function project(): HasOne
    {
        return $this->hasOne(Project::class);
    }
}
