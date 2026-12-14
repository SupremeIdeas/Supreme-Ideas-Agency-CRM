@php($name = $field['attributes']['name'] ?? $field['uniqElKey'])
<input type="hidden" wire:model="data.{{ $name }}" value="{{ $field['attributes']['value'] ?? '' }}">
