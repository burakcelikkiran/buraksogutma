<?php
declare(strict_types=1);
$footerRegions = load_data('regions');
?>
<!-- Start Footer -->
<footer class="cs-fooer">
  <div class="cs-fooer_main">
    <div class="container">
      <div class="row">
        <div class="col-lg-3 col-sm-6">
          <div class="cs-footer_item">
            <div class="cs-text_widget">
              <a class="bs-logo" href="<?= e(url('/')) ?>" style="margin-bottom:18px;" aria-label="Burak Soğutma Özel Teknik Servis">
                <img src="<?= e(asset('assets/img/logo-burak.webp')) ?>" alt="Burak Soğutma Özel Teknik Servis" class="bs-logo-img bs-logo-img--footer" width="195" height="50" loading="lazy">
              </a>
              <p>1996'dan bu yana Çayırova merkezli ekibimizle ev tipi beyaz eşya, klima, kombi ve ticari soğutma sistemleri için yerinde teknik servis desteği sunuyoruz.</p>
            </div>
            <div class="cs-social_btns cs-style1">
              <a href="<?= e(site_config('social.instagram')) ?>" target="_blank" rel="noopener" class="cs-center" aria-label="Instagram">
                <i class="fa-brands fa-instagram"></i>
              </a>
              <a href="<?= e(site_config('social.facebook')) ?>" target="_blank" rel="noopener" class="cs-center" aria-label="Facebook">
                <i class="fa-brands fa-facebook-f"></i>
              </a>
              <a href="<?= e(wa_link()) ?>" target="_blank" rel="noopener" class="cs-center" aria-label="WhatsApp">
                <i class="fa-brands fa-whatsapp"></i>
              </a>
            </div>
          </div>
        </div>
        <div class="col-lg-3 col-sm-6">
          <div class="cs-footer_item">
            <h2 class="cs-widget_title">Başlıca Hizmetler</h2>
            <ul class="cs-menu_widget cs-mp0">
              <li><a href="<?= e(url('/hizmetlerimiz/buzdolabi-servisi')) ?>">Buzdolabı Servisi</a></li>
              <li><a href="<?= e(url('/hizmetlerimiz/camasir-makinesi-servisi')) ?>">Çamaşır Makinesi Servisi</a></li>
              <li><a href="<?= e(url('/hizmetlerimiz/bulasik-makinesi-servisi')) ?>">Bulaşık Makinesi Servisi</a></li>
              <li><a href="<?= e(url('/hizmetlerimiz/klima-servisi')) ?>">Klima Servisi</a></li>
              <li><a href="<?= e(url('/hizmetlerimiz/kombi-servisi')) ?>">Kombi Servisi</a></li>
              <li><a href="<?= e(url('/hizmetlerimiz/ticari-sogutma-servisi')) ?>">Ticari Soğutma Servisi</a></li>
            </ul>
          </div>
        </div>
        <div class="col-lg-3 col-sm-6">
          <div class="cs-footer_item">
            <h2 class="cs-widget_title">Hizmet Bölgeleri</h2>
            <ul class="cs-menu_widget cs-mp0">
              <?php foreach ($footerRegions as $r): ?>
              <li><a href="<?= e(url('/bolgelerimiz/' . $r['slug'])) ?>"><?= e($r['name']) ?> Özel Servis</a></li>
              <?php endforeach; ?>
            </ul>
          </div>
        </div>
        <div class="col-lg-3 col-sm-6">
          <div class="cs-footer_item">
            <h2 class="cs-widget_title">İletişim</h2>
            <ul class="cs-menu_widget cs-mp0">
              <li><?= e(site_config('contact.address_full')) ?></li>
              <li><a href="<?= e(tel_link()) ?>"><?= e(site_config('contact.phone_display')) ?> (Tel &amp; WhatsApp)</a></li>
              <li><a href="mailto:<?= e(site_config('contact.email')) ?>"><?= e(site_config('contact.email')) ?></a></li>
              <li>Pzt–Cmt: 09:00–18:00 · Pazar Kapalı</li>
              <li>Servis Başlangıç: <?= e(site_config('pricing.starting_fee_display')) ?> · <?= e(site_config('pricing.payment_summary')) ?></li>
            </ul>
          </div>
        </div>
      </div>
      <div class="bs-disclaimer-box" style="margin-top:34px;">
        <strong>Bağımsız Özel Servis Bilgilendirmesi:</strong> <?= e(site_config('legal.independent_notice')) ?>
      </div>
    </div>
  </div>
  <div class="container">
    <div class="cs-bottom_footer">
      <div class="cs-bottom_footer_left">
        <div class="cs-copyright">Copyright © 1996–<?= date('Y') ?> <?= e(site_config('site_name')) ?>. Tüm hakları saklıdır.</div>
      </div>
      <div class="cs-bottom_footer_right">
        <ul class="cs-footer_links cs-mp0" style="flex-wrap:wrap;row-gap:8px;">
          <li><a href="<?= e(url('/kvkk-aydinlatma-metni')) ?>">KVKK Aydınlatma</a></li>
          <li><a href="<?= e(url('/gizlilik-politikasi')) ?>">Gizlilik Politikası</a></li>
          <li><a href="<?= e(url('/kullanim-kosullari')) ?>">Kullanım Koşulları</a></li>
          <li><a href="<?= e(url('/cerez-politikasi')) ?>">Çerez Politikası</a></li>
          <li><a href="#" data-cookie-action="open-settings">Çerez Tercihleri</a></li>
        </ul>
      </div>
    </div>
  </div>
</footer>
<!-- End Footer -->
