<?php /** Benefits grid: $product['benefits'] = [[icon, title, text], …] */ ?>
<section class="section" id="ustunlukler" aria-labelledby="benefits-title">
  <div class="container">
    <header class="section__head">
      <span class="eyebrow"><?= h(t('product.nav_benefits')) ?></span>
      <h2 id="benefits-title"><?= h(sprintf(t('product.benefits_title'), $product['title'] ?? $product['name'])) ?></h2>
    </header>
    <ul class="benefits">
<?php foreach ($product['benefits'] as [$ico, $title, $text]): ?>
      <li class="benefit">
        <span class="benefit__icon"><?= icon($ico) ?></span>
        <h3><?= $title ?></h3>
        <p><?= $text ?></p>
      </li>
<?php endforeach; ?>
    </ul>
  </div>
</section>
