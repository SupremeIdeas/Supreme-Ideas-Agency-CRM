<?php

namespace App\Livewire\Admin;

use App\Models\AgencyBlogPost;
use App\Support\Auditor;
use App\Support\MediaStorage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

/**
 * Admin -> Blog & Insights (owner request, 2026-12-13: all real site content
 * must be admin-manageable, no code change needed to add a new post). Same
 * shape as PortfolioManager: one component for list + create + edit +
 * delete + reorder + publish/feature toggle. Body is a plain textarea
 * (admin-trusted raw HTML, same convention as AgencyFaqItem::answer) rather
 * than a rich-text editor — posts are seeded with already-clean extracted
 * HTML and don't need inline image uploads the way Email Broadcast's Trix
 * editor does.
 */
#[Layout('components.layouts.admin')]
class AgencyBlogManager extends Component
{
    use WithFileUploads;

    public ?int $editingId = null;

    public string $title = '';

    public string $excerpt = '';

    public string $body = '';

    public array $categories = [];

    public string $author = 'Supreme Ideas';

    public string $published_at = '';

    public bool $featured = false;

    public bool $published = true;

    public $sort_order = 0;

    /** New cover-image upload. Null while editing keeps the current one. */
    public $cover = null;

    public ?string $currentCover = null;

    public ?string $saved = null;

    private function requireAdmin(): void
    {
        abort_unless(Auth::user()->hasAnyRole(['super_admin', 'admin']), 403);
    }

    private function formData(): array
    {
        return [
            'title' => $this->title,
            'excerpt' => $this->excerpt ?: null,
            'body' => $this->body,
            'categories' => array_values($this->categories),
            'author' => $this->author ?: 'Supreme Ideas',
            'published_at' => $this->published_at ?: null,
            'featured' => $this->featured,
            'published' => $this->published,
            'sort_order' => (int) $this->sort_order,
        ];
    }

    public function save(): void
    {
        $this->requireAdmin();

        $this->validate([
            'title' => 'required|string|max:200',
            'excerpt' => 'nullable|string|max:500',
            'body' => 'required|string',
            'categories' => 'nullable|array',
            'author' => 'nullable|string|max:120',
            'published_at' => 'nullable|date',
            'sort_order' => 'required|integer|min:0',
            'cover' => 'nullable|image|mimes:webp,png,jpg,jpeg|max:4096',
        ]);

        $data = $this->formData();

        if ($this->cover) {
            $data['cover_image'] = MediaStorage::storePublic($this->cover, 'blog');
        }

        if ($this->editingId) {
            $post = AgencyBlogPost::findOrFail($this->editingId);
            $post->update($data);
            Auditor::log('agency_blog.updated', AgencyBlogPost::class, $post->id, ['title' => $post->title]);
            $this->saved = "\"{$post->title}\" updated.";
        } else {
            $data['slug'] = $this->uniqueSlug($this->title);
            $post = AgencyBlogPost::create($data);
            Auditor::log('agency_blog.created', AgencyBlogPost::class, $post->id, ['title' => $post->title]);
            $this->saved = "\"{$post->title}\" created and live on the blog.";
        }

        $this->resetForm();
        $this->dispatch('nx-toast', type: 'success', message: $this->saved);
    }

    private function uniqueSlug(string $title): string
    {
        $base = Str::slug($title) ?: 'post';
        $slug = $base;
        $i = 2;
        while (AgencyBlogPost::where('slug', $slug)->exists()) {
            $slug = $base.'-'.$i;
            $i++;
        }

        return $slug;
    }

    public function removeCover(): void
    {
        $this->requireAdmin();
        if ($this->editingId) {
            AgencyBlogPost::findOrFail($this->editingId)->update(['cover_image' => null]);
        }
        $this->cover = null;
        $this->currentCover = null;
    }

    public function edit(int $id): void
    {
        $post = AgencyBlogPost::findOrFail($id);
        $this->editingId = $post->id;
        $this->title = $post->title;
        $this->excerpt = (string) $post->excerpt;
        $this->body = (string) $post->body;
        $this->categories = $post->categories ?? [];
        $this->author = $post->author;
        $this->published_at = optional($post->published_at)->format('Y-m-d') ?? '';
        $this->featured = $post->featured;
        $this->published = $post->published;
        $this->sort_order = $post->sort_order;
        $this->currentCover = $post->cover_image;
        $this->cover = null;
    }

    public function newPost(): void
    {
        $this->resetForm();
    }

    private function resetForm(): void
    {
        $this->reset([
            'editingId', 'title', 'excerpt', 'body', 'categories', 'published_at', 'cover', 'currentCover',
        ]);
        $this->author = 'Supreme Ideas';
        $this->featured = false;
        $this->published = true;
        $this->sort_order = AgencyBlogPost::max('sort_order') + 1;
    }

    public function togglePublished(int $id): void
    {
        $this->requireAdmin();
        $post = AgencyBlogPost::findOrFail($id);
        $post->update(['published' => ! $post->published]);
        Auditor::log('agency_blog.toggled', AgencyBlogPost::class, $post->id, ['published' => $post->published]);
    }

    public function toggleFeatured(int $id): void
    {
        $this->requireAdmin();
        $post = AgencyBlogPost::findOrFail($id);
        $post->update(['featured' => ! $post->featured]);
    }

    public function delete(int $id): void
    {
        $this->requireAdmin();
        $post = AgencyBlogPost::findOrFail($id);
        Auditor::log('agency_blog.deleted', AgencyBlogPost::class, $post->id, ['title' => $post->title]);
        $post->delete();
    }

    public function mount(): void
    {
        $this->sort_order = AgencyBlogPost::max('sort_order') + 1;
    }

    public function render()
    {
        return view('livewire.admin.agency-blog-manager', [
            'posts' => AgencyBlogPost::orderByDesc('featured')->orderByDesc('published_at')->orderByDesc('id')->get(),
            'categoryOptions' => AgencyBlogPost::CATEGORY_LABELS,
        ]);
    }
}
