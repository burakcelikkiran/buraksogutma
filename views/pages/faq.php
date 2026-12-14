<?php
declare(strict_types=1);
/** @var array $breadcrumbs */
/** @var array $faqs */
View::partial('page-hero', [
    'title' => 'Sıkça Sorulan Sorular',
    'subtitle' => 'Servis başlangıç bedeli, ödeme seçenekleri, garanti koşulları, çalışma saatleri ve bağımsız özel servis kapsamımız hakkında tüm merak edilenler.',
    'breadcrumbs' => $breadcrumbs,
]);
?>
<div class="cs-height_100 cs-height_lg_60"></div>
<section>
  <div class="container">
    <div class="row g-4">
      <div class="col-lg-4">
        <div class="bs-sidebar-box">
          <h3>Hızlı Özet</h3>
          <ul class="bs-check-list mb-3">
            <li><strong>Başlangıç Bedeli:</strong> <?= e(site_config('pricing.starting_fee_display')) ?></li>
            <li><strong>Ödeme:</strong> <?= e(site_config('pricing.payment_summary')) ?></li>
            <li><strong>Saatler:</strong> Pzt–Cmt 09:00–18:00</li>
            <li><strong>Pazar:</strong> Kapalı (WhatsApp'tan Pazartesi ön randevusu)</li>
            <li><strong>Kapsam:</strong> Ev Tipi + Ticari Soğutma</li>
          </ul>
          <div class="bs-btn-group">
            <a href="<?= e(tel_link()) ?>" class="bs-btn bs-btn--accent bs-btn--sm w-100"><i class="fa-solid fa-phone"></i> <?= e(site_config('contact.phone_display')) ?></a>
            <a href="<?= e(wa_link()) ?>" target="_blank" rel="noopener" class="bs-btn bs-btn--whatsapp bs-btn--sm w-100"><i class="fa-brands fa-whatsapp"></i> WhatsApp'tan Sorun</a>
          </div>
        </div>
      </div>
      <div class="col-lg-8">
        <div class="cs-accordians cs-style1">
          <?php foreach ($faqs as $idx => $faq): ?>
          <div class="cs-accordian <?= $idx === 0 ? 'active' : '' ?>">
            <div class="cs-accordian_head">
              <h2 class="cs-accordian_title" style="font-size:20px;"><?= e($faq['q']) ?></h2>
              <span class="cs-accordian_toggle cs-accent_color">
                <svg width="15" height="8" viewBox="0 0 15 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M0 0L7.5 7.5L15 0H0Z" fill="currentColor" />
                </svg>
              </span>
            </div>
            <div class="cs-accordian_body">
              <p><?= e($faq['a']) ?></p>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</section>
<div class="cs-height_100 cs-height_lg_60"></div>
<?php View::partial('cta-banner'); ?>
<div class="cs-height_100 cs-height_lg_60"></div>
