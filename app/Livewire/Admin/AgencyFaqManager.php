<?php

namespace App\Livewire\Admin;

use App\Models\AgencyFaqCategory;
use App\Models\AgencyFaqItem;
use App\Support\Auditor;
use App\Support\AgencyFaqContent;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

/**
 * Admin -> Agency FAQ (the public agency site's /frequently-asked-question
 * knowledge base). Two panels: topics (AgencyFaqCategory) on the left, the
 * selected topic's questions (AgencyFaqItem) on the right. Reordering is a
 * simple swap-with-neighbour on `sort_order`, same convention as
 * Admin\FaqManager and Admin\PortfolioManager.
 */
#[Layout('components.layouts.admin')]
class AgencyFaqManager extends Component
{
    public ?int $selectedCategoryId = null;

    // Topic form (add or edit)
    public ?int $editingCategoryId = null;

    public string $catTitle = '';

    public string $catBlurb = '';

    // Question form (add or edit)
    public ?int $editingItemId = null;

    public string $itemQuestion = '';

    public string $itemAnswer = '';

    public function mount(): void
    {
        $this->authorizeAdmin();
        $this->selectedCategoryId = AgencyFaqCategory::orderBy('sort_order')->value('id');
    }

    private function authorizeAdmin(): void
    {
        abort_unless(Auth::user()->hasAnyRole(['super_admin', 'admin']), 403);
    }

    public function selectCategory(int $id): void
    {
        $this->selectedCategoryId = $id;
        $this->cancelItemEdit();
    }

    public function editCategory(int $id): void
    {
        $cat = AgencyFaqCategory::findOrFail($id);
        $this->editingCategoryId = $cat->id;
        $this->catTitle = $cat->title;
        $this->catBlurb = (string) $cat->blurb;
    }

    public function cancelCategoryEdit(): void
    {
        $this->reset(['editingCategoryId', 'catTitle', 'catBlurb']);
    }

    public function saveCategory(): void
    {
        $this->authorizeAdmin();

        $data = $this->validate([
            'catTitle' => 'required|string|max:120',
            'catBlurb' => 'nullable|string|max:300',
        ]);

        if ($this->editingCategoryId) {
            $cat = AgencyFaqCategory::findOrFail($this->editingCategoryId);
            $cat->update([
                'title' => $data['catTitle'],
                'blurb' => $data['catBlurb'] ?: null,
            ]);
            Auditor::log('agency_faq.category.updated', AgencyFaqCategory::class, $cat->id, ['id' => $cat->id]);
        } else {
            $slug = $this->uniqueSlug($data['catTitle']);
            $nextOrder = ((int) AgencyFaqCategory::max('sort_order')) + 10;
            $cat = AgencyFaqCategory::create([
                'slug' => $slug,
                'title' => $data['catTitle'],
                'blurb' => $data['catBlurb'] ?: null,
                'sort_order' => $nextOrder,
                'published' => true,
            ]);
            Auditor::log('agency_faq.category.created', AgencyFaqCategory::class, $cat->id, ['id' => $cat->id]);
            $this->selectedCategoryId = $cat->id;
        }

        AgencyFaqContent::flush();
        $this->cancelCategoryEdit();
        $this->dispatch('nx-toast', type: 'success', message: 'FAQ topic saved.');
    }

    private function uniqueSlug(string $title): string
    {
        $base = \Illuminate\Support\Str::slug($title) ?: 'topic';
        $slug = $base;
        $i = 1;
        while (AgencyFaqCategory::where('slug', $slug)->exists()) {
            $slug = $base.'-'.(++$i);
        }

        return $slug;
    }

    public function togglePublishedCategory(int $id): void
    {
        $this->authorizeAdmin();
        $cat = AgencyFaqCategory::findOrFail($id);
        $cat->update(['published' => ! $cat->published]);
        Auditor::log('agency_faq.category.toggled', AgencyFaqCategory::class, $cat->id, ['published' => $cat->published]);
        AgencyFaqContent::flush();
    }

    public function deleteCategory(int $id): void
    {
        $this->authorizeAdmin();
        $cat = AgencyFaqCategory::findOrFail($id);
        Auditor::log('agency_faq.category.deleted', AgencyFaqCategory::class, $cat->id, ['title' => $cat->title]);
        $cat->delete();
        if ($this->selectedCategoryId === $id) {
            $this->selectedCategoryId = AgencyFaqCategory::orderBy('sort_order')->value('id');
        }
        AgencyFaqContent::flush();
        $this->dispatch('nx-toast', type: 'success', message: 'FAQ topic deleted.');
    }

