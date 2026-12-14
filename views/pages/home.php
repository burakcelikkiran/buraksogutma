<?php
declare(strict_types=1);
/** @var array $services */
/** @var array $regions */
/** @var array $brands */
/** @var array $faults */
/** @var array $blog */
/** @var array $reviews */
/** @var array $gallery */
/** @var array $faqs */
?>
<!-- Start Hero -->
<div class="cs-hero cs-style1 cs-bg cs-fixed_bg cs-shape_wrap_1 bs-hero_overlay" data-src="<?= e(url('assets/img/generated/hero-main.webp')) ?>" id="home">
  <div class="cs-shape_1"></div>
  <div class="cs-shape_1"></div>
  <div class="cs-shape_1"></div>
  <div class="container">
    <div class="cs-hero_text">
      <div class="bs-hero_badge">
        <i class="fa-solid fa-shield-halved" style="color:#FF4A17;"></i>
        <span>1996'dan Beri 30 Yıllık Tecrübe · Bağımsız Özel Teknik Servis</span>
      </div>
      <h1 class="cs-hero_title bs-hero_title wow fadeInRight" data-wow-duration="0.7s">
        Beyaz Eşya ve Soğutma Cihazlarınız İçin <span style="color:#FF4A17;">Yerinde</span> Teknik Destek
      </h1>
      <p style="max-width:700px;font-size:17px;line-height:1.7;color:rgba(254,254,254,0.88);margin-bottom:28px;">
        Çayırova merkezli uzman ekibimizle Gebze, Darıca, Bayramoğlu, Tuzla, Pendik ve çevre köylerde ev tipi beyaz eşya, klima, kombi ve ticari soğutma cihazlarınıza kapınızda, şeffaf fiyatla ve işçilik garantisiyle bakım ve onarım hizmeti veriyoruz.
      </p>
      <div class="bs-btn-group">
        <a href="<?= e(tel_link()) ?>" class="bs-btn bs-btn--accent">
          <i class="fa-solid fa-phone"></i> <?= e(site_config('contact.phone_display')) ?> Hemen Ara
        </a>
        <a href="<?= e(wa_link()) ?>" target="_blank" rel="noopener" class="bs-btn bs-btn--whatsapp">
          <i class="fa-brands fa-whatsapp"></i> WhatsApp'tan Randevu Al
        </a>
        <a href="#servis-formu" class="bs-btn bs-btn--outline">
          <i class="fa-regular fa-calendar-check"></i> Online Talep Oluştur
        </a>
      </div>
      <div class="bs-hero_meta">
        <span><i class="fa-solid fa-check-circle"></i> Servis Başlangıç Bedeli: <strong><?= e(site_config('pricing.starting_fee_display')) ?></strong></span>
        <span><i class="fa-solid fa-check-circle"></i> Ödeme: <strong><?= e(site_config('pricing.payment_summary')) ?></strong></span>
        <span><i class="fa-solid fa-clock"></i> Pzt–Cmt 09:00–18:00 (Pazar WhatsApp Ön Randevu)</span>
      </div>
    </div>
  </div>
  <div class="cs-hero_social_wrap cs-primary_font cs-primary_color">
    <div class="cs-hero_social_title">Bizi Takip Edin</div>
    <ul class="cs-hero_social_links">
      <li><a href="<?= e(site_config('social.instagram')) ?>" target="_blank" rel="noopener">Instagram</a></li>
      <li><a href="<?= e(site_config('social.facebook')) ?>" target="_blank" rel="noopener">Facebook</a></li>
    </ul>
  </div>
  <a href="#hizmetler" class="cs-down_btn" aria-label="Hizmetlere İn"></a>
</div>
<!-- End Hero -->

<!-- Start FunFact -->
<?php View::partial('funfacts'); ?>
<!-- End FunFact -->

<div class="cs-height_120 cs-height_lg_70"></div>

<!-- Start Services Grid -->
<section id="hizmetler">
  <div class="container">
    <div class="row align-items-end mb-4">
      <div class="col-lg-8">
        <div class="cs-section_heading cs-style1">
          <h3 class="cs-section_subtitle">Ev Tipi &amp; Ticari Soğutma</h3>
          <h2 class="cs-section_title">Yerinde Teknik Servis Hizmetlerimiz</h2>
        </div>
      </div>
      <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
        <a href="<?= e(url('/hizmetlerimiz')) ?>" class="cs-text_btn">
          <span>Tüm 13 Hizmeti Gör</span>
          <i class="fa-solid fa-arrow-right ms-2"></i>
        </a>
      </div>
    </div>
    <div class="cs-height_25 cs-height_lg_15"></div>
    <div class="row g-4">
      <?php foreach ($services as $srv): ?>
      <div class="col-lg-4 col-md-6">
        <article class="bs-media-card">
          <a href="<?= e(url('/hizmetlerimiz/' . $srv['slug'])) ?>" class="bs-media-card_img">
            <img src="<?= e(url($srv['image'])) ?>" alt="<?= e($srv['name']) ?> — Burak Soğutma" width="640" height="400" loading="lazy" decoding="async">
            <span class="bs-media-card_badge"><?= e($srv['category']) ?></span>
          </a>
          <div class="bs-media-card_body">
            <h3><a href="<?= e(url('/hizmetlerimiz/' . $srv['slug'])) ?>"><?= e($srv['name']) ?></a></h3>
            <p><?= e($srv['excerpt']) ?></p>
            <a href="<?= e(url('/hizmetlerimiz/' . $srv['slug'])) ?>" class="bs-media-card_link">
              <span>Detaylı Bilgi</span>
              <i class="fa-solid fa-arrow-right"></i>
            </a>
          </div>
        </article>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<!-- End Services Grid -->

