<?php
declare(strict_types=1);
$commitments = [
    [
        'icon' => 'fa-solid fa-handshake',
        'title' => 'İşçilik Garantisi',
        'text' => 'Tamamlanan her onarım için yapılan işin kapsamına göre işçilik garantisi veriyoruz. Garanti süresi boyunca aynı sorunun yeniden yaşanması halinde ikinci ziyaretimiz ücretsizdir.',
        'points' => [
            'Aynı arıza tekrarında ücretsiz müdahale',
            'Garanti kapsamı işin niteliğine göre açıkça belirtilir',
        ],
    ],
    [
        'icon' => 'fa-solid fa-receipt',
        'title' => 'Sürprizsiz Fiyatlandırma',
        'text' => 'Servis başlangıç bedeli 750 TL\'dir. Cihazı inceledikten sonra parça ve işçilik tutarını net biçimde iletiriz. Yerinde Nakit veya Havale/EFT ile güvenle ödeme yapabilirsiniz.',
        'points' => [
            'Açık onayınız alınmadan onarıma başlanmaz',
            'Konuşulan tutar dışında ek masraf çıkarılmaz',
        ],
    ],
    [
        'icon' => 'fa-solid fa-gears',
        'title' => 'Güvenilir Yedek Parça',
        'text' => 'Değişim gerektiren durumlarda önceliğimiz her zaman orijinal ya da kendini kanıtlamış yüksek kaliteli muadil parçalardır. Muadil parça tercih edilecekse bunu önceden mutlaka söyleriz.',
        'points' => [
            'Öncelik orijinal veya üst kalite muadil parça',
            'Ömrü kısa, kalitesiz parça kullanılmaz',
        ],
    ],
    [
        'icon' => 'fa-solid fa-scale-balanced',
        'title' => 'Dürüst ve Tarafsız Yaklaşım',
        'text' => 'Bir cihazın tamir maliyeti yeni ürün fiyatına yaklaşıyorsa ya da masrafı kurtarmayacaksa bunu açık yüreklilikle paylaşırız. Gereksiz harcamaya yönlendirmeyiz; son söz her zaman sizindir.',
        'points' => [
            'Tamir ve yeni cihaz maliyeti dürüstçe kıyaslanır',
            'Karar baskı olmadan tamamen müşteriye bırakılır',
        ],
    ],
];
?>
<section>
  <div class="container">
    <div class="cs-section_heading cs-style1 text-center">
      <h3 class="cs-section_subtitle">Müşterilerimize Verdiğimiz Sözler</h3>
      <h2 class="cs-section_title">Garanti ve Taahhütlerimiz</h2>
      <div class="cs-height_15 cs-height_lg_10"></div>
      <p style="max-width:700px;margin:0 auto;">1996'dan beri bölgemizde ayakta kalmamızın tek sebebi işimizi temiz yapmak ve bir sonraki gün komşunuza bizi rahatlıkla önerebilmenizi sağlamaktır.</p>
    </div>
    <div class="cs-height_45 cs-height_lg_30"></div>
    <div class="bs-slider-wrap">
      <div class="bs-slider" data-bs-slider="guarantees">
        <?php foreach ($commitments as $c): ?>
        <div>
          <div class="bs-card">
            <div class="d-flex align-items-start gap-3">
              <div class="bs-card_icon flex-shrink-0"><i class="<?= e($c['icon']) ?>"></i></div>
              <div>
                <h3><?= e($c['title']) ?></h3>
                <p style="margin-bottom:14px;"><?= e($c['text']) ?></p>
                <ul class="bs-check-list mb-0">
                  <?php foreach ($c['points'] as $pt): ?>
                  <li><?= e($pt) ?></li>
                  <?php endforeach; ?>
                </ul>
              </div>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>
