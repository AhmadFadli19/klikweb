<?php

use App\Http\Controllers\Admin\AdminLoginController;
use App\Http\Controllers\Admin\AiKnowledgeController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PortfolioController;
use App\Http\Controllers\Admin\SiteSettingController;
use App\Http\Controllers\Admin\TeamMemberController;
use App\Http\Controllers\ChatbotController;
use App\Http\Controllers\PortfolioFrontendController;
use App\Http\Controllers\PublishedWebsiteController;
use App\Http\Controllers\TeamFrontendController;
use App\Http\Controllers\WebsiteBuilderController;
use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\HoldSelfService;
use App\Http\Middleware\LimitWebsiteDrafts;
use App\Models\Portfolio;
use App\Models\SiteSetting;
use App\Models\TeamMember;
use App\Services\ShowcaseCatalog;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Route;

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

    $portfolios = app(ShowcaseCatalog::class)->forHomepage($portfolios);

    $settings = SiteSetting::all()->pluck('value', 'key')->toArray();

    return view('welcome', compact('portfolios', 'settings'));
})->name('home');

Route::get('/buat-website', [WebsiteBuilderController::class, 'index'])->middleware(HoldSelfService::class)->name('builder.index');
Route::post('/api/published-sites', [PublishedWebsiteController::class, 'store'])
    ->middleware([HoldSelfService::class, 'throttle:10,1440', LimitWebsiteDrafts::class])->name('builder.publish');
Route::delete('/api/published-sites/{id}', [PublishedWebsiteController::class, 'destroy'])
    ->middleware('throttle:20,1')->where('id', '[0-9a-hjkmnp-tv-z]{26}')->name('builder.unpublish');
Route::get('/s/{id}', [PublishedWebsiteController::class, 'show'])
    ->where('id', '[0-9a-hjkmnp-tv-z]{26}')->name('published.show');
Route::post('/api/website-briefs/import', [WebsiteBuilderController::class, 'import'])
    ->middleware([HoldSelfService::class, LimitWebsiteDrafts::class])->name('builder.import');
Route::post('/api/website-drafts', [WebsiteBuilderController::class, 'store'])
    ->middleware([HoldSelfService::class, LimitWebsiteDrafts::class])->name('builder.store');
Route::post('/api/website-revisions', [WebsiteBuilderController::class, 'revise'])
    ->middleware([HoldSelfService::class, LimitWebsiteDrafts::class])->name('builder.revise');

Route::get('/portfolios', [PortfolioFrontendController::class, 'index'])->name('portfolio.index');
Route::get('/portofolio-all', [PortfolioFrontendController::class, 'index']);
Route::get('/portfolio/{slug}', [PortfolioFrontendController::class, 'show'])->name('portfolio.show');
Route::get('/team/{slug}', [TeamFrontendController::class, 'show'])->name('team.show');

Route::get('/api/portfolios/search', [PortfolioFrontendController::class, 'apiSearch'])->name('api.portfolios.search');

// AI Chatbot API Endpoints
Route::post('/api/chat', [ChatbotController::class, 'reply'])->middleware('throttle:20,1')->name('api.chat');

