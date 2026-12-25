<?php
/**
 * Simple page heading block for inner pages.
 *   partial('page-hero', ['eyebrow' => …, 'title' => …, 'lead' => …]);
 */
?>
<header class="page-hero container">
<?php if (!empty($eyebrow)): ?>
  <span class="eyebrow"><?= h($eyebrow) ?></span>
<?php endif; ?>
  <h1><?= h($title) ?></h1>
<?php if (!empty($lead)): ?>
  <p class="page-hero__lead"><?= h($lead) ?></p>
<?php endif; ?>
</header>
