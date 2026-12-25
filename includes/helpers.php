<?php
/** Template helpers (loaded once by init.php). */

function h(?string $s): string
{
    return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
}

/** Translated value at a dot path (string, or array for lists). */
function trans(string $key): mixed
{
    global $STRINGS;
    $value = $STRINGS;
    foreach (explode('.', $key) as $part) {
        if (!is_array($value) || !array_key_exists($part, $value)) {
            return null;
        }
        $value = $value[$part];
    }
    return $value;
}

/** Translated string; falls back to the key so missing strings are visible. */
function t(string $key): string
{
    $value = trans($key);
    return is_string($value) ? $value : $key;
}

function url(string $path = '', ?string $forLang = null): string
{
    global $lang;
    $path = trim($path, '/');
    return BASE_URL . ($forLang ?? $lang) . '/' . $path;
}

function lang_url(string $code): string
{
    global $route;
    return url($route, $code);
}

/**
 * Versioned asset URL: assets/css/base.css?v=<content hash>.
 * The hash comes from the file's bytes, not its modified time, so it changes
 * only when the file does — a git redeploy that touches every file keeps
 * browser caches of unchanged CSS/JS/images valid.
 */
function asset(string $path): string
{
    static $versions = [];
    if (!array_key_exists($path, $versions)) {
        $file = ROOT . '/assets/' . $path;
        $versions[$path] = is_file($file) ? '?v=' . substr(md5_file($file), 0, 10) : '';
    }
    return BASE_URL . 'assets/' . $path . $versions[$path];
}

/** All catalog products (slug => data). Images missing on disk become null → placeholder. */
function products(): array
{
    static $catalog = null;
    if ($catalog === null) {
        $catalog = require INC . '/data/products.php';
        foreach ($catalog as $slug => &$p) {
            $p['slug'] = $slug;
            if (!empty($p['image']) && !is_file(ROOT . '/assets/img/' . $p['image'])) {
                $p['image'] = null;
            }
        }
        unset($p);
    }
    return $catalog;
}

function product(string $slug): ?array
{
    return products()[$slug] ?? null;
}

/** One-line product description in the current language. */
function product_type(array $p): string
{
    global $lang;
    return $p['type'][$lang] ?? $p['type'][DEFAULT_LANG] ?? '';
}

function product_url(string $slug): string
{
    return url('mehsullar/' . $slug);
}

/** Render a partial with its own variables: partial('product/hero', ['product' => $p]) */
function partial(string $name, array $vars = []): void
{
    global $lang, $route, $page;
    extract($vars, EXTR_SKIP);
    require INC . '/partials/' . $name . '.php';
}
