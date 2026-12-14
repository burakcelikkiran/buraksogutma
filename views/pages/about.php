<?php
declare(strict_types=1);
/** @var array $breadcrumbs */
/** @var array $reviews */
View::partial('page-hero', [
    'title' => "1996'dan Beri Burak Soğutma Özel Servis",
    'subtitle' => 'Çayırova merkezimizden Gebze, Darıca, Bayramoğlu, Tuzla, Pendik ve çevre köylere otuz yıllık saha tecrübesiyle yerinde teknik destek.',
    'breadcrumbs' => $breadcrumbs,
]);
?>
<div class="cs-height_110 cs-height_lg_65"></div>
<section>
  <div class="container">
    <div class="row g-5 align-items-center">
      <div class="col-lg-6">
        <div class="cs-section_heading cs-style1">
          <h3 class="cs-section_subtitle">Hikâyemiz ve Yaklaşımımız</h3>
          <h2 class="cs-section_title">Otuz Yıldır Aynı İlke: Doğru Tespit, Açık Konuşma, Temiz İşçilik</h2>
        </div>
        <div class="cs-height_25 cs-height_lg_20"></div>
        <div class="bs-prose">
          <p><strong>Burak Soğutma Özel Servis</strong>, 1996 yılında soğutma ve beyaz eşya teknik servisi alanında başladığı yolculuğunu bugün Çayırova Yeni Mahalle'deki merkezinden çevre ilçelere taşıyan köklü bir şahıs işletmesidir.</p>
          <p>Yıllar boyunca teknoloji değişti; klasik termostatlı buzdolaplarının yerini inverter kompresörlü, elektronik kart kontrollü akıllı beyaz eşyalar ve yüksek verimli ticari soğutma dolapları aldı. Biz de bu dönüşümü yalnızca teoride değil, her gün sahada birebir cihazların başında kalarak takip ettik.</p>
          <p>Bugün ev tipi <strong>buzdolabı, derin dondurucu, çamaşır, kurutma, bulaşık makinesi, fırın, ankastre, klima ve kombi</strong> cihazlarının yanında; market, kasap, manav, kafe ve restoranların kesintisiz çalışması gereken <strong>ticari soğutma dolapları</strong> için de yerinde teknik servis desteği sunuyoruz.</p>
        </div>
        <div class="bs-disclaimer-box mt-3">
          <strong>Bağımsız Özel Servis Beyanı:</strong> <?= e(site_config('legal.independent_notice')) ?>
        </div>
      </div>
      <div class="col-lg-6">
        <img src="<?= e(url('assets/img/generated/about-workshop.webp')) ?>" alt="Burak Soğutma Özel Servis — 1996'dan beri yerinde beyaz eşya ve soğutma servisi" class="w-100 cs-radius_15" width="900" height="650" loading="lazy" decoding="async">
      </div>
    </div>
  </div>
</section>

<div class="cs-height_100 cs-height_lg_60"></div>
<?php View::partial('funfacts'); ?>
<div class="cs-height_110 cs-height_lg_65"></div>
<?php View::partial('why-us'); ?>
<div class="cs-height_110 cs-height_lg_65"></div>
<?php View::partial('guarantees'); ?>
<div class="cs-height_110 cs-height_lg_65"></div>
<?php View::partial('process-steps'); ?>
<div class="cs-height_110 cs-height_lg_65"></div>
<?php View::partial('reviews-slider', ['reviews' => $reviews, 'limit' => 3]); ?>
<div class="cs-height_100 cs-height_lg_60"></div>
<?php View::partial('cta-banner'); ?>
<div class="cs-height_100 cs-height_lg_60"></div>