/*
|--------------------------------------------------------------------------
| Dynamic Sitemap.xml & Robots.txt for Google Search Console Sitelinks
|--------------------------------------------------------------------------
*/
Route::get('/sitemap.xml', function () {
    $portfolios = Portfolio::orderBy('updated_at', 'desc')->get();
    $teams = TeamMember::where('is_active', true)->get();
    $baseUrl = config('app.url', 'https://klikweb.blog');

    $xml = '<?xml version="1.0" encoding="UTF-8"?>';
    $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';

    // Main Homepage & Catalog Sitelinks
    $xml .= '<url><loc>'.$baseUrl.'</loc><changefreq>daily</changefreq><priority>1.0</priority></url>';
    $xml .= '<url><loc>'.$baseUrl.'/portfolios</loc><changefreq>daily</changefreq><priority>0.95</priority></url>';
    $xml .= '<url><loc>'.$baseUrl.'/#portfolio</loc><changefreq>daily</changefreq><priority>0.9</priority></url>';
    $xml .= '<url><loc>'.$baseUrl.'/#pricing</loc><changefreq>weekly</changefreq><priority>0.85</priority></url>';
    $xml .= '<url><loc>'.$baseUrl.'/#process</loc><changefreq>weekly</changefreq><priority>0.8</priority></url>';
    $xml .= '<url><loc>'.$baseUrl.'/#solutions</loc><changefreq>weekly</changefreq><priority>0.8</priority></url>';
    $xml .= '<url><loc>'.$baseUrl.'/#faq</loc><changefreq>weekly</changefreq><priority>0.8</priority></url>';
    if (config('website-builder.self_service_enabled')) {
        $xml .= '<url><loc>'.$baseUrl.'/buat-website</loc><changefreq>weekly</changefreq><priority>0.9</priority></url>';
    }

    // Portfolio Sub-pages
    foreach ($portfolios as $p) {
        $xml .= '<url>';
        $xml .= '<loc>'.$baseUrl.'/portfolio/'.e($p->slug).'</loc>';
        $xml .= '<lastmod>'.$p->updated_at->format('Y-m-d').'</lastmod>';
        $xml .= '<changefreq>weekly</changefreq>';
        $xml .= '<priority>0.85</priority>';
        $xml .= '</url>';
    }

    // Team Member Sub-pages
    foreach ($teams as $t) {
        $xml .= '<url>';
        $xml .= '<loc>'.$baseUrl.'/team/'.e($t->slug).'</loc>';
        $xml .= '<lastmod>'.$t->updated_at->format('Y-m-d').'</lastmod>';
        $xml .= '<changefreq>weekly</changefreq>';
        $xml .= '<priority>0.8</priority>';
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
    $content .= 'Sitemap: '.$baseUrl."/sitemap.xml\n";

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
    Route::middleware([AdminMiddleware::class])->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/dashboard', [DashboardController::class, 'index']);

        // Portfolio CRUD
        Route::resource('portfolios', PortfolioController::class);

        // Team Members CRUD (Explicit Routes & Aliases)
        Route::get('/teams', [TeamMemberController::class, 'index'])->name('teams.index');
        Route::get('/teams/create', [TeamMemberController::class, 'create'])->name('teams.create');
        Route::post('/teams', [TeamMemberController::class, 'store'])->name('teams.store');
        Route::get('/teams/{team}/edit', [TeamMemberController::class, 'edit'])->name('teams.edit');
        Route::put('/teams/{team}', [TeamMemberController::class, 'update'])->name('teams.update');
        Route::delete('/teams/{team}', [TeamMemberController::class, 'destroy'])->name('teams.destroy');

        // Aliases for /admin/team (Singular version fallback)
        Route::get('/team', [TeamMemberController::class, 'index']);
        Route::get('/team/create', [TeamMemberController::class, 'create']);
        Route::post('/team', [TeamMemberController::class, 'store']);
        Route::get('/team/{team}/edit', [TeamMemberController::class, 'edit']);
        Route::put('/team/{team}', [TeamMemberController::class, 'update']);
        Route::delete('/team/{team}', [TeamMemberController::class, 'destroy']);

        // AI Knowledge Base CMS & Excel Import
        Route::get('/ai-knowledge', [AiKnowledgeController::class, 'index'])->name('ai-knowledge.index');
        Route::get('/ai-knowledge/create', [AiKnowledgeController::class, 'create'])->name('ai-knowledge.create');
        Route::post('/ai-knowledge', [AiKnowledgeController::class, 'store'])->name('ai-knowledge.store');
        Route::get('/ai-knowledge/import', [AiKnowledgeController::class, 'importForm'])->name('ai-knowledge.import-form');
        Route::post('/ai-knowledge/import', [AiKnowledgeController::class, 'import'])->name('ai-knowledge.import');
        Route::get('/ai-knowledge/{aiKnowledge}/edit', [AiKnowledgeController::class, 'edit'])->name('ai-knowledge.edit');
        Route::put('/ai-knowledge/{aiKnowledge}', [AiKnowledgeController::class, 'update'])->name('ai-knowledge.update');
        Route::delete('/ai-knowledge/{aiKnowledge}', [AiKnowledgeController::class, 'destroy'])->name('ai-knowledge.destroy');

        // Aliases for ai_knowledge
        Route::get('/ai_knowledge', [AiKnowledgeController::class, 'index']);
        Route::get('/ai_knowledge/create', [AiKnowledgeController::class, 'create']);
        Route::post('/ai_knowledge', [AiKnowledgeController::class, 'store']);

        // Site Settings CMS
        Route::get('/settings', [SiteSettingController::class, 'index'])->name('settings.index');
        Route::post('/settings', [SiteSettingController::class, 'update'])->name('settings.update');
    });
});
