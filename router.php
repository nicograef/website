<?php

declare(strict_types=1);

/** Dev router for `php -S`: serves the same pages as the rewrite rules in public/.htaccess. */

$requestUri = $_SERVER['REQUEST_URI'] ?? '';
$path = explode('?', is_string($requestUri) ? $requestUri : '', 2)[0];

if (is_file(__DIR__ . '/public' . $path) && !str_ends_with($path, '.php')) {
    return false;
}

require __DIR__ . '/public/' . match ($path) {
    '/' => 'index.php',
    '/cv', '/cv/' => 'cv.php',
    default => '404.php',
};
