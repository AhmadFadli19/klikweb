<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Auto-invalidate stale route cache & config cache on deployment
$bootstrapCacheDir = __DIR__.'/../bootstrap/cache/';
$webRoutes = __DIR__.'/../routes/web.php';

if (file_exists($webRoutes) && is_dir($bootstrapCacheDir)) {
    $webMtime = filemtime($webRoutes);
    foreach (glob($bootstrapCacheDir . '*.php') as $cacheFile) {
        if (filemtime($cacheFile) < $webMtime) {
            @unlink($cacheFile);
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
