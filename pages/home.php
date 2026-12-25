<?php
/** Home. Texts: includes/lang/{lang}/home.php · products & counts: includes/data/products.php */
$all = products();
$withImage = array_filter($all, fn ($p) => !empty($p['image']));
$categories = trans('products.categories');
$byCategory = [];
foreach ($all as $p) {
    $byCategory[$p['category']][] = $p;
}
$venus = product('venus-5-5-5me');

$page = [
    'id'          => 'home',
    'title'       => t('home.title'),
    'description' => t('home.description'),
    'image'       => $venus['image'] ?? null,
    'css'         => ['pages.css', 'home.css'],
    'js'          => ['home.js'],
    'jsonld'      => [[
        '@type' => 'Organization',
        'name'  => SITE_NAME,
        'url'   => SITE_URL,
        'logo'  => SITE_URL . BASE_URL . 'assets/img/logo.png',
        'email' => CONTACT['email'],
        'telephone' => CONTACT['phone'],
    ]],
];

require INC . '/head.php';
require INC . '/header.php';
?>
<main id="main" class="home">

  <!-- ============ Hero ============ -->
  <section class="hero" aria-labelledby="hero-title">
    <div class="hero__glow" aria-hidden="true"></div>
    <div class="container hero__inner">
      <div class="hero__copy">
        <span class="hero__eyebrow" data-reveal><?= icon('leaf') ?><?= h(t('home.hero.eyebrow')) ?></span>
        <h1 id="hero-title" class="hero__title" data-reveal style="--d:1"><?= t('home.hero.title') ?></h1>
        <p class="hero__text" data-reveal style="--d:2"><?= h(t('home.hero.text')) ?></p>
        <div class="hero__actions" data-reveal style="--d:3">
          <a class="btn btn--accent" href="<?= url(NAV['products']) ?>"><?= h(t('home.hero.primary')) ?><?= icon('arrow') ?></a>
          <a class="btn btn--outline-light" href="<?= url(NAV['contact']) ?>"><?= icon('phone') ?><?= h(t('home.hero.secondary')) ?></a>
        </div>
        <dl class="hero__stats" data-reveal style="--d:4">
          <div><dt><?= h(t('home.hero.stats.products')) ?></dt><dd data-count="<?= count($all) ?>"><?= count($all) ?></dd></div>
          <div><dt><?= h(t('home.hero.stats.categories')) ?></dt><dd data-count="<?= count($byCategory) ?>"><?= count($byCategory) ?></dd></div>
          <div><dt class="visually-hidden"><?= h(t('home.hero.stats.certified')) ?></dt><dd class="hero__badge"><?= icon('shield') ?><?= h(t('home.hero.stats.certified')) ?></dd></div>
        </dl>
      </div>

      <div class="hero__fan" aria-hidden="true">
<?php foreach (array_values(array_slice($withImage, 0, 5)) as $i => $p): ?>
        <a class="hero__card" href="<?= product_url($p['slug']) ?>" tabindex="-1" style="--i:<?= $i ?>">
          <img src="<?= asset('img/' . $p['image']) ?>" alt="" width="600" height="600"<?= $i < 3 ? ' fetchpriority="high"' : ' loading="lazy"' ?>>
          <span><?= h($p['name']) ?></span>
        </a>
<?php endforeach; ?>
      </div>
    </div>
    <a class="hero__scroll" href="#teklif" aria-label="<?= h(t('home.hero.scroll')) ?>"><span></span></a>
  </section>

  <!-- ============ Product name ticker ============ -->
  <div class="ticker" aria-hidden="true">
    <div class="ticker__track">
<?php for ($copy = 0; $copy < 2; $copy++): ?>
      <ul>
<?php foreach ($all as $p): ?>
        <li><?= h($p['name']) ?></li>
<?php endforeach; ?>
      </ul>
