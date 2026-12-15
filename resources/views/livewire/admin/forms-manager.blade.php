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

            <div class="mt-6 border-t border-[rgb(var(--nx-line))] pt-5" x-data="{
                    dragOverZone: null,
                    onDrop(event, dropIndex) {
                        this.dragOverZone = null;
                        const payload = event.dataTransfer.getData('text/plain');
                        if (!payload) return;
                        if (payload.startsWith('new:')) {
                            $wire.addFieldAt(payload.slice(4), dropIndex);
                        } else if (payload.startsWith('move:')) {
                            const from = parseInt(payload.slice(5), 10);
                            let to = dropIndex;
                            if (from < to) to -= 1;
                            $wire.moveFieldTo(from, to);
                        }
                    },
                }">
                <p class="mb-3 text-xs text-[rgb(var(--nx-text-3))]">Drag a field from the palette onto the canvas, or drag a canvas row to reorder. Click a row to edit it on the right.</p>

                <div class="grid grid-cols-1 gap-4 lg:grid-cols-[200px_1fr_280px]">
                    {{-- Palette --}}
                    <div class="rounded-xl border border-[rgb(var(--nx-line))] bg-[rgb(var(--nx-surface-2))] p-3">
                        <p class="mb-2 text-[11px] font-semibold uppercase tracking-wide text-[rgb(var(--nx-text-3))]">Fields</p>
                        <div class="flex flex-col gap-1.5">
                            @foreach ($this->fieldDefinitions() as $type => $def)
                                <div draggable="true"
                                     x-on:dragstart="$event.dataTransfer.setData('text/plain', 'new:{{ $type }}')"
                                     class="flex cursor-grab items-center gap-2 rounded-lg border border-[rgb(var(--nx-line))] bg-[rgb(var(--nx-surface))] px-2.5 py-1.5 text-xs font-medium text-[rgb(var(--nx-text))] active:cursor-grabbing">
                                    <x-icon :name="$def['icon']" class="h-3.5 w-3.5 shrink-0 text-[rgb(var(--nx-teal-ink))]" />
                                    {{ $def['label'] }}
                                </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- Canvas --}}
                    <div class="rounded-xl border border-[rgb(var(--nx-line))] bg-[rgb(var(--nx-surface-2))] p-3">
                        <div class="h-2 rounded-md" x-on:dragover.prevent="dragOverZone = 0" x-on:dragleave="dragOverZone = null" x-on:drop="onDrop($event, 0)" :class="dragOverZone === 0 ? 'bg-[rgb(var(--nx-cta-b)/0.3)]' : ''"></div>
                        @forelse ($fields as $i => $field)
                            @php($def = $this->fieldDefinitions()[$field['element']] ?? ['label' => $field['element'], 'icon' => 'edit'])
                            <div wire:key="field-row-{{ $field['uniqElKey'] ?? $i }}"
                                 draggable="true"
                                 x-on:dragstart="$event.dataTransfer.setData('text/plain', 'move:{{ $i }}')"
                                 x-on:click="$wire.selectField({{ $i }})"
                                 class="mb-1.5 flex cursor-pointer items-center gap-2 rounded-lg border p-2.5 {{ $selectedIndex === $i ? 'border-[rgb(var(--nx-cta-b))] bg-[rgb(var(--nx-cta-b)/0.08)]' : 'border-[rgb(var(--nx-line))] bg-[rgb(var(--nx-surface))]' }}">
                                <x-icon name="grip-vertical" class="h-3.5 w-3.5 shrink-0 cursor-grab text-[rgb(var(--nx-text-3))]" />
                                <x-icon :name="$def['icon']" class="h-3.5 w-3.5 shrink-0 text-[rgb(var(--nx-teal-ink))]" />
                                <span class="min-w-0 flex-1 truncate text-sm font-medium text-[rgb(var(--nx-text))]">{{ $field['settings']['label'] ?? $def['label'] }}</span>
                                @if ($field['settings']['validation_rules']['required']['value'] ?? false)
                                    <span class="text-[rgb(var(--nx-bad))]">*</span>
                                @endif
                                @if (!empty($field['settings']['conditional_logics']['status']))
                                    <x-icon name="eye-off" class="h-3.5 w-3.5 shrink-0 text-[rgb(var(--nx-text-3))]" />
                                @endif
                                <span class="shrink-0 text-[11px] text-[rgb(var(--nx-text-3))]">{{ $def['label'] }}</span>
                                <button type="button" wire:click.stop="removeField({{ $i }})" wire:confirm="Remove this field?"
                                        class="shrink-0 rounded-md p-1 text-[rgb(var(--nx-bad))] hover:bg-[rgb(var(--nx-surface-2))]">
                                    <x-icon name="trash" class="h-3.5 w-3.5" />
                                </button>
                            </div>
                            <div class="h-2 rounded-md" x-on:dragover.prevent="dragOverZone = {{ $i + 1 }}" x-on:dragleave="dragOverZone = null" x-on:drop="onDrop($event, {{ $i + 1 }})" :class="dragOverZone === {{ $i + 1 }} ? 'bg-[rgb(var(--nx-cta-b)/0.3)]' : ''"></div>
                        @empty
                            <div class="rounded-xl border border-dashed border-[rgb(var(--nx-line))] p-6 text-center text-xs text-[rgb(var(--nx-text-3))]">
                                Drag a field here from the palette to start.
                            </div>
                        @endforelse
                    </div>

                    {{-- Settings panel --}}
                    <div class="rounded-xl border border-[rgb(var(--nx-line))] bg-[rgb(var(--nx-surface-2))] p-3">
                        @if (null !== $selectedIndex && isset($fields[$selectedIndex]))
                            @include('livewire.admin.forms-field-settings', ['index' => $selectedIndex, 'field' => $fields[$selectedIndex]])
                        @else
                            <p class="p-2 text-xs text-[rgb(var(--nx-text-3))]">Select a field on the canvas to edit its settings.</p>
                        @endif
                    </div>
                </div>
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

                    <a href="{{ route('admin.forms.submissions', $form) }}"
                       class="rounded-lg border border-[rgb(var(--nx-line-strong))] px-3 py-1.5 text-xs font-medium text-[rgb(var(--nx-text))] hover:bg-[rgb(var(--nx-surface-2))]">
                        Submissions
                    </a>
                    <button type="button" wire:click="editNotifications({{ $form->id }})"
                            class="rounded-lg border border-[rgb(var(--nx-line-strong))] px-3 py-1.5 text-xs font-medium text-[rgb(var(--nx-text))] hover:bg-[rgb(var(--nx-surface-2))]">
                        Notify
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

            @empty
                <p class="text-xs text-[rgb(var(--nx-text-3))]">No forms yet — create one above, or import a FluentForms export.</p>
            @endforelse
        </div>
    </section>

    @if ($notifEditingFor)
        <div class="fixed inset-0 z-50 flex items-start justify-center overflow-y-auto bg-black/40 p-4 sm:p-8" wire:click.self="closeNotifications">
            <div class="w-full max-w-lg rounded-2xl border border-[rgb(var(--nx-line))] bg-[rgb(var(--nx-surface))] p-5 shadow-xl">
                <div class="mb-4 flex items-center justify-between">
                    <p class="text-sm font-semibold text-[rgb(var(--nx-text))]">New submission notification</p>
                    <button type="button" wire:click="closeNotifications" class="rounded-lg p-1.5 text-[rgb(var(--nx-text-2))] hover:bg-[rgb(var(--nx-surface-2))]">
                        <x-icon name="x" class="h-4 w-4" />
                    </button>
                </div>

                <div class="space-y-3">
                    <label class="flex items-center gap-2 text-sm text-[rgb(var(--nx-text))]">
                        <input type="checkbox" wire:model="notifEnabled" class="h-4 w-4 rounded border-[rgb(var(--nx-line-strong))]">
                        Email this address when the form is submitted
                    </label>

                    <div>
                        <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-[rgb(var(--nx-text-3))]">Send to</label>
                        <input type="email" wire:model="notifSendTo" placeholder="you@supremeideas.agency"
                               class="w-full rounded-lg border border-[rgb(var(--nx-line-strong))] bg-[rgb(var(--nx-surface))] px-3 py-2 text-sm text-[rgb(var(--nx-text))]">
                        <p class="mt-1 text-[11px] text-[rgb(var(--nx-text-3))]">Leave blank to notify the account owner.</p>
                        @error('notifSendTo') <p class="mt-1 text-xs text-[rgb(var(--nx-bad))]">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-[rgb(var(--nx-text-3))]">Subject</label>
                        <input type="text" wire:model="notifSubject"
                               class="w-full rounded-lg border border-[rgb(var(--nx-line-strong))] bg-[rgb(var(--nx-surface))] px-3 py-2 text-sm text-[rgb(var(--nx-text))]">
                        @error('notifSubject') <p class="mt-1 text-xs text-[rgb(var(--nx-bad))]">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-[rgb(var(--nx-text-3))]">Message</label>
                        <textarea wire:model="notifMessage" rows="5"
                                  class="w-full rounded-lg border border-[rgb(var(--nx-line-strong))] bg-[rgb(var(--nx-surface))] px-3 py-2 text-sm text-[rgb(var(--nx-text))]"></textarea>
                        <p class="mt-1 text-[11px] text-[rgb(var(--nx-text-3))]">Use <code>{all_data}</code> for every answer, or <code>{inputs.field_name}</code> for one.</p>
                        @error('notifMessage') <p class="mt-1 text-xs text-[rgb(var(--nx-bad))]">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="mt-4 flex justify-end gap-2 border-t border-[rgb(var(--nx-line))] pt-3">
                    <button type="button" wire:click="closeNotifications"
                            class="rounded-lg border border-[rgb(var(--nx-line-strong))] px-3.5 py-2 text-sm font-medium text-[rgb(var(--nx-text))] hover:bg-[rgb(var(--nx-surface-2))]">
                        Cancel
                    </button>
                    <button type="button" wire:click="saveNotifications" class="nx-btn nx-btn--primary !py-2 !text-sm">
                        Save
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
