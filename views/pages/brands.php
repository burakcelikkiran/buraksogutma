<?php
declare(strict_types=1);
/** @var array $breadcrumbs */
/** @var array $brands */
/** @var array $services */
View::partial('page-hero', [
    'title' => 'Hizmet Verdiğimiz Markalar',
    'subtitle' => '20 farklı markanın garanti dışı beyaz eşya, klima, kombi ve soğutma cihazları için yerinde bakım ve onarım özel teknik servisi.',
    'breadcrumbs' => $breadcrumbs,
]);
?>
<div class="cs-height_90 cs-height_lg_55"></div>
<section>
  <div class="container">
    <div class="bs-disclaimer-box mb-5">
      <strong>Yasal Bilgilendirme — Bağımsız Özel Servis:</strong> <?= e(site_config('legal.independent_notice')) ?>
    </div>

    <div class="row g-4">
      <?php foreach ($brands as $b): ?>
      <div class="col-lg-3 col-md-4 col-sm-6">
        <a href="<?= e(url('/markalar/' . $b['slug'])) ?>" class="bs-card d-flex flex-column text-decoration-none">
          <div class="bs-card_step"><?= e($b['origin']) ?></div>
          <h2 style="font-size:22px;margin-bottom:10px;"><?= e($b['name']) ?></h2>
          <p style="font-size:14px;flex:1;margin-bottom:16px;"><?= e($b['short_desc']) ?></p>
          <span class="bs-media-card_link">
            <span><?= e($b['name']) ?> Özel Servis</span>
            <i class="fa-solid fa-arrow-right"></i>
          </span>
        </a>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<div class="cs-height_100 cs-height_lg_60"></div>
<?php View::partial('guarantees'); ?>
<div class="cs-height_100 cs-height_lg_60"></div>
<?php View::partial('cta-banner'); ?>
<div class="cs-height_100 cs-height_lg_60"></div>