<?php endfor; ?>
    </div>
  </div>

  <!-- ============ What we sell ============ -->
  <section class="section offerings" id="teklif" aria-labelledby="offer-title">
    <div class="container">
      <header class="section__head" data-reveal>
        <span class="eyebrow"><?= h(t('home.offer.eyebrow')) ?></span>
        <h2 id="offer-title"><?= h(t('home.offer.title')) ?></h2>
        <p><?= h(t('home.offer.text')) ?></p>
      </header>

      <div class="groups">
<?php $n = 0; foreach ($categories as $key => $label): if (empty($byCategory[$key])) continue; $items = $byCategory[$key]; ?>
        <a class="group group--<?= h($key) ?>" href="<?= url(NAV['products']) ?>?nov=<?= h($key) ?>" data-reveal style="--d:<?= $n++ ?>">
          <span class="group__count"><?= h(sprintf(t('home.offer.count'), count($items))) ?></span>
          <span class="group__title"><?= h($label) ?></span>
          <span class="group__text"><?= h(t("home.offer.groups.$key")) ?></span>
          <span class="group__chips">
<?php foreach (array_slice($items, 0, 4) as $p): ?>
            <span><?= h($p['name']) ?></span>
<?php endforeach; ?>
<?php if (count($items) > 4): ?>
            <span class="group__more"><?= h(sprintf(t('home.offer.more'), count($items) - 4)) ?></span>
<?php endif; ?>
          </span>
          <span class="group__link"><?= h(t('home.offer.link')) ?><?= icon('arrow') ?></span>
        </a>
<?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- ============ Crops ============ -->
  <section class="section section--tint crops" aria-labelledby="crops-title">
    <div class="container crops__grid">
      <header class="crops__head" data-reveal>
        <span class="eyebrow"><?= h(t('home.crops.eyebrow')) ?></span>
        <h2 id="crops-title"><?= h(t('home.crops.title')) ?></h2>
        <p><?= h(t('home.crops.text')) ?></p>
        <a class="link-arrow" href="<?= url(NAV['products']) ?>"><?= h(t('home.hero.primary')) ?><?= icon('arrow') ?></a>
      </header>
      <ul class="crops__list">
<?php foreach (trans('home.crops.items') as $i => [$ico, $title, $examples]): ?>
        <li class="crop" data-reveal style="--d:<?= $i % 3 ?>">
          <span class="crop__icon"><?= icon($ico) ?></span>
          <span class="crop__title"><?= h($title) ?></span>
          <span class="crop__examples"><?= h($examples) ?></span>
        </li>
<?php endforeach; ?>
      </ul>
    </div>
  </section>

<?php if ($venus): ?>
  <!-- ============ Product spotlight ============ -->
  <section class="spotlight" aria-labelledby="spotlight-title">
    <div class="container spotlight__inner">
      <div class="spotlight__media" data-reveal>
        <div class="spotlight__ring" aria-hidden="true"></div>
<?php if ($venus['image']): ?>
        <img src="<?= asset('img/' . $venus['image']) ?>" alt="<?= h($venus['name']) ?>" loading="lazy" width="909" height="1000" data-parallax="-0.06">
<?php endif; ?>
      </div>
      <div class="spotlight__copy">
        <span class="eyebrow" data-reveal><?= h(t('home.spotlight.eyebrow')) ?></span>
        <h2 id="spotlight-title" data-reveal style="--d:1"><?= h($venus['title']) ?> <span><?= h($venus['grade']) ?></span></h2>
        <p data-reveal style="--d:2"><?= h(t('home.spotlight.text')) ?></p>
        <div class="spotlight__npk" data-reveal style="--d:3">
          <span><b>N</b>5%</span><span><b>P<sub>2</sub>O<sub>5</sub></b>5%</span><span><b>K<sub>2</sub>O</b>5%</span><span class="is-me"><b>+ME</b>B · Cu · Fe · Mn · Mo · Zn</span>
        </div>
        <ul class="spotlight__points" data-reveal style="--d:4">
<?php foreach (trans('home.spotlight.points') as $point): ?>
          <li><?= icon('check') ?><?= h($point) ?></li>
