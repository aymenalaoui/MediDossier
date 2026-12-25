<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Determine if the application is in maintenance mode...
if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

// Register the Composer autoloader...
require __DIR__.'/../vendor/autoload.php';

// Compatibilité PHP 8.5+ / 8.6 : masquer les avertissements d'obsolescence émis par Laravel 12.
if (PHP_VERSION_ID >= 80500) {
    ini_set('display_errors', '0');
    set_error_handler(static fn () => true);
    class_exists(Illuminate\Session\DatabaseSessionHandler::class);
    restore_error_handler();
}

// Bootstrap Laravel and handle the request...
/** @var Application $app */
$app = require_once __DIR__.'/../bootstrap/app.php';

$app->handleRequest(Request::capture());
