<?php
declare(strict_types=1);
/** @var array $breadcrumbs */
/** @var array $service */
/** @var array $services */
/** @var array $regions */
/** @var array $brands */
/** @var array|null $relatedFault */
View::partial('page-hero', [
    'title' => $service['name'],
    'subtitle' => $service['hero_subtitle'],
    'breadcrumbs' => $breadcrumbs,
]);
?>
<div class="cs-height_100 cs-height_lg_60"></div>
<section>
  <div class="container">
    <div class="row g-5">
      <div class="col-lg-8">
        <div class="mb-4">
          <img src="<?= e(url($service['image'])) ?>" alt="<?= e($service['name']) ?> — Burak Soğutma Özel Servis" class="w-100 cs-radius_15" width="960" height="600" decoding="async">
        </div>

        <div class="bs-prose">
          <h2>Yerinde <?= e($service['name']) ?> Nasıl Sunuyoruz?</h2>
          <?php foreach ($service['paragraphs'] as $p): ?>
            <p><?= e($p) ?></p>
          <?php endforeach; ?>

          <h2><?= e($service['name']) ?> Kapsamında En Sık Giderdiğimiz Arızalar</h2>
          <ul class="bs-check-list">
            <?php foreach ($service['common_issues'] as $issue): ?>
              <li><?= e($issue) ?></li>
            <?php endforeach; ?>
          </ul>

          <h2>Şeffaf Ücret, Ödeme ve Garanti Bilgisi</h2>
          <div class="bs-price-strip my-4">
            <ul class="bs-check-list mb-0">
              <li><strong>Servis Başlangıç Bedeli:</strong> <?= e(site_config('pricing.starting_fee_display')) ?> — arıza tespiti sonrasında parça ve işçilik maliyeti açıkça paylaşılır.</li>
              <li><strong>Onaylı İşlem:</strong> Onayınız alınmadan hiçbir onarım ya da parça değişimi yapılmaz.</li>
              <li><strong>İşçilik Garantisi:</strong> <?= e(site_config('pricing.warranty_note')) ?></li>
              <li><strong>Ödeme Yöntemleri:</strong> <?= e(site_config('pricing.payment_summary')) ?>.</li>
            </ul>
          </div>

          <?php if ($relatedFault): ?>
          <div class="bs-card my-4">
            <h3 style="margin-bottom:8px;">İlgili Arıza Rehberi: <?= e($relatedFault['title']) ?></h3>
            <p style="margin-bottom:14px;"><?= e($relatedFault['excerpt']) ?></p>
            <a href="<?= e(url('/arizalar/' . $relatedFault['slug'])) ?>" class="bs-media-card_link">
              <span>Arıza Belirtileri ve Güvenli Ön Kontrolleri İncele</span>
              <i class="fa-solid fa-arrow-right"></i>
            </a>
          </div>
          <?php endif; ?>

          <h2><?= e($service['name']) ?> Verdiğimiz Bölgeler</h2>
          <div class="d-flex flex-wrap gap-2 mb-4">
            <?php foreach ($regions as $r): ?>
              <a href="<?= e(url('/bolgelerimiz/' . $r['slug'])) ?>" class="bs-btn bs-btn--outline bs-btn--sm"><?= e($r['name']) ?></a>
            <?php endforeach; ?>
          </div>

          <h2>Özel Servis Verdiğimiz Başlıca Markalar</h2>
          <div class="d-flex flex-wrap gap-2 mb-3">
            <?php foreach ($brands as $b): ?>
              <a href="<?= e(url('/markalar/' . $b['slug'])) ?>" class="bs-btn bs-btn--outline bs-btn--sm"><?= e($b['name']) ?></a>
            <?php endforeach; ?>
          </div>
          <div class="bs-disclaimer-box mt-3">
            <strong>Bağımsız Özel Servis Notu:</strong> Burak Soğutma, listelenen markaların yetkili servisi değil; garanti dışı cihazlara yerinde destek sunan bağımsız özel teknik servistir.
          </div>
        </div>
      </div>

      <div class="col-lg-4">
        <div class="bs-sidebar-box">
          <h3>Hemen Destek Alın</h3>
          <p style="font-size:14px;margin-bottom:18px;"><?= e($service['name']) ?> için Çayırova, Gebze, Darıca, Bayramoğlu, Tuzla, Pendik ve Köylerde aynı gün yerinde randevu.</p>
          <div class="d-grid gap-2">
            <a href="<?= e(tel_link()) ?>" class="bs-btn bs-btn--accent"><i class="fa-solid fa-phone"></i> <?= e(site_config('contact.phone_display')) ?></a>
            <a href="<?= e(wa_link('Merhaba Burak Soğutma, ' . $service['name'] . ' için yerinde destek almak istiyorum.')) ?>" target="_blank" rel="noopener" class="bs-btn bs-btn--whatsapp"><i class="fa-brands fa-whatsapp"></i> WhatsApp'tan Yaz</a>
            <a href="<?= e(url('/iletisim')) ?>" class="bs-btn bs-btn--outline">Online Servis Formu</a>
          </div>
        </div>

        <div class="bs-sidebar-box">
          <h3>Diğer Hizmetlerimiz</h3>
          <ul class="bs-sidebar-nav">
            <?php foreach ($services as $s): ?>
            <li>
              <a href="<?= e(url('/hizmetlerimiz/' . $s['slug'])) ?>" class="<?= $s['slug'] === $service['slug'] ? 'active' : '' ?>">
                <span><?= e($s['name']) ?></span>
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

<?php if (!empty($service['faqs'])): ?>
<div class="cs-height_100 cs-height_lg_60"></div>
<?php View::partial('faq-accordion', ['faqs' => $service['faqs'], 'heading' => $service['name'] . ' Hakkında Sık Sorulanlar']); ?>
<?php endif; ?>

<div class="cs-height_100 cs-height_lg_60"></div>
<?php View::partial('cta-banner', [
    'title' => $service['name'] . ' İçin Hemen Randevu Alın',
    'waMessage' => 'Merhaba Burak Soğutma, ' . $service['name'] . ' için randevu talep ediyorum.',
]); ?>
<div class="cs-height_100 cs-height_lg_60"></div>
