<?php
declare(strict_types=1);
$reviews = $reviews ?? load_data('reviews');
?>
<section>
  <div class="container">
    <div class="row align-items-end mb-4">
      <div class="col-lg-8">
        <div class="cs-section_heading cs-style1">
          <h3 class="cs-section_subtitle">Google Müşteri Değerlendirmeleri</h3>
          <h2 class="cs-section_title">Bölgemizden Gerçek Müşteri Yorumları</h2>
          <div class="bs-google-badge">
            <i class="fa-brands fa-google" style="color:#FF4A17;"></i>
            <strong>5,0</strong>
            <span class="stars" aria-label="5 üzerinden 5 yıldız">★★★★★</span>
            <span style="color:rgba(254,254,254,0.72);">(10 Google Yorumu)</span>
          </div>
        </div>
      </div>
      <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
        <a href="<?= e(site_config('contact.maps_profile_url')) ?>" target="_blank" rel="noopener" class="bs-btn bs-btn--outline bs-btn--sm">
          <i class="fa-brands fa-google"></i> Tüm Google Yorumlarını Gör
        </a>
      </div>
    </div>
    <div class="cs-height_25 cs-height_lg_20"></div>
    <div class="bs-slider-wrap">
      <div class="bs-slider" data-bs-slider="reviews">
        <?php foreach ($reviews as $rev): ?>
        <div>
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
                <span><?= e($rev['date'] ?? 'Google Yorumu') ?></span>
              </div>
              <a href="<?= e(site_config('contact.maps_profile_url')) ?>" target="_blank" rel="noopener" aria-label="Google Yorumu" style="color:#FF4A17;"><i class="fa-brands fa-google"></i></a>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>
