<?php
declare(strict_types=1);
/** @var array $breadcrumbs */
/** @var array $faults */
/** @var array $services */
View::partial('page-hero', [
    'title' => 'En Sık Görülen Beyaz Eşya Arızaları',
    'subtitle' => 'Cihaz grubunuza göre en sık karşılaşılan arıza belirtileri, olası teknik nedenleri ve servis çağırmadan önce yapabileceğiniz güvenli temel kontroller.',
    'breadcrumbs' => $breadcrumbs,
]);
?>
<div class="cs-height_90 cs-height_lg_55"></div>
<section>
  <div class="container">
    <div class="bs-disclaimer-box mb-5">
      <strong>Güvenlik Hatırlatması:</strong> Elektrik kaçağı, yanık kokusu, gaz kokusu veya su sızıntısı fark ettiğinizde cihazın fişini çekin / vanasını kapatın ve kendiniz müdahale etmeden doğrudan <a href="<?= e(tel_link()) ?>" style="color:#FF4A17;text-decoration:underline;"><?= e(site_config('contact.phone_display')) ?></a> üzerinden teknik destek alın.
    </div>

    <div class="row g-4">
      <?php foreach ($faults as $f): ?>
      <div class="col-lg-6">
        <div class="bs-card d-flex flex-column">
          <div class="d-flex align-items-center gap-3 mb-3">
            <div class="bs-card_icon mb-0"><i class="<?= e($f['icon']) ?>"></i></div>
            <div>
              <h2 style="font-size:22px;margin:0;"><a href="<?= e(url('/arizalar/' . $f['slug'])) ?>"><?= e($f['title']) ?></a></h2>
              <span style="font-size:13px;color:rgba(254,254,254,0.6);"><?= count($f['items']) ?> Sık Arıza Başlığı</span>
            </div>
          </div>
          <p class="mb-3"><?= e($f['excerpt']) ?></p>
          <ul class="bs-check-list mb-3" style="flex:1;">
            <?php foreach (array_slice($f['items'], 0, 4) as $item): ?>
              <li><?= e($item['title']) ?></li>
            <?php endforeach; ?>
          </ul>
          <a href="<?= e(url('/arizalar/' . $f['slug'])) ?>" class="bs-media-card_link">
            <span>Tüm Arıza Detaylarını İncele</span>
            <i class="fa-solid fa-arrow-right"></i>
          </a>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<div class="cs-height_100 cs-height_lg_60"></div>
<?php View::partial('cta-banner'); ?>
<div class="cs-height_100 cs-height_lg_60"></div>
