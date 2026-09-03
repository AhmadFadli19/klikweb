<?php

namespace App\Http\Controllers;

use App\Models\Portfolio;
use Illuminate\Http\Request;

class PortfolioFrontendController extends Controller
{
    /**
     * Display detailed portfolio page.
     */
    public function show($slug)
    {
        $portfolio = Portfolio::where('slug', $slug)->firstOrFail();
        $otherPortfolios = Portfolio::where('id', '!=', $portfolio->id)
            ->where('is_featured', true)
            ->take(3)
            ->get();

        return view('portfolio.show', compact('portfolio', 'otherPortfolios'));
    }
}
