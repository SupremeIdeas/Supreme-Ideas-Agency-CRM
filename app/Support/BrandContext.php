<?php

namespace App\Support;

/**
 * Route-aware header branding. Inherited from NaaraSim, where the dashboard chrome wore the umbrella "Naara"
 * family mark almost everywhere and swapped to a sub-product's own mark on that sub-product's surface. This
 * fork is not a multi-brand umbrella — every screen belongs to Supreme Ideas Agency's own CRM — so the
 * fallback (and almost everything else) wears the real Supreme Ideas Agency mark (`agency`, BrandSettings'
 * 'agency' logo variant). The 'product'/'gift' entries only remain for the two NaaraSim surfaces Phase 1 of
 * the fork deliberately kept reachable (the number/messaging routes; see CLAUDE.md "DISCONNECT-FIRST, NOT
 * DELETE-FIRST") and should be reconsidered if those are ever fully disconnected.
 *
 * This lives in the header (the desktop sidebar brand + the mobile top bar), not
 * inside the page body — the mark is chrome, not content.
 */
class BrandContext
{
    /**
     * Each sub-brand's surface, as route-name patterns (Str::is globs, so
     * `numbers.*` covers the dialer, forwarding, contacts, …). First match wins;
     * order therefore matters only if patterns overlap (they don't here).
     *
     * @var array<string, array{label: string, routes: list<string>}>
     */
    private const SURFACES = [
        // The admin dashboard (this fork's own operations surface, not a
        // NaaraSim white-label host) wears the real Supreme Ideas Agency mark
        // (BrandSettings' existing 'agency' logo variant), never the
        // inherited Naara umbrella one.
        'agency' => [
            'label' => 'Supreme Ideas CRM',
            'routes' => ['admin.*'],
        ],
        'product' => [
            'label' => 'Supreme Ideas CRM',
            // eSIM/data + every number surface (call + message/SMS live here).
            'routes' => ['catalogue', 'numbers', 'numbers.*'],
        ],
        'gift' => [
            'label' => 'Naara Gift',
            'routes' => ['gift-cards', 'gift-cards.*'],
        ],
    ];

    /**
     * The brand mark the header should show for the current route.
     *
     * @return array{variant: string, label: ?string}
     */
    public static function headerLogo(): array
    {
        foreach (self::SURFACES as $variant => $surface) {
            if (request()->routeIs(...$surface['routes'])) {
                return ['variant' => $variant, 'label' => $surface['label']];
            }
        }

        return ['variant' => 'agency', 'label' => 'Supreme Ideas CRM'];
    }
}
