<?php

use App\Http\Controllers\Admin\AdminLoginController;
use App\Http\Controllers\Admin\AiKnowledgeController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PortfolioController;
use App\Http\Controllers\Admin\SiteSettingController;
use App\Http\Controllers\ChatbotController;
use App\Http\Controllers\PortfolioFrontendController;
use App\Models\Portfolio;
use App\Models\SiteSetting;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Response;

/*
|--------------------------------------------------------------------------
| Public Frontend Routes
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    $portfolios = Portfolio::where('is_featured', true)
        ->orderBy('order', 'asc')
        ->orderBy('created_at', 'desc')
        ->get();

    $settings = SiteSetting::all()->pluck('value', 'key')->toArray();

    return view('welcome', compact('portfolios', 'settings'));
})->name('home');

Route::get('/portfolio/{slug}', [PortfolioFrontendController::class, 'show'])->name('portfolio.show');

// AI Chatbot API Endpoints (Support with and without trailing slash)
Route::post('/api/chat', [ChatbotController::class, 'reply'])->name('api.chat');
Route::post('/api/chat/', [ChatbotController::class, 'reply']);

/*
|--------------------------------------------------------------------------
| Dynamic Sitemap.xml & Robots.txt for Google Search Console Sitelinks
|--------------------------------------------------------------------------
*/
Route::get('/sitemap.xml', function () {
    $portfolios = Portfolio::orderBy('updated_at', 'desc')->get();
    $baseUrl = config('app.url', 'https://klikweb.blog');

    $xml = '<?xml version="1.0" encoding="UTF-8"?>';
    $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';

    // Main Homepage Sitelinks
    $xml .= '<url><loc>' . $baseUrl . '</loc><changefreq>daily</changefreq><priority>1.0</priority></url>';
    $xml .= '<url><loc>' . $baseUrl . '/#about</loc><changefreq>weekly</changefreq><priority>0.8</priority></url>';
    $xml .= '<url><loc>' . $baseUrl . '/#portfolio</loc><changefreq>daily</changefreq><priority>0.9</priority></url>';
    $xml .= '<url><loc>' . $baseUrl . '/#services</loc><changefreq>weekly</changefreq><priority>0.8</priority></url>';
    $xml .= '<url><loc>' . $baseUrl . '/#pricing</loc><changefreq>weekly</changefreq><priority>0.8</priority></url>';
    $xml .= '<url><loc>' . $baseUrl . '/#contact</loc><changefreq>monthly</changefreq><priority>0.7</priority></url>';

    // Portfolio Sub-pages
    foreach ($portfolios as $p) {
        $xml .= '<url>';
        $xml .= '<loc>' . $baseUrl . '/portfolio/' . e($p->slug) . '</loc>';
        $xml .= '<lastmod>' . $p->updated_at->format('Y-m-d') . '</lastmod>';
        $xml .= '<changefreq>weekly</changefreq>';
        $xml .= '<priority>0.85</priority>';
        $xml .= '</url>';
    }

    $xml .= '</urlset>';

    return Response::make($xml, 200, ['Content-Type' => 'text/xml']);
});

Route::get('/robots.txt', function () {
    $baseUrl = config('app.url', 'https://klikweb.blog');
    $content = "User-agent: *\n";
    $content .= "Allow: /\n";
    $content .= "Disallow: /admin/\n\n";
    $content .= "Sitemap: " . $baseUrl . "/sitemap.xml\n";

    return Response::make($content, 200, ['Content-Type' => 'text/plain']);
});

/*
|--------------------------------------------------------------------------
| Admin Auth Routes
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminLoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AdminLoginController::class, 'login'])->name('login.submit');
    Route::post('/logout', [AdminLoginController::class, 'logout'])->name('logout');

    /*
    | Protected Admin Routes (Requires Admin Middleware)
    */
    Route::middleware([\App\Http\Middleware\AdminMiddleware::class])->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/dashboard', [DashboardController::class, 'index']);

        // Portfolio CRUD
        Route::resource('portfolios', PortfolioController::class);

        // AI Knowledge Base CMS & Excel Import (Hyphenated and Underscore URL Aliases)
        Route::get('/ai-knowledge', [AiKnowledgeController::class, 'index'])->name('ai-knowledge.index');
        Route::get('/ai-knowledge/create', [AiKnowledgeController::class, 'create'])->name('ai-knowledge.create');
        Route::post('/ai-knowledge', [AiKnowledgeController::class, 'store'])->name('ai-knowledge.store');
        Route::get('/ai-knowledge/import', [AiKnowledgeController::class, 'importForm'])->name('ai-knowledge.import-form');
        Route::post('/ai-knowledge/import', [AiKnowledgeController::class, 'import'])->name('ai-knowledge.import');
        Route::get('/ai-knowledge/{aiKnowledge}/edit', [AiKnowledgeController::class, 'edit'])->name('ai-knowledge.edit');
        Route::put('/ai-knowledge/{aiKnowledge}', [AiKnowledgeController::class, 'update'])->name('ai-knowledge.update');
        Route::delete('/ai-knowledge/{aiKnowledge}', [AiKnowledgeController::class, 'destroy'])->name('ai-knowledge.destroy');

        // Aliases for ai_knowledge (Underscore version fallback)
        Route::get('/ai_knowledge', [AiKnowledgeController::class, 'index']);
        Route::get('/ai_knowledge/create', [AiKnowledgeController::class, 'create']);
        Route::post('/ai_knowledge', [AiKnowledgeController::class, 'store']);
        Route::get('/ai_knowledge/import', [AiKnowledgeController::class, 'importForm']);
        Route::post('/ai_knowledge/import', [AiKnowledgeController::class, 'import']);
        Route::get('/ai_knowledge/{aiKnowledge}/edit', [AiKnowledgeController::class, 'edit']);
        Route::put('/ai_knowledge/{aiKnowledge}', [AiKnowledgeController::class, 'update']);
        Route::delete('/ai_knowledge/{aiKnowledge}', [AiKnowledgeController::class, 'destroy']);

        // Site Settings CMS
        Route::get('/settings', [SiteSettingController::class, 'index'])->name('settings.index');
        Route::post('/settings', [SiteSettingController::class, 'update'])->name('settings.update');
    });
});
