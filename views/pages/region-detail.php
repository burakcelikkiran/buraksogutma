<?php
declare(strict_types=1);
/** @var array $breadcrumbs */
/** @var array $region */
/** @var array $regions */
/** @var array $services */
/** @var array $brands */
/** @var array $reviews */
View::partial('page-hero', [
    'title' => $region['h1'],
    'subtitle' => $region['hero_subtitle'],
    'breadcrumbs' => $breadcrumbs,
]);
?>
<div class="cs-height_100 cs-height_lg_60"></div>
<section>
  <div class="container">
    <div class="row g-5">
      <div class="col-lg-8">
        <div class="bs-prose">
          <h2><?= e($region['name']) ?> Bölgesinde Yerinde Teknik Destek</h2>
          <?php foreach ($region['paragraphs'] as $p): ?>
            <p><?= e($p) ?></p>
          <?php endforeach; ?>

          <h2><?= e($region['name']) ?> Bölgesinde Verdiğimiz Hizmetler</h2>
          <div class="row g-3 my-3">
            <?php foreach ($services as $s): ?>
            <div class="col-md-6">
              <a href="<?= e(url('/hizmetlerimiz/' . $s['slug'])) ?>" class="bs-brand-pill">
                <span><?= e($s['name']) ?></span>
                <small><i class="fa-solid fa-angle-right"></i></small>
              </a>
            </div>
            <?php endforeach; ?>
          </div>

          <h2><?= e($region['name']) ?> Özel Servis Kapsamındaki 20 Marka</h2>
          <div class="d-flex flex-wrap gap-2 mb-3">
            <?php foreach ($brands as $b): ?>
              <a href="<?= e(url('/markalar/' . $b['slug'])) ?>" class="bs-btn bs-btn--outline bs-btn--sm"><?= e($b['name']) ?></a>
            <?php endforeach; ?>
          </div>

          <div class="bs-price-strip my-4">
            <h3 style="margin-top:0;margin-bottom:10px;"><?= e($region['name']) ?> Servis Koşullarımız</h3>
            <ul class="bs-check-list mb-0">
              <li><strong>Servis Başlangıç Bedeli:</strong> <?= e(site_config('pricing.starting_fee_display')) ?> (onay alınmadan işlem yapılmaz).</li>
              <li><strong>Ödeme Seçenekleri:</strong> <?= e(site_config('pricing.payment_summary')) ?>.</li>
              <li><strong>Çalışma Saatleri:</strong> Pazartesi–Cumartesi 09:00–18:00 (Pazar günleri WhatsApp üzerinden Pazartesi için ön randevu alınır).</li>
              <li><strong>İşçilik Garantisi:</strong> İşin niteliğine göre işçilik garantisi; aynı arıza tekrarında ücretsiz müdahale.</li>
            </ul>
          </div>

          <div class="bs-disclaimer-box">
            <strong>Bağımsız Özel Servis Bilgilendirmesi:</strong> <?= e(site_config('legal.independent_notice')) ?>
          </div>
        </div>
      </div>

      <div class="col-lg-4">
        <div class="bs-sidebar-box">
          <h3><?= e($region['name']) ?> Hızlı Çağrı</h3>
          <p style="font-size:14px;margin-bottom:16px;"><?= e($region['name']) ?> bölgesinde ev tipi beyaz eşya, klima, kombi ve ticari soğutma arızaları için hemen ulaşın.</p>
          <div class="d-grid gap-2">
            <a href="<?= e(tel_link()) ?>" class="bs-btn bs-btn--accent"><i class="fa-solid fa-phone"></i> <?= e(site_config('contact.phone_display')) ?></a>
            <a href="<?= e(wa_link('Merhaba Burak Soğutma, ' . $region['name'] . ' bölgesinden teknik servis randevusu almak istiyorum.')) ?>" target="_blank" rel="noopener" class="bs-btn bs-btn--whatsapp"><i class="fa-brands fa-whatsapp"></i> WhatsApp Randevu</a>
            <a href="<?= e(url('/iletisim')) ?>" class="bs-btn bs-btn--outline">Online Servis Formu</a>
          </div>
        </div>

        <div class="bs-sidebar-box">
          <h3>Diğer Hizmet Bölgeleri</h3>
          <ul class="bs-sidebar-nav">
            <?php foreach ($regions as $r): ?>
            <li>
              <a href="<?= e(url('/bolgelerimiz/' . $r['slug'])) ?>" class="<?= $r['slug'] === $region['slug'] ? 'active' : '' ?>">
                <span><?= e($r['name']) ?> (<?= e($r['city']) ?>)</span>
                <i class="fa-solid fa-angle-right"></i>
              </a>
            </li>
            <?php endforeach; ?>
          </ul>
        </div>
      </div>
    </div>
  </div>
</section>

<?php if (!empty($region['faqs'])): ?>
<div class="cs-height_100 cs-height_lg_60"></div>
<?php View::partial('faq-accordion', ['faqs' => $region['faqs'], 'heading' => $region['name'] . ' Teknik Servis SSS']); ?>
<?php endif; ?>

<div class="cs-height_100 cs-height_lg_60"></div>
<?php View::partial('reviews-slider', ['reviews' => $reviews, 'limit' => 3]); ?>
<div class="cs-height_100 cs-height_lg_60"></div>
<?php View::partial('cta-banner', [
    'title' => $region['name'] . ' İçin Aynı Gün Yerinde Servis',
    'waMessage' => 'Merhaba Burak Soğutma, ' . $region['name'] . ' bölgesinden teknik servis talep ediyorum.',
]); ?>
<div class="cs-height_100 cs-height_lg_60"></div>
