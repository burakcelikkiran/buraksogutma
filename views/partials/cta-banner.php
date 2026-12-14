<?php
declare(strict_types=1);
$title = $title ?? "Cihazınız İçin Yerinde Teknik Destek Alın";
$text = $text ?? "Çayırova, Gebze, Darıca, Bayramoğlu, Tuzla, Pendik ve Köylerde aynı gün yerinde servis. Servis başlangıç bedeli 750 TL — onayınız olmadan hiçbir işleme başlanmaz.";
$waMessage = $waMessage ?? "Merhaba Burak Soğutma, beyaz eşya / soğutma cihazım için yerinde teknik servis randevusu almak istiyorum.";
?>
<section>
  <div class="container">
    <div class="cs-cta cs-style1 cs-bg text-center cs-shape_wrap_1 cs-position_1" data-src="<?= e(url('assets/img/generated/page-hero-bg.webp')) ?>" style="background-color:#121212;border:1px solid rgba(255,255,255,0.1);">
      <div class="cs-shape_1"></div>
      <div class="cs-shape_1"></div>
      <div class="cs-shape_1"></div>
      <div class="cs-cta_in">
        <h2 class="cs-cta_title cs-semi_bold cs-m0"><?= e($title) ?></h2>
        <p style="max-width:680px;margin:20px auto 34px;color:rgba(254,254,254,0.85);font-size:16px;"><?= e($text) ?></p>
        <div class="bs-btn-group justify-content-center">
          <a href="<?= e(tel_link()) ?>" class="bs-btn bs-btn--accent">
            <i class="fa-solid fa-phone"></i> <?= e(site_config('contact.phone_display')) ?> Hemen Ara
          </a>
          <a href="<?= e(wa_link($waMessage)) ?>" target="_blank" rel="noopener" class="bs-btn bs-btn--whatsapp">
            <i class="fa-brands fa-whatsapp"></i> WhatsApp'tan Yaz
          </a>
          <a href="<?= e(url('/iletisim')) ?>" class="bs-btn bs-btn--outline">
            <i class="fa-regular fa-calendar-check"></i> Online Randevu Formu
          </a>
        </div>
      </div>
    </div>
  </div>
</section>
