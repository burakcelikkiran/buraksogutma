<?php
declare(strict_types=1);
$reviews = $reviews ?? load_data('reviews');
$limit = $limit ?? 6;
$items = array_slice($reviews, 0, $limit);
?>
<section>
  <div class="container">
    <div class="row align-items-end mb-4">
      <div class="col-lg-8">
        <div class="cs-section_heading cs-style1">
          <h3 class="cs-section_subtitle">Google Müşteri Değerlendirmeleri</h3>
          <h2 class="cs-section_title">Bölgemizden Gerçek Müşteri Yorumları</h2>
        </div>
      </div>
      <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
        <a href="<?= e(site_config('contact.maps_profile_url')) ?>" target="_blank" rel="noopener" class="bs-btn bs-btn--outline bs-btn--sm">
          <i class="fa-brands fa-google"></i> Google Profilimizi Gör
        </a>
      </div>
    </div>
    <div class="cs-height_25 cs-height_lg_20"></div>
    <div class="row g-4">
      <?php foreach ($items as $rev): ?>
      <div class="col-lg-4 col-md-6">
        <div class="bs-review-card">
          <div class="bs-review-stars" aria-label="<?= (int) $rev['rating'] ?> üzerinden 5 yıldız">
            <?php for ($i = 0; $i < (int) $rev['rating']; $i++): ?>
              <i class="fa-solid fa-star"></i>
            <?php endfor; ?>
          </div>
          <p class="bs-review-text">"<?= e($rev['text']) ?>"</p>
          <div class="bs-review-author">
            <div>
              <strong><?= e($rev['author']) ?></strong>
              <span><?= e($rev['region']) ?> · <?= e($rev['service']) ?></span>
            </div>
            <span style="color:#FF4A17;"><i class="fa-brands fa-google"></i></span>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
