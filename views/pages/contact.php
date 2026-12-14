<?php
declare(strict_types=1);
/** @var array $breadcrumbs */
/** @var array $services */
/** @var array $regions */
/** @var array $brands */
View::partial('page-hero', [
    'title' => 'İletişim & Servis Randevusu',
    'subtitle' => 'Yerinde beyaz eşya, klima, kombi ve ticari soğutma desteği için telefon, WhatsApp veya online form üzerinden bize ulaşabilirsiniz.',
    'breadcrumbs' => $breadcrumbs,
]);
?>
<div class="cs-height_100 cs-height_lg_60"></div>
<section>
  <div class="container">
    <div class="row g-5">
      <div class="col-lg-5">
        <div class="cs-section_heading cs-style1">
          <h3 class="cs-section_subtitle">Bize Ulaşın</h3>
          <h2 class="cs-section_title">Çayırova Merkez Teknik Servis</h2>
        </div>
        <div class="cs-height_25 cs-height_lg_20"></div>
        <div class="bs-card mb-4">
          <ul class="cs-contact_info cs-style1 cs-mp0">
            <li class="mb-3">
              <i class="fa-solid fa-phone" style="color:#FF4A17;"></i>
              <span><strong>Telefon &amp; WhatsApp:</strong><br><a href="<?= e(tel_link()) ?>" style="color:#FEFEFE;font-size:18px;font-weight:600;"><?= e(site_config('contact.phone_display')) ?></a></span>
            </li>
            <li class="mb-3">
              <i class="fa-solid fa-envelope" style="color:#FF4A17;"></i>
              <span><strong>E-posta:</strong><br><a href="mailto:<?= e(site_config('contact.email')) ?>"><?= e(site_config('contact.email')) ?></a></span>
            </li>
            <li class="mb-3">
              <i class="fa-solid fa-location-dot" style="color:#FF4A17;"></i>
              <span><strong>Adres:</strong><br><?= e(site_config('contact.address_full')) ?></span>
            </li>
            <li>
              <i class="fa-solid fa-wallet" style="color:#FF4A17;"></i>
              <span><strong>Servis Başlangıç &amp; Ödeme:</strong><br><?= e(site_config('pricing.starting_fee_display')) ?> · <?= e(site_config('pricing.payment_summary')) ?></span>
            </li>
          </ul>
          <div class="bs-btn-group mt-4">
            <a href="<?= e(tel_link()) ?>" class="bs-btn bs-btn--accent bs-btn--sm"><i class="fa-solid fa-phone"></i> Hemen Ara</a>
            <a href="<?= e(wa_link()) ?>" target="_blank" rel="noopener" class="bs-btn bs-btn--whatsapp bs-btn--sm"><i class="fa-brands fa-whatsapp"></i> WhatsApp'tan Yaz</a>
          </div>
        </div>

        <div class="bs-card">
          <h3 style="margin-bottom:14px;">Çalışma Saatlerimiz</h3>
          <table class="mb-2" style="font-size:14px;">
            <tbody>
              <?php foreach (site_config('hours', []) as $h): ?>
              <tr>
                <td><strong><?= e($h['day']) ?></strong></td>
                <td class="text-end" style="color:<?= $h['open'] ? '#FEFEFE' : '#FF4A17' ?>;"><?= e($h['hours']) ?></td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
          <p style="font-size:13px;margin-top:10px;">Pazar günleri servisimiz kapalıdır; ancak WhatsApp üzerinden mesaj bırakarak Pazartesi sabahı için öncelikli randevu oluşturabilirsiniz.</p>
        </div>
      </div>
      <div class="col-lg-7">
        <?php View::partial('service-form', [
            'services' => $services,
            'regions' => $regions,
            'brands' => $brands,
            'formTitle' => 'Online Servis Talep ve Randevu Formu',
        ]); ?>
      </div>
    </div>

    <div class="cs-height_70 cs-height_lg_45"></div>
    <div class="bs-map-wrap">
      <iframe src="<?= e(site_config('contact.maps_embed_url')) ?>" title="Burak Soğutma Özel Servis Google Harita Konumu" allowfullscreen loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>
    </div>
  </div>
</section>
<div class="cs-height_100 cs-height_lg_60"></div>
