<?php
declare(strict_types=1);
$services = $services ?? load_data('services');
$regions = $regions ?? load_data('regions');
$brands = $brands ?? load_data('brands');
$preDevice = $preDevice ?? '';
$preRegion = $preRegion ?? '';
$preBrand = $preBrand ?? '';
$formTitle = $formTitle ?? 'Hızlı Yerinde Servis Talep Formu';
$csrf = Security::csrfToken();
$turnstileKey = (string) site_config('turnstile.site_key', '');
$GLOBALS['HAS_SERVICE_FORM'] = true;
?>
<div class="bs-form-wrap">
  <h3 style="margin-bottom:8px;"><?= e($formTitle) ?></h3>
  <p style="font-size:14px;margin-bottom:22px;">Bilgilerinizi bırakın, çalışma saatleri içinde (Pzt–Cmt 09:00–18:00) sizi arayıp randevunuzu netleştirelim. Pazar günleri WhatsApp üzerinden Pazartesi için ön kayıt oluşturabilirsiniz.</p>

  <form class="js-burak-service-form row" id="burak-service-form" action="<?= e(url('/api/servis-talebi')) ?>" method="POST" novalidate>
    <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
    <div style="position:absolute;left:-9999px;opacity:0;" aria-hidden="true">
      <label for="website_url">Web Sitesi</label>
      <input type="text" id="website_url" name="website_url" tabindex="-1" autocomplete="off">
    </div>

    <div class="col-sm-6">
      <label class="cs-primary_color" for="bs_name">Ad Soyad*</label>
      <input type="text" id="bs_name" name="name" class="cs-form_field" placeholder="Adınız ve soyadınız" required>
      <div class="cs-height_20 cs-height_lg_20"></div>
    </div>

    <div class="col-sm-6">
      <label class="cs-primary_color" for="bs_phone">Telefon Numarası*</label>
      <input type="tel" id="bs_phone" name="phone" class="cs-form_field" placeholder="05XX XXX XX XX" required>
      <div class="cs-height_20 cs-height_lg_20"></div>
    </div>

    <div class="col-sm-4">
      <label class="cs-primary_color" for="bs_region">Hizmet Bölgesi*</label>
      <select id="bs_region" name="region" class="cs-form_field" required>
        <option value="">Bölge Seçiniz</option>
        <?php foreach ($regions as $r): ?>
          <option value="<?= e($r['name']) ?>" <?= $preRegion === $r['name'] ? 'selected' : '' ?>><?= e($r['name']) ?></option>
        <?php endforeach; ?>
      </select>
      <div class="cs-height_20 cs-height_lg_20"></div>
    </div>

    <div class="col-sm-4">
      <label class="cs-primary_color" for="bs_device">Cihaz Türü*</label>
      <select id="bs_device" name="device" class="cs-form_field" required>
        <option value="">Cihaz Seçiniz</option>
        <?php foreach ($services as $s): ?>
          <option value="<?= e($s['name']) ?>" <?= $preDevice === $s['name'] ? 'selected' : '' ?>><?= e($s['name']) ?></option>
        <?php endforeach; ?>
      </select>
      <div class="cs-height_20 cs-height_lg_20"></div>
    </div>

    <div class="col-sm-4">
      <label class="cs-primary_color" for="bs_brand">Marka</label>
      <select id="bs_brand" name="brand" class="cs-form_field">
        <option value="Belirtilmedi">Marka Seçiniz (Opsiyonel)</option>
        <?php foreach ($brands as $b): ?>
          <option value="<?= e($b['name']) ?>" <?= $preBrand === $b['name'] ? 'selected' : '' ?>><?= e($b['name']) ?></option>
        <?php endforeach; ?>
        <option value="Diğer Marka">Diğer Marka</option>
      </select>
      <div class="cs-height_20 cs-height_lg_20"></div>
    </div>

    <div class="col-12">
      <label class="cs-primary_color" for="bs_message">Arıza Belirtisi / Kısa Not</label>
      <textarea id="bs_message" name="message" rows="4" class="cs-form_field" placeholder="Örn: Buzdolabının alt bölmesi soğutmuyor, dün akşamdan beri ses yapıyor..."></textarea>
      <div class="cs-height_15 cs-height_lg_15"></div>
    </div>

    <div class="col-12 mb-3">
      <label style="display:flex;align-items:flex-start;gap:10px;font-size:13px;cursor:pointer;">
        <input type="checkbox" name="kvkk_consent" value="1" required style="margin-top:4px;accent-color:#FF4A17;">
        <span><a href="<?= e(url('/kvkk-aydinlatma-metni')) ?>" target="_blank" style="color:#FF4A17;text-decoration:underline;">KVKK Aydınlatma Metni</a>'ni okudum; servis talebimin değerlendirilmesi ve benimle iletişime geçilmesi amacıyla kişisel verilerimin işlenmesini onaylıyorum.</span>
      </label>
    </div>

    <?php if (site_config('turnstile.enabled', true) && $turnstileKey !== ''): ?>
    <div class="col-12 mb-3">
      <div class="cf-turnstile" data-sitekey="<?= e($turnstileKey) ?>" data-theme="dark"></div>
    </div>
    <?php endif; ?>

    <div class="col-12">
      <button type="submit" class="cs-btn cs-style1">
        <span>Servis Talebi Gönder</span>
        <svg width="26" height="12" viewBox="0 0 26 12" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M25.5303 6.53033C25.8232 6.23744 25.8232 5.76256 25.5303 5.46967L20.7574 0.696699C20.4645 0.403806 19.9896 0.403806 19.6967 0.696699C19.4038 0.989593 19.4038 1.46447 19.6967 1.75736L23.9393 6L19.6967 10.2426C19.4038 10.5355 19.4038 11.0104 19.6967 11.3033C19.9896 11.5962 20.4645 11.5962 20.7574 11.3033L25.5303 6.53033ZM0 6.75H25V5.25H0V6.75Z" fill="currentColor" />
        </svg>
      </button>
      <div class="bs-form-alert js-form-alert" role="status" aria-live="polite"></div>
    </div>
  </form>
</div>
