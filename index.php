<?php
/**
 * Front controller — every request that is not a real file ends up here
 * (.htaccess on Apache, router.php on the PHP dev server).
 *
 *   /                         -> redirect to /az/
 *   /haqqimizda               -> redirect to /az/haqqimizda
 *   /{lang}/{route}           -> pages/{ROUTES[route]}.php   (see includes/config.php)
 *   /{lang}/mehsullar/{slug}  -> {lang}/mehsullar/{slug}.php if it exists, otherwise
 *                                pages/product.php (empty page built from the catalog).
 *                                Only slugs in includes/data/products.php are routed.
 *   anything else             -> 404.php
 *
 * Pages are required at global scope so they share $lang, $route, $page.
 */
require_once __DIR__ . '/includes/init.php';

// A missing file (/favicon.ico, /old.jpg …) gets a plain 404, not a redirect to a full page
if (preg_match('#\.(ico|png|jpe?g|gif|webp|svg|txt|xml|css|js|map|woff2?)$#i', $requestPath)) {
    http_response_code(404);
    header('Content-Type: text/plain; charset=utf-8');
    exit('Not found');
}

if (!$langInPath) {
    header('Location: ' . url($route), true, 301);
    exit;
}

$target = null;
if (array_key_exists($route, ROUTES)) {
    $target = ROOT . '/pages/' . ROUTES[$route] . '.php';
} elseif (preg_match('#^' . preg_quote(NAV['products'], '#') . '/([a-z0-9-]+)$#', $route, $m) && product($m[1])) {
    $productSlug = $m[1];
    $file = ROOT . "/{$lang}/" . NAV['products'] . "/{$productSlug}.php";
    $target = is_file($file) ? $file : ROOT . '/pages/product.php';
}

if ($target && is_file($target)) {
    require $target;
} else {
    require ROOT . '/404.php';
}
