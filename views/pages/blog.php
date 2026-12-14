<?php
declare(strict_types=1);
/** @var array $breadcrumbs */
/** @var array $posts */
/** @var array $services */
View::partial('page-hero', [
    'title' => 'Blog & Teknik Bakım Rehberi',
    'subtitle' => "1996'dan beri sahada edindiğimiz tecrübeyi, beyaz eşya ve soğutma cihazlarınızı daha uzun ömürlü kullanmanız için sade bir dille paylaşıyoruz.",
    'breadcrumbs' => $breadcrumbs,
]);
?>
<div class="cs-height_90 cs-height_lg_55"></div>
<section>
  <div class="container">
    <div class="row g-4">
      <?php foreach ($posts as $post): ?>
      <div class="col-lg-4 col-md-6">
        <article class="bs-media-card">
          <a href="<?= e(url('/blog/' . $post['slug'])) ?>" class="bs-media-card_img">
            <img src="<?= e(url($post['image'])) ?>" alt="<?= e($post['title']) ?>" width="640" height="400" loading="lazy" decoding="async">
            <span class="bs-media-card_badge"><?= e($post['category']) ?></span>
          </a>
          <div class="bs-media-card_body">
            <div style="font-size:13px;color:rgba(254,254,254,0.55);margin-bottom:8px;"><?= e($post['date_display']) ?> · <?= e($post['read_time']) ?></div>
            <h2 style="font-size:20px;margin-bottom:10px;"><a href="<?= e(url('/blog/' . $post['slug'])) ?>"><?= e($post['title']) ?></a></h2>
            <p><?= e($post['excerpt']) ?></p>
            <a href="<?= e(url('/blog/' . $post['slug'])) ?>" class="bs-media-card_link">
              <span>Devamını Oku</span>
              <i class="fa-solid fa-arrow-right"></i>
            </a>
          </div>
        </article>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<div class="cs-height_100 cs-height_lg_60"></div>
<?php View::partial('cta-banner'); ?>
<div class="cs-height_100 cs-height_lg_60"></div>
