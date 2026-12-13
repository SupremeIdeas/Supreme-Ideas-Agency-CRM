<?php

namespace App\Livewire\Admin;

use App\Models\AgencyResource;
use App\Support\Auditor;
use App\Support\MediaStorage;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

/**
 * Admin -> Resource Library (owner request, 2026-12-13: "Make sure our
 * global widget is editable for the resources section when we are adding
 * more resource like our brand books etc"). Feeds the Global Widget's
 * Resources tab — add a brand book, guide or swipe file here, no code
 * change needed. Same shape as PortfolioManager.
 */
#[Layout('components.layouts.admin')]
class ResourceLibraryManager extends Component
{
    use WithFileUploads;

    public ?int $editingId = null;

    public string $title = '';

    public string $description = '';

    public string $link_type = 'url';

    public string $link_url = '';

    public bool $published = true;

    public $sort_order = 0;

    public $cover = null;

    public ?string $currentCover = null;

    public $fileUpload = null;

    public ?string $currentFilePath = null;

    public ?string $saved = null;

    private function requireAdmin(): void
    {
        abort_unless(Auth::user()->hasAnyRole(['super_admin', 'admin']), 403);
    }

    public function save(): void
    {
        $this->requireAdmin();

        $this->validate([
            'title' => 'required|string|max:160',
            'description' => 'nullable|string|max:500',
            'link_type' => 'required|in:url,file',
            'link_url' => 'required_if:link_type,url|nullable|url|max:255',
            'sort_order' => 'required|integer|min:0',
            'cover' => 'nullable|image|mimes:webp,png,jpg,jpeg|max:4096',
            'fileUpload' => 'required_if:link_type,file|nullable|mimes:pdf|max:20480',
        ]);

        $data = [
            'title' => $this->title,
            'description' => $this->description ?: null,
            'link_type' => $this->link_type,
            'link_url' => $this->link_type === 'url' ? $this->link_url : null,
            'published' => $this->published,
            'sort_order' => (int) $this->sort_order,
        ];

        if ($this->cover) {
            $data['image'] = MediaStorage::storePublic($this->cover, 'resources');
        }

        if ($this->fileUpload) {
            $data['file_path'] = MediaStorage::storePublic($this->fileUpload, 'resources');
        }

        if ($this->editingId) {
            $resource = AgencyResource::findOrFail($this->editingId);
            $resource->update($data);
            Auditor::log('agency_resource.updated', AgencyResource::class, $resource->id, ['title' => $resource->title]);
            $this->saved = "\"{$resource->title}\" updated.";
        } else {
            $resource = AgencyResource::create($data);
            Auditor::log('agency_resource.created', AgencyResource::class, $resource->id, ['title' => $resource->title]);
            $this->saved = "\"{$resource->title}\" added to the Resource Library.";
        }

        $this->resetForm();
        $this->dispatch('nx-toast', type: 'success', message: $this->saved);
    }

    public function removeCover(): void
    {
        $this->requireAdmin();
        if ($this->editingId) {
            AgencyResource::findOrFail($this->editingId)->update(['image' => null]);
        }
        $this->cover = null;
        $this->currentCover = null;
    }

    public function edit(int $id): void
    {
        $resource = AgencyResource::findOrFail($id);
        $this->editingId = $resource->id;
        $this->title = $resource->title;
        $this->description = (string) $resource->description;
        $this->link_type = $resource->link_type;
        $this->link_url = (string) $resource->link_url;
        $this->published = $resource->published;
        $this->sort_order = $resource->sort_order;
        $this->currentCover = $resource->image;
        $this->currentFilePath = $resource->file_path;
        $this->cover = null;
        $this->fileUpload = null;
    }

    public function newResource(): void
    {
        $this->resetForm();
    }

    private function resetForm(): void
    {
        $this->reset([
            'editingId', 'title', 'description', 'link_url', 'cover', 'currentCover', 'fileUpload', 'currentFilePath',
        ]);
        $this->link_type = 'url';
        $this->published = true;
        $this->sort_order = AgencyResource::max('sort_order') + 1;
    }

    public function togglePublished(int $id): void
    {
        $this->requireAdmin();
        $resource = AgencyResource::findOrFail($id);
        $resource->update(['published' => ! $resource->published]);
        Auditor::log('agency_resource.toggled', AgencyResource::class, $resource->id, ['published' => $resource->published]);
    }

    public function delete(int $id): void
    {
        $this->requireAdmin();
        $resource = AgencyResource::findOrFail($id);
        Auditor::log('agency_resource.deleted', AgencyResource::class, $resource->id, ['title' => $resource->title]);
        $resource->delete();
    }

    public function mount(): void
    {
        $this->sort_order = AgencyResource::max('sort_order') + 1;
    }

    public function render()
    {
        return view('livewire.admin.resource-library-manager', [
            'resources' => AgencyResource::ordered()->get(),
        ]);
    }
}
