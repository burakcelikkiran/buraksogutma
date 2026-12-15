<?php
declare(strict_types=1);
$steps = [
    [
        'num' => '01. Adım',
        'icon' => 'fa-solid fa-ear-listen',
        'title' => 'Önce Sizi Dinliyoruz',
        'text' => 'Bizi aradığınızda ya da WhatsApp\'tan yazdığınızda cihazın markasını, yaşadığınız belirtiyi ve bulunduğunuz mahalleyi not alıyoruz. Gereksiz zaman kaybı olmaması için yanımıza uygun ekipman ve olası yedek parçaları alarak yola çıkıyoruz.',
    ],
    [
        'num' => '02. Adım',
        'icon' => 'fa-solid fa-screwdriver-wrench',
        'title' => 'Cihazı Yerinde İnceliyoruz',
        'text' => 'Beyaz eşyanızı yerinden söküp atölyeye taşımak yerine evinizde ya da iş yerinizde teknik ölçümlerini yapıyoruz. Elektronik karttan mekanik aksama kadar gerçek arıza kaynağını tahminle değil, ölçerek tespit ediyoruz.',
    ],
    [
        'num' => '03. Adım',
        'icon' => 'fa-solid fa-file-invoice',
        'title' => 'Her Detayı Açıkça Paylaşıyoruz',
        'text' => 'Arızanın nedeni netleştiğinde yapılacak işlemi, parça seçeneğini, net onarım tutarını ve işçilik garantisi koşullarını anlaşılır biçimde anlatıyoruz. Aklınızda soru işareti kalmadan karar vermenizi sağlıyoruz.',
    ],
    [
        'num' => '04. Adım',
        'icon' => 'fa-solid fa-circle-check',
        'title' => 'Onayınızla Onarıp Test Ediyoruz',
        'text' => 'Sizin açık onayınız olmadan hiçbir işleme başlamıyoruz. Onarım bittikten sonra cihazı yanınızda çalıştırıp test ediyor, kullanım önerilerimizi paylaşıp gönül rahatlığıyla teslim ediyoruz.',
    ],
];
?>
<section>
  <div class="container">
    <div class="cs-section_heading cs-style1 text-center">
      <h3 class="cs-section_subtitle">Şeffaf ve Düzenli Teknik Servis</h3>
      <h2 class="cs-section_title">Beyaz Eşya Tamir Servisi Nasıl İlerliyor?</h2>
      <div class="cs-height_20 cs-height_lg_15"></div>
      <p style="max-width:720px;margin:0 auto;">İlk telefon görüşmesinden cihazınızın sorunsuz çalıştığını birlikte görene kadar her adımı açık, sakin ve planlı bir süreçle yürütüyoruz.</p>
    </div>
    <div class="cs-height_45 cs-height_lg_30"></div>
    <div class="bs-slider-wrap">
      <div class="bs-slider" data-bs-slider="process">
        <?php foreach ($steps as $st): ?>
        <div>
          <div class="bs-card">
            <div class="bs-card_icon"><i class="<?= e($st['icon']) ?>"></i></div>
            <div class="bs-card_step"><?= e($st['num']) ?></div>
            <h3><?= e($st['title']) ?></h3>
            <p><?= e($st['text']) ?></p>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>