<?php endforeach; ?>
        </ul>
        <a class="btn btn--light" href="<?= product_url('venus-5-5-5me') ?>" data-reveal style="--d:5"><?= h(t('home.spotlight.link')) ?><?= icon('arrow') ?></a>
      </div>
    </div>
  </section>
<?php endif; ?>

  <!-- ============ Product rail ============ -->
  <section class="section rail" aria-labelledby="rail-title">
    <div class="container">
      <header class="section__head section__head--row" data-reveal>
        <div>
          <span class="eyebrow"><?= h(t('home.rail.eyebrow')) ?></span>
          <h2 id="rail-title"><?= h(t('home.rail.title')) ?></h2>
        </div>
        <div class="rail__nav">
          <button type="button" class="rail__btn" data-rail="-1" aria-label="<?= h(t('home.rail.prev')) ?>"><?= icon('arrow') ?></button>
          <button type="button" class="rail__btn" data-rail="1" aria-label="<?= h(t('home.rail.next')) ?>"><?= icon('arrow') ?></button>
          <a class="link-arrow" href="<?= url(NAV['products']) ?>"><?= h(t('footer.all_products')) ?><?= icon('arrow') ?></a>
        </div>
      </header>
    </div>
    <ul class="rail__track" id="rail">
<?php foreach ($all as $p): ?>
      <li class="pcat">
        <a class="pcat__link" href="<?= product_url($p['slug']) ?>">
          <span class="pcat__img">
<?php if ($p['image']): ?>
            <img src="<?= asset('img/' . $p['image']) ?>" alt="" loading="lazy" width="600" height="600">
<?php else: ?>
            <span class="pcat__placeholder"><?= icon('sprout') ?></span>
<?php endif; ?>
          </span>
          <span class="pcat__body">
            <span class="pcat__cat"><?= h($categories[$p['category']] ?? '') ?></span>
            <span class="pcat__name"><?= h($p['name']) ?></span>
            <span class="pcat__type"><?= h(product_type($p)) ?></span>
          </span>
        </a>
      </li>
<?php endforeach; ?>
    </ul>
  </section>

  <!-- ============ Why us ============ -->
  <section class="section section--tint why" aria-labelledby="why-title">
    <div class="container">
      <header class="section__head" data-reveal>
        <span class="eyebrow"><?= h(t('home.why.eyebrow')) ?></span>
        <h2 id="why-title"><?= h(t('home.why.title')) ?></h2>
      </header>
      <ul class="why__list">
<?php foreach (trans('home.why.items') as $i => [$ico, $title, $text]): ?>
        <li class="why__item" data-reveal style="--d:<?= $i ?>">
          <span class="why__icon"><?= icon($ico) ?></span>
          <h3><?= h($title) ?></h3>
          <p><?= h(sprintf($text, count($all), count($byCategory))) ?></p>
        </li>
<?php endforeach; ?>
      </ul>
    </div>
  </section>

  <!-- ============ How to order ============ -->
  <section class="section steps" aria-labelledby="steps-title">
    <div class="container">
      <header class="section__head" data-reveal>
        <span class="eyebrow"><?= h(t('home.steps.eyebrow')) ?></span>
        <h2 id="steps-title"><?= h(t('home.steps.title')) ?></h2>
      </header>
      <ol class="steps__list">
<?php foreach (trans('home.steps.items') as $i => [$title, $text]): ?>
        <li class="step" data-reveal style="--d:<?= $i ?>">
          <span class="step__num"><?= $i + 1 ?></span>
          <h3><?= h($title) ?></h3>
          <p><?= h($text) ?></p>
        </li>
<?php endforeach; ?>
      </ol>
      <div class="steps__cta" data-reveal>
        <a class="btn btn--primary" href="<?= url(NAV['contact']) ?>"><?= h(t('home.steps.cta')) ?><?= icon('arrow') ?></a>
        <a class="btn btn--ghost" href="<?= CONTACT['phone_href'] ?>"><?= icon('phone') ?><?= h(CONTACT['phone']) ?></a>
      </div>
    </div>
  </section>

<?php partial('cta-band'); ?>
</main>
<?php require INC . '/footer.php'; ?>
