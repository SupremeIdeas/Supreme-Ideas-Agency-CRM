@php($safe = \App\Support\Forms\FormHtmlSanitizer::sanitize($field['settings']['html_codes'] ?? null))
@if($safe)
    <div class="ff-field ff-custom-html prose prose-sm max-w-none text-slate-600 dark:prose-invert dark:text-slate-300">
        {!! $safe !!}
    </div>
@endif
