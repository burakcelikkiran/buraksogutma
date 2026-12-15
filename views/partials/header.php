<?php
declare(strict_types=1);
$allServices = load_data('services');
$navRegions = load_data('regions');

$megaGroups = [
    [
        'title' => 'Soğutma & Ticari',
        'slugs' => ['buzdolabi-servisi', 'derin-dondurucu-servisi', 'ticari-sogutma-servisi'],
    ],
    [
        'title' => 'Yıkama & Kurutma',
        'slugs' => ['beyaz-esya-servisi', 'camasir-makinesi-servisi', 'kurutma-makinesi-servisi', 'camasir-kurutma-makinesi-servisi', 'bulasik-makinesi-servisi'],
    ],
    [
        'title' => 'Pişirme & İklimlendirme',
        'slugs' => ['firin-servisi', 'ankastre-firin-servisi', 'ankastre-ocak-servisi', 'klima-servisi', 'kombi-servisi'],
    ],
];
?>
<!-- Start Header Section -->
<header class="cs-site_header cs-style1 text-uppercase cs-sticky_header">
  <div class="cs-main_header">
    <div class="container">
      <div class="cs-main_header_in">
        <div class="cs-main_header_left">
          <a class="cs-site_branding bs-logo" href="<?= e(url('/')) ?>" aria-label="Burak Soğutma Özel Teknik Servis Anasayfa">
            <img src="<?= e(asset('assets/img/logo-burak.webp')) ?>" alt="Burak Soğutma Özel Teknik Servis" class="bs-logo-img" width="187" height="48">
          </a>
        </div>
        <div class="cs-main_header_center">
          <div class="cs-nav cs-primary_font cs-medium">
            <ul class="cs-nav_list">
              <li class="<?= is_active('/') ? 'active' : '' ?>">
                <a href="<?= e(url('/')) ?>">Anasayfa</a>
              </li>
              <li class="menu-item-has-children cs-mega_menu bs-mega_menu <?= is_active('/hizmetlerimiz') ? 'active' : '' ?>">
                <a href="<?= e(url('/hizmetlerimiz')) ?>">Hizmetlerimiz</a>
                <ul class="cs-mega_wrapper bs-mega_services">
                  <?php foreach ($megaGroups as $grp): ?>
                  <li class="bs-mega_col">
                    <span class="bs-mega_cat"><?= e($grp['title']) ?></span>
                    <ul class="bs-mega_links">
                      <?php foreach ($grp['slugs'] as $slug): ?>
                        <?php $srv = find_by_slug($allServices, $slug); if (!$srv) continue; ?>
                        <li>
                          <a href="<?= e(url('/hizmetlerimiz/' . $srv['slug'])) ?>" class="<?= current_path() === '/hizmetlerimiz/' . $srv['slug'] ? 'is-current' : '' ?>">
                            <span><?= e($srv['name']) ?></span>
                          </a>
                        </li>
                      <?php endforeach; ?>
                    </ul>
                  </li>
                  <?php endforeach; ?>
                  <li class="bs-mega_footer">
                    <a href="<?= e(url('/hizmetlerimiz')) ?>" class="bs-mega_all_link">
                      <span>Tüm 13 Hizmeti İncele</span>
                      <i class="fa-solid fa-arrow-right"></i>
                    </a>
                  </li>
                </ul>
              </li>
              <li class="menu-item-has-children <?= is_active('/bolgelerimiz') ? 'active' : '' ?>">
                <a href="<?= e(url('/bolgelerimiz')) ?>">Bölgelerimiz</a>
                <ul>
                  <li><a href="<?= e(url('/bolgelerimiz')) ?>">Tüm Bölgeler</a></li>
                  <?php foreach ($navRegions as $r): ?>
                  <li><a href="<?= e(url('/bolgelerimiz/' . $r['slug'])) ?>"><?= e($r['name']) ?></a></li>
                  <?php endforeach; ?>
                </ul>
              </li>
              <li class="<?= is_active('/markalar') ? 'active' : '' ?>">
                <a href="<?= e(url('/markalar')) ?>">Markalar</a>
              </li>
              <li class="<?= is_active('/arizalar') ? 'active' : '' ?>">
                <a href="<?= e(url('/arizalar')) ?>">Arızalar</a>
              </li>
              <li class="menu-item-has-children <?= (is_active('/hakkimizda') || is_active('/calismalarimiz') || is_active('/blog') || is_active('/sss')) ? 'active' : '' ?>">
                <a href="<?= e(url('/hakkimizda')) ?>">Kurumsal</a>
                <ul>
                  <li><a href="<?= e(url('/hakkimizda')) ?>">Hakkımızda</a></li>
                  <li><a href="<?= e(url('/calismalarimiz')) ?>">Çalışmalarımız</a></li>
                  <li><a href="<?= e(url('/blog')) ?>">Blog &amp; Rehber</a></li>
                  <li><a href="<?= e(url('/sss')) ?>">Sıkça Sorulan Sorular</a></li>
                </ul>
              </li>
              <li class="<?= is_active('/iletisim') ? 'active' : '' ?>">
                <a href="<?= e(url('/iletisim')) ?>">İletişim</a>
              </li>
            </ul>
          </div>
        </div>
        <div class="cs-main_header_right">
          <div class="cs-toolbox">
            <a href="<?= e(tel_link()) ?>" class="bs-header_call">
              <i class="fa-solid fa-phone"></i>
              <span><?= e(site_config('contact.phone_display')) ?></span>
            </a>
            <span class="cs-icon_btn" role="button" tabindex="0" aria-label="Hızlı İletişim Menüsü">
              <span class="cs-icon_btn_in">
                <span></span>
                <span></span>
                <span></span>
                <span></span>
              </span>
            </span>
          </div>
        </div>
      </div>
    </div>
  </div>
