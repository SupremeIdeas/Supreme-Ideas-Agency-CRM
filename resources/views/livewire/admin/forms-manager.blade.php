{{-- nx:converted (skin tokens only; see docs/appearance/SKIN-CONTRACT.md) --}}
<div class="mx-auto max-w-5xl">
    <h1 class="mb-1 text-2xl font-bold text-[rgb(var(--nx-text))]">Forms</h1>
    <p class="mb-4 text-sm text-[rgb(var(--nx-text-2))]">
        Build native forms, or import a FluentForms JSON export to bring one in with its fields intact.
        A published form is live at <code class="text-xs">/forms/&lt;slug&gt;</code>.
    </p>

    @if ($saved)
        <div class="mb-4 flex items-center gap-2 rounded-lg bg-[rgb(var(--nx-cta-b)/0.1)] p-3 text-sm text-[rgb(var(--nx-teal-ink))]">
            <x-icon name="badge-check" class="h-4 w-4 shrink-0" /> {{ $saved }}
        </div>
    @endif

    <section class="mb-6 rounded-2xl border border-[rgb(var(--nx-line))] bg-[rgb(var(--nx-surface))] p-6">
        <h2 class="flex items-center gap-2 text-sm font-semibold text-[rgb(var(--nx-text))]">
            <x-icon name="upload" class="h-4 w-4 text-[rgb(var(--nx-teal-ink))]" /> Import a FluentForms export
        </h2>
        <form wire:submit="importJson" class="mt-3 flex flex-wrap items-center gap-3">
            <input type="file" wire:model="importFile" accept="application/json,.json"
                   class="block text-xs text-[rgb(var(--nx-text-2))] file:mr-3 file:rounded-lg file:border-0 file:bg-[rgb(var(--nx-cta-b)/0.1)] file:px-3 file:py-1.5 file:text-xs file:font-medium file:text-[rgb(var(--nx-teal-ink))]">
            <button type="submit" wire:loading.attr="disabled" wire:target="importJson"
                    class="rounded-lg bg-[rgb(var(--nx-cta-b))] px-4 py-2 text-xs font-semibold text-white hover:bg-[rgb(var(--nx-cta-a))] disabled:opacity-60">
                Import
            </button>
        </form>
        @error('importFile') <p class="mt-2 text-xs text-[rgb(var(--nx-bad))]">{{ $message }}</p> @enderror
        @if (!empty($importReport))
            <ul class="mt-3 space-y-1 text-xs text-[rgb(var(--nx-text-2))]">
                @foreach ($importReport as $line)
                    <li>• {{ $line }}</li>
                @endforeach
            </ul>
        @endif
    </section>

    <section class="mb-6 rounded-2xl border border-[rgb(var(--nx-line))] bg-[rgb(var(--nx-surface))] p-6">
        <div class="flex items-center justify-between gap-2">
            <h2 class="flex items-center gap-2 text-sm font-semibold text-[rgb(var(--nx-text))]">
                <x-icon name="layers" class="h-4 w-4 text-[rgb(var(--nx-teal-ink))]" /> {{ $editingId ? 'Edit form' : 'New form' }}
            </h2>
            @if ($editingId)
                <button type="button" wire:click="newForm" class="text-xs font-medium text-[rgb(var(--nx-text-2))] hover:underline">Start a new form instead</button>
            @endif
        </div>

        <form wire:submit="{{ $editingId ? 'renameForm' : 'create' }}" class="mt-4 flex flex-wrap items-end gap-3">
            <div class="min-w-[220px] flex-1">
                <label class="mb-1 block text-xs font-medium text-[rgb(var(--nx-text-2))]">Form title</label>
                <input wire:model="title" type="text" placeholder="Contact Form"
                       class="w-full rounded-lg border border-[rgb(var(--nx-line-strong))] bg-[rgb(var(--nx-surface))] px-3 py-2 text-sm text-[rgb(var(--nx-text))]">
                @error('title') <span class="mt-1 block text-xs text-[rgb(var(--nx-bad))]">{{ $message }}</span> @enderror
            </div>
            <button type="submit" class="rounded-lg bg-[rgb(var(--nx-cta-b))] px-4 py-2 text-xs font-semibold text-white hover:bg-[rgb(var(--nx-cta-a))]">
                {{ $editingId ? 'Save title' : 'Create form' }}
            </button>
        </form>

        @if ($editingId)
            <div class="mt-6 border-t border-[rgb(var(--nx-line))] pt-5">
                <p class="mb-2 text-xs font-medium text-[rgb(var(--nx-text-2))]">Layout</p>
                <div class="mb-4 flex flex-wrap gap-2">
                    <button type="button" wire:click="setLayoutStyle('standard')"
                            class="rounded-lg border px-3 py-1.5 text-xs font-semibold {{ 'standard' === $layoutStyle ? 'border-[rgb(var(--nx-cta-b))] bg-[rgb(var(--nx-cta-b)/0.1)] text-[rgb(var(--nx-teal-ink))]' : 'border-[rgb(var(--nx-line-strong))] text-[rgb(var(--nx-text-2))]' }}">
                        Standard (all fields on one page)
                    </button>
                    <button type="button" wire:click="setLayoutStyle('conversational')"
                            class="rounded-lg border px-3 py-1.5 text-xs font-semibold {{ 'conversational' === $layoutStyle ? 'border-[rgb(var(--nx-cta-b))] bg-[rgb(var(--nx-cta-b)/0.1)] text-[rgb(var(--nx-teal-ink))]' : 'border-[rgb(var(--nx-line-strong))] text-[rgb(var(--nx-text-2))]' }}">
                        Conversational (one field per step + side image)
                    </button>
                </div>

                @if ('conversational' === $layoutStyle)
                    <form wire:submit="uploadCoverImage" class="mb-5 flex flex-wrap items-center gap-3">
                        <div>
                            <label class="mb-1 block text-xs font-medium text-[rgb(var(--nx-text-2))]">Desktop side image</label>
                            <input type="file" wire:model="coverImageUpload" accept="image/*"
                                   class="block text-xs text-[rgb(var(--nx-text-2))] file:mr-3 file:rounded-lg file:border-0 file:bg-[rgb(var(--nx-cta-b)/0.1)] file:px-3 file:py-1.5 file:text-xs file:font-medium file:text-[rgb(var(--nx-teal-ink))]">
                            @error('coverImageUpload') <span class="mt-1 block text-xs text-[rgb(var(--nx-bad))]">{{ $message }}</span> @enderror
                        </div>
                        <button type="submit" wire:loading.attr="disabled" wire:target="uploadCoverImage"
                                class="rounded-lg bg-[rgb(var(--nx-cta-b))] px-4 py-2 text-xs font-semibold text-white hover:bg-[rgb(var(--nx-cta-a))] disabled:opacity-60">
                            Upload
                        </button>
                    </form>
                @endif
            </div>

            <div class="mt-6 border-t border-[rgb(var(--nx-line))] pt-5">
                <div class="flex flex-wrap items-center gap-2">
                    <select wire:model="newFieldType" class="rounded-lg border border-[rgb(var(--nx-line-strong))] bg-[rgb(var(--nx-surface))] px-3 py-2 text-xs text-[rgb(var(--nx-text))]">
                        @foreach ($this->fieldDefinitions() as $type => $def)
                            <option value="{{ $type }}">{{ $def['label'] }}</option>
                        @endforeach
                    </select>
                    <button type="button" wire:click="addField"
                            class="inline-flex items-center gap-1.5 rounded-lg border border-[rgb(var(--nx-line-strong))] px-3 py-2 text-xs font-medium text-[rgb(var(--nx-text))] hover:bg-[rgb(var(--nx-surface-2))]">
                        <x-icon name="plus" class="h-3.5 w-3.5" /> Add field
                    </button>
                </div>

                <ul class="mt-4 space-y-2">
                    @forelse ($fields as $i => $field)
                        @php($def = $this->fieldDefinitions()[$field['element']] ?? ['label' => $field['element'], 'icon' => 'edit'])
                        <li wire:key="field-{{ $i }}" class="flex flex-wrap items-center gap-2 rounded-xl border border-[rgb(var(--nx-line))] bg-[rgb(var(--nx-surface-2))] p-3">
                            <x-icon :name="$def['icon']" class="h-4 w-4 shrink-0 text-[rgb(var(--nx-teal-ink))]" />
                            <input type="text" value="{{ $field['settings']['label'] ?? '' }}"
                                   wire:change="updateFieldLabel({{ $i }}, $event.target.value)"
                                   class="min-w-[160px] flex-1 rounded-lg border border-[rgb(var(--nx-line-strong))] bg-[rgb(var(--nx-surface))] px-2.5 py-1.5 text-sm text-[rgb(var(--nx-text))]">
                            <span class="text-xs text-[rgb(var(--nx-text-3))]">{{ $def['label'] }}</span>

                            <label class="flex items-center gap-1.5 text-xs text-[rgb(var(--nx-text-2))]">
                                <input type="checkbox" wire:click="toggleFieldRequired({{ $i }})"
                                       @checked($field['settings']['validation_rules']['required']['value'] ?? false)
                                       class="h-3.5 w-3.5 rounded border-[rgb(var(--nx-line-strong))]">
                                Required
                            </label>

                            <div class="ml-auto flex items-center gap-1">
                                <button type="button" wire:click="moveField({{ $i }}, -1)" @disabled($i === 0)
                                        class="rounded-md p-1.5 text-[rgb(var(--nx-text-2))] hover:bg-[rgb(var(--nx-surface))] disabled:opacity-30">
                                    <x-icon name="chevron-right" class="h-3.5 w-3.5 -rotate-90" />
                                </button>
                                <button type="button" wire:click="moveField({{ $i }}, 1)" @disabled($i === count($fields) - 1)
                                        class="rounded-md p-1.5 text-[rgb(var(--nx-text-2))] hover:bg-[rgb(var(--nx-surface))] disabled:opacity-30">
                                    <x-icon name="chevron-right" class="h-3.5 w-3.5 rotate-90" />
                                </button>
                                <button type="button" wire:click="removeField({{ $i }})" wire:confirm="Remove this field?"
                                        class="rounded-md p-1.5 text-[rgb(var(--nx-bad))] hover:bg-[rgb(var(--nx-surface))]">
                                    <x-icon name="trash" class="h-3.5 w-3.5" />
                                </button>
                            </div>
                        </li>
                    @empty
                        <li class="rounded-xl border border-dashed border-[rgb(var(--nx-line))] p-4 text-center text-xs text-[rgb(var(--nx-text-3))]">
                            No fields yet — add one above.
                        </li>
                    @endforelse
                </ul>
            </div>
        @endif
    </section>

    <section class="rounded-2xl border border-[rgb(var(--nx-line))] bg-[rgb(var(--nx-surface))] p-6">
        <h2 class="mb-4 text-sm font-semibold text-[rgb(var(--nx-text))]">All forms</h2>
        <div class="space-y-2">
            @forelse ($forms as $form)
                <div class="flex flex-wrap items-center gap-3 rounded-xl border border-[rgb(var(--nx-line))] p-3">
                    <div class="min-w-[160px] flex-1">
                        <p class="text-sm font-medium text-[rgb(var(--nx-text))]">{{ $form->title }}</p>
                        <p class="text-xs text-[rgb(var(--nx-text-3))]">/forms/{{ $form->slug }} · {{ count($form->fields()) }} field(s) · {{ $form->submissions_count }} submission(s)</p>
                    </div>

                    <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ 'published' === $form->status ? 'bg-[rgb(var(--nx-ok)/0.15)] text-[rgb(var(--nx-ok))]' : 'bg-[rgb(var(--nx-surface-2))] text-[rgb(var(--nx-text-2))]' }}">
                        {{ ucfirst($form->status) }}
                    </span>

                    <button type="button" wire:click="viewSubmissions({{ $form->id }})"
                            class="rounded-lg border border-[rgb(var(--nx-line-strong))] px-3 py-1.5 text-xs font-medium text-[rgb(var(--nx-text))] hover:bg-[rgb(var(--nx-surface-2))]">
                        Submissions
                    </button>
                    <button type="button" wire:click="editForm({{ $form->id }})"
                            class="rounded-lg border border-[rgb(var(--nx-line-strong))] px-3 py-1.5 text-xs font-medium text-[rgb(var(--nx-text))] hover:bg-[rgb(var(--nx-surface-2))]">
                        Edit
                    </button>
                    <button type="button" wire:click="togglePublished({{ $form->id }})"
                            class="rounded-lg border border-[rgb(var(--nx-line-strong))] px-3 py-1.5 text-xs font-medium text-[rgb(var(--nx-text))] hover:bg-[rgb(var(--nx-surface-2))]">
                        {{ 'published' === $form->status ? 'Unpublish' : 'Publish' }}
                    </button>
                    <button type="button" wire:click="delete({{ $form->id }})" wire:confirm="Delete \"{{ $form->title }}\" and all its submissions?"
                            class="rounded-lg p-2 text-[rgb(var(--nx-bad))] hover:bg-[rgb(var(--nx-surface-2))]">
                        <x-icon name="trash" class="h-4 w-4" />
                    </button>
                </div>

                @if ($viewingSubmissionsFor === $form->id)
                    <div class="rounded-xl border border-[rgb(var(--nx-line))] bg-[rgb(var(--nx-surface-2))] p-4">
                        <div class="mb-2 flex items-center justify-between">
                            <p class="text-xs font-semibold text-[rgb(var(--nx-text))]">Latest submissions</p>
                            <button type="button" wire:click="closeSubmissions" class="text-xs text-[rgb(var(--nx-text-2))] hover:underline">Close</button>
                        </div>
                        @forelse ($submissions as $submission)
                            <div class="mb-2 rounded-lg border border-[rgb(var(--nx-line))] bg-[rgb(var(--nx-surface))] p-2.5 text-xs text-[rgb(var(--nx-text-2))]">
                                <span class="font-medium text-[rgb(var(--nx-text))]">{{ $submission->created_at->diffForHumans() }}</span>
                                <span class="mt-1 block space-y-0.5">
                                    @foreach (($submission->response ?? []) as $key => $value)
                                        <span class="block">
                                            <span class="font-medium text-[rgb(var(--nx-text))]">{{ $key }}:</span>
                                            @if (is_string($value) && str_contains($value, '::'))
                                                <a href="{{ route('admin.forms.submission-download', ['submission' => $submission->id, 'field' => $key]) }}" class="text-sky-500 hover:underline">Download file</a>
                                            @else
                                                {{ is_array($value) ? json_encode($value) : $value }}
                                            @endif
                                        </span>
                                    @endforeach
                                </span>
                            </div>
                        @empty
                            <p class="text-xs text-[rgb(var(--nx-text-3))]">No submissions yet.</p>
                        @endforelse
                    </div>
                @endif
            @empty
                <p class="text-xs text-[rgb(var(--nx-text-3))]">No forms yet — create one above, or import a FluentForms export.</p>
            @endforelse
        </div>
    </section>
</div>
