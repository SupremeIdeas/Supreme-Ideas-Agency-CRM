<?php

namespace App\Support\Forms;

use DOMDocument;
use DOMElement;
use DOMNode;

/**
 * Sanitizes the HTML a custom_html/terms_and_condition field carries from a
 * FluentForms export, before it is ever rendered with {!! !!}.
 *
 * This content is imported by an admin through the Forms Manager (the same
 * trust level as this app's own Page Builder admin-authored HTML elsewhere),
 * not submitted by an anonymous visitor — so CSS (<style>, class, id, inline
 * style) is legitimate design content to KEEP, not strip down to bare
 * paragraphs. These exports are often full bespoke landing-page sections
 * (gradient headings, card grids, custom fonts, sometimes a whole pasted
 * <html> document) that are the visual centerpiece of a form step, and an
 * earlier version of this sanitizer destroyed all of that — a real,
 * owner-reported bug (2026-12-15 screenshot: a "slots remaining" section
 * that should render as styled cards instead dumped as a wall of plain
 * unstyled text).
 *
 * What still gets removed, via a real DOM parse (never regex on raw HTML —
 * too easy to get wrong): <script>/<iframe>/<object>/<embed>/<link>/<meta>/
 * <base>/<title>/nested <form> tags entirely; every `on*` event-handler
 * attribute; any `javascript:`/`vbscript:` URL in href/src. The outer
 * <html>/<head>/<body> wrapper some exports paste a whole document into is
 * unwrapped (dropped, keeping its children) rather than removed, so a
 * <style> block that lived inside <head> survives.
 *
 * Scripts are dropped even though this is trusted content: a Livewire
 * conversational step is swapped via DOM morphing on every Next/Back click,
 * which does not reliably re-run injected <script> tags, so relying on one
 * here would look broken rather than add polish. The CSS/layout alone (the
 * actual substance of these designs — gradients, card grids, custom type)
 * renders in full.
 *
 * One further rewrite happens to <style> text specifically: these exports
 * hotlink a custom display font from the real www.supremeideas.agency site
 * (`@font-face` to .../agency.woff2, family "AgencyCustomPromo"/
 * "AgencyCustom"). This app already ships the same display treatment locally
 * as "Supreme Display" (resources/css/app.css, public/fonts/) — so the
 * hotlinking @font-face rule is dropped and those family names are re-pointed
 * at "Supreme Display" instead, honoring this project's "no live hotlinks"
 * rule without losing the intended look.
 */
class FormHtmlSanitizer
{
    private const BLOCKED_TAGS = ['script', 'iframe', 'object', 'embed', 'link', 'meta', 'base', 'form', 'noscript', 'applet', 'title'];

    private const UNWRAP_TAGS = ['html', 'head', 'body'];

    public static function sanitize(?string $html): string
    {
        if (!$html) {
            return '';
        }

        $dom = new DOMDocument();
        $previous = libxml_use_internal_errors(true);
        // A single wrapper div as the real root lets us pull the sanitized
        // fragment back out without DOMDocument injecting its own <html><body>.
        $loaded = $dom->loadHTML(
            '<?xml encoding="utf-8" ?><div id="ff-sanitize-root">'.$html.'</div>',
            LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD
        );
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        if (!$loaded || !$dom->documentElement) {
            return '';
        }

        $root = $dom->documentElement;

        // Flatten <html>/<head>/<body> wrappers first, as their own pass: a
        // pasted-in full document's <head> children (meta/title/script/style)
        // only become visible to the blocked-tag pass below once they've been
        // hoisted up to be real siblings in the tree, not grandchildren of a
        // wrapper this method is about to discard.
        self::unwrapStructural($root);
        self::cleanChildren($root, $dom);

        $out = '';

        foreach (iterator_to_array($root->childNodes) as $child) {
            $out .= $dom->saveHTML($child);
        }

        return trim($out);
    }

    /**
     * Flattens <html>/<head>/<body> wrappers wherever they appear, walking
     * live firstChild/nextSibling pointers (not a static child snapshot) so
     * newly-hoisted children are revisited in case they themselves contain
     * another nested wrapper.
     */
    private static function unwrapStructural(DOMNode $node): void
    {
        $child = $node->firstChild;

        while (null !== $child) {
            $next = $child->nextSibling;

            if ($child instanceof DOMElement && in_array(strtolower($child->tagName), self::UNWRAP_TAGS, true)) {
                while ($child->firstChild) {
                    $node->insertBefore($child->firstChild, $child);
                }
                $node->removeChild($child);
                $child = $node->firstChild;

                continue;
            }

            if ($child instanceof DOMElement) {
                self::unwrapStructural($child);
            }

            $child = $next;
        }
    }

