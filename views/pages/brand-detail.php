<?php
declare(strict_types=1);
/** @var array $breadcrumbs */
/** @var array $brand */
/** @var array $brands */
/** @var array $services */
/** @var array $regions */
View::partial('page-hero', [
    'title' => $brand['name'] . ' Özel Teknik Servisi',
    'subtitle' => $brand['hero_subtitle'],
    'breadcrumbs' => $breadcrumbs,
]);
?>
<div class="cs-height_90 cs-height_lg_55"></div>
<section>
  <div class="container">
    <div class="bs-disclaimer-box mb-5">
      <strong>Bağımsız Özel Servis Beyanı:</strong> Burak Soğutma, <strong><?= e($brand['name']) ?></strong> markasının yetkili servisi değildir. Garanti süresi sona ermiş <?= e($brand['name']) ?> cihazları için 1996'dan beri bağımsız özel teknik servis olarak yerinde bakım ve onarım hizmeti sunmaktayız.
    </div>

    <div class="row g-5">
      <div class="col-lg-8">
        <div class="bs-prose">
          <h2><?= e($brand['name']) ?> Cihazları İçin Yerinde Bakım ve Onarım</h2>
          <?php foreach ($brand['paragraphs'] as $p): ?>
            <p><?= e($p) ?></p>
          <?php endforeach; ?>

          <h2><?= e($brand['name']) ?> Ürünlerinde Sık Karşılaşılan Teknik Durumlar</h2>
          <ul class="bs-check-list">
            <?php foreach ($brand['common_issues'] as $issue): ?>
              <li><?= e($issue) ?></li>
            <?php endforeach; ?>
          </ul>

          <h2>Yedek Parça, Fiyat ve Garanti Yaklaşımımız</h2>
          <div class="bs-price-strip my-4">
            <ul class="bs-check-list mb-0">
              <li><strong>Öncelikli Parça Seçimi:</strong> <?= e($brand['name']) ?> cihazlarında önceliğimiz orijinal veya yüksek kaliteli uyumlu muadil parçalardır; muadil parça kullanılacaksa önceden açıkça bildirilir.</li>
              <li><strong>Servis Başlangıç Bedeli:</strong> <?= e(site_config('pricing.starting_fee_display')) ?> — onayınız alınmadan işlem yapılmaz.</li>
              <li><strong>Ödeme:</strong> <?= e(site_config('pricing.payment_summary')) ?>.</li>
              <li><strong>Garanti:</strong> İşin niteliğine göre işçilik garantisi verilir; aynı arıza tekrarında ücretsiz müdahale yapılır.</li>
            </ul>
          </div>

          <h2><?= e($brand['name']) ?> Özel Servis Verdiğimiz Bölgeler</h2>
          <div class="d-flex flex-wrap gap-2 mb-4">
            <?php foreach ($regions as $r): ?>
              <a href="<?= e(url('/bolgelerimiz/' . $r['slug'])) ?>" class="bs-btn bs-btn--outline bs-btn--sm"><?= e($r['name']) ?></a>
            <?php endforeach; ?>
          </div>

          <h2>İlgili Teknik Servis Hizmetlerimiz</h2>
          <div class="d-flex flex-wrap gap-2">
            <?php foreach (array_slice($services, 0, 10) as $s): ?>
              <a href="<?= e(url('/hizmetlerimiz/' . $s['slug'])) ?>" class="bs-btn bs-btn--outline bs-btn--sm"><?= e($s['short_name'] ?? $s['name']) ?></a>
            <?php endforeach; ?>
          </div>
        </div>
      </div>

      <div class="col-lg-4">
        <div class="bs-sidebar-box">
          <h3><?= e($brand['name']) ?> Servis Randevusu</h3>
          <p style="font-size:14px;margin-bottom:16px;"><?= e($brand['name']) ?> cihazınızdaki arızayı paylaşın, yerinde teknik destek planlayalım.</p>
          <div class="d-grid gap-2">
            <a href="<?= e(tel_link()) ?>" class="bs-btn bs-btn--accent"><i class="fa-solid fa-phone"></i> <?= e(site_config('contact.phone_display')) ?></a>
            <a href="<?= e(wa_link('Merhaba Burak Soğutma, ' . $brand['name'] . ' marka cihazım için özel teknik servis desteği almak istiyorum.')) ?>" target="_blank" rel="noopener" class="bs-btn bs-btn--whatsapp"><i class="fa-brands fa-whatsapp"></i> WhatsApp'tan Yaz</a>
            <a href="<?= e(url('/iletisim')) ?>" class="bs-btn bs-btn--outline">Online Servis Formu</a>
          </div>
        </div>

        <div class="bs-sidebar-box">
          <h3>Diğer Markalar</h3>
          <ul class="bs-sidebar-nav">
            <?php foreach ($brands as $b): ?>
            <li>
              <a href="<?= e(url('/markalar/' . $b['slug'])) ?>" class="<?= $b['slug'] === $brand['slug'] ? 'active' : '' ?>">
                <span><?= e($b['name']) ?> Özel Servis</span>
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

<?php if (!empty($brand['faqs'])): ?>
<div class="cs-height_100 cs-height_lg_60"></div>
<?php View::partial('faq-accordion', ['faqs' => $brand['faqs'], 'heading' => $brand['name'] . ' Özel Servis SSS']); ?>
<?php endif; ?>

<div class="cs-height_100 cs-height_lg_60"></div>
<?php View::partial('cta-banner', [
    'title' => $brand['name'] . ' Cihazınız İçin Yerinde Özel Servis',
    'waMessage' => 'Merhaba Burak Soğutma, ' . $brand['name'] . ' cihazım için yerinde teknik servis randevusu almak istiyorum.',
]); ?>
<div class="cs-height_100 cs-height_lg_60"></div>
