<?php
declare(strict_types=1);
/** @var array $breadcrumbs */
/** @var array $regions */
/** @var array $services */
View::partial('page-hero', [
    'title' => 'Hizmet Bölgelerimiz',
    'subtitle' => 'Kocaeli (Çayırova, Gebze, Darıca, Bayramoğlu, Köyler) ve İstanbul (Tuzla, Pendik, Köyler) genelinde aynı gün yerinde beyaz eşya ve soğutma servisi.',
    'breadcrumbs' => $breadcrumbs,
]);
?>
<div class="cs-height_100 cs-height_lg_60"></div>
<section>
  <div class="container">
    <div class="row g-4 mb-5">
      <?php foreach ($regions as $r): ?>
      <div class="col-lg-4 col-md-6">
        <div class="bs-card d-flex flex-column">
          <div class="bs-card_icon"><i class="fa-solid fa-location-dot"></i></div>
          <div class="bs-card_step"><?= e($r['city']) ?></div>
          <h3><a href="<?= e(url('/bolgelerimiz/' . $r['slug'])) ?>"><?= e($r['name']) ?> Özel Servis</a></h3>
          <p class="mb-3" style="flex:1;"><?= e($r['short_desc']) ?></p>
          <a href="<?= e(url('/bolgelerimiz/' . $r['slug'])) ?>" class="bs-media-card_link">
            <span><?= e($r['name']) ?> Servis Detayı</span>
            <i class="fa-solid fa-arrow-right"></i>
          </a>
        </div>
      </div>
      <?php endforeach; ?>
    </div>

    <div class="row g-4 align-items-center">
      <div class="col-lg-5">
        <div class="bs-card">
          <h3>Merkez Atölyemiz: Çayırova</h3>
          <p style="margin-bottom:16px;">Çayırova Fatih Caddesi Yeni Mahalle'deki merkezimizden tüm yakın ilçelere kısa sürede ulaşıyor, cihazınızı yerinde inceleyip aynı gün çözüm üretiyoruz.</p>
          <ul class="bs-check-list mb-3">
            <li><strong>Adres:</strong> <?= e(site_config('contact.address_full')) ?></li>
            <li><strong>Saatler:</strong> Pzt–Cmt 09:00–18:00 · Pazar Kapalı</li>
            <li><strong>Pazar Ön Randevu:</strong> WhatsApp'tan mesaj bırakabilirsiniz</li>
            <li><strong>Başlangıç Bedeli:</strong> <?= e(site_config('pricing.starting_fee_display')) ?> (<?= e(site_config('pricing.payment_summary')) ?>)</li>
          </ul>
          <div class="bs-btn-group">
            <a href="<?= e(tel_link()) ?>" class="bs-btn bs-btn--accent bs-btn--sm"><i class="fa-solid fa-phone"></i> Ara</a>
            <a href="<?= e(wa_link()) ?>" target="_blank" rel="noopener" class="bs-btn bs-btn--whatsapp bs-btn--sm"><i class="fa-brands fa-whatsapp"></i> WhatsApp</a>
          </div>
        </div>
      </div>
      <div class="col-lg-7">
        <div class="bs-map-wrap">
          <iframe src="<?= e(site_config('contact.maps_embed_url')) ?>" title="Burak Soğutma Hizmet Bölgeleri Haritası" allowfullscreen loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>
        </div>
      </div>
    </div>
  </div>
</section>
<div class="cs-height_100 cs-height_lg_60"></div>
<?php View::partial('cta-banner'); ?>
<div class="cs-height_100 cs-height_lg_60"></div>
