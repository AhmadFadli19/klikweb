<?php

namespace App\Http\Controllers;

use App\Models\Portfolio;
use Illuminate\Http\Request;

class PortfolioFrontendController extends Controller
{
    /**
     * Display full portfolio catalog page with instant search & filter.
     */
    public function index(Request $request)
    {
        $query = Portfolio::query()->orderBy('order', 'asc')->orderBy('created_at', 'desc');

        if ($request->filled('category')) {
            $cat = trim($request->category);
            $query->where('category', 'LIKE', "%{$cat}%");
        }

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function($q) use ($search) {
                $q->where('title', 'LIKE', "%{$search}%")
                  ->orWhere('category', 'LIKE', "%{$search}%")
                  ->orWhere('short_description', 'LIKE', "%{$search}%")
                  ->orWhere('description', 'LIKE', "%{$search}%")
                  ->orWhere('client_name', 'LIKE', "%{$search}%")
                  ->orWhere('technologies', 'LIKE', "%{$search}%");
            });
        }

        $portfolios = $query->paginate(9)->withQueryString();
        
        $rawCategories = Portfolio::select('category')->distinct()->pluck('category');
        $categories = $rawCategories
            ->map(function($cat) {
                return trim($cat);
            })
            ->filter(function($cat) {
                return !empty($cat) && strlen($cat) > 1 && !in_array(strtolower($cat), ['c', 'company profiless', 'company profiled']);
            })
            ->unique()
            ->values();

        return view('portfolio.index', compact('portfolios', 'categories'));
    }

    /**
     * API JSON Live Autocomplete Search Endpoint.
     */
    public function apiSearch(Request $request)
    {
        $query = trim($request->get('q', ''));
        if (strlen($query) < 2) {
            return response()->json([]);
        }

        $results = Portfolio::query()
            ->where(function($q) use ($query) {
                $q->where('title', 'LIKE', "%{$query}%")
                  ->orWhere('category', 'LIKE', "%{$query}%")
                  ->orWhere('technologies', 'LIKE', "%{$query}%")
                  ->orWhere('client_name', 'LIKE', "%{$query}%");
            })
            ->orderBy('order', 'asc')
            ->take(6)
            ->get();

        return response()->json($results->map(function($item) {
            return [
                'id' => $item->id,
                'title' => $item->title,
                'slug' => $item->slug,
                'category' => $item->category,
                'image_url' => $item->image_url,
                'url' => route('portfolio.show', $item->slug),
            ];
        }));
    }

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
