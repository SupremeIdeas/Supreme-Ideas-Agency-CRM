<?php

namespace App\Support\Forms;

/**
 * Sanitizes rich-text/HTML content coming from an imported FluentForms
 * export (custom_html fields, terms_and_condition's tnc_html) before it is
 * ever rendered. This is admin-imported content, not anonymous public
 * input, but a real export can still carry <script>/<style> blocks, full
 * <html> document wrappers, and hotlinked external fonts/assets — none of
 * which belong in our own pages (this project's "no live hotlinks" rule,
 * and plain XSS hygiene for anything rendered with {!! !!}). Strips to a
 * safe structural subset (tags AND their attributes) and lets our own page
 * styling do the rest.
 */
class FormHtmlSanitizer
{
    private const ALLOWED_TAGS = '<p><br><strong><em><b><i><a><ul><ol><li><h1><h2><h3><h4><h5><span><div>';

    /** Allowed tag names other than <a>, whose attributes are always stripped. */
    private const PLAIN_TAGS = 'p|br|strong|em|b|i|ul|ol|li|h1|h2|h3|h4|h5|span|div';

    public static function sanitize(?string $html): string
    {
        if (!$html) {
            return '';
        }

        // Drop whole blocks that have no place in an embedded field (full HTML
        // documents, scripts, styles — these exports sometimes paste an entire
        // standalone page as one field's content).
        $html = preg_replace('#<script\b[^>]*>.*?</script>#is', '', $html) ?? $html;
        $html = preg_replace('#<style\b[^>]*>.*?</style>#is', '', $html) ?? $html;
        $html = preg_replace('#<head\b[^>]*>.*?</head>#is', '', $html) ?? $html;
        $html = preg_replace('#</?(?:html|body|!DOCTYPE)[^>]*>#i', '', $html) ?? $html;

        $html = strip_tags($html, self::ALLOWED_TAGS);

        // Rebuild every <a> with ONLY a validated href — discards onclick/style/
        // class/target-smuggling. Must run before the blanket attribute strip
        // below, which then only has non-<a> tags left to clean.
        $html = preg_replace_callback('#<a\s+[^>]*>#i', function ($m) {
            if (preg_match('#href\s*=\s*"([^"]*)"#i', $m[0], $href)
                && (preg_match('#^(https?:)?//#i', $href[1]) || str_starts_with($href[1], '/') || str_starts_with($href[1], '#'))) {
                return '<a href="'.e($href[1]).'" target="_blank" rel="noopener noreferrer">';
            }

            return '<a>';
        }, $html) ?? $html;

        // Strip every attribute from every other allowed tag (p, div, span, …) —
        // strip_tags keeps a tag's original attributes, it doesn't clean them.
        $html = preg_replace('#<(/?(?:'.self::PLAIN_TAGS.'))\b[^>]*>#i', '<$1>', $html) ?? $html;

        return trim($html);
    }
}
