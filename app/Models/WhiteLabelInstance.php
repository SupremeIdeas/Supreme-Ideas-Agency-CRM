<?php

namespace App\Models;

/**
 * @deprecated Renamed to LicensedInstance by Supreme Ideas CRM Phase 2 §4
 * (docs/blueprint/SupremeIdeasCRM_Phase2_LicenseAuthority.md) — the license
 * system this fork carried forward from NaaraSim now serves more than one
 * Product, and "white label" no longer describes what every row is. Kept as
 * a backward-compatible alias purely so none of the already-shipped
 * white-label batches (the 829-line WhiteLabelLicenseService, its
 * controller, its 8 notification classes, admin views) have to change this
 * phase. New code should reference LicensedInstance directly; this class
 * should not gain new behavior of its own.
 */
class WhiteLabelInstance extends LicensedInstance
{
    protected $table = 'licensed_instances';
}
