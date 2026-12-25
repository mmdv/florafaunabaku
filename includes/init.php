<?php
/**
 * Bootstrap — loaded by the front controller (index.php) for every request;
 * page files may also require it (it only runs once).
 *
 * Provides: config constants, the current language ($lang), the current
 * route without its language prefix ($route), and helpers:
 *   t('nav.home')          translated UI string
 *   url('mehsullar')       link inside the current language  -> /az/mehsullar
 *   lang_url('en')         same page in another language     -> /en/mehsullar/...
 *   asset('css/base.css')  versioned asset URL
 *   icon('phone')          inline SVG
 *   h($s)                  HTML-escape
 *   product('sakura')      catalog entry
 *   trans('about.values')  translated array (lists)
 *   partial('cta-band')    render includes/partials/cta-band.php
 */

declare(strict_types=1);

// Safe to require more than once (front controller + page files)
if (defined('INC')) {
    return;
}

const INC = __DIR__;
const ROOT = __DIR__ . '/..';

// Show PHP errors only on the local dev server; on the live site they go to the error log
$isLocal = in_array(strtolower(preg_replace('/:\d+$/', '', $_SERVER['HTTP_HOST'] ?? '')), ['localhost', '127.0.0.1', '[::1]'], true);
ini_set('display_errors', $isLocal ? '1' : '0');
ini_set('log_errors', '1');
error_reporting(E_ALL);

require_once INC . '/config.php';
require_once INC . '/icons.php';
require_once INC . '/helpers.php';

// ---------- Language + route from the request path ----------
$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$relative = trim(substr($requestPath, strlen(BASE_URL)), '/');
$relative = preg_replace('/\.php$/', '', $relative);
$segments = $relative === '' ? [] : explode('/', $relative);

$lang = DEFAULT_LANG;
$langInPath = $segments && in_array($segments[0], LANGUAGES, true);
if ($langInPath) {
    $lang = array_shift($segments);
} elseif ($segments && in_array($segments[0], KNOWN_LANGUAGES, true)) {
    array_shift($segments); // disabled language (e.g. /en/...) → index.php redirects to /az/...
}
$route = preg_replace('#(^|/)index$#', '', implode('/', $segments));

// UI strings: lang/{lang}.php + one file per page in lang/{lang}/ (key = file name)
$STRINGS = require INC . "/lang/{$lang}.php";
foreach (glob(INC . "/lang/{$lang}/*.php") ?: [] as $file) {
    $STRINGS[basename($file, '.php')] = require $file;
}
