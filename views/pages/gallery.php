<?php
declare(strict_types=1);
/** @var array $breadcrumbs */
/** @var array $gallery */
View::partial('page-hero', [
    'title' => 'Çalışmalarımız',
    'subtitle' => 'Çayırova, Gebze, Darıca, Bayramoğlu, Tuzla, Pendik ve çevre köylerde gerçekleştirdiğimiz yerinde bakım ve onarım çalışmalarımızdan kareler.',
    'breadcrumbs' => $breadcrumbs,
]);
?>
<div class="cs-height_90 cs-height_lg_55"></div>
<section>
  <div class="container">
    <div class="cs-portfolio_1_heading">
      <div class="cs-section_heading cs-style1">
        <h3 class="cs-section_subtitle">Yerinde Teknik Servis</h3>
        <h2 class="cs-section_title">Sahadan Seçilmiş Çalışmalar</h2>
      </div>
      <div class="cs-isotop_filter cs-style1">
        <ul class="cs-mp0 cs-center">
          <li class="active"><a href="#" data-filter="*">Tümü</a></li>
          <li><a href="#" data-filter=".sogutma">Buzdolabı &amp; Soğutma</a></li>
          <li><a href="#" data-filter=".yikama">Çamaşır &amp; Bulaşık</a></li>
          <li><a href="#" data-filter=".iklimlendirme">Klima &amp; Kombi</a></li>
          <li><a href="#" data-filter=".ticari">Ticari Soğutma</a></li>
        </ul>
      </div>
    </div>

    <div class="cs-height_55 cs-height_lg_30"></div>

    <div class="cs-isotop cs-style1 cs-isotop_col_3 cs-has_gutter_24 cs-lightgallery">
      <div class="cs-grid_sizer"></div>
      <?php foreach ($gallery as $g): ?>
      <div class="cs-isotop_item <?= e($g['category_class']) ?>">
        <a href="<?= e(url($g['image'])) ?>" class="bs-gallery-card cs-lightbox_item" data-sub-html="<h4><?= e($g['title']) ?></h4><p><?= e($g['region']) ?> — <?= e($g['summary']) ?></p>">
          <img src="<?= e(url($g['image'])) ?>" alt="<?= e($g['title']) ?> — <?= e($g['region']) ?>" width="800" height="600" loading="lazy" decoding="async">
          <div class="bs-gallery-card_overlay">
            <span style="display:inline-block;color:#FF4A17;font-size:12px;font-weight:600;text-transform:uppercase;margin-bottom:4px;"><?= e($g['region']) ?> · <?= e($g['category_label']) ?></span>
            <h3><?= e($g['title']) ?></h3>
            <span><?= e($g['summary']) ?></span>
          </div>
        </a>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<div class="cs-height_100 cs-height_lg_60"></div>
<?php View::partial('cta-banner', [
    'title' => 'Cihazınız İçin de Aynı Özenle Yanınızdayız',
]); ?>
<div class="cs-height_100 cs-height_lg_60"></div>
