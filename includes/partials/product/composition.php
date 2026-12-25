<?php
/**
 * Guaranteed analysis table + optional pH stability card + notes.
 * $product['composition'] = [
 *   'groups' => [[ 'label' => …, 'note' => …, 'micro' => bool, 'rows' => [
 *       ['sym' => 'N', 'name' => …, 'value' => '5.0%', 'edta' => bool, 'sub' => [[name, value], …]], …
 *   ]], …],
 *   'ph'    => [['Cu', 5, 9], …],   // optional
 *   'notes' => [string, …],         // optional
 * ]
 */
$c = $product['composition'];
$hasEdta = false;
?>
<section class="section section--tint" id="terkib" aria-labelledby="composition-title">
  <div class="container">
    <header class="section__head">
      <span class="eyebrow"><?= h(t('product.nav_composition')) ?></span>
      <h2 id="composition-title"><?= h(t('product.comp_title')) ?></h2>
      <p><?= h(t('product.comp_sub')) ?></p>
    </header>

    <div class="composition">
      <div class="card comp-table-wrap">
        <table class="comp-table">
          <caption class="visually-hidden"><?= h($product['name'] . ' — ' . t('product.comp_title')) ?></caption>
          <thead>
            <tr><th scope="col"><?= h(t('product.comp_element')) ?></th><th scope="col" class="num">% w/w</th></tr>
          </thead>
          <tbody>
<?php foreach ($c['groups'] as $group): $micro = !empty($group['micro']); ?>
            <tr class="comp-group"><th scope="rowgroup" colspan="2"><?= h($group['label']) ?><?php if (!empty($group['note'])): ?> <span><?= h($group['note']) ?></span><?php endif; ?></th></tr>
<?php foreach ($group['rows'] as $row): $hasEdta = $hasEdta || !empty($row['edta']); ?>
            <tr<?= $micro ? '' : ' class="is-main"' ?>>
              <th scope="row"><span class="el<?= $micro ? ' el--me' : '' ?>"><?= h($row['sym']) ?></span><?= $row['name'] ?><?= !empty($row['edta']) ? ' <span class="edta">EDTA</span>' : '' ?></th>
              <td class="num"><?= h($row['value']) ?></td>
            </tr>
<?php foreach ($row['sub'] ?? [] as [$subName, $subValue]): ?>
            <tr class="is-sub"><th scope="row"><?= $subName ?></th><td class="num"><?= h($subValue) ?></td></tr>
<?php endforeach; ?>
<?php endforeach; ?>
<?php endforeach; ?>
          </tbody>
        </table>
<?php if ($hasEdta): ?>
        <p class="comp-legend"><span class="edta">EDTA</span> — <?= h(t('product.edta_legend')) ?></p>
<?php endif; ?>
      </div>

<?php if (!empty($c['ph']) || !empty($c['notes'])): ?>
      <aside class="comp-side">
<?php if (!empty($c['ph'])): ?>
        <div class="card ph-card">
          <h3><?= h(t('product.ph_title')) ?></h3>
          <p class="ph-card__hint"><?= h(t('product.ph_hint')) ?></p>
          <div class="ph" role="list">
<?php foreach ($c['ph'] as [$el, $from, $to]): ?>
            <div class="ph__row" role="listitem" style="--from:<?= (float) $from ?>; --to:<?= (float) $to ?>">
              <span class="ph__el"><?= h($el) ?></span>
              <span class="ph__track"><span class="ph__bar"></span></span>
              <span class="ph__val">pH <?= h($from . '–' . $to) ?></span>
            </div>
<?php endforeach; ?>
          </div>
          <div class="ph__scale" aria-hidden="true">
            <span></span><span class="ph__ticks"><i>0</i><i>7</i><i>14</i></span><span></span>
          </div>
        </div>
<?php endif; ?>

<?php if (!empty($c['notes'])): ?>
        <ul class="card notes">
<?php foreach ($c['notes'] as $note): ?>
          <li><?= icon('check') ?><?= $note ?></li>
<?php endforeach; ?>
        </ul>
<?php endif; ?>
      </aside>
<?php endif; ?>
    </div>
  </div>
</section>
