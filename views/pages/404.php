<?php declare(strict_types=1); ?>
<div class="cs-height_150 cs-height_lg_100"></div>
<section class="text-center">
  <div class="container">
    <div style="max-width:640px;margin:0 auto;padding:60px 24px;">
      <div style="font-family:'Poppins',sans-serif;font-size:96px;font-weight:700;line-height:1;color:#FF4A17;">404</div>
      <h1 style="font-size:36px;margin-top:18px;">Aradığınız Sayfa Bulunamadı</h1>
      <p style="margin-bottom:32px;">Bağlantı değişmiş ya da hatalı yazılmış olabilir. Hizmetlerimize, bölgelerimize veya doğrudan bize ulaşmak için aşağıdaki bağlantıları kullanabilirsiniz.</p>
      <div class="bs-btn-group justify-content-center">
        <a href="<?= e(url('/')) ?>" class="bs-btn bs-btn--accent">Anasayfaya Dön</a>
        <a href="<?= e(url('/hizmetlerimiz')) ?>" class="bs-btn bs-btn--outline">Hizmetlerimiz</a>
        <a href="<?= e(tel_link()) ?>" class="bs-btn bs-btn--whatsapp"><i class="fa-solid fa-phone"></i> <?= e(site_config('contact.phone_display')) ?></a>
      </div>
    </div>
  </div>
</section>
<div class="cs-height_120 cs-height_lg_80"></div>
