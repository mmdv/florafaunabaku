<?php
/**
 * Product detail page body — shared by every product.
 * Usage (inside <main>): partial('product', ['product' => $product]);
 *
 * Each section renders only when its data exists, so products with less
 * content (no pH table, no long text…) still look complete.
 * Text values may contain inline HTML such as <sub> or <strong>.
 * See az/mehsullar/venus-5-5-5me.php for the full data shape.
 */

$sections = array_filter([
    'ustunlukler' => !empty($product['benefits'])    ? t('product.nav_benefits')    : null,
    'terkib'      => !empty($product['composition']) ? t('product.nav_composition') : null,
    'tetbiq'      => !empty($product['application']) ? t('product.nav_application') : null,
    'haqqinda'    => !empty($product['about'])       ? t('product.nav_about')       : null,
]);

partial('product/hero', ['product' => $product, 'hasApplication' => isset($sections['tetbiq'])]);
?>

<?php if (count($sections) > 1): ?>
<div class="subnav" id="subnav">
  <nav class="container" aria-label="<?= h(t('product.sections')) ?>">
    <ul class="subnav__list">
<?php foreach ($sections as $anchor => $label): ?>
      <li><a href="#<?= $anchor ?>"><?= h($label) ?></a></li>
<?php endforeach; ?>
    </ul>
  </nav>
</div>
<?php endif; ?>

<?php
if (isset($sections['ustunlukler'])) partial('product/benefits', ['product' => $product]);
if (isset($sections['terkib']))      partial('product/composition', ['product' => $product]);
if (isset($sections['tetbiq']))      partial('product/application', ['product' => $product]);
if (isset($sections['haqqinda']))    partial('product/about', ['product' => $product]);
if (!empty($product['related']))     partial('product/related', ['slugs' => $product['related']]);
partial('cta-band', ['subject' => $product['name']]);
