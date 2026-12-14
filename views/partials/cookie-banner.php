<?php declare(strict_types=1); ?>
<!-- KVKK Uyumlu 3 Kategorili Çerez Onay Bannerı -->
<div id="bs-cookie-banner" class="bs-cookie-banner" role="dialog" aria-label="Çerez Tercihleri">
  <div class="row align-items-center g-3">
    <div class="col-lg-7">
      <h4 style="font-size:17px;margin-bottom:6px;color:#FEFEFE;">Çerez Kullanımı ve Gizliliğiniz</h4>
      <p style="font-size:13.5px;margin:0;color:rgba(254,254,254,0.82);">
        Sitemizin güvenli çalışması için <strong>Zorunlu Çerezler</strong> kullanılır. Deneyimi ölçümlemek için kullanılan <strong>Analitik</strong> ve <strong>Pazarlama</strong> çerezleri ise yalnızca açık onayınızla devreye alınır. Detaylar için <a href="<?= e(url('/cerez-politikasi')) ?>" style="color:#FF4A17;text-decoration:underline;">Çerez Politikamızı</a> inceleyebilirsiniz.
      </p>
    </div>
    <div class="col-lg-5">
      <div class="bs-btn-group justify-content-lg-end">
        <button type="button" class="bs-btn bs-btn--outline bs-btn--sm" data-cookie-action="open-settings">Tercihleri Yönet</button>
        <button type="button" class="bs-btn bs-btn--outline bs-btn--sm" data-cookie-action="necessary-only">Yalnızca Zorunlu</button>
        <button type="button" class="bs-btn bs-btn--accent bs-btn--sm" data-cookie-action="accept-all">Tümünü Kabul Et</button>
      </div>
    </div>
  </div>
</div>

<!-- Kategori Bazlı Çerez Tercih Modalı -->
<div id="bs-cookie-modal" class="bs-cookie-modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="bs-cookie-modal-title">
  <div class="bs-cookie-modal">
    <div class="d-flex align-items-center justify-content-between mb-3">
      <h3 id="bs-cookie-modal-title" style="font-size:22px;margin:0;">Çerez Tercihlerini Yönet</h3>
      <button type="button" class="bs-btn bs-btn--outline bs-btn--sm" data-cookie-action="close-settings" aria-label="Kapat">✕</button>
    </div>
    <p style="font-size:14px;color:rgba(254,254,254,0.8);margin-bottom:18px;">
      6698 sayılı KVKK uyarınca hangi çerez kategorilerine izin vereceğinizi dilediğiniz zaman belirleyebilir veya değiştirebilirsiniz.
    </p>

    <div class="bs-cookie-row">
      <div>
        <strong style="color:#FEFEFE;display:block;margin-bottom:4px;">Zorunlu Çerezler (Her Zaman Aktif)</strong>
        <span style="font-size:13px;color:rgba(254,254,254,0.72);">Oturum güvenliği (CSRF), spam koruması (Cloudflare Turnstile) ve çerez tercihlerinizin hatırlanması için teknik olarak gereklidir.</span>
      </div>
      <label class="bs-switch" aria-label="Zorunlu Çerezler">
        <input type="checkbox" checked disabled>
        <span class="bs-switch-slider"></span>
      </label>
    </div>

    <div class="bs-cookie-row">
      <div>
        <strong style="color:#FEFEFE;display:block;margin-bottom:4px;">Analitik Çerezler</strong>
        <span style="font-size:13px;color:rgba(254,254,254,0.72);">Sayfa ziyaretleri ve performans ölçümleri (ör. Google Analytics 4) için kullanılır. Onayınız olmadan yüklenmez.</span>
      </div>
      <label class="bs-switch" aria-label="Analitik Çerezler">
        <input type="checkbox" id="bs-cookie-analytics">
        <span class="bs-switch-slider"></span>
      </label>
    </div>

    <div class="bs-cookie-row">
      <div>
        <strong style="color:#FEFEFE;display:block;margin-bottom:4px;">Pazarlama Çerezleri</strong>
        <span style="font-size:13px;color:rgba(254,254,254,0.72);">Reklam dönüşüm ölçümü ve ilgili kampanya değerlendirmeleri (ör. Google Ads) için kullanılır. Onayınız olmadan yüklenmez.</span>
      </div>
      <label class="bs-switch" aria-label="Pazarlama Çerezler">
        <input type="checkbox" id="bs-cookie-marketing">
        <span class="bs-switch-slider"></span>
      </label>
    </div>

    <div class="bs-btn-group justify-content-end mt-4">
      <button type="button" class="bs-btn bs-btn--outline bs-btn--sm" data-cookie-action="necessary-only">Yalnızca Zorunlu</button>
      <button type="button" class="bs-btn bs-btn--accent bs-btn--sm" data-cookie-action="save-settings">Tercihleri Kaydet</button>
    </div>
  </div>
</div>
