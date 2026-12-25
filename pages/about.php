<?php
/** About us. Texts: includes/lang/{lang}/about.php */
$page = [
    'id'          => 'about',
    'title'       => t('about.title'),
    'description' => t('about.description'),
    'image'       => 'venus-1.jpg',
    'css'         => ['pages.css'],
    'breadcrumbs' => [['label' => t('nav.about')]],
    'jsonld'      => [[
        '@type' => 'Organization',
        'name'  => SITE_NAME,
        'url'   => SITE_URL,
        'logo'  => SITE_URL . BASE_URL . 'assets/img/logo.png',
        'email' => CONTACT['email'],
        'telephone' => CONTACT['phone'],
        'address' => t('address'),
    ]],
];

require INC . '/head.php';
require INC . '/header.php';
?>
<main id="main">
<?php require INC . '/breadcrumbs.php'; ?>

  <!-- Hero -->
  <section class="about-hero container" aria-labelledby="about-heading">
    <div class="about-hero__panel">
      <div class="about-hero__content">
        <span class="eyebrow"><?= h(t('about.eyebrow')) ?></span>
        <h1 id="about-heading"><?= h(t('about.heading')) ?></h1>
        <p><?= h(t('about.lead')) ?></p>
      </div>
      <div class="about-hero__products" aria-hidden="true">
<?php foreach (['saturn-20-20-20me', 'venus-5-5-5me', 'herkul-5-5-5me'] as $slug): if (!($p = product($slug)) || !$p['image']) continue; ?>
        <span class="about-hero__bottle"><img src="<?= asset('img/' . $p['image']) ?>" alt="" width="600" height="600"></span>
<?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- Intro + mission -->
  <section class="section about-intro">
    <div class="container about-intro__grid">
      <div>
        <h2 class="about-intro__title"><?= t('about.intro_heading') ?></h2>
        <p class="about-intro__text"><?= h(t('about.intro_text')) ?></p>
      </div>
      <aside class="mission">
        <span class="mission__label"><?= icon('leaf') ?><?= h(t('about.mission_label')) ?></span>
        <p><?= h(t('about.mission')) ?></p>
      </aside>
    </div>
  </section>

  <!-- Values -->
  <section class="section section--tint" aria-labelledby="values-title">
    <div class="container">
      <header class="section__head">
        <span class="eyebrow"><?= h(t('about.values_eyebrow')) ?></span>
        <h2 id="values-title"><?= h(t('about.values_heading')) ?></h2>
      </header>
      <ul class="values">
<?php foreach (trans('about.values') as $i => [$ico, $title, $text]): ?>
        <li class="value">
          <span class="value__num"><?= sprintf('%02d', $i + 1) ?></span>
          <span class="value__icon"><?= icon($ico) ?></span>
          <h3><?= h($title) ?></h3>
          <p><?= h($text) ?></p>
        </li>
<?php endforeach; ?>
      </ul>
    </div>
  </section>

  <!-- What we offer -->
  <section class="section" aria-labelledby="offer-title">
    <div class="container">
      <header class="section__head">
        <span class="eyebrow"><?= h(t('about.offer_eyebrow')) ?></span>
        <h2 id="offer-title"><?= h(t('about.offer_heading')) ?></h2>
      </header>
      <div class="offer">
        <div class="offer__intro">
          <span class="offer__icon"><?= icon('sprout') ?></span>
          <h3 class="offer__title"><?= h(t('about.offer.title')) ?></h3>
          <p class="offer__text"><?= h(t('about.offer.text')) ?></p>
          <a class="btn btn--light" href="<?= url(NAV['products']) ?>"><?= h(t('about.offer.link')) ?><?= icon('arrow') ?></a>
        </div>
        <ul class="offer__products">
<?php foreach (['venus-5-5-5me', 'saturn-20-20-20me', 'uranus-1512', 'sakura'] as $slug): if (!$p = product($slug)) continue; ?>
          <li><a class="offer__product" href="<?= product_url($slug) ?>">
            <span class="offer__thumb"><?php if ($p['image']): ?><img src="<?= asset('img/' . $p['image']) ?>" alt="" loading="lazy" width="600" height="600"><?php endif; ?></span>
            <span class="offer__name"><?= h($p['name']) ?></span>
          </a></li>
<?php endforeach; ?>
        </ul>
      </div>
    </div>
  </section>

  <!-- Story -->
  <section class="section section--tint" aria-labelledby="story-title">
    <div class="container story">
      <div class="story__aside">
        <span class="eyebrow"><?= h(t('about.story_eyebrow')) ?></span>
        <h2 id="story-title"><?= h(t('about.story_heading')) ?></h2>
      </div>
      <div class="story__body prose">
<?php foreach (trans('about.story') as $i => $para): ?>
        <p<?= $i === 0 ? ' class="prose__lead"' : '' ?>><?= h($para) ?></p>
<?php endforeach; ?>
      </div>
    </div>
  </section>

<?php partial('cta-band', ['title' => t('about.cta_title'), 'text' => t('about.cta_text')]); ?>
</main>
<?php require INC . '/footer.php'; ?>
