<?php

namespace App\Livewire\Admin;

use App\Support\AgencyContent;
use App\Support\Auditor;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

/**
 * Admin > Agency Site Content — edits the hero copy on the 6 public agency
 * pages and the footer's text blocks (owner request, 2026-12-13). Every field
 * here is defined once in App\Support\AgencyContent::fields(); this component
 * just renders one input per field, grouped by page, and writes back through
 * AgencyContent::set() on save. Add a new editable string by adding it to
 * AgencyContent::fields() first — this view and its validation follow
 * automatically.
 *
 * Field keys are dotted strings ("home.hero.title") and Livewire's wire:model
 * ALWAYS treats a dot as nested-array access, never a literal array key — so
 * $values is built as a genuinely nested array via Arr::set()/Arr::get(),
 * not a flat array keyed by the dotted string. A flat array here would make
 * wire:model bind to a different (phantom) nested path, leaving every input
 * showing its default only via the `placeholder` attribute while the real
 * bound value stays empty — admin edits would silently never save.
 */
#[Layout('components.layouts.admin')]
class AgencyContentManager extends Component
{
    /** @var array<string, mixed> nested array, see class docblock */
    public array $values = [];

    public ?string $saved = null;

    public function mount(): void
    {
        $this->values = [];
        foreach (AgencyContent::all() as $key => $value) {
            Arr::set($this->values, $key, $value);
        }
    }

    public function save(): void
    {
        abort_unless(Auth::user()->hasAnyRole(['super_admin', 'admin']), 403);

        $rules = [];
        foreach (AgencyContent::fields() as $key => $field) {
            $rules["values.{$key}"] = $field['type'] === 'textarea' ? 'nullable|string|max:2000' : 'nullable|string|max:255';
        }
        $this->validate($rules);

        foreach (AgencyContent::fields() as $key => $field) {
            $value = trim((string) Arr::get($this->values, $key, ''));
            AgencyContent::set($key, $value !== '' ? $value : $field['default']);
        }

        Auditor::log('agency_content.updated', null, null, ['keys' => array_keys(AgencyContent::fields())]);
        $this->saved = 'Site content updated — changes are live now.';
        $this->dispatch('nx-toast', type: 'success', message: $this->saved);
    }

    /** @return array<string, array<string, array>> field keys grouped by their "group" label, in definition order */
    private function grouped(): array
    {
        $out = [];
        foreach (AgencyContent::fields() as $key => $field) {
            $out[$field['group']][$key] = $field;
        }

        return $out;
    }

    public function render()
    {
        return view('livewire.admin.agency-content-manager', [
            'groups' => $this->grouped(),
        ]);
    }
}
