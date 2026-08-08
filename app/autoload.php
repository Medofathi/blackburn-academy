<?php

declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| Blackburn Business Academy
|--------------------------------------------------------------------------
| PSR-4 Style Autoloader
|--------------------------------------------------------------------------
*/

spl_autoload_register(function ($class) {

    // Only load App namespace
    $prefix = 'App\\';

    if (strncmp($prefix, $class, strlen($prefix)) !== 0) {
        return;
    }

    // Remove namespace prefix
    $relativeClass = substr($class, strlen($prefix));

    // Convert namespace to directory
    $file = BASE_PATH . '/app/' .
            str_replace('\\', DIRECTORY_SEPARATOR, $relativeClass) .
            '.php';

    if (file_exists($file)) {
        require_once $file;
    }
});

/*
|--------------------------------------------------------------------------
| Global Constants
|--------------------------------------------------------------------------
*/

$config = require BASE_PATH . '/config/app.php';

define('APP_NAME',  $config['name'] ?? 'Blackburn Business Academy');

define('APP_URL',   $config['url'] ?? 'http://localhost/Blackburn-Business-Academy');

/*
|--------------------------------------------------------------------------
| BASE_URL
|--------------------------------------------------------------------------
| Alias for APP_URL — used throughout views and layouts.
| Defined here so every view has access without re-reading config.
|--------------------------------------------------------------------------
*/

define('BASE_URL',  APP_URL);

define('ASSET_URL', APP_URL . '/public/assets');

define('VIEW_PATH', BASE_PATH . '/app/Views');