<?php

namespace App\Livewire\Admin;

use App\Models\Portfolio;
use App\Support\Auditor;
use App\Support\MediaStorage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

/**
 * Admin -> Portfolio (owner request, 2026-12-13: the agency site's "Our Work"
 * page and its case-study detail pages must be fully admin-manageable, with
 * no code change needed to add a new project). One Livewire component does
 * list + create + edit + delete + reorder + publish-toggle, same shape as
 * JourneyGoals.
 */
#[Layout('components.layouts.admin')]
class PortfolioManager extends Component
{
    use WithFileUploads;

    public ?int $editingId = null;

    public string $title = '';

    public string $client_name = '';

    public string $tags_csv = '';

    public string $summary = '';

    public string $challenge = '';

    public string $strategy = '';

    public string $outcome = '';

    public string $external_url = '';

    public bool $featured = false;

    public bool $published = true;

    public $sort_order = 0;

    /** New cover-image upload. Null while editing keeps the current one. */
    public $cover = null;

    public ?string $currentCover = null;

    /** New gallery uploads to ADD to the existing gallery (gallery items are additive; removed individually). */
    public $galleryUploads = [];

    /** @var list<string> */
    public array $currentGallery = [];

    public ?string $saved = null;

    private function requireAdmin(): void
    {
        abort_unless(Auth::user()->hasAnyRole(['super_admin', 'admin']), 403);
    }

    private function formData(): array
    {
        $tags = array_values(array_filter(array_map('trim', explode(',', $this->tags_csv))));

        return [
            'title' => $this->title,
            'client_name' => $this->client_name ?: null,
            'tags' => $tags,
            'summary' => $this->summary ?: null,
            'challenge' => $this->challenge ?: null,
            'strategy' => $this->strategy ?: null,
            'outcome' => $this->outcome ?: null,
            'external_url' => $this->external_url ?: null,
            'featured' => $this->featured,
            'published' => $this->published,
            'sort_order' => (int) $this->sort_order,
        ];
    }

    public function save(): void
    {
        $this->requireAdmin();

        $this->validate([
            'title' => 'required|string|max:160',
            'client_name' => 'nullable|string|max:160',
            'tags_csv' => 'nullable|string|max:255',
            'summary' => 'nullable|string|max:500',
            'challenge' => 'nullable|string|max:5000',
            'strategy' => 'nullable|string|max:5000',
            'outcome' => 'nullable|string|max:5000',
            'external_url' => 'nullable|url|max:255',
            'sort_order' => 'required|integer|min:0',
            'cover' => 'nullable|image|mimes:webp,png,jpg,jpeg|max:4096',
            'galleryUploads.*' => 'nullable|image|mimes:webp,png,jpg,jpeg|max:4096',
        ]);

        $data = $this->formData();

        if ($this->cover) {
            $data['cover_image'] = MediaStorage::storePublic($this->cover, 'portfolio');
        }

        $newGalleryUrls = [];
        foreach ($this->galleryUploads as $upload) {
            $newGalleryUrls[] = MediaStorage::storePublic($upload, 'portfolio');
        }

        if ($this->editingId) {
            $portfolio = Portfolio::findOrFail($this->editingId);
            $data['gallery'] = array_values(array_merge($this->currentGallery, $newGalleryUrls));
            $portfolio->update($data);
            Auditor::log('portfolio.updated', Portfolio::class, $portfolio->id, ['title' => $portfolio->title]);
            $this->saved = "\"{$portfolio->title}\" updated.";
        } else {
            $data['slug'] = $this->uniqueSlug($this->title);
            $data['gallery'] = $newGalleryUrls;
            $portfolio = Portfolio::create($data);
            Auditor::log('portfolio.created', Portfolio::class, $portfolio->id, ['title' => $portfolio->title]);
            $this->saved = "\"{$portfolio->title}\" created and live on Our Work.";
        }

        $this->resetForm();
        $this->dispatch('nx-toast', type: 'success', message: $this->saved);
    }

    private function uniqueSlug(string $title): string
    {
        $base = Str::slug($title) ?: 'project';
        $slug = $base;
        $i = 2;
        while (Portfolio::where('slug', $slug)->exists()) {
            $slug = $base.'-'.$i;
            $i++;
        }

        return $slug;
    }

    public function removeCover(): void
    {
        $this->requireAdmin();
        if ($this->editingId) {
            Portfolio::findOrFail($this->editingId)->update(['cover_image' => null]);
        }
        $this->cover = null;
        $this->currentCover = null;
    }

    public function removeGalleryImage(string $url): void
    {
        $this->requireAdmin();
        $this->currentGallery = array_values(array_filter($this->currentGallery, fn ($u) => $u !== $url));
        if ($this->editingId) {
            Portfolio::findOrFail($this->editingId)->update(['gallery' => $this->currentGallery]);
        }
    }

    public function edit(int $id): void
    {
        $portfolio = Portfolio::findOrFail($id);
        $this->editingId = $portfolio->id;
        $this->title = $portfolio->title;
        $this->client_name = (string) $portfolio->client_name;
        $this->tags_csv = implode(', ', $portfolio->tags ?? []);
        $this->summary = (string) $portfolio->summary;
        $this->challenge = (string) $portfolio->challenge;
        $this->strategy = (string) $portfolio->strategy;
        $this->outcome = (string) $portfolio->outcome;
        $this->external_url = (string) $portfolio->external_url;
        $this->featured = $portfolio->featured;
        $this->published = $portfolio->published;
        $this->sort_order = $portfolio->sort_order;
        $this->currentCover = $portfolio->cover_image;
        $this->currentGallery = $portfolio->gallery ?? [];
        $this->cover = null;
        $this->galleryUploads = [];
    }

    public function newPortfolio(): void
    {
        $this->resetForm();
    }

    private function resetForm(): void
    {
        $this->reset([
            'editingId', 'title', 'client_name', 'tags_csv', 'summary', 'challenge', 'strategy',
            'outcome', 'external_url', 'cover', 'currentCover', 'galleryUploads', 'currentGallery',
        ]);
        $this->featured = false;
        $this->published = true;
        $this->sort_order = Portfolio::max('sort_order') + 1;
    }

    public function togglePublished(int $id): void
    {
        $this->requireAdmin();
        $portfolio = Portfolio::findOrFail($id);
        $portfolio->update(['published' => ! $portfolio->published]);
        Auditor::log('portfolio.toggled', Portfolio::class, $portfolio->id, ['published' => $portfolio->published]);
    }

    public function toggleFeatured(int $id): void
    {
        $this->requireAdmin();
        $portfolio = Portfolio::findOrFail($id);
        $portfolio->update(['featured' => ! $portfolio->featured]);
    }

    public function delete(int $id): void
    {
        $this->requireAdmin();
        $portfolio = Portfolio::findOrFail($id);
        Auditor::log('portfolio.deleted', Portfolio::class, $portfolio->id, ['title' => $portfolio->title]);
        $portfolio->delete();
    }

    public function mount(): void
    {
        $this->sort_order = Portfolio::max('sort_order') + 1;
    }

    public function render()
    {
        return view('livewire.admin.portfolio-manager', [
            'portfolios' => Portfolio::orderByDesc('featured')->orderBy('sort_order')->orderByDesc('id')->get(),
        ]);
    }
}
