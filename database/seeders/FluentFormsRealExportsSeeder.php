<?php

namespace Database\Seeders;

use App\Models\Forms\Form;
use App\Services\Forms\FluentFormsImporter;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

/**
 * Imports the 4 real FluentForms exports the owner uploaded (owner request,
 * 2026-12-14/15: "Publish this forms and wire them well"). Keeps the actual
 * JSON files under database/seeders/data/forms/ so a fresh install (or a
 * redeployed environment, where the dev SQLite DB these were first imported
 * into is gitignored) reproduces the same 4 published forms without the
 * owner re-uploading them by hand. Dedupes on imported_from_fluentforms_id
 * so re-running `db:seed` never creates duplicate forms.
 */
class FluentFormsRealExportsSeeder extends Seeder
{
    public function run(): void
    {
        $importer = new FluentFormsImporter();

        foreach (File::glob(database_path('seeders/data/forms/*.json')) as $path) {
            $decoded = json_decode(File::get($path), true);
            $sourceId = $decoded[0]['id'] ?? null;

            if (is_numeric($sourceId) && Form::where('imported_from_fluentforms_id', (int) $sourceId)->exists()) {
                continue;
            }

            $importer->importFromJson(File::get($path));
        }
    }
}
