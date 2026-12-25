<?php
/**
 * Fallback for catalog products that have no page file in this language yet
 * (e.g. /en/mehsullar/saturn-20-20-20me). Shows name, image and type from the catalog.
 * $productSlug is set by index.php.
 */
$product = ['slug' => $productSlug];
require INC . '/product-page.php';
