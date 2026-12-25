<?php
/**
 * Router for PHP's built-in dev server — mirrors .htaccess:
 *   php -S localhost:8000 router.php
 */
$path = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/');

// Internal folders, hidden files and archives/scripts are never served directly
if (preg_match('#^/(includes|pages|storage|scripts)(/|$)|(^|/)\.(?!well-known/)|\.(zip|tar|gz|sh|md|log|bak|sql)$#i', $path)) {
    http_response_code(403);
    exit('Forbidden');
}

// sitemap.xml is generated
if ($path === '/sitemap.xml') {
    require __DIR__ . '/sitemap.php';
    return true;
}

// Real static files (CSS, JS, images) are served as-is
if ($path !== '/' && is_file(__DIR__ . $path) && !str_ends_with($path, '.php')) {
    return false;
}

// Everything else goes through the front controller
require __DIR__ . '/index.php';