    private static function cleanChildren(DOMNode $node, DOMDocument $dom): void
    {
        foreach (iterator_to_array($node->childNodes) as $child) {
            if (XML_COMMENT_NODE === $child->nodeType) {
                $node->removeChild($child);

                continue;
            }

            if (!$child instanceof DOMElement) {
                continue;
            }

            $tag = strtolower($child->tagName);

            if (in_array($tag, self::BLOCKED_TAGS, true)) {
                $node->removeChild($child);

                continue;
            }

            if ('style' === $tag) {
                $child->nodeValue = self::sanitizeStyleText($child->textContent);

                continue;
            }

            self::sanitizeAttributes($child);
            self::cleanChildren($child, $dom);
        }
    }

    private static function sanitizeAttributes(DOMElement $el): void
    {
        foreach (iterator_to_array($el->attributes) as $attr) {
            $name = strtolower($attr->name);

            if (str_starts_with($name, 'on')) {
                $el->removeAttribute($attr->name);

                continue;
            }

            if (in_array($name, ['href', 'src'], true) && self::isDangerousUrl($attr->value)) {
                $el->removeAttribute($attr->name);
            }
        }

        if ('a' === strtolower($el->tagName)) {
            $href = $el->getAttribute('href');

            if ('' === $href || self::isDangerousUrl($href)) {
                $el->removeAttribute('href');
            }

            $el->setAttribute('target', '_blank');
            $el->setAttribute('rel', 'noopener noreferrer');
        }
    }

    private static function isDangerousUrl(string $url): bool
    {
        return (bool) preg_match('#^\s*(javascript|vbscript)\s*:#i', trim($url));
    }

    private static function sanitizeStyleText(string $css): string
    {
        $css = preg_replace('/@font-face\s*\{[^}]*supremeideas\.agency[^}]*\}/is', '', $css) ?? $css;
        $css = preg_replace('/[\'"]AgencyCustomPromo[\'"]/i', "'Supreme Display'", $css) ?? $css;
        $css = preg_replace('/[\'"]AgencyCustom[\'"]/i', "'Supreme Display'", $css) ?? $css;
        $css = preg_replace('/url\s*\(\s*[\'"]?\s*(?:javascript|vbscript):[^)]*\)/i', 'none', $css) ?? $css;
        $css = self::stripWideDesktopMediaQueries($css);

        return $css;
    }

    /**
     * These exports were built as standalone full-page sections (a WordPress
     * "Custom HTML" block spanning the whole page), so some carry a
     * `@media (min-width: ...)` rule that widens a grid to more columns on
     * desktop. Here they only ever render inside a form step's content
     * column (part of a conversational-layout card, never a full page), a
     * fixed few hundred px wide regardless of the visitor's screen size — so
     * a page-width desktop breakpoint doesn't just under-deliver, it actively
     * breaks the layout (observed: a 4-column grid meant for a ~1000px-wide
     * section squeezed into a ~480px step column, clipping every card's
     * text). Drops any media block gated on a page-scale breakpoint
     * (>= 768px), keeping the narrower, already-responsive base/clamp()
     * rules these components are built with for mobile.
     */
    private static function stripWideDesktopMediaQueries(string $css): string
    {
        $result = '';
        $i = 0;
        $len = strlen($css);

        while ($i < $len) {
            if (!preg_match('/\G@media\s*\([^)]*min-width\s*:\s*(\d+(?:\.\d+)?)(px|em|rem)[^)]*\)/i', $css, $m, 0, $i)) {
                $result .= $css[$i];
                $i++;

                continue;
            }

            $minWidthPx = (float) $m[1] * ('px' === strtolower($m[2]) ? 1 : 16);
            $braceStart = strpos($css, '{', $i);

            if (false === $braceStart) {
                $result .= substr($css, $i);

                break;
            }

            $depth = 0;

            for ($j = $braceStart; $j < $len; $j++) {
                if ('{' === $css[$j]) {
                    $depth++;
                } elseif ('}' === $css[$j]) {
                    $depth--;

                    if (0 === $depth) {
                        break;
                    }
                }
            }

            if ($minWidthPx >= 768) {
                $i = $j + 1;

                continue;
            }

            $result .= substr($css, $i, $j - $i + 1);
            $i = $j + 1;
        }

        return $result;
    }
}
