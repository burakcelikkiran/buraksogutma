<?php
declare(strict_types=1);
$reasons = [
    [
        'icon' => 'fa-solid fa-tags',
        'title' => 'Şeffaf ve Net Fiyat',
        'text' => 'Servis başlangıç bedelimiz 750 TL olarak baştan bellidir. Arıza tespitinden sonra parça ve işçilik kalemlerini tek tek paylaşırız; iş bitiminde sürpriz rakamlarla karşılaşmazsınız.',
    ],
    [
        'icon' => 'fa-solid fa-shield-halved',
        'title' => 'İşçilik Garantisi',
        'text' => 'Yaptığımız her onarımın arkasında duruyoruz. İşin niteliğine göre belirlenen garanti süresi içinde aynı arıza tekrar ederse ek ücret talep etmeden yeniden müdahale ediyoruz.',
    ],
    [
        'icon' => 'fa-solid fa-award',
        'title' => "1996'dan Beri Uzman Ekip",
        'text' => 'Otuz yıla yaklaşan saha birikimiyle ev tipi beyaz eşyaların yanında market, kasap ve kafe gibi ticari soğutma cihazlarında da doğru arızaya doğrudan müdahale ediyoruz.',
    ],
    [
        'icon' => 'fa-solid fa-location-crosshairs',
        'title' => 'Yakın Çevre Odaklı Hız',
        'text' => 'Çayırova merkezimizden yalnızca Gebze, Darıca, Bayramoğlu, Tuzla, Pendik ve çevre köylere odaklanıyoruz. Bu sayede trafikte vakit kaybetmeden adresinize hızlı ulaşıyoruz.',
    ],
];
?>
<section>
  <div class="container">
    <div class="row align-items-end mb-4">
      <div class="col-lg-7">
        <div class="cs-section_heading cs-style1">
          <h3 class="cs-section_subtitle">1996'dan Beri Tercih Edilen Özel Servis</h3>
          <h2 class="cs-section_title">Neden Burak Soğutma?</h2>
        </div>
      </div>
      <div class="col-lg-5">
        <p class="mb-0">Çayırova, Gebze, Darıca, Bayramoğlu, Tuzla ve Pendik'te binlerce ev ve işletmenin güvendiği, sözünün arkasında duran yerel teknik servis anlayışı.</p>
      </div>
    </div>
    <div class="cs-height_30 cs-height_lg_20"></div>
    <div class="bs-slider-wrap">
      <div class="bs-slider" data-bs-slider="why-us">
        <?php foreach ($reasons as $item): ?>
        <div>
          <div class="bs-card">
            <div class="bs-card_icon"><i class="<?= e($item['icon']) ?>"></i></div>
            <h3><?= e($item['title']) ?></h3>
            <p><?= e($item['text']) ?></p>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>
