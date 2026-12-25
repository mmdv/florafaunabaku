<?php
/**
 * Breadcrumb trail from $page['breadcrumbs']:
 *   [['label' => 'Məhsullar', 'url' => url('mehsullar')], ['label' => 'Venüs 5-5-5+ME']]
 * "Home" is prepended automatically; the last item is the current page (no url).
 * The matching schema.org BreadcrumbList is emitted by head.php.
 */

$crumbs = $page['breadcrumbs'] ?? [];
if (!$crumbs) {
    return;
}
$last = count($crumbs) - 1;
?>
<nav class="breadcrumbs container" aria-label="<?= h(t('breadcrumb')) ?>">
  <ol>
<?php foreach ($crumbs as $i => $crumb): ?>
<?php if ($i === $last || empty($crumb['url'])): ?>
    <li><span aria-current="page"><?= h($crumb['label']) ?></span></li>
<?php elseif ($i === 0): ?>
    <li><a class="breadcrumbs__home" href="<?= h($crumb['url']) ?>"><?= icon('home') ?><?= h($crumb['label']) ?></a></li>
<?php else: ?>
    <li><a href="<?= h($crumb['url']) ?>"><?= h($crumb['label']) ?></a></li>
<?php endif; ?>
<?php endforeach; ?>
  </ol>
</nav>
