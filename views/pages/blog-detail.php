<?php
declare(strict_types=1);
/** @var array $breadcrumbs */
/** @var array $post */
/** @var array $recentPosts */
/** @var array $services */
/** @var array $regions */
View::partial('page-hero', [
    'title' => $post['title'],
    'subtitle' => $post['category'] . ' · ' . $post['date_display'] . ' · ' . $post['read_time'],
    'breadcrumbs' => $breadcrumbs,
]);
?>
<div class="cs-height_90 cs-height_lg_55"></div>
<section>
  <div class="container">
    <div class="row g-5">
      <div class="col-lg-8">
        <article class="cs-post cs-style2">
          <div class="mb-4">
            <img src="<?= e(url($post['image'])) ?>" alt="<?= e($post['title']) ?>" class="w-100 cs-radius_15" width="960" height="580" decoding="async">
          </div>

          <div class="bs-prose">
            <p style="font-size:18px;color:#FEFEFE;font-weight:500;"><?= e($post['lead']) ?></p>

            <?php foreach ($post['sections'] as $sec): ?>
              <h2><?= e($sec['h2']) ?></h2>
              <?php foreach ($sec['paragraphs'] as $p): ?>
                <p><?= e($p) ?></p>
              <?php endforeach; ?>
              <?php if (!empty($sec['bullets'])): ?>
                <ul class="bs-check-list">
                  <?php foreach ($sec['bullets'] as $b): ?>
                    <li><?= e($b) ?></li>
                  <?php endforeach; ?>
                </ul>
              <?php endif; ?>
            <?php endforeach; ?>

            <div class="bs-price-strip my-4">
              <h3 style="margin-top:0;margin-bottom:8px;">Yerinde Teknik Destek Gerekiyor mu?</h3>
              <p style="margin-bottom:14px;">Burak Soğutma olarak 1996'dan beri Çayırova, Gebze, Darıca, Bayramoğlu, Tuzla, Pendik ve çevre köylerde yerinde arıza tespiti ve garantili onarım sunuyoruz. Servis başlangıç bedeli <?= e(site_config('pricing.starting_fee_display')) ?>'dir; onayınız olmadan hiçbir işleme başlanmaz.</p>
              <div class="bs-btn-group">
                <a href="<?= e(tel_link()) ?>" class="bs-btn bs-btn--accent bs-btn--sm"><i class="fa-solid fa-phone"></i> <?= e(site_config('contact.phone_display')) ?></a>
                <a href="<?= e(wa_link('Merhaba Burak Soğutma, "' . $post['title'] . '" yazınızı okudum, teknik destek almak istiyorum.')) ?>" target="_blank" rel="noopener" class="bs-btn bs-btn--whatsapp bs-btn--sm"><i class="fa-brands fa-whatsapp"></i> WhatsApp'tan Yaz</a>
                <?php if (!empty($post['related_service_slug'])): ?>
                  <a href="<?= e(url('/hizmetlerimiz/' . $post['related_service_slug'])) ?>" class="bs-btn bs-btn--outline bs-btn--sm">İlgili Hizmet Sayfası</a>
                <?php endif; ?>
              </div>
            </div>
          </div>
        </article>
      </div>

      <div class="col-lg-4">
        <div class="bs-sidebar-box">
          <h3>Hızlı Servis Hattı</h3>
          <p style="font-size:14px;margin-bottom:14px;">Cihazınızda benzer bir belirti varsa zorlamadan ekibimizden bilgi alın.</p>
          <div class="d-grid gap-2">
            <a href="<?= e(tel_link()) ?>" class="bs-btn bs-btn--accent"><i class="fa-solid fa-phone"></i> <?= e(site_config('contact.phone_display')) ?></a>
            <a href="<?= e(wa_link()) ?>" target="_blank" rel="noopener" class="bs-btn bs-btn--whatsapp"><i class="fa-brands fa-whatsapp"></i> WhatsApp</a>
          </div>
        </div>

        <div class="bs-sidebar-box">
          <h3>Diğer Blog Yazıları</h3>
          <ul class="bs-sidebar-nav">
            <?php foreach ($recentPosts as $rp): ?>
            <li>
              <a href="<?= e(url('/blog/' . $rp['slug'])) ?>">
                <span><?= e($rp['title']) ?></span>
                <i class="fa-solid fa-angle-right ms-2"></i>
              </a>
            </li>
            <?php endforeach; ?>
          </ul>
        </div>

        <div class="bs-sidebar-box">
          <h3>Hizmet Bölgelerimiz</h3>
          <div class="d-flex flex-wrap gap-2">
            <?php foreach ($regions as $r): ?>
              <a href="<?= e(url('/bolgelerimiz/' . $r['slug'])) ?>" class="bs-btn bs-btn--outline bs-btn--sm"><?= e($r['name']) ?></a>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<?php if (!empty($post['faqs'])): ?>
<div class="cs-height_100 cs-height_lg_60"></div>
<?php View::partial('faq-accordion', ['faqs' => $post['faqs'], 'heading' => 'Konuyla İlgili Sık Sorulanlar']); ?>
<?php endif; ?>

<div class="cs-height_100 cs-height_lg_60"></div>
<?php View::partial('cta-banner'); ?>
<div class="cs-height_100 cs-height_lg_60"></div>
