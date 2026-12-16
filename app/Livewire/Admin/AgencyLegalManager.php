<?php

namespace App\Livewire\Admin;

use App\Models\AgencyLegalPage;
use App\Support\Auditor;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Component;

/**
 * Admin -> Agency Legal Pages (owner request, 2026-12-13: all real site
 * content must be admin-manageable). Same shape as AgencyFaqManager/
 * AgencyBlogManager: one component for list + create + edit + delete +
 * publish toggle, plus a repeatable `sections` array (the page's numbered
 * policy sections) edited inline — add/remove/reorder rows, no separate
 * child model since sections are page-scoped content blocks, not an
 * independently-listed resource.
 */
#[Layout('components.layouts.admin')]
class AgencyLegalManager extends Component
{
    public ?int $editingId = null;

    public string $slug = '';

    public string $style = AgencyLegalPage::STYLE_STATEMENT;

    public string $eyebrow = '';

    public string $title_line_1 = '';

    public string $title_line_2 = '';

    public string $intro = '';

    public string $last_updated = '';

    public string $contact_email = 'support@supremeideas.agency';

    public string $quote = '';

    /** @var array<int, array{number: string, code: string, heading: string, body: string}> */
    public array $sections = [];

    public string $closing_eyebrow = '';

    public string $closing_heading = '';

    public string $closing_body = '';

    public string $closing_statement = '';

    public bool $published = true;

    public $sort_order = 0;

    public ?string $saved = null;

    private function requireAdmin(): void
    {
        abort_unless(Auth::user()->hasAnyRole(['super_admin', 'admin']), 403);
    }

    private function formData(): array
    {
        return [
            'slug' => $this->slug,
            'style' => $this->style,
            'eyebrow' => $this->eyebrow ?: null,
            'title_line_1' => $this->title_line_1,
            'title_line_2' => $this->title_line_2 ?: null,
            'intro' => $this->intro ?: null,
            'last_updated' => $this->last_updated ?: null,
            'contact_email' => $this->contact_email ?: 'support@supremeideas.agency',
            'quote' => $this->quote ?: null,
            'sections' => array_values(array_map(fn ($s) => [
                'number' => $s['number'] ?? '',
                'code' => $s['code'] ?: null,
                'heading' => $s['heading'] ?? '',
                'body' => $s['body'] ?? '',
            ], $this->sections)),
            'closing_eyebrow' => $this->closing_eyebrow ?: null,
            'closing_heading' => $this->closing_heading ?: null,
            'closing_body' => $this->closing_body ?: null,
            'closing_statement' => $this->closing_statement ?: null,
            'published' => $this->published,
            'sort_order' => (int) $this->sort_order,
        ];
    }

    public function save(): void
    {
        $this->requireAdmin();

        $this->validate([
            'slug' => 'required|string|max:120|regex:/^[a-z0-9-]+$/|unique:agency_legal_pages,slug,'.($this->editingId ?: 'NULL').',id',
            'style' => 'required|in:'.AgencyLegalPage::STYLE_STATEMENT.','.AgencyLegalPage::STYLE_NUMBERED,
            'title_line_1' => 'required|string|max:120',
            'title_line_2' => 'nullable|string|max:120',
            'intro' => 'nullable|string|max:4000',
            'contact_email' => 'nullable|email|max:190',
            'sections' => 'array|min:1',
            'sections.*.heading' => 'required|string|max:200',
            'sort_order' => 'required|integer|min:0',
        ]);

        $data = $this->formData();

        if ($this->editingId) {
            $page = AgencyLegalPage::findOrFail($this->editingId);
            $page->update($data);
            Auditor::log('agency_legal.updated', AgencyLegalPage::class, $page->id, ['slug' => $page->slug]);
            $this->saved = "\"{$page->title_line_1} {$page->title_line_2}\" updated.";
        } else {
            $page = AgencyLegalPage::create($data);
            Auditor::log('agency_legal.created', AgencyLegalPage::class, $page->id, ['slug' => $page->slug]);
            $this->saved = "\"{$page->title_line_1} {$page->title_line_2}\" created and live at /resources/{$page->slug}.";
        }

        $this->resetForm();
        $this->dispatch('nx-toast', type: 'success', message: $this->saved);
    }

    public function addSection(): void
    {
        $this->sections[] = ['number' => (string) (count($this->sections) + 1), 'code' => '', 'heading' => '', 'body' => ''];
    }

    public function removeSection(int $index): void
    {
        unset($this->sections[$index]);
        $this->sections = array_values($this->sections);
    }

    public function moveSection(int $index, string $direction): void
    {
        $swapWith = $direction === 'up' ? $index - 1 : $index + 1;
        if (! isset($this->sections[$swapWith])) {
            return;
        }
        [$this->sections[$index], $this->sections[$swapWith]] = [$this->sections[$swapWith], $this->sections[$index]];
    }

    public function edit(int $id): void
    {
        $page = AgencyLegalPage::findOrFail($id);
        $this->editingId = $page->id;
        $this->slug = $page->slug;
        $this->style = $page->style;
        $this->eyebrow = (string) $page->eyebrow;
        $this->title_line_1 = $page->title_line_1;
        $this->title_line_2 = (string) $page->title_line_2;
        $this->intro = (string) $page->intro;
        $this->last_updated = (string) $page->last_updated;
        $this->contact_email = $page->contact_email;
        $this->quote = (string) $page->quote;
        $this->sections = array_map(fn ($s) => [
            'number' => $s['number'] ?? '',
            'code' => $s['code'] ?? '',
            'heading' => $s['heading'] ?? '',
            'body' => $s['body'] ?? '',
        ], $page->sections ?? []);
        $this->closing_eyebrow = (string) $page->closing_eyebrow;
        $this->closing_heading = (string) $page->closing_heading;
        $this->closing_body = (string) $page->closing_body;
        $this->closing_statement = (string) $page->closing_statement;
        $this->published = $page->published;
        $this->sort_order = $page->sort_order;
    }

    public function newPage(): void
    {
        $this->resetForm();
    }

    private function resetForm(): void
    {
        $this->reset([
            'editingId', 'slug', 'eyebrow', 'title_line_1', 'title_line_2', 'intro', 'last_updated',
            'quote', 'sections', 'closing_eyebrow', 'closing_heading', 'closing_body', 'closing_statement',
        ]);
        $this->style = AgencyLegalPage::STYLE_STATEMENT;
        $this->contact_email = 'support@supremeideas.agency';
        $this->published = true;
        $this->sort_order = (int) AgencyLegalPage::max('sort_order') + 10;
        $this->addSection();
    }

    public function togglePublished(int $id): void
    {
        $this->requireAdmin();
        $page = AgencyLegalPage::findOrFail($id);
        $page->update(['published' => ! $page->published]);
        Auditor::log('agency_legal.toggled', AgencyLegalPage::class, $page->id, ['published' => $page->published]);
    }

    public function delete(int $id): void
    {
        $this->requireAdmin();
        $page = AgencyLegalPage::findOrFail($id);
        Auditor::log('agency_legal.deleted', AgencyLegalPage::class, $page->id, ['slug' => $page->slug]);
        $page->delete();
    }

    public function mount(): void
    {
        $this->sort_order = (int) AgencyLegalPage::max('sort_order') + 10;
        $this->addSection();
    }

    public function render()
    {
        return view('livewire.admin.agency-legal-manager', [
            'pages' => AgencyLegalPage::ordered()->get(),
        ]);
    }
}
