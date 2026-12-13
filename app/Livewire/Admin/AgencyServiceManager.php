<?php

namespace App\Livewire\Admin;

use App\Models\AgencyService;
use App\Support\Auditor;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Component;

/**
 * Admin → Agency Services (owner request, 2026-12-13: "make the services
 * admin-editable... we can add and remove service"). Replaces the hardcoded
 * `App\Support\AgencyServices` catalog — see that class's docblock and
 * `App\Models\AgencyService` for how the old array shape is reconstructed
 * for the public `/{slug}` pages.
 *
 * Scalar/simple-list fields (title, subtitle, FAQs, closer items, stats,
 * spec list) get real structured inputs. The two genuinely variable-shape
 * blocks only a couple of the 10 real pages use at all — `differentiator`
 * (cards vs. phases, with optional per-item `output`/`stats` sub-arrays) and
 * `process` (a single titled loop of steps) — are edited as raw JSON
 * textareas rather than a bespoke nested-repeater UI for each possible
 * shape; that's a deliberate scope line, not an oversight.
 */
#[Layout('components.layouts.admin')]
class AgencyServiceManager extends Component
{
    public ?int $editingId = null;

    public string $slug = '';

    public string $nav_title = '';

    public string $eyebrow = '';

    public string $title = '';

    public string $subtitle = '';

    public string $cta_title = '';

    public string $portfolio_tags_csv = '';

    public string $manifesto_lead = '';

    public string $manifesto_accent = '';

    public string $manifesto_body_lines = '';

    public string $manifesto_highlight = '';

    public string $problem_title = '';

    public string $problem_body = '';

    public string $solution_body = '';

    public string $specs_title = '';

    public string $specs_items_lines = '';

    public string $closer_title = '';

    public string $differentiator_json = '';

    public string $process_json = '';

    /** @var array<int, array{q: string, a: string}> */
    public array $faqs = [];

    /** @var array<int, array{title: string, body: string}> */
    public array $closer_items = [];

    /** @var array<int, array{value: string, label: string}> */
    public array $stats = [];

    public $sort_order = 0;

    public bool $published = true;

    public ?string $saved = null;

    /** Top-level route slugs a new service must never collide with. */
    private const RESERVED_SLUGS = [
        'about', 'contact', 'our-work', 'on-demand', 'resources', 'talk-to-us',
        'mid-year-growth-accelerator', 'icon-pack',
    ];

    private function requireAdmin(): void
    {
        abort_unless(Auth::user()->hasAnyRole(['super_admin', 'admin']), 403);
    }

    public function addFaq(): void
    {
        $this->faqs[] = ['q' => '', 'a' => ''];
    }

    public function removeFaq(int $i): void
    {
        unset($this->faqs[$i]);
        $this->faqs = array_values($this->faqs);
    }

    public function addCloserItem(): void
    {
        $this->closer_items[] = ['title' => '', 'body' => ''];
    }

    public function removeCloserItem(int $i): void
    {
        unset($this->closer_items[$i]);
        $this->closer_items = array_values($this->closer_items);
    }

    public function addStat(): void
    {
        $this->stats[] = ['value' => '', 'label' => ''];
    }

    public function removeStat(int $i): void
    {
        unset($this->stats[$i]);
        $this->stats = array_values($this->stats);
    }

