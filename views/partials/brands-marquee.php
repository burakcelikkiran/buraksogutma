<?php
declare(strict_types=1);
$brands = $brands ?? load_data('brands');
?>
<section>
  <div class="cs-moving_text_wrap cs-bold cs-primary_font">
    <div class="cs-moving_text_in">
      <div class="cs-moving_text">20 Markada Yerinde Bağımsız Özel Teknik Servis · 1996'dan Beri ·</div>
      <div class="cs-moving_text">20 Markada Yerinde Bağımsız Özel Teknik Servis · 1996'dan Beri ·</div>
    </div>
  </div>
  <div class="cs-height_70 cs-height_lg_45"></div>
  <div class="container">
    <div class="row align-items-end mb-4">
      <div class="col-lg-8">
        <div class="cs-section_heading cs-style1">
          <h3 class="cs-section_subtitle">Bakım ve Onarım Hizmeti Verdiğimiz Markalar</h3>
          <h2 class="cs-section_title">20 Marka İçin Özel Teknik Destek</h2>
        </div>
      </div>
      <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
        <a href="<?= e(url('/markalar')) ?>" class="cs-text_btn">
          <span>Tüm Marka Sayfaları</span>
          <i class="fa-solid fa-arrow-right ms-2"></i>
        </a>
      </div>
    </div>
    <div class="row g-3">
      <?php foreach ($brands as $b): ?>
      <div class="col-xl-3 col-lg-3 col-md-4 col-6">
        <a href="<?= e(url('/markalar/' . $b['slug'])) ?>" class="bs-brand-pill">
          <span><?= e($b['name']) ?></span>
          <small>Özel Servis <i class="fa-solid fa-angle-right"></i></small>
        </a>
      </div>
      <?php endforeach; ?>
    </div>
    <div class="bs-disclaimer-box mt-4">
      <strong>Önemli Bilgilendirme:</strong> Burak Soğutma, yukarıda listelenen markaların yetkili servisi değildir; tüm bu markaların garanti dışı cihazlarına yerinde bakım ve onarım sunan <strong>bağımsız özel teknik servistir</strong>.
    </div>
  </div>
</section>
