<?php

use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Determine if the application is in maintenance mode...
if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

// Register the Composer autoloader...
require __DIR__.'/../vendor/autoload.php';

// Normalize SCRIPT_NAME and PHP_SELF when running through root rewrite (without /public/)
if (isset($_SERVER['REQUEST_URI'], $_SERVER['SCRIPT_NAME'])) {
    if (strpos($_SERVER['SCRIPT_NAME'], '/public/') !== false && strpos($_SERVER['REQUEST_URI'], '/public/') === false) {
        $_SERVER['SCRIPT_NAME'] = preg_replace('#/public/#', '/', $_SERVER['SCRIPT_NAME'], 1);
        if (isset($_SERVER['PHP_SELF'])) {
            $_SERVER['PHP_SELF'] = preg_replace('#/public/#', '/', $_SERVER['PHP_SELF'], 1);
        }
    }
}

// Fix Windows / XAMPP URL casing mismatch (e.g. /DoxaOs/ vs /DoxaOS/)
if (isset($_SERVER['REQUEST_URI'], $_SERVER['SCRIPT_NAME'])) {
    $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
    if ($scriptDir !== '' && $scriptDir !== '/' && $scriptDir !== '.') {
        $len = strlen($scriptDir);
        if (strncasecmp($_SERVER['REQUEST_URI'], $scriptDir, $len) === 0) {
            $_SERVER['REQUEST_URI'] = $scriptDir . substr($_SERVER['REQUEST_URI'], $len);
        }
    }
}


// Prevent XAMPP Apache mod_php environment variable leakage across different projects (e.g. kmflytaxi)
if (file_exists(__DIR__.'/../.env')) {
    $lines = file(__DIR__.'/../.env', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#') || !str_contains($line, '=')) {
            continue;
        }
        [$key, $val] = explode('=', $line, 2);
        $key = trim($key);
        $val = trim(trim($val), '"\'');
        putenv("{$key}={$val}");
        $_ENV[$key] = $val;
        $_SERVER[$key] = $val;
    }
}

// Bootstrap Laravel and handle the request...
(require_once __DIR__.'/../bootstrap/app.php')
    ->handleRequest(Request::capture());


