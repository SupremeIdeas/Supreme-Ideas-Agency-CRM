# Native Form Builder — FluentForms-Compatible (owner request, 2026-12-14)

> Owner ask, verbatim: *"I want you to dig download and extract fluentform WordPress plugin and
> build all necessary features into our platform and if I upload the json file of form of fluent
> form, it should be compatible to work in our platform here please."* Scope confirmed via
> clarifying question: **full native builder + JSON import, original code** — study the free
> WordPress.org FluentForms plugin's real schema, never copy its PHP/JS source (it is GPL;
> studying the public export format is fine, lifting its implementation is not), write fresh
> Laravel/Livewire code that is compatible with a real FluentForms JSON export.

## Why FluentForms, and what "compatible" means here

FluentForms is a popular WordPress form builder. Its "Export Forms" feature produces a JSON file
that a site owner could want to bring into this CRM instead of rebuilding a form by hand.
"Compatible" means: a real FluentForms export JSON, dropped into our admin import tool, produces a
working form here with (at minimum) its field labels, types, placeholders, required-ness, and
submit-button text intact — not a pixel-identical FluentForms clone.

## The real schema (confirmed by reading the actual plugin source)

Downloaded `fluentform.latest-stable.zip` from wordpress.org (free/GPL version) into an isolated
scratchpad directory, extracted, and read directly — never copied source, only the data shapes:

- `database/Migrations/Forms.php` — the `fluentform_forms` table shape.
- `app/Services/Transfer/TransferService.php::exportForms()`/`importForms()` — the authoritative
  round-trip: what a real export file actually contains.
- `app/Models/Traits/PredefinedForms.php` — real example payloads ("Blank Form", "Contact Form
  Demo", "Login Form", "Conversational Form") used as ground truth for field shapes.

**Export file**: a JSON array of form objects (or `{"forms": [...]}`), each with `id`, `title`,
`status`, `appearance_settings`, `form_fields` (current key) or `form` (legacy key) — itself either
a JSON string or already-decoded `{"fields": [...], "submitButton": {...}}` — plus `has_payment`,
`type`, `conditions`, `created_by`, timestamps, and a `metas` array of
`{"meta_key": "...", "value": "...(JSON string)..."}` rows (`formSettings`, `notifications`,
`template_name`, `_primary_email_field` are the common keys).

**Field object**: `{"index", "element", "attributes": {"name", "placeholder", ...}, "settings":
{"label", "validation_rules", "conditional_logics", "advanced_options" (for select/checkbox/
radio), "help_message", ...}, "editor_options": {"title", "icon_class"}, "uniqElKey"}`. Composite
fields (`input_name`, `address`) carry a nested `"fields": {...}` map of sub-fields instead of flat
attributes.

**`submitButton`**: `{"uniqElKey", "element": "button", "attributes": {"type": "submit"},
"settings": {"button_ui": {"text": "..."}, ...}}`.

**Real `element` vocabulary** (grepped across the plugin): `input_text`, `input_email`,
`input_url`, `input_number`, `input_password`, `input_checkbox`, `input_radio`, `input_hidden`,
`input_date`, `select`, `textarea`, `input_name`, `address`, `button`, `section_break`,
`custom_html`, `ratings`, `range`, `net_promoter`, `gdpr_agreement`, `chained_select`,
`tabular_grid`, `repeater_field`, `form_step` (multi-step).

## What this build covers (Phase 1 — done, 2026-12-14)

- **Data model**: `crm_forms` (slug, title, status, type, `form_fields` JSON, `appearance_settings`
  JSON, `conditions` JSON, `has_payment`, `imported_from_fluentforms_id` for traceability,
  `created_by`), `crm_form_metas` (form_id, meta_key, value — mirrors FluentForms' own meta-row
  shape so `formSettings`/`notifications` round-trip losslessly even though we don't act on every
  key yet), `crm_form_submissions` (form_id, response JSON, ip_address, user_agent).
  `App\Models\Forms\Form`/`FormMeta`/`FormSubmission`.
- **`App\Services\Forms\FluentFormsImporter`**: parses a real export file (handles both the
  `form_fields`/legacy `form` key and the string-or-array `form_fields` payload), creates
  `Form` + `FormMeta` rows inside a DB transaction, sanitizes imported text (`strip_tags` — this is
  untrusted uploaded content), and reports which field types in the import aren't rendered yet
  (see below) rather than silently dropping them — the data stays in `form_fields` either way.
- **`App\Services\Forms\FormFieldCatalog`**: the deliberate subset of element types this build
  actually renders: `input_text`, `input_email`, `input_url`, `input_number`, `input_password`,
  `input_checkbox`, `input_radio`, `input_hidden`, `input_date`, `select`, `textarea`,
  `input_name`, `section_break`, `gdpr_agreement`. NOT yet supported: `address`, `ratings`,
  `range`, `net_promoter`, `chained_select`, `tabular_grid`, `repeater_field`, `form_step`
  (multi-step forms), file uploads, payment fields — see "Phase 2" below. An imported form using an
  unsupported type keeps it in `form_fields` (nothing is lost) and the public renderer shows an
  honest "field type not yet supported" placeholder instead of guessing at a render or silently
  dropping it, per this project's "no half-finished implementations" rule.
- **`App\Livewire\Forms\FormRenderer`** (public, `/forms/{slug}`): renders a published form's
  supported fields, builds validation rules from each field's `validation_rules.required` plus its
  element type (email/url/numeric), writes a `FormSubmission` on submit, and shows the
  `formSettings.confirmation.messageToShow` meta if present (falls back to a generic thank-you).
- **`App\Livewire\Admin\FormsManager`** (`/{adminPath}/forms`): JSON-upload import with a visible
  per-form report (imported title + any unsupported field types + any skipped entries); create a
  blank form; a basic add/edit-label/toggle-required/remove/reorder field builder (**not** a
  drag-and-drop canvas — deliberately deferred, see Phase 2); publish/unpublish; delete; an inline
  "latest submissions" panel per form.
- Admin nav entry under "More Apps" (same group as Portfolio/Agency Content/Agency Navigation/
  Agency Services), icon `clipboard-check`.

## Phase 2 (not started) — full field-type parity + real builder UX

- A real drag-and-drop canvas (left palette, center canvas, right settings panel) instead of the
  current add/edit/remove/reorder list.
- The remaining field types: `address`, `ratings`, `range`, `net_promoter`, `chained_select`,
  `tabular_grid`, `repeater_field`, multi-step (`form_step`) forms, file-upload fields.
- Conditional logic UI (`conditional_logics` is already preserved in imported `form_fields`, just
  not evaluated yet).
- Email notification sending, wired through `notifications` meta (currently imported/stored but not
  acted on — no notification is sent on submit yet).
- A payment field (`has_payment`) — this is a money path, so it must go through this project's
  existing `PlatformEarningsService`/wallet rules, not a bespoke payment flow.

## Phase 3 (not started) — submissions management

- A dedicated submissions list/detail screen (the current admin panel's inline list is a minimal
  "does it work" view, capped at 50 rows, no filtering/search).
- CSV export of a form's submissions.

## Licensing note

Only the free, GPL-licensed WordPress.org build of FluentForms was downloaded and read (never the
commercial Pro version). No FluentForms PHP, JS, or markup was copied into this codebase — every
file under `app/Services/Forms/`, `app/Models/Forms/`, `app/Livewire/Forms/`,
`app/Livewire/Admin/FormsManager.php` is original code written against the studied JSON schema.
