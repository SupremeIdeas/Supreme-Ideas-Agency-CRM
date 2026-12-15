<?php

namespace App\Models\Forms;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * A native form, built in this platform or imported from a FluentForms JSON
 * export. See docs/blueprint/SupremeIdeasCRM_FormBuilder_FluentFormsCompat.md.
 */
class Form extends Model
{
    use HasFactory;

    protected $table = 'crm_forms';

    protected $fillable = [
        'slug', 'title', 'status', 'type', 'layout_style', 'cover_image', 'form_fields', 'appearance_settings',
        'conditions', 'has_payment', 'imported_from_fluentforms_id', 'created_by',
    ];

    protected $casts = [
        'form_fields' => 'array',
        'appearance_settings' => 'array',
        'conditions' => 'array',
        'has_payment' => 'boolean',
    ];

    public function metas(): HasMany
    {
        return $this->hasMany(FormMeta::class, 'form_id');
    }

    public function submissions(): HasMany
    {
        return $this->hasMany(FormSubmission::class, 'form_id');
    }

    /** @return list<array<string,mixed>> */
    public function fields(): array
    {
        return $this->form_fields['fields'] ?? [];
    }

    /** @return array<string,mixed>|null */
    public function submitButton(): ?array
    {
        return $this->form_fields['submitButton'] ?? null;
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    public function isConversational(): bool
    {
        return 'conversational' === $this->layout_style;
    }

    public function getMeta(string $key): ?array
    {
        $raw = $this->metas()->where('meta_key', $key)->value('value');

        if ($raw === null) {
            return null;
        }

        $decoded = json_decode($raw, true);

        return is_array($decoded) ? $decoded : null;
    }

    public function setMeta(string $key, array $value): void
    {
        $this->metas()->updateOrCreate(['meta_key' => $key], ['value' => json_encode($value)]);
    }
}
