<?php
declare(strict_types=1);
$steps = [
    [
        'title' => 'Önce Sizi Dinliyoruz',
        'text' => 'Bizi aradığınızda ya da WhatsApp\'tan yazdığınızda cihazın markasını, yaşadığınız belirtiyi ve bulunduğunuz mahalleyi not alıyoruz. Gereksiz zaman kaybı olmaması için yanımıza uygun ekipman ve olası yedek parçaları alarak yola çıkıyoruz.',
    ],
    [
        'title' => 'Cihazı Yerinde İnceliyoruz',
        'text' => 'Beyaz eşyanızı yerinden söküp atölyeye taşımak yerine evinizde ya da iş yerinizde teknik ölçümlerini yapıyoruz. Elektronik karttan mekanik aksama kadar gerçek arıza kaynağını tahminle değil, ölçerek tespit ediyoruz.',
    ],
    [
        'title' => 'Her Detayı Açıkça Paylaşıyoruz',
        'text' => 'Arızanın nedeni netleştiğinde yapılacak işlemi, parça seçeneğini, net onarım tutarını ve işçilik garantisi koşullarını anlaşılır biçimde anlatıyoruz. Aklınızda soru işareti kalmadan karar vermenizi sağlıyoruz.',
    ],
    [
        'title' => 'Onayınızla Onarıp Test Ediyoruz',
        'text' => 'Sizin açık onayınız olmadan hiçbir işleme başlamıyoruz. Onarım bittikten sonra cihazı yanınızda çalıştırıp test ediyor, kullanım önerilerimizi paylaşıp gönül rahatlığıyla teslim ediyoruz.',
    ],
];
?>
<section>
  <div class="container">
    <div class="cs-section_heading cs-style1 text-center">
      <h2 class="cs-section_title">Beyaz Eşya Tamir Servisi Nasıl İlerliyor?</h2>
    </div>
    <div class="cs-height_40 cs-height_lg_25"></div>
    <div class="bs-slider-wrap">
      <div class="bs-slider" data-bs-slider="process">
        <?php foreach ($steps as $st): ?>
        <div>
          <div class="bs-card">
            <h3><?= e($st['title']) ?></h3>
            <p><?= e($st['text']) ?></p>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>
