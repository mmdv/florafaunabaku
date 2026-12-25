<?php
/** Top bar, sticky header and mobile menu. Highlights $page['id'] in the menu. */

$activeId = $page['id'] ?? '';

$langSwitch = function (string $class) use ($lang): string {
    if (count(LANGUAGES) < 2) {
        return '';
    }
    $out = '<div class="' . $class . '" role="group" aria-label="' . h(t('lang')) . '">';
    foreach (LANGUAGES as $code) {
        $on = $code === $lang;
        $out .= '<a href="' . h(lang_url($code)) . '" hreflang="' . $code . '" lang="' . $code . '" title="' . h(t("langs.$code")) . '"'
              . ($on ? ' aria-current="true" class="is-active"' : '') . '>' . strtoupper($code) . '</a>';
    }
    return $out . '</div>';
};

$logo = '<img src="' . asset('img/logo.png') . '" alt="' . h(SITE_NAME) . '" width="711" height="351">';
?>
<a class="skip-link" href="#main"><?= h(t('skip')) ?></a>

<div class="topbar">
  <div class="container topbar__inner">
    <span class="topbar__item"><?= icon('pin') ?><?= h(t('address')) ?></span>
    <span class="topbar__group">
      <a class="topbar__item" href="<?= CONTACT['phone_href'] ?>"><?= icon('phone') ?><?= h(CONTACT['phone']) ?></a>
      <a class="topbar__item" href="mailto:<?= h(CONTACT['email']) ?>"><?= icon('mail') ?><?= h(CONTACT['email']) ?></a>
    </span>
  </div>
</div>

<header class="site-header" id="site-header">
  <div class="container site-header__inner">
    <a class="site-header__logo" href="<?= url() ?>"><?= $logo ?></a>

    <nav class="site-nav" aria-label="<?= h(t('menu')) ?>">
      <ul>
<?php foreach (NAV as $id => $path): $on = $id === $activeId; ?>
        <li><a class="site-nav__link<?= $on ? ' is-active' : '' ?>" href="<?= url($path) ?>"<?= $on ? ' aria-current="page"' : '' ?>><?= h(t("nav.$id")) ?></a></li>
<?php endforeach; ?>
      </ul>
    </nav>

    <div class="site-header__actions">
      <?= $langSwitch('lang-switch') ?>
      <a class="btn btn--primary btn--sm site-header__cta" href="<?= url(NAV['contact']) ?>"><?= h(t('cta')) ?></a>
      <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="mobile-nav" aria-label="<?= h(t('menu')) ?>"><?= icon('menu') ?></button>
    </div>
  </div>
</header>

<div class="mobile-nav" id="mobile-nav" aria-hidden="true">
  <div class="mobile-nav__backdrop" data-close></div>
  <div class="mobile-nav__panel" role="dialog" aria-modal="true" aria-label="<?= h(t('menu')) ?>">
    <div class="mobile-nav__head">
      <span class="mobile-nav__logo"><?= $logo ?></span>
      <button class="menu-toggle" type="button" data-close aria-label="<?= h(t('close')) ?>"><?= icon('close') ?></button>
    </div>
    <nav aria-label="<?= h(t('menu')) ?>">
      <ul class="mobile-nav__list">
<?php foreach (NAV as $id => $path): $on = $id === $activeId; ?>
        <li><a class="mobile-nav__link<?= $on ? ' is-active' : '' ?>" href="<?= url($path) ?>"<?= $on ? ' aria-current="page"' : '' ?>><?= h(t("nav.$id")) ?></a></li>
<?php endforeach; ?>
      </ul>
    </nav>
<?php if (count(LANGUAGES) > 1): ?>
    <p class="mobile-nav__label"><?= h(t('lang')) ?></p>
    <?= $langSwitch('lang-switch lang-switch--block') ?>
<?php endif; ?>
    <div class="mobile-nav__contact">
      <a href="<?= CONTACT['phone_href'] ?>"><?= icon('phone') ?><?= h(CONTACT['phone']) ?></a>
      <a href="mailto:<?= h(CONTACT['email']) ?>"><?= icon('mail') ?><?= h(CONTACT['email']) ?></a>
      <span><?= icon('pin') ?><?= h(t('address')) ?></span>
    </div>
    <a class="btn btn--primary mobile-nav__cta" href="<?= url(NAV['contact']) ?>"><?= h(t('cta')) ?><?= icon('arrow') ?></a>
  </div>
</div>