    public function moveCategory(int $id, string $direction): void
    {
        $this->authorizeAdmin();
        $this->swapSortOrder(AgencyFaqCategory::query(), $id, $direction);
        AgencyFaqContent::flush();
    }

    public function editItem(int $id): void
    {
        $item = AgencyFaqItem::findOrFail($id);
        $this->editingItemId = $item->id;
        $this->itemQuestion = $item->question;
        $this->itemAnswer = $item->answer;
    }

    public function cancelItemEdit(): void
    {
        $this->reset(['editingItemId', 'itemQuestion', 'itemAnswer']);
    }

    public function saveItem(): void
    {
        $this->authorizeAdmin();
        abort_unless($this->selectedCategoryId, 422);

        $data = $this->validate([
            'itemQuestion' => 'required|string|max:255',
            'itemAnswer' => 'required|string|max:2000',
        ]);

        if ($this->editingItemId) {
            $item = AgencyFaqItem::findOrFail($this->editingItemId);
            $item->update(['question' => $data['itemQuestion'], 'answer' => $data['itemAnswer']]);
            Auditor::log('agency_faq.item.updated', AgencyFaqItem::class, $item->id, ['id' => $item->id]);
        } else {
            $nextOrder = ((int) AgencyFaqItem::where('agency_faq_category_id', $this->selectedCategoryId)->max('sort_order')) + 10;
            $item = AgencyFaqItem::create([
                'agency_faq_category_id' => $this->selectedCategoryId,
                'question' => $data['itemQuestion'],
                'answer' => $data['itemAnswer'],
                'sort_order' => $nextOrder,
                'published' => true,
            ]);
            Auditor::log('agency_faq.item.created', AgencyFaqItem::class, $item->id, ['id' => $item->id]);
        }

        AgencyFaqContent::flush();
        $this->cancelItemEdit();
        $this->dispatch('nx-toast', type: 'success', message: 'Question saved.');
    }

    public function togglePublishedItem(int $id): void
    {
        $this->authorizeAdmin();
        $item = AgencyFaqItem::findOrFail($id);
        $item->update(['published' => ! $item->published]);
        Auditor::log('agency_faq.item.toggled', AgencyFaqItem::class, $item->id, ['published' => $item->published]);
        AgencyFaqContent::flush();
    }

    public function deleteItem(int $id): void
    {
        $this->authorizeAdmin();
        $item = AgencyFaqItem::findOrFail($id);
        Auditor::log('agency_faq.item.deleted', AgencyFaqItem::class, $item->id, ['question' => $item->question]);
        $item->delete();
        AgencyFaqContent::flush();
        $this->dispatch('nx-toast', type: 'success', message: 'Question deleted.');
    }

    public function moveItem(int $id, string $direction): void
    {
        $this->authorizeAdmin();
        $item = AgencyFaqItem::findOrFail($id);
        $this->swapSortOrder(AgencyFaqItem::where('agency_faq_category_id', $item->agency_faq_category_id), $id, $direction);
        AgencyFaqContent::flush();
    }

    /** Swaps `sort_order` between the row `$id` and its up/down neighbour within `$scope`. */
    private function swapSortOrder(\Illuminate\Database\Eloquent\Builder $scope, int $id, string $direction): void
    {
        $ordered = (clone $scope)->orderBy('sort_order')->get();
        $index = $ordered->search(fn ($row) => $row->id === $id);
        if ($index === false) {
            return;
        }

        $swapWith = $direction === 'up' ? $index - 1 : $index + 1;
        if (! $ordered->has($swapWith)) {
            return;
        }

        $current = $ordered->get($index);
        $neighbour = $ordered->get($swapWith);
        [$currentOrder, $neighbourOrder] = [$current->sort_order, $neighbour->sort_order];
        $current->update(['sort_order' => $neighbourOrder]);
        $neighbour->update(['sort_order' => $currentOrder]);
    }

    public function render()
    {
        return view('livewire.admin.agency-faq-manager', [
            'categories' => AgencyFaqCategory::orderBy('sort_order')->withCount('items')->get(),
            'items' => $this->selectedCategoryId
                ? AgencyFaqItem::where('agency_faq_category_id', $this->selectedCategoryId)->orderBy('sort_order')->get()
                : collect(),
        ]);
    }
}
