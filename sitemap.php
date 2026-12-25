<?php
/**
 * /sitemap.xml (mapped here by .htaccess and router.php).
 * Lists every page in ROUTES and every catalog product, for each enabled language.
 */
require_once __DIR__ . '/includes/init.php';

header('Content-Type: application/xml; charset=utf-8');

$paths = array_keys(ROUTES);
foreach (array_keys(products()) as $slug) {
    $paths[] = NAV['products'] . '/' . $slug;
}

echo '<?xml version="1.0" encoding="UTF-8"?>', "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">', "\n";
foreach (LANGUAGES as $code) {
    foreach ($paths as $path) {
        echo '  <url><loc>', h(SITE_URL . url($path, $code)), '</loc></url>', "\n";
    }
}
echo '</urlset>', "\n";