</header>

<!-- Arino Side Header Drawer -->
<div class="cs-side_header">
  <button class="cs-close" aria-label="Menüyü Kapat"></button>
  <div class="cs-side_header_overlay"></div>
  <div class="cs-side_header_in">
    <div class="cs-side_header_shape"></div>
    <a class="cs-site_branding bs-logo" href="<?= e(url('/')) ?>" aria-label="Burak Soğutma Özel Teknik Servis">
      <img src="<?= e(asset('assets/img/logo-burak.webp')) ?>" alt="Burak Soğutma Özel Teknik Servis" class="bs-logo-img" width="187" height="48">
    </a>
    <div class="cs-side_header_box">
      <h2 class="cs-side_header_heading">Yerinde teknik destek mi gerekiyor? Hemen ulaşın.</h2>
      <p style="font-size:14px;margin-top:12px;">Servis başlangıç bedeli <strong style="color:#fff;"><?= e(site_config('pricing.starting_fee_display')) ?></strong> · Ödeme: <strong style="color:#fff;"><?= e(site_config('pricing.payment_summary')) ?></strong></p>
      <div class="bs-btn-group" style="margin-top:16px;">
        <a href="<?= e(tel_link()) ?>" class="bs-btn bs-btn--accent bs-btn--sm"><i class="fa-solid fa-phone"></i> Hemen Ara</a>
        <a href="<?= e(wa_link()) ?>" target="_blank" rel="noopener" class="bs-btn bs-btn--whatsapp bs-btn--sm"><i class="fa-brands fa-whatsapp"></i> WhatsApp</a>
      </div>
    </div>
    <div class="cs-side_header_box">
      <h3 class="cs-side_header_title cs-primary_color">İletişim Bilgileri</h3>
      <ul class="cs-contact_info cs-style1 cs-mp0">
        <li>
          <i class="fa-solid fa-phone" style="color:#FF4A17;"></i>
          <a href="<?= e(tel_link()) ?>"><?= e(site_config('contact.phone_display')) ?></a>
        </li>
        <li>
          <i class="fa-solid fa-envelope" style="color:#FF4A17;"></i>
          <a href="mailto:<?= e(site_config('contact.email')) ?>"><?= e(site_config('contact.email')) ?></a>
        </li>
        <li>
          <i class="fa-solid fa-location-dot" style="color:#FF4A17;"></i>
          <span><?= e(site_config('contact.address_full')) ?></span>
        </li>
        <li>
          <i class="fa-solid fa-clock" style="color:#FF4A17;"></i>
          <span>Pzt–Cmt: 09:00–18:00<br>Pazar: Kapalı (WhatsApp ön randevu)</span>
        </li>
      </ul>
    </div>
    <div class="cs-side_header_box">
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
</div>
<!-- End Header Section -->