<div class="cs-height_120 cs-height_lg_70"></div>

<!-- Start Process Steps -->
<?php View::partial('process-steps'); ?>
<!-- End Process Steps -->

<div class="cs-height_120 cs-height_lg_70"></div>

<!-- Start Why Burak Sogutma -->
<?php View::partial('why-us'); ?>
<!-- End Why Burak Sogutma -->

<div class="cs-height_120 cs-height_lg_70"></div>

<!-- Start Guarantees -->
<?php View::partial('guarantees'); ?>
<!-- End Guarantees -->

<div class="cs-height_120 cs-height_lg_70"></div>

<!-- Start Brands -->
<?php View::partial('brands-marquee', ['brands' => $brands]); ?>
<!-- End Brands -->

<div class="cs-height_120 cs-height_lg_70"></div>

<!-- Start Regions -->
<section>
  <div class="container">
    <div class="row align-items-end mb-4">
      <div class="col-lg-8">
        <div class="cs-section_heading cs-style1">
          <h3 class="cs-section_subtitle">Kocaeli &amp; İstanbul Anadolu Yakası</h3>
          <h2 class="cs-section_title">Hizmet Verdiğimiz Bölgeler</h2>
        </div>
      </div>
      <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
        <a href="<?= e(url('/bolgelerimiz')) ?>" class="cs-text_btn">
          <span>Bölge Haritası</span>
          <i class="fa-solid fa-arrow-right ms-2"></i>
        </a>
      </div>
    </div>
    <div class="row g-4">
      <?php foreach ($regions as $r): ?>
      <div class="col-lg-3 col-md-4 col-sm-6">
        <a href="<?= e(url('/bolgelerimiz/' . $r['slug'])) ?>" class="bs-card d-block text-decoration-none">
          <div class="bs-card_icon"><i class="fa-solid fa-location-dot"></i></div>
          <div class="bs-card_step"><?= e($r['city']) ?></div>
          <h3><?= e($r['name']) ?></h3>
          <p style="font-size:14px;"><?= e($r['short_desc']) ?></p>
        </a>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<!-- End Regions -->

<div class="cs-height_120 cs-height_lg_70"></div>

<!-- Start Common Faults Preview -->
<section>
  <div class="container">
    <div class="row align-items-end mb-4">
      <div class="col-lg-8">
        <div class="cs-section_heading cs-style1">
          <h3 class="cs-section_subtitle">Arıza &amp; Ön Kontrol Rehberi</h3>
          <h2 class="cs-section_title">En Sık Görülen Beyaz Eşya Arızaları</h2>
        </div>
      </div>
      <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
        <a href="<?= e(url('/arizalar')) ?>" class="cs-text_btn">
          <span>Tüm Arıza Rehberleri</span>
          <i class="fa-solid fa-arrow-right ms-2"></i>
        </a>
      </div>
    </div>
    <div class="row g-4">
      <?php foreach ($faults as $f): ?>
      <div class="col-lg-3 col-md-6">
        <a href="<?= e(url('/arizalar/' . $f['slug'])) ?>" class="bs-card d-block text-decoration-none">
          <div class="bs-card_icon"><i class="<?= e($f['icon']) ?>"></i></div>
          <h3><?= e($f['title']) ?></h3>
          <p style="font-size:14px;"><?= e($f['excerpt']) ?></p>
        </a>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<!-- End Common Faults Preview -->

<div class="cs-height_120 cs-height_lg_70"></div>

<!-- Start Gallery Preview -->
<section>
  <div class="container">
    <div class="row align-items-end mb-4">
      <div class="col-lg-8">
        <div class="cs-section_heading cs-style1">
          <h3 class="cs-section_subtitle">Sahadan Kareler</h3>
          <h2 class="cs-section_title">Çalışmalarımız</h2>
        </div>
      </div>
      <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
        <a href="<?= e(url('/calismalarimiz')) ?>" class="cs-text_btn">
          <span>Tüm Galeriyi Gör</span>
          <i class="fa-solid fa-arrow-right ms-2"></i>
        </a>
      </div>
    </div>
    <div class="row g-4">
      <?php foreach (array_slice($gallery, 0, 6) as $g): ?>
      <div class="col-lg-4 col-md-6">
        <a href="<?= e(url('/calismalarimiz')) ?>" class="bs-gallery-card">
          <img src="<?= e(url($g['image'])) ?>" alt="<?= e($g['title']) ?> — <?= e($g['region']) ?>" width="640" height="480" loading="lazy" decoding="async">
          <div class="bs-gallery-card_overlay">
            <h3><?= e($g['title']) ?></h3>
            <span><?= e($g['region']) ?> · <?= e($g['category_label']) ?></span>
          </div>
        </a>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<!-- End Gallery Preview -->

