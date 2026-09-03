<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Portfolio;
use App\Models\SiteSetting;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_portfolios' => Portfolio::count(),
            'featured_portfolios' => Portfolio::where('is_featured', true)->count(),
            'total_settings' => SiteSetting::count(),
            'total_users' => User::count(),
        ];

        $recent_portfolios = Portfolio::latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recent_portfolios'));
    }
}
