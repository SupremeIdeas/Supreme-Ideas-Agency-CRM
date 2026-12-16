<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Real Supreme Ideas Agency legal/governance pages (Terms, Privacy, Cookies,
 * Refund, Disclaimer, Security, IP/DMCA, Acceptable Use, plus the 6
 * "numbered-section" editorial-standards pages: Publishing Principles,
 * Feedback Policy, Staffing/Diversity Report, Corrections Policy, Ethics
 * Policy, Diversity Policy). Content is the live site's own real text
 * (extracted verbatim/adapted, never fabricated) — see CLAUDE.md's "Never
 * fabricate legal policy text" rule. Distinct from the generic, inherited
 * NaaraSim `LegalContent` module (privacy/terms/refund/cookies/data-deletion
 * generic best-practice defaults) — these are the agency's own real pages.
 */
class AgencyLegalPage extends Model
{
    use HasFactory;

    public const STYLE_STATEMENT = 'statement';

    public const STYLE_NUMBERED = 'numbered';

    protected $fillable = [
        'slug', 'style', 'eyebrow', 'title_line_1', 'title_line_2', 'intro',
        'last_updated', 'contact_email', 'quote', 'sections',
        'closing_eyebrow', 'closing_heading', 'closing_body', 'closing_statement',
        'sort_order', 'published',
    ];

    protected $casts = [
        'sections' => 'array',
        'published' => 'boolean',
    ];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function scopePublished($query)
    {
        return $query->where('published', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    /** Renders a section's plain-text body into paragraphs + bullet lists (escaped by the view). */
    public static function bodyBlocks(?string $body): array
    {
        if (! $body) {
            return [];
        }

        $blocks = [];
        foreach (preg_split('/\n\s*\n/', trim($body)) as $chunk) {
            $lines = array_values(array_filter(array_map('trim', explode("\n", $chunk))));
            if ($lines === []) {
                continue;
            }

            if (collect($lines)->every(fn ($line) => str_starts_with($line, '- '))) {
                $blocks[] = ['type' => 'list', 'items' => array_map(fn ($l) => substr($l, 2), $lines)];
            } else {
                $blocks[] = ['type' => 'p', 'text' => implode(' ', $lines)];
            }
        }

        return $blocks;
    }
}
