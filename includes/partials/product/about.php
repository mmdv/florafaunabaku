<?php
/**
 * Long description.
 * $product['about'] = [
 *   'quote'    => string,                     // optional pull-quote
 *   'lead'     => string (HTML),              // intro paragraph
 *   'sections' => [[heading, html], …],     // html may be a block, e.g. '<ul>…</ul>'
 *   'visible'  => int                         // sections shown before "Read more" (default 1)
 * ]
 */
$ab = $product['about'];
$visible = $ab['visible'] ?? 1;
$shown = array_slice($ab['sections'] ?? [], 0, $visible);
$hidden = array_slice($ab['sections'] ?? [], $visible);
?>
<section class="section section--tint" id="haqqinda" aria-labelledby="about-title">
  <div class="container about">
    <div class="about__aside">
      <span class="eyebrow"><?= h(t('product.nav_about')) ?></span>
      <h2 id="about-title"><?= h(sprintf(t('product.about_title'), $product['title'] ?? $product['name'])) ?></h2>
<?php if (!empty($ab['quote'])): ?>
      <blockquote class="quote"><p><?= $ab['quote'] ?></p></blockquote>
<?php endif; ?>
    </div>

    <article class="about__body prose">
<?php if (!empty($ab['lead'])): ?>
      <p class="prose__lead"><?= $ab['lead'] ?></p>
<?php endif; ?>
<?php foreach ($shown as [$heading, $html]): ?>
      <h3><?= h($heading) ?></h3>
      <?= str_starts_with(ltrim($html), '<') ? $html : '<p>' . $html . '</p>' ?>
<?php endforeach; ?>

<?php if ($hidden): ?>
      <div class="prose__more" id="about-more">
<?php foreach ($hidden as [$heading, $html]): ?>
        <h3><?= h($heading) ?></h3>
        <?= str_starts_with(ltrim($html), '<') ? $html : '<p>' . $html . '</p>' ?>
<?php endforeach; ?>
      </div>
      <button type="button" class="readmore" aria-expanded="false" aria-controls="about-more">
        <span data-more><?= h(t('product.read_more')) ?></span><span data-less><?= h(t('product.read_less')) ?></span>
        <?= icon('chevron') ?>
      </button>
<?php endif; ?>
    </article>
  </div>
</section>
