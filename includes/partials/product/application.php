<?php
/**
 * Application guide with crop search and group filters.
 * $product['application'] = [
 *   'intro'  => string (HTML),
 *   'groups' => [[ 'id' => 'fruit', 'filter' => short label, 'title' => …, 'icon' => …,
 *                  'crops' => [...], 'dose' => …, 'count' => …, 'how' => …, 'methods' => [...] ], …],
 *   (instead of 'dose'/'count' a group may give 'stats' => [[label, value], …];
 *    groups sharing an 'id' share one filter button)
 * ]
 */
$a = $product['application'];
// One filter button per group id (several cards may share an id, e.g. all fruit rows)
$filterGroups = [];
foreach ($a['groups'] as $g) {
    $filterGroups[$g['id']] ??= $g['filter'] ?? $g['title'];
}
$showFilters = count($a['groups']) > 1;
?>
<section class="section" id="tetbiq" aria-labelledby="application-title">
  <div class="container">
    <header class="section__head">
      <span class="eyebrow"><?= h(t('product.nav_application')) ?></span>
      <h2 id="application-title"><?= h(t('product.app_title')) ?></h2>
<?php if (!empty($a['intro'])): ?>
      <p><?= $a['intro'] ?></p>
<?php endif; ?>
    </header>

<?php if ($showFilters): ?>
    <div class="app-tools">
      <label class="search">
        <?= icon('search') ?>
        <span class="visually-hidden"><?= h(t('product.search_label')) ?></span>
        <input type="search" id="crop-search" placeholder="<?= h(t('product.search_ph')) ?>" autocomplete="off">
      </label>
      <div class="filters" role="group" aria-label="<?= h(t('product.filter_label')) ?>">
        <button type="button" class="filter is-active" data-filter="all" aria-pressed="true"><?= h(t('product.filter_all')) ?></button>
<?php if (count($filterGroups) > 1) foreach ($filterGroups as $id => $label): ?>
        <button type="button" class="filter" data-filter="<?= h($id) ?>" aria-pressed="false"><?= h($label) ?></button>
<?php endforeach; ?>
      </div>
    </div>
<?php endif; ?>

    <div class="apps" id="apps">
<?php foreach ($a['groups'] as $g): ?>
      <article class="app" data-group="<?= h($g['id']) ?>">
        <header class="app__head">
          <span class="app__icon" aria-hidden="true"><?= icon($g['icon'] ?? 'sprout') ?></span>
          <h3><?= h($g['title']) ?></h3>
        </header>
        <ul class="crops">
<?php foreach ($g['crops'] as $crop): ?>
          <li><?= h($crop) ?></li>
<?php endforeach; ?>
        </ul>
        <dl class="app__stats">
<?php if (!empty($g['stats'])): /* custom figures: [[label, value], …] */ ?>
<?php foreach ($g['stats'] as [$label, $value]): ?>
          <div><dt><?= h($label) ?></dt><dd><?= h($value) ?></dd></div>
<?php endforeach; ?>
<?php else: ?>
          <div><dt><?= h(t('product.dose')) ?></dt><dd><?= h($g['dose']) ?></dd></div>
          <div><dt><?= h(t('product.count')) ?></dt><dd><?= h($g['count']) ?></dd></div>
<?php endif; ?>
        </dl>
        <p class="app__how"><?= $g['how'] ?></p>
<?php if (!empty($g['methods'])): ?>
        <ul class="methods">
<?php foreach ($g['methods'] as $m): ?>
          <li><?= h($m) ?></li>
<?php endforeach; ?>
        </ul>
<?php endif; ?>
      </article>
<?php endforeach; ?>

      <div class="apps__empty" id="apps-empty" hidden>
        <p><?= t('product.not_found') ?></p>
        <a class="btn btn--primary btn--sm" href="<?= CONTACT['phone_href'] ?>"><?= h(CONTACT['phone']) ?></a>
      </div>
    </div>
  </div>
</section>