    public function save(): void
    {
        $this->requireAdmin();

        $this->validate([
            // nav_title, title, manifesto_*, problem_*, solution_body and
            // manifesto_body_lines are all rendered unconditionally (no
            // !empty() guard) by agency/services/show.blade.php — required
            // here, not just nullable, so a half-filled form can never
            // publish a page that 500s on its own first load.
            'nav_title' => 'required|string|max:160',
            'eyebrow' => 'nullable|string|max:160',
            'title' => 'required|string|max:200',
            'subtitle' => 'nullable|string|max:1000',
            'cta_title' => 'required|string|max:200',
            'manifesto_lead' => 'required|string|max:200',
            'manifesto_accent' => 'required|string|max:200',
            'manifesto_body_lines' => 'required|string',
            'manifesto_highlight' => 'nullable|string|max:500',
            'problem_title' => 'required|string|max:200',
            'problem_body' => 'required|string|max:2000',
            'solution_body' => 'required|string|max:2000',
            'specs_title' => 'nullable|string|max:160',
            'closer_title' => 'nullable|string|max:160',
            'sort_order' => 'required|integer|min:0',
            'faqs.*.q' => 'nullable|string|max:300',
            'faqs.*.a' => 'nullable|string|max:2000',
            'closer_items.*.title' => 'nullable|string|max:160',
            'closer_items.*.body' => 'nullable|string|max:1000',
            'stats.*.value' => 'nullable|string|max:40',
            'stats.*.label' => 'nullable|string|max:200',
        ]);

        foreach (['differentiator_json' => 'Differentiator', 'process_json' => 'Process'] as $prop => $label) {
            if (trim($this->$prop) !== '' && json_decode($this->$prop, true) === null && trim($this->$prop) !== 'null') {
                $this->addError($prop, "{$label} block isn't valid JSON.");

                return;
            }
        }

        $manifestoBody = array_values(array_filter(array_map('trim', explode("\n", $this->manifesto_body_lines))));
        $specsItems = array_values(array_filter(array_map('trim', explode("\n", $this->specs_items_lines))));
        $tags = array_values(array_filter(array_map('trim', explode(',', $this->portfolio_tags_csv))));
        $faqs = array_values(array_filter($this->faqs, fn ($f) => trim($f['q']) !== '' || trim($f['a']) !== ''));
        $closerItems = array_values(array_filter($this->closer_items, fn ($c) => trim($c['title']) !== '' || trim($c['body']) !== ''));
        $stats = array_values(array_filter($this->stats, fn ($s) => trim($s['value']) !== '' || trim($s['label']) !== ''));

        $content = array_filter([
            'manifesto_lead' => $this->manifesto_lead ?: null,
            'manifesto_accent' => $this->manifesto_accent ?: null,
            'manifesto_body' => $manifestoBody,
            'manifesto_highlight' => $this->manifesto_highlight ?: null,
            'problem_title' => $this->problem_title ?: null,
            'problem_body' => $this->problem_body ?: null,
            'solution_body' => $this->solution_body ?: null,
            'differentiator' => trim($this->differentiator_json) !== '' ? json_decode($this->differentiator_json, true) : null,
            'process' => trim($this->process_json) !== '' ? json_decode($this->process_json, true) : null,
            'specs' => $this->specs_title || $specsItems ? array_filter(['type' => 'list', 'title' => $this->specs_title ?: null, 'items' => $specsItems]) : null,
            'stats' => $stats,
            'closer_title' => $this->closer_title ?: null,
            'closer_items' => $closerItems,
        ], fn ($v) => $v !== null && $v !== []);

        $data = [
            'nav_title' => $this->nav_title,
            'eyebrow' => $this->eyebrow ?: null,
            'title' => $this->title,
            'subtitle' => $this->subtitle ?: null,
            'cta_title' => $this->cta_title ?: '',
            'portfolio_tags' => $tags,
            'faqs' => $faqs,
            'content' => $content,
            'sort_order' => (int) $this->sort_order,
            'published' => $this->published,
        ];

        if ($this->editingId) {
            $service = AgencyService::findOrFail($this->editingId);
            $service->update($data);
            Auditor::log('agency_service.updated', AgencyService::class, $service->id, ['slug' => $service->slug]);
            $this->saved = "\"{$service->nav_title}\" updated.";
        } else {
            $slug = $this->uniqueSlug($this->nav_title);
            if (in_array($slug, self::RESERVED_SLUGS, true)) {
                $this->addError('nav_title', 'That name produces a reserved page address. Please pick a different name.');

                return;
            }
            $data['slug'] = $slug;
            $service = AgencyService::create($data);
            Auditor::log('agency_service.created', AgencyService::class, $service->id, ['slug' => $service->slug]);
            $this->saved = "\"{$service->nav_title}\" created — live at /{$service->slug}.";
        }

        $this->resetForm();
        $this->dispatch('nx-toast', type: 'success', message: $this->saved);
    }

