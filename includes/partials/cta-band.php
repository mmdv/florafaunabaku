<?php
/**
 * "Talk to an agronomist" band. Reusable on any page:
 *   partial('cta-band');                                 // default texts
 *   partial('cta-band', ['subject' => 'Venüs 5-5-5+ME']); // pre-filled email subject
 */
$subject = $subject ?? '';
$mailto = 'mailto:' . CONTACT['email'] . ($subject ? '?subject=' . rawurlencode($subject) : '');
?>
<section class="cta-band" aria-labelledby="cta-title">
  <div class="container cta-band__inner">
    <div>
      <h2 id="cta-title"><?= h($title ?? t('cta_band.title')) ?></h2>
      <p><?= h($text ?? t('cta_band.text')) ?></p>
    </div>
    <div class="cta-band__actions">
      <a class="btn btn--light" href="<?= CONTACT['phone_href'] ?>"><?= icon('phone') ?><?= h(CONTACT['phone']) ?></a>
      <a class="btn btn--outline-light" href="<?= h($mailto) ?>"><?= icon('mail') ?><?= h(t('cta_band.email')) ?></a>
    </div>
  </div>
</section>
