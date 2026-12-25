<?php
/** Related product cards. $slugs = catalog slugs from includes/data/products.php */
$items = array_filter(array_map(fn ($s) => ($p = product($s)) ? $p + ['slug' => $s] : null, $slugs));
if (!$items) return;
?>
<section class="section" aria-labelledby="related-title">
  <div class="container">
    <header class="section__head section__head--row">
      <div>
        <span class="eyebrow"><?= h(t('product.related_eyebrow')) ?></span>
        <h2 id="related-title"><?= h(t('product.related_title')) ?></h2>
      </div>
      <a class="link-arrow" href="<?= url(NAV['products']) ?>"><?= h(t('footer.all_products')) ?><?= icon('arrow') ?></a>
    </header>
    <ul class="related">
<?php foreach ($items as $item): ?>
      <li><a class="pcard" href="<?= product_url($item['slug']) ?>">
        <span class="pcard__img"><?php if ($item['image']): ?><img src="<?= asset('img/' . $item['image']) ?>" alt="" loading="lazy" width="600" height="600"><?php endif; ?></span>
        <span class="pcard__name"><?= h($item['name']) ?></span>
        <span class="pcard__cta"><?= h(t('product.details')) ?></span>
      </a></li>
<?php endforeach; ?>
    </ul>
  </div>
</section>
