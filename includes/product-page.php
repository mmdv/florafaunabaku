<?php
/**
 * Renders a full product page from $product (set by the page file before requiring this).
 *
 * Anything not given in $product is filled from the catalog (includes/data/products.php):
 * name, title, grade, image, category tag, one-line description, related products.
 * While a product has no content sections yet, a "details coming soon" notice is shown.
 *
 *   $product = ['slug' => 'saturn-20-20-20me', …optional content…];
 *   require INC . '/product-page.php';
 */

$catalogItem = product($product['slug']) ?? [];
$categories = trans('products.categories');

$product += [
    'name'  => $catalogItem['name'] ?? $product['slug'],
    'title' => $catalogItem['title'] ?? null,
    'grade' => $catalogItem['grade'] ?? null,
    'image' => $catalogItem['image'] ?? null,
    'lead'  => isset($catalogItem['type']) ? h(product_type($catalogItem)) : null,
    'tags'  => isset($categories[$catalogItem['category'] ?? '']) ? [[$categories[$catalogItem['category']], 'green']] : [],
];

$hasContent = !empty($product['benefits']) || !empty($product['composition'])
           || !empty($product['application']) || !empty($product['about']);
if (!$hasContent && !isset($product['notice'])) {
    $product['notice'] = t('products.draft_notice');
}

// Related: up to 4 other products from the same category
if (!isset($product['related'])) {
    $same = array_filter(products(), fn ($p) => $p['slug'] !== $product['slug'] && $p['category'] === ($catalogItem['category'] ?? null));
    $product['related'] = array_slice(array_keys($same), 0, 4);
}

$page = [
    'id'          => 'products',
    'title'       => $product['name'] . (isset($catalogItem['type']) ? ' — ' . product_type($catalogItem) : ''),
    'description' => $product['description'] ?? (isset($catalogItem['type']) ? $product['name'] . ' — ' . product_type($catalogItem) . '.' : ''),
    'image'       => $product['image'],
    'css'         => ['product.css'],
    'js'          => ['product.js'],
    'breadcrumbs' => [
        ['label' => t('nav.products'), 'url' => url(NAV['products'])],
        ['label' => $product['name']],
    ],
    'jsonld' => [array_filter([
        '@type'       => 'Product',
        'name'        => $product['name'],
        'image'       => $product['image'] ? SITE_URL . BASE_URL . 'assets/img/' . $product['image'] : null,
        'description' => $product['lead'] ? strip_tags($product['lead']) : null,
        'brand'       => ['@type' => 'Brand', 'name' => SITE_NAME],
    ])],
];

require INC . '/head.php';
require INC . '/header.php';
?>
<main id="main">
<?php require INC . '/breadcrumbs.php'; ?>
<?php partial('product', ['product' => $product]); ?>
</main>
<?php require INC . '/footer.php'; ?>
