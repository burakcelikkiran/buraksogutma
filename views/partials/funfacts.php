<?php
declare(strict_types=1);
$years = (int) site_config('experience_years', 30);
?>
<section>
  <div class="container">
    <div class="cs-funfact_wrap cs-type1">
      <div class="cs-funfact_shape" data-src="<?= e(url('assets/img/funfact_shape_bg.svg')) ?>"></div>
      <div class="cs-funfact_left">
        <div class="cs-funfact_heading">
          <h2>1996'dan Bugüne Sahadayız</h2>
          <p>Otuz yılı aşan teknik tecrübemizle ev tipi beyaz eşyalardan ticari soğutma sistemlerine kadar cihazınızı yerinden oynatmadan, şeffaf fiyat ve dürüst işçilikle çözüme kavuşturuyoruz.</p>
        </div>
      </div>
      <div class="cs-funfact_right">
        <div class="cs-funfacts">
          <div class="cs-funfact cs-style1">
            <div class="cs-funfact_number cs-primary_font cs-semi_bold cs-primary_color">
              <span data-count-to="<?= $years ?>" class="odometer"><?= $years ?></span>
            </div>
            <div class="cs-funfact_text">
              <span class="cs-accent_color">+</span>
              <p>Yıllık Saha Tecrübesi</p>
            </div>
          </div>
          <div class="cs-funfact cs-style1">
            <div class="cs-funfact_number cs-primary_font cs-semi_bold cs-primary_color">
              <span data-count-to="13" class="odometer">13</span>
            </div>
            <div class="cs-funfact_text">
              <span class="cs-accent_color">+</span>
              <p>Ev &amp; Ticari Hizmet</p>
            </div>
          </div>
          <div class="cs-funfact cs-style1">
            <div class="cs-funfact_number cs-primary_font cs-semi_bold cs-primary_color">
              <span data-count-to="20" class="odometer">20</span>
            </div>
            <div class="cs-funfact_text">
              <span class="cs-accent_color">+</span>
              <p>Marka Özel Servis</p>
            </div>
          </div>
          <div class="cs-funfact cs-style1">
            <div class="cs-funfact_number cs-primary_font cs-semi_bold cs-primary_color">
              <span data-count-to="7" class="odometer">7</span>
            </div>
            <div class="cs-funfact_text">
              <span class="cs-accent_color">Bölge</span>
              <p>Kocaeli &amp; İstanbul</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
