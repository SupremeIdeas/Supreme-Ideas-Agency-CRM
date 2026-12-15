<?php

namespace App\Support\Forms;

/**
 * Evaluates a field's settings.conditional_logics ("only show this field
 * if...") against the submitter's in-progress answers. The admin builder
 * (App\Livewire\Admin\FormsManager) has always let an admin configure this —
 * and FluentForms exports can carry it on import — but nothing ever read it
 * back at render/validation time (FormBuilder blueprint "Phase 2"). Confirmed
 * live on a real imported form (project-slot-payment-confirmation.json has 4
 * active conditions keyed off an input_radio field) before building this, so
 * this isn't speculative: those fields were always showing regardless of the
 * radio choice until now.
 */
class ConditionalLogicEvaluator
{
    public static function isVisible(array $field, array $data): bool
    {
        return self::evaluate($field['settings']['conditional_logics'] ?? null, $data);
    }

    /**
     * Same {status, type: 'all'|'any', conditions: [...]} shape conditional_logics
     * uses, also what a notification's own "conditionals" block carries
     * (App\Support\Forms\FormNotificationMailer) — identical structure, FluentForms
     * reuses it for both. A missing/disabled/empty logic block means "always true".
     */
    public static function evaluate(?array $logic, array $data): bool
    {
        if (empty($logic['status']) || empty($logic['conditions'])) {
            return true;
        }

        $results = array_map(fn (array $condition) => self::matches($condition, $data), $logic['conditions']);

        return 'any' === ($logic['type'] ?? 'all')
            ? in_array(true, $results, true)
            : !in_array(false, $results, true);
    }

    /** Only the 3 operators the builder UI actually offers (forms-field-settings.blade.php). */
    private static function matches(array $condition, array $data): bool
    {
        $expected = (string) ($condition['value'] ?? '');
        $actual = $data[$condition['field'] ?? ''] ?? null;
        $values = array_map('strval', is_array($actual) ? $actual : [$actual]);

        return match ($condition['operator'] ?? '=') {
            '!=' => !in_array($expected, $values, true),
            'contains' => (bool) array_filter($values, fn (string $v) => str_contains($v, $expected)),
            default => in_array($expected, $values, true),
        };
    }
}
