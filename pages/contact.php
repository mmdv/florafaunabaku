<?php
/** Contact: phone, email, address and map. Texts: includes/lang/{lang}/contact.php */
$page = [
    'id'          => 'contact',
    'title'       => t('contact.title'),
    'description' => t('contact.description'),
    'css'         => ['pages.css'],
    'breadcrumbs' => [['label' => t('nav.contact')]],
];

$mapsLink = 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode(CONTACT['map_query']);
$mapsEmbed = 'https://maps.google.com/maps?q=' . rawurlencode(CONTACT['map_query']) . '&z=12&output=embed';

require INC . '/head.php';
require INC . '/header.php';
?>
<main id="main">
<?php require INC . '/breadcrumbs.php'; ?>
<?php partial('page-hero', ['eyebrow' => t('contact.eyebrow'), 'title' => t('contact.heading'), 'lead' => t('contact.lead')]); ?>

  <section class="contact container">
    <!-- Contact channels -->
    <ul class="channels">
      <li>
        <a class="channel" href="<?= CONTACT['phone_href'] ?>">
          <span class="channel__icon"><?= icon('phone') ?></span>
          <span class="channel__label"><?= h(t('contact.phone_label')) ?></span>
          <span class="channel__value"><?= h(CONTACT['phone']) ?></span>
          <span class="channel__action"><?= h(t('contact.phone_action')) ?><?= icon('arrow') ?></span>
        </a>
      </li>
      <li>
        <a class="channel" href="mailto:<?= h(CONTACT['email']) ?>">
          <span class="channel__icon"><?= icon('mail') ?></span>
          <span class="channel__label"><?= h(t('contact.email_label')) ?></span>
          <span class="channel__value"><?= h(CONTACT['email']) ?></span>
          <span class="channel__action"><?= h(t('contact.email_action')) ?><?= icon('arrow') ?></span>
        </a>
      </li>
      <li>
        <a class="channel" href="<?= h($mapsLink) ?>" target="_blank" rel="noopener">
          <span class="channel__icon"><?= icon('pin') ?></span>
          <span class="channel__label"><?= h(t('contact.address_label')) ?></span>
          <span class="channel__value"><?= h(t('address')) ?></span>
          <span class="channel__action"><?= h(t('contact.address_action')) ?><?= icon('external') ?></span>
        </a>
      </li>
    </ul>
  </section>

  <!-- Map -->
  <section class="section map-section" aria-labelledby="map-title">
    <div class="container">
      <header class="section__head section__head--row">
        <div>
          <span class="eyebrow"><?= h(t('contact.map_eyebrow')) ?></span>
          <h2 id="map-title"><?= h(t('contact.map_heading')) ?></h2>
        </div>
        <a class="link-arrow" href="<?= h($mapsLink) ?>" target="_blank" rel="noopener"><?= h(t('contact.address_action')) ?><?= icon('external') ?></a>
      </header>
      <div class="map">
        <iframe src="<?= h($mapsEmbed) ?>" title="<?= h(t('contact.map_title')) ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
        <div class="map__card">
          <span class="map__pin"><?= icon('pin') ?></span>
          <div>
            <strong><?= h(SITE_NAME) ?></strong>
            <p><?= h(t('address')) ?></p>
          </div>
        </div>
      </div>
    </div>
  </section>
</main>
<?php require INC . '/footer.php'; ?>
