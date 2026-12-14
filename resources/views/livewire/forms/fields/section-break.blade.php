<div class="ff-field border-t border-slate-200 pt-4 dark:border-white/10">
    @if(!empty($field['settings']['label']))
        <h3 class="text-base font-bold text-slate-900 dark:text-white">{{ $field['settings']['label'] }}</h3>
    @endif
    @if(!empty($field['settings']['help_message']))
        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">{{ $field['settings']['help_message'] }}</p>
    @endif
</div>
