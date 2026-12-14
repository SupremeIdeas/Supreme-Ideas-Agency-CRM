<?php

namespace App\Models\Forms;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * One form_meta row (formSettings, notifications, template_name, ...) — the
 * same flat meta_key/value shape FluentForms' own export's "metas" array
 * carries, so an import can store each meta row close to verbatim.
 */
class FormMeta extends Model
{
    protected $table = 'crm_form_metas';

    protected $fillable = ['form_id', 'meta_key', 'value'];

    public function form(): BelongsTo
    {
        return $this->belongsTo(Form::class, 'form_id');
    }
}
