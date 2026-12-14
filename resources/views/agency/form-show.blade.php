<x-layouts.agency :title="$form->title" :description="$form->title">
    <section class="bg-slate-50 py-16 dark:bg-[#060B12] sm:py-24">
        <div class="mx-auto max-w-3xl px-4 sm:px-6">
            @livewire('forms.form-renderer', ['slug' => $form->slug])
        </div>
    </section>
</x-layouts.agency>
