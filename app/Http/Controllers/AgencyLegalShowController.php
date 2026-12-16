<?php

namespace App\Http\Controllers;

use App\Models\AgencyLegalPage;

class AgencyLegalShowController extends Controller
{
    public function __invoke(string $slug)
    {
        $page = AgencyLegalPage::published()->where('slug', $slug)->firstOrFail();

        return view('agency.legal-show', [
            'page' => $page,
            'index' => AgencyLegalPage::published()->ordered()->get(['slug', 'title_line_1', 'title_line_2']),
        ]);
    }
}
