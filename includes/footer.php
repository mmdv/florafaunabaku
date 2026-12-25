<?php
/** Site footer, shared scripts and </body></html>. Loads $page['js'] files from assets/js/. */

$logo = '<img src="' . asset('img/logo.png') . '" alt="' . h(SITE_NAME) . '" width="711" height="351" loading="lazy">';
?>
<footer class="site-footer">
  <div class="container site-footer__grid">
    <div class="site-footer__brand">
      <a class="site-footer__logo" href="<?= url() ?>"><?= $logo ?></a>
      <p><?= h(t('footer.tagline')) ?></p>
    </div>

    <div class="site-footer__col">
      <h2><?= h(t('footer.pages')) ?></h2>
      <ul>
<?php foreach (NAV as $id => $path): ?>
        <li><a href="<?= url($path) ?>"><?= h(t("nav.$id")) ?></a></li>
<?php endforeach; ?>
      </ul>
    </div>

    <div class="site-footer__col">
      <h2><?= h(t('footer.products')) ?></h2>
      <ul>
<?php foreach (FOOTER_PRODUCTS as $slug): if (!$p = product($slug)) continue; ?>
        <li><a href="<?= product_url($slug) ?>"><?= h($p['name']) ?></a></li>
<?php endforeach; ?>
        <li><a class="site-footer__more" href="<?= url(NAV['products']) ?>"><?= h(t('footer.all_products')) ?><?= icon('arrow') ?></a></li>
      </ul>
    </div>

    <div class="site-footer__col site-footer__contact">
      <h2><?= h(t('footer.contact')) ?></h2>
      <ul>
        <li><?= icon('pin') ?><span><?= h(t('address')) ?></span></li>
        <li><?= icon('phone') ?><a href="<?= CONTACT['phone_href'] ?>"><?= h(CONTACT['phone']) ?></a></li>
        <li><?= icon('mail') ?><a href="mailto:<?= h(CONTACT['email']) ?>"><?= h(CONTACT['email']) ?></a></li>
      </ul>
    </div>
  </div>

  <div class="container site-footer__bottom">
    <p>© 2021–<?= date('Y') ?> <?= h(SITE_NAME) ?>. <?= h(t('footer.rights')) ?>.</p>
<?php if (count(LANGUAGES) > 1): ?>
    <div class="lang-switch lang-switch--dark" role="group" aria-label="<?= h(t('lang')) ?>">
<?php foreach (LANGUAGES as $code): $on = $code === $lang; ?>
      <a href="<?= h(lang_url($code)) ?>" hreflang="<?= $code ?>" lang="<?= $code ?>"<?= $on ? ' aria-current="true" class="is-active"' : '' ?>><?= strtoupper($code) ?></a>
<?php endforeach; ?>
    </div>
<?php endif; ?>
  </div>
</footer>

<script src="<?= asset('vendor/lenis.min.js') ?>"></script>
<script src="<?= asset('js/layout.js') ?>"></script>
<?php foreach ($page['js'] ?? [] as $js): ?>
<script src="<?= asset('js/' . $js) ?>"></script>
<?php endforeach; ?>
</body>
</html>
