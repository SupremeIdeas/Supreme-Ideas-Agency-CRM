<?php

namespace App\Console\Commands;

use App\Models\Product;
use App\Support\MediaStorage;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Console\Command;

/**
 * Supreme Ideas CRM Phase 6 §4 — generates (or regenerates) the one static
 * "Getting Started" document every purchaser of a product receives, whether
 * their license was Cohurt-funded or bought directly. One PDF per product,
 * never per licensed instance — safe to re-run after editing the Blade view.
 */
class GenerateGettingStartedPdf extends Command
{
    protected $signature = 'products:generate-getting-started-pdf {product? : A product key; omit to regenerate for every product}';

    protected $description = 'Generate the getting-started PDF for one or every product and store its path';

    public function handle(): int
    {
        $products = $this->argument('product')
            ? Product::where('key', $this->argument('product'))->get()
            : Product::all();

        if ($products->isEmpty()) {
            $this->error('No matching product found.');

            return self::FAILURE;
        }

        foreach ($products as $product) {
            $pdf = Pdf::loadView('pdf.getting-started', ['product' => $product]);
            $url = MediaStorage::storePublicBytes($pdf->output(), 'pdf', 'getting-started');
            $product->forceFill(['getting_started_pdf_path' => $url])->save();
            $this->info("{$product->key}: {$url}");
        }

        return self::SUCCESS;
    }
}
