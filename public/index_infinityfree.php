<?php

use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// ┌─────────────────────────────────────────────────────────┐
// │  InfinityFree Deployment Entry Point                    │
// │  Laravel root: /htdocs/mahmoud/                        │
// │  Webroot:      /htdocs/  (this file lives here)        │
// └─────────────────────────────────────────────────────────┘

$laravelRoot = __DIR__ . '/mahmoud';

// Maintenance mode check
if (file_exists($maintenance = $laravelRoot . '/storage/framework/maintenance.php')) {
    require $maintenance;
}

// Composer autoloader
require $laravelRoot . '/vendor/autoload.php';

// Bootstrap Laravel and handle the request
(require_once $laravelRoot . '/bootstrap/app.php')
    ->handleRequest(Request::capture());
