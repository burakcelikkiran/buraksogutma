<?php
declare(strict_types=1);
/** @var array $breadcrumbs */
/** @var array $services */
/** @var array $regions */
/** @var array $faqs */
View::partial('page-hero', [
    'title' => 'Hizmetlerimiz',
    'subtitle' => 'Ev tipi beyaz eşyalardan klima, kombi ve ticari soğutma sistemlerine kadar 13 alanda yerinde bakım ve onarım desteği.',
    'breadcrumbs' => $breadcrumbs,
]);
?>
<div class="cs-height_90 cs-height_lg_55"></div>
<section>
  <div class="container">
    <div class="bs-price-strip mb-5">
      <div class="row align-items-center g-3">
        <div class="col-lg-8">
          <h2 style="font-size:24px;margin-bottom:6px;">Cihazınızı Yerinden Sökmeden Adresinizde Teknik Destek</h2>
          <p class="mb-0">Tüm hizmetlerimizde servis başlangıç bedeli <strong><?= e(site_config('pricing.starting_fee_display')) ?></strong>'dir. Arıza tespiti sonrasında toplam tutar açıkça paylaşılır, onayınız olmadan hiçbir işleme başlanmaz. Ödemelerinizi yerinde <strong><?= e(site_config('pricing.payment_summary')) ?></strong> olarak yapabilirsiniz.</p>
        </div>
        <div class="col-lg-4 text-lg-end">
          <a href="<?= e(tel_link()) ?>" class="bs-btn bs-btn--accent bs-btn--sm me-2"><i class="fa-solid fa-phone"></i> Ara</a>
          <a href="<?= e(wa_link()) ?>" target="_blank" rel="noopener" class="bs-btn bs-btn--whatsapp bs-btn--sm"><i class="fa-brands fa-whatsapp"></i> WhatsApp</a>
        </div>
      </div>
    </div>

    <div class="row g-4">
      <?php foreach ($services as $srv): ?>
      <div class="col-lg-4 col-md-6">
        <article class="bs-media-card">
          <a href="<?= e(url('/hizmetlerimiz/' . $srv['slug'])) ?>" class="bs-media-card_img">
            <img src="<?= e(url($srv['image'])) ?>" alt="<?= e($srv['name']) ?> — Burak Soğutma Özel Servis" width="640" height="400" loading="lazy" decoding="async">
            <span class="bs-media-card_badge"><?= e($srv['category']) ?></span>
          </a>
          <div class="bs-media-card_body">
            <h3><a href="<?= e(url('/hizmetlerimiz/' . $srv['slug'])) ?>"><?= e($srv['name']) ?></a></h3>
            <p><?= e($srv['excerpt']) ?></p>
            <a href="<?= e(url('/hizmetlerimiz/' . $srv['slug'])) ?>" class="bs-media-card_link">
              <span>Hizmet Detayı</span>
              <i class="fa-solid fa-arrow-right"></i>
            </a>
          </div>
        </article>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<div class="cs-height_110 cs-height_lg_65"></div>
<?php View::partial('process-steps'); ?>
<div class="cs-height_110 cs-height_lg_65"></div>
<?php View::partial('faq-accordion', ['faqs' => $faqs, 'heading' => 'Hizmetlerimiz Hakkında Sık Sorulanlar']); ?>
<div class="cs-height_100 cs-height_lg_60"></div>
<?php View::partial('cta-banner'); ?>
<div class="cs-height_100 cs-height_lg_60"></div>
