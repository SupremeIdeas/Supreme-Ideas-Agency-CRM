<?php

namespace App\Http\Controllers;

use App\Models\Portfolio;

class PortfolioShowController extends Controller
{
    public function __invoke(string $slug)
    {
        $portfolio = Portfolio::published()->where('slug', $slug)->firstOrFail();

        $ordered = Portfolio::published()->ordered()->get();
        $index = $ordered->search(fn ($p) => $p->id === $portfolio->id);
        $next = $index !== false ? $ordered->get(($index + 1) % $ordered->count()) : null;
        $prev = $index !== false ? $ordered->get(($index - 1 + $ordered->count()) % $ordered->count()) : null;

        return view('agency.portfolio-show', [
            'portfolio' => $portfolio,
            'next' => $next && $next->id !== $portfolio->id ? $next : null,
            'prev' => $prev && $prev->id !== $portfolio->id ? $prev : null,
        ]);
    }
}
