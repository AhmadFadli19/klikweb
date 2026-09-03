<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Auto-create .env from .env.example if missing on Hostinger server
$envPath = __DIR__.'/../.env';
$envExamplePath = __DIR__.'/../.env.example';
if (!file_exists($envPath) && file_exists($envExamplePath)) {
    @copy($envExamplePath, $envPath);
}

// Auto-invalidate ONLY stale route cache files (NEVER touch config.php or database credentials)
$bootstrapCacheDir = __DIR__.'/../bootstrap/cache/';
$webRoutes = __DIR__.'/../routes/web.php';

if (file_exists($webRoutes) && is_dir($bootstrapCacheDir)) {
    $webMtime = filemtime($webRoutes);
    foreach (['routes-v7.php', 'routes.php'] as $routeCacheFileName) {
        $routeCacheFile = $bootstrapCacheDir . $routeCacheFileName;
        if (file_exists($routeCacheFile) && filemtime($routeCacheFile) < $webMtime) {
            @unlink($routeCacheFile);
        }
    }
}

// Determine if the application is in maintenance mode...
if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

// Register the Composer autoloader...
require __DIR__.'/../vendor/autoload.php';

// Bootstrap Laravel and handle the request...
/** @var Application $app */
$app = require_once __DIR__.'/../bootstrap/app.php';

$app->handleRequest(Request::capture());