    private function uniqueSlug(string $title): string
    {
        $base = Str::slug($title) ?: 'service';
        $slug = $base;
        $i = 2;
        while (AgencyService::where('slug', $slug)->exists() || in_array($slug, self::RESERVED_SLUGS, true)) {
            $slug = $base.'-'.$i;
            $i++;
        }

        return $slug;
    }

    public function edit(int $id): void
    {
        $s = AgencyService::findOrFail($id);
        $content = $s->content ?? [];

        $this->editingId = $s->id;
        $this->slug = $s->slug;
        $this->nav_title = $s->nav_title;
        $this->eyebrow = (string) $s->eyebrow;
        $this->title = $s->title;
        $this->subtitle = (string) $s->subtitle;
        $this->cta_title = (string) $s->cta_title;
        $this->portfolio_tags_csv = implode(', ', $s->portfolio_tags ?? []);
        $this->manifesto_lead = (string) ($content['manifesto_lead'] ?? '');
        $this->manifesto_accent = (string) ($content['manifesto_accent'] ?? '');
        $this->manifesto_body_lines = implode("\n", $content['manifesto_body'] ?? []);
        $this->manifesto_highlight = (string) ($content['manifesto_highlight'] ?? '');
        $this->problem_title = (string) ($content['problem_title'] ?? '');
        $this->problem_body = (string) ($content['problem_body'] ?? '');
        $this->solution_body = (string) ($content['solution_body'] ?? '');
        $this->specs_title = (string) ($content['specs']['title'] ?? '');
        $this->specs_items_lines = implode("\n", $content['specs']['items'] ?? []);
        $this->closer_title = (string) ($content['closer_title'] ?? '');
        $this->differentiator_json = isset($content['differentiator']) ? json_encode($content['differentiator'], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) : '';
        $this->process_json = isset($content['process']) ? json_encode($content['process'], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) : '';
        $this->faqs = $s->faqs ?: [];
        $this->closer_items = $content['closer_items'] ?? [];
        $this->stats = $content['stats'] ?? [];
        $this->sort_order = $s->sort_order;
        $this->published = $s->published;
    }

    public function newService(): void
    {
        $this->resetForm();
    }

    private function resetForm(): void
    {
        $this->reset([
            'editingId', 'slug', 'nav_title', 'eyebrow', 'title', 'subtitle', 'cta_title',
            'portfolio_tags_csv', 'manifesto_lead', 'manifesto_accent', 'manifesto_body_lines',
            'manifesto_highlight', 'problem_title', 'problem_body', 'solution_body',
            'specs_title', 'specs_items_lines', 'closer_title', 'differentiator_json', 'process_json',
            'faqs', 'closer_items', 'stats',
        ]);
        $this->published = true;
        $this->sort_order = (AgencyService::max('sort_order') ?? 0) + 10;
    }

    public function togglePublished(int $id): void
    {
        $this->requireAdmin();
        $service = AgencyService::findOrFail($id);
        $service->update(['published' => ! $service->published]);
        Auditor::log('agency_service.toggled', AgencyService::class, $service->id, ['published' => $service->published]);
    }

    public function move(int $id, string $dir): void
    {
        $this->requireAdmin();
        $rows = AgencyService::orderBy('sort_order')->orderBy('id')->get()->values();
        $i = $rows->search(fn ($r) => $r->id === $id);
        $j = $dir === 'up' ? $i - 1 : $i + 1;
        if ($i === false || $j < 0 || $j >= $rows->count()) {
            return;
        }
        $order = $rows->pluck('id')->all();
        [$order[$i], $order[$j]] = [$order[$j], $order[$i]];
        foreach ($order as $pos => $rid) {
            AgencyService::where('id', $rid)->update(['sort_order' => ($pos + 1) * 10]);
        }
    }

    public function delete(int $id): void
    {
        $this->requireAdmin();
        $service = AgencyService::findOrFail($id);
        Auditor::log('agency_service.deleted', AgencyService::class, $service->id, ['slug' => $service->slug]);
        $service->delete();
    }

    public function mount(): void
    {
        $this->sort_order = (AgencyService::max('sort_order') ?? 0) + 10;
    }

    public function render()
    {
        return view('livewire.admin.agency-service-manager', [
            'services' => AgencyService::orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }
}
