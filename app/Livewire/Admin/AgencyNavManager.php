<?php

namespace App\Livewire\Admin;

use App\Models\AgencyNavLink;
use App\Support\Auditor;
use App\Support\MediaStorage;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithFileUploads;

/**
 * Admin > Agency Navigation — CRUD for the repeatable link lists behind the
 * public agency site's mega menu and footer (owner request, 2026-12-13).
 * One generic list+form per AgencyNavLink::GROUPS entry, switched by a tab —
 * see that model's docblock for why `services`/`legal` are each shared
 * between a mega-menu column and a footer column.
 */
#[Layout('components.layouts.admin')]
class AgencyNavManager extends Component
{
    use WithFileUploads;

    #[Url]
    public string $activeGroup = 'services';

    public ?int $editingId = null;

    public string $label = '';

    public string $href = '';

    public string $description = '';

    public int $sort_order = 0;

    public bool $published = true;

    public $icon = null;

    public ?string $currentIcon = null;

    public ?string $saved = null;

    public function mount(): void
    {
        if (! array_key_exists($this->activeGroup, AgencyNavLink::GROUPS)) {
            $this->activeGroup = 'services';
        }
        $this->sort_order = $this->nextSortOrder();
    }

    public function switchGroup(string $group): void
    {
        if (! array_key_exists($group, AgencyNavLink::GROUPS)) {
            return;
        }
        $this->activeGroup = $group;
        $this->newLink();
    }

    private function meta(): array
    {
        return AgencyNavLink::GROUPS[$this->activeGroup];
    }

    private function nextSortOrder(): int
    {
        return (int) (AgencyNavLink::group($this->activeGroup)->max('sort_order') + 1);
    }

    public function save(): void
    {
        abort_unless(Auth::user()->hasAnyRole(['super_admin', 'admin']), 403);

        $meta = $this->meta();

        $this->validate([
            'label' => 'required|string|max:160',
            'href' => 'required|string|max:500',
            'description' => $meta['has_description'] ? 'nullable|string|max:255' : 'nullable|string|max:0',
            'sort_order' => 'required|integer|min:0',
            'icon' => $meta['icon_type'] === 'image' ? 'nullable|image|mimes:webp,png,jpg,jpeg|max:2048' : 'nullable|string|max:60',
        ]);

        $data = [
            'group' => $this->activeGroup,
            'label' => $this->label,
            'href' => $this->href,
            'description' => $meta['has_description'] ? ($this->description ?: null) : null,
            'sort_order' => $this->sort_order,
            'published' => $this->published,
        ];

        if ($meta['icon_type'] === 'sprite') {
            $data['icon'] = $this->icon ?: null;
        } elseif ($meta['icon_type'] === 'image' && $this->icon) {
            $data['icon'] = MediaStorage::storePublic($this->icon, 'agency-nav');
        }

        if ($this->editingId) {
            $link = AgencyNavLink::findOrFail($this->editingId);
            $link->update($data);
            Auditor::log('agency_nav_link.updated', AgencyNavLink::class, $link->id, ['label' => $link->label]);
            $this->saved = "\"{$link->label}\" updated.";
        } else {
            $link = AgencyNavLink::create($data);
            Auditor::log('agency_nav_link.created', AgencyNavLink::class, $link->id, ['label' => $link->label]);
            $this->saved = "\"{$link->label}\" added.";
        }

        $this->newLink();
        $this->dispatch('nx-toast', type: 'success', message: $this->saved);
    }

    public function edit(int $id): void
    {
        $link = AgencyNavLink::findOrFail($id);
        $this->editingId = $link->id;
        $this->label = $link->label;
        $this->href = $link->href;
        $this->description = $link->description ?? '';
        $this->sort_order = $link->sort_order;
        $this->published = $link->published;
        $this->icon = null;
        $this->currentIcon = $this->meta()['icon_type'] === 'sprite' ? $link->icon : $link->icon_url;
    }

    public function newLink(): void
    {
        $this->reset('editingId', 'label', 'href', 'description', 'icon', 'currentIcon');
        $this->published = true;
        $this->sort_order = $this->nextSortOrder();
    }

    public function removeIcon(): void
    {
        if ($this->editingId) {
            AgencyNavLink::findOrFail($this->editingId)->update(['icon' => null]);
        }
        $this->icon = null;
        $this->currentIcon = null;
    }

    public function togglePublished(int $id): void
    {
        abort_unless(Auth::user()->hasAnyRole(['super_admin', 'admin']), 403);
        $link = AgencyNavLink::findOrFail($id);
        $link->update(['published' => ! $link->published]);
        Auditor::log('agency_nav_link.toggled', AgencyNavLink::class, $link->id, ['published' => $link->published]);
    }

    public function delete(int $id): void
    {
        abort_unless(Auth::user()->hasAnyRole(['super_admin', 'admin']), 403);
        $link = AgencyNavLink::findOrFail($id);
        Auditor::log('agency_nav_link.deleted', AgencyNavLink::class, $link->id, ['label' => $link->label, 'group' => $link->group]);
        $link->delete();

        if ($this->editingId === $id) {
            $this->newLink();
        }
    }

    public function render()
    {
        return view('livewire.admin.agency-nav-manager', [
            'links' => AgencyNavLink::group($this->activeGroup)->ordered()->get(),
            'groupMeta' => $this->meta(),
        ]);
    }
}
