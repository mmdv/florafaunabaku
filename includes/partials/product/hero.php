<?php
/** Product hero: image, title, NPK tiles, micro-elements, key facts, actions. */
$p = $product;
?>
<section class="p-hero container" aria-labelledby="product-title">
  <div class="p-hero__media">
    <div class="p-hero__frame">
<?php if (!empty($p['image'])): ?>
      <img src="<?= asset('img/' . $p['image']) ?>" alt="<?= h($p['image_alt'] ?? $p['name']) ?>" width="909" height="1000" fetchpriority="high">
<?php else: ?>
      <span class="p-hero__placeholder"><?= icon('sprout') ?></span>
<?php endif; ?>
    </div>
<?php if (!empty($p['badges'])): ?>
    <ul class="p-hero__badges" aria-label="<?= h(t('product.features')) ?>">
<?php foreach ($p['badges'] as [$ico, $label]): ?>
      <li><?= icon($ico) ?><?= h($label) ?></li>
<?php endforeach; ?>
    </ul>
<?php endif; ?>
  </div>

  <div class="p-hero__info">
<?php if (!empty($p['tags'])): ?>
    <div class="p-hero__tags">
<?php foreach ($p['tags'] as [$label, $tone]): ?>
      <span class="tag tag--<?= h($tone) ?>"><?= h($label) ?></span>
<?php endforeach; ?>
    </div>
<?php endif; ?>

    <h1 id="product-title" class="p-hero__title"><?= h($p['title'] ?? $p['name']) ?><?php if (!empty($p['grade'])): ?> <span><?= h($p['grade']) ?></span><?php endif; ?></h1>
<?php if (!empty($p['lead'])): ?>
    <p class="p-hero__lead"><?= $p['lead'] ?></p>
<?php endif; ?>

<?php if (!empty($p['notice'])): ?>
    <p class="p-hero__notice"><?= icon('alert') ?><span><?= h($p['notice']) ?></span></p>
<?php endif; ?>

<?php if (!empty($p['npk'])): ?>
    <div class="npk<?= count($p['npk']) !== 3 ? ' npk--' . count($p['npk']) : '' ?>" role="list" aria-label="<?= h(t('product.npk')) ?>">
<?php foreach ($p['npk'] as [$sym, $val, $label]): ?>
      <div class="npk__item" role="listitem"><span class="npk__sym"><?= $sym ?></span><span class="npk__val"><?= h($val) ?><small>%</small></span><span class="npk__name"><?= h($label) ?></span></div>
<?php endforeach; ?>
    </div>
<?php endif; ?>

<?php if (!empty($p['micro'])): ?>
    <div class="me">
      <span class="me__label">+ME</span>
      <ul class="me__list" aria-label="<?= h(t('product.micro')) ?>">
<?php foreach ($p['micro'] as $sym => $name): ?>
        <li title="<?= h($name) ?>"><?= h($sym) ?></li>
<?php endforeach; ?>
      </ul>
<?php if (!empty($p['micro_note'])): ?>
      <span class="me__note"><?= h($p['micro_note']) ?></span>
<?php endif; ?>
    </div>
<?php endif; ?>

<?php if (!empty($p['facts'])): ?>
    <dl class="facts">
<?php foreach ($p['facts'] as [$ico, $label, $value]): ?>
      <div class="facts__item"><dt><?= icon($ico) ?><?= h($label) ?></dt><dd><?= h($value) ?></dd></div>
<?php endforeach; ?>
    </dl>
<?php endif; ?>

    <div class="p-hero__actions">
      <a class="btn btn--primary" href="<?= CONTACT['phone_href'] ?>"><?= icon('phone') ?><?= h(t('product.order')) ?></a>
<?php if ($hasApplication): ?>
      <a class="btn btn--ghost" href="#tetbiq"><?= h(t('product.how_to')) ?><?= icon('arrow-down') ?></a>
<?php endif; ?>
    </div>
  </div>
</section>
