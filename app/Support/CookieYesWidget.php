<?php

namespace App\Support;

/**
 * Real, live CookieYes consent banner for the public agency site (owner's own
 * production client-data id, confirmed via its script tags on
 * www.supremeideas.agency). Unlike ConvaiWidget/Trustpilot, this has no admin
 * on/off toggle — it's a compliance banner, always on for agency pages, not a
 * marketing integration an admin would want to disable. Kept as its own small
 * class (not inlined in SecurityHeaders) only so the CSP-widening origin and
 * the embed script URL share one source of truth.
 */
class CookieYesWidget
{
    public const CLIENT_DATA_ID = 'f237bef88a326ea2e5491fc6e3da8342';

    public const SCRIPT_URL = 'https://cdn-cookieyes.com/client_data/'.self::CLIENT_DATA_ID.'/script.js';

    /** CookieYes origins the embed needs, added to the CSP unconditionally. */
    public const CSP = [
        'script-src' => ['https://cdn-cookieyes.com'],
        'connect-src' => ['https://cdn-cookieyes.com', 'https://log.cookieyes.com'],
    ];
}