<div class="cs-height_120 cs-height_lg_70"></div>

<!-- Start Google Reviews -->
<?php View::partial('reviews-slider', ['reviews' => $reviews, 'limit' => 6]); ?>
<!-- End Google Reviews -->

<div class="cs-height_120 cs-height_lg_70"></div>

<!-- Start Latest Blog -->
<section>
  <div class="container">
    <div class="row align-items-end mb-4">
      <div class="col-lg-8">
        <div class="cs-section_heading cs-style1">
          <h3 class="cs-section_subtitle">Teknik Bilgi &amp; Bakım Yazıları</h3>
          <h2 class="cs-section_title">Blogdan Son Paylaşımlar</h2>
        </div>
      </div>
      <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
        <a href="<?= e(url('/blog')) ?>" class="cs-text_btn">
          <span>Tüm 10 Yazıyı Oku</span>
          <i class="fa-solid fa-arrow-right ms-2"></i>
        </a>
      </div>
    </div>
    <div class="row g-4">
      <?php foreach (array_slice($blog, 0, 3) as $post): ?>
      <div class="col-lg-4 col-md-6">
        <article class="bs-media-card">
          <a href="<?= e(url('/blog/' . $post['slug'])) ?>" class="bs-media-card_img">
            <img src="<?= e(url($post['image'])) ?>" alt="<?= e($post['title']) ?>" width="640" height="400" loading="lazy" decoding="async">
            <span class="bs-media-card_badge"><?= e($post['category']) ?></span>
          </a>
          <div class="bs-media-card_body">
            <div style="font-size:13px;color:rgba(254,254,254,0.55);margin-bottom:8px;"><?= e($post['date_display']) ?> · <?= e($post['read_time']) ?></div>
            <h3><a href="<?= e(url('/blog/' . $post['slug'])) ?>"><?= e($post['title']) ?></a></h3>
            <p><?= e($post['excerpt']) ?></p>
            <a href="<?= e(url('/blog/' . $post['slug'])) ?>" class="bs-media-card_link">
              <span>Yazıyı Oku</span>
              <i class="fa-solid fa-arrow-right"></i>
            </a>
          </div>
        </article>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<!-- End Latest Blog -->

<div class="cs-height_120 cs-height_lg_70"></div>

<!-- Start FAQ -->
<?php View::partial('faq-accordion', ['faqs' => $faqs, 'heading' => 'Sıkça Sorulan Sorular', 'subtitle' => 'Hizmet & Fiyat Politikamız']); ?>
<!-- End FAQ -->

<div class="cs-height_120 cs-height_lg_70"></div>

<!-- Start Quick Service Form + Map -->
<section id="servis-formu">
  <div class="container">
    <div class="row g-4 align-items-start">
      <div class="col-lg-7">
        <?php View::partial('service-form', ['services' => $services, 'regions' => $regions, 'brands' => $brands]); ?>
      </div>
      <div class="col-lg-5">
        <div class="bs-card mb-4">
          <h3 style="margin-bottom:14px;">Atölye ve İletişim Bilgilerimiz</h3>
          <ul class="bs-check-list mb-3">
            <li><strong>Adres:</strong> <?= e(site_config('contact.address_full')) ?></li>
            <li><strong>Telefon &amp; WhatsApp:</strong> <a href="<?= e(tel_link()) ?>" style="color:#FF4A17;"><?= e(site_config('contact.phone_display')) ?></a></li>
            <li><strong>E-posta:</strong> <a href="mailto:<?= e(site_config('contact.email')) ?>"><?= e(site_config('contact.email')) ?></a></li>
            <li><strong>Çalışma Saatleri:</strong> Pzt–Cmt 09:00–18:00 · Pazar Kapalı (WhatsApp ön randevu açık)</li>
            <li><strong>Başlangıç Bedeli:</strong> <?= e(site_config('pricing.starting_fee_display')) ?> (<?= e(site_config('pricing.payment_summary')) ?>)</li>
          </ul>
          <div class="bs-btn-group">
            <a href="<?= e(tel_link()) ?>" class="bs-btn bs-btn--accent bs-btn--sm"><i class="fa-solid fa-phone"></i> Ara</a>
            <a href="<?= e(wa_link()) ?>" target="_blank" rel="noopener" class="bs-btn bs-btn--whatsapp bs-btn--sm"><i class="fa-brands fa-whatsapp"></i> WhatsApp</a>
          </div>
        </div>
        <div class="bs-map-wrap">
          <iframe src="<?= e(site_config('contact.maps_embed_url')) ?>" title="Burak Soğutma Özel Servis Konumu" allowfullscreen loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>
        </div>
      </div>
    </div>
  </div>
</section>
<div class="cs-height_120 cs-height_lg_70"></div>
