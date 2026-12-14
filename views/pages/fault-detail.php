<?php
declare(strict_types=1);
/** @var array $breadcrumbs */
/** @var array $fault */
/** @var array $faults */
/** @var array|null $relatedService */
View::partial('page-hero', [
    'title' => $fault['title'],
    'subtitle' => $fault['hero_subtitle'],
    'breadcrumbs' => $breadcrumbs,
]);
?>
<div class="cs-height_90 cs-height_lg_55"></div>
<section>
  <div class="container">
    <div class="row g-5">
      <div class="col-lg-8">
        <div class="bs-prose mb-4">
          <p><?= e($fault['intro']) ?></p>
        </div>

        <div class="d-flex flex-column gap-4">
          <?php foreach ($fault['items'] as $idx => $item): ?>
          <article class="bs-card">
            <div class="bs-card_step">Arıza #<?= $idx + 1 ?></div>
            <h2 style="font-size:23px;margin-bottom:14px;"><?= e($item['title']) ?></h2>
            <p style="margin-bottom:12px;"><strong style="color:#FEFEFE;">Olası Nedenler:</strong> <?= e($item['causes']) ?></p>
            <p style="margin-bottom:12px;"><strong style="color:#FEFEFE;">Evde Güvenli Ön Kontrol:</strong> <?= e($item['self_check']) ?></p>
            <p class="mb-0"><strong style="color:#FF4A17;">Yerinde Teknik Çözümümüz:</strong> <?= e($item['pro_fix']) ?></p>
          </article>
          <?php endforeach; ?>
        </div>

        <?php if ($relatedService): ?>
        <div class="bs-price-strip mt-5">
          <h3 style="margin-bottom:8px;">İlgili Hizmetimiz: <?= e($relatedService['name']) ?></h3>
          <p style="margin-bottom:14px;"><?= e($relatedService['excerpt']) ?></p>
          <a href="<?= e(url('/hizmetlerimiz/' . $relatedService['slug'])) ?>" class="bs-btn bs-btn--accent bs-btn--sm">
            <span><?= e($relatedService['name']) ?> Sayfasına Git</span>
            <i class="fa-solid fa-arrow-right"></i>
          </a>
        </div>
        <?php endif; ?>
      </div>

      <div class="col-lg-4">
        <div class="bs-sidebar-box">
          <h3>Arıza Devam mı Ediyor?</h3>
          <p style="font-size:14px;margin-bottom:16px;">Ön kontrollerden sonra sorun sürüyorsa cihazı zorlamadan yerinde tespit için bize ulaşabilirsiniz. Servis başlangıç bedeli <?= e(site_config('pricing.starting_fee_display')) ?>'dir.</p>
          <div class="d-grid gap-2">
            <a href="<?= e(tel_link()) ?>" class="bs-btn bs-btn--accent"><i class="fa-solid fa-phone"></i> <?= e(site_config('contact.phone_display')) ?></a>
            <a href="<?= e(wa_link('Merhaba Burak Soğutma, ' . $fault['title'] . ' hakkında yerinde servis desteği almak istiyorum.')) ?>" target="_blank" rel="noopener" class="bs-btn bs-btn--whatsapp"><i class="fa-brands fa-whatsapp"></i> WhatsApp'tan Yaz</a>
          </div>
        </div>

        <div class="bs-sidebar-box">
          <h3>Diğer Arıza Kategorileri</h3>
          <ul class="bs-sidebar-nav">
            <?php foreach ($faults as $f): ?>
            <li>
              <a href="<?= e(url('/arizalar/' . $f['slug'])) ?>" class="<?= $f['slug'] === $fault['slug'] ? 'active' : '' ?>">
                <span><?= e($f['title']) ?></span>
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

<?php if (!empty($fault['faqs'])): ?>
<div class="cs-height_100 cs-height_lg_60"></div>
<?php View::partial('faq-accordion', ['faqs' => $fault['faqs'], 'heading' => $fault['title'] . ' Hakkında Sık Sorulanlar']); ?>
<?php endif; ?>

<div class="cs-height_100 cs-height_lg_60"></div>
<?php View::partial('cta-banner'); ?>
<div class="cs-height_100 cs-height_lg_60"></div>
