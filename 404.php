<?php
require_once __DIR__ . '/includes/init.php';

http_response_code(404);
$page = [
    'title'       => t('not_found.title'),
    'breadcrumbs' => [['label' => t('not_found.title')]],
];

require INC . '/head.php';
require INC . '/header.php';
?>
<main id="main">
<?php require INC . '/breadcrumbs.php'; ?>
  <section class="section container not-found">
    <p class="not-found__code">404</p>
    <h1><?= h(t('not_found.title')) ?></h1>
    <p><?= h(t('not_found.text')) ?></p>
    <a class="btn btn--primary" href="<?= url(NAV['products']) ?>"><?= h(t('not_found.back')) ?><?= icon('arrow') ?></a>
  </section>
</main>
<?php require INC . '/footer.php'; ?>
