<?php
/** Products catalog. Data: includes/data/products.php · texts: includes/lang/{lang}/products.php */
$catalogItems = products();
$categories = trans('products.categories');
$counts = array_count_values(array_column($catalogItems, 'category'));

$page = [
    'id'          => 'products',
    'title'       => t('products.title'),
    'description' => t('products.description'),
    'css'         => ['pages.css'],
    'js'          => ['products.js'],
    'breadcrumbs' => [['label' => t('nav.products')]],
    'jsonld'      => [[
        '@type' => 'ItemList',
        'itemListElement' => array_values(array_map(fn ($p, $i) => [
            '@type' => 'ListItem', 'position' => $i + 1, 'name' => $p['name'], 'url' => SITE_URL . product_url($p['slug']),
        ], $catalogItems, array_keys(array_values($catalogItems)))),
    ]],
];

require INC . '/head.php';
require INC . '/header.php';
?>
<main id="main">
<?php require INC . '/breadcrumbs.php'; ?>
<?php partial('page-hero', ['eyebrow' => t('products.eyebrow'), 'title' => t('products.heading'), 'lead' => t('products.lead')]); ?>

  <section class="catalog container" aria-label="<?= h(t('products.title')) ?>">
    <div class="catalog__tools">
      <label class="search">
        <?= icon('search') ?>
        <span class="visually-hidden"><?= h(t('products.search_label')) ?></span>
        <input type="search" id="catalog-search" placeholder="<?= h(t('products.search_ph')) ?>" autocomplete="off">
      </label>
      <div class="filters" role="group" aria-label="<?= h(t('products.filter_label')) ?>">
        <button type="button" class="filter is-active" data-filter="all" aria-pressed="true"><?= h(t('products.all')) ?> <span class="filter__count"><?= count($catalogItems) ?></span></button>
<?php foreach ($categories as $key => $label): if (empty($counts[$key])) continue; ?>
        <button type="button" class="filter" data-filter="<?= h($key) ?>" aria-pressed="false"><?= h($label) ?> <span class="filter__count"><?= $counts[$key] ?></span></button>
<?php endforeach; ?>
      </div>
      <p class="catalog__count" id="catalog-count" aria-live="polite" data-template="<?= h(t('products.count')) ?>"><?= h(sprintf(t('products.count'), count($catalogItems))) ?></p>
    </div>

    <ul class="catalog__grid" id="catalog-grid">
<?php foreach ($catalogItems as $p): ?>
      <li class="pcat" data-category="<?= h($p['category']) ?>" data-search="<?= h($p['name'] . ' ' . product_type($p)) ?>">
        <a class="pcat__link" href="<?= product_url($p['slug']) ?>">
          <span class="pcat__img">
<?php if ($p['image']): ?>
            <img src="<?= asset('img/' . $p['image']) ?>" alt="" loading="lazy" width="600" height="600">
<?php else: ?>
            <span class="pcat__placeholder"><?= icon('sprout') ?></span>
<?php endif; ?>
          </span>
          <span class="pcat__body">
            <span class="pcat__cat"><?= h($categories[$p['category']] ?? '') ?></span>
            <span class="pcat__name"><?= h($p['name']) ?></span>
            <span class="pcat__type"><?= h(product_type($p)) ?></span>
            <span class="pcat__cta"><?= h(t('products.details')) ?><?= icon('arrow') ?></span>
          </span>
        </a>
      </li>
<?php endforeach; ?>
    </ul>

    <div class="catalog__empty" id="catalog-empty" hidden>
      <?= icon('search') ?>
      <p><?= h(t('products.empty')) ?></p>
      <button type="button" class="btn btn--ghost btn--sm" id="catalog-reset"><?= h(t('products.reset')) ?></button>
    </div>
  </section>

<?php partial('cta-band'); ?>
</main>
<?php require INC . '/footer.php'; ?>
