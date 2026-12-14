<?php
declare(strict_types=1);
/** @var array $breadcrumbs */
/** @var array $doc */
/** @var array $docs */
View::partial('page-hero', [
    'title' => $doc['title'],
    'subtitle' => 'Son Güncelleme: ' . $doc['updated_at'] . ' · ' . site_config('legal.trade_name'),
    'breadcrumbs' => $breadcrumbs,
]);
?>
<div class="cs-height_90 cs-height_lg_55"></div>
<section>
  <div class="container">
    <div class="row g-5">
      <div class="col-lg-8">
        <div class="bs-prose">
          <?php foreach ($doc['sections'] as $sec): ?>
            <h2><?= e($sec['h2']) ?></h2>
            <?php foreach ($sec['paragraphs'] as $p): ?>
              <p><?= e($p) ?></p>
            <?php endforeach; ?>
            <?php if (!empty($sec['bullets'])): ?>
              <ul class="bs-check-list">
                <?php foreach ($sec['bullets'] as $b): ?>
                  <li><?= e($b) ?></li>
                <?php endforeach; ?>
              </ul>
            <?php endif; ?>
            <?php if (!empty($sec['table'])): ?>
              <div class="table-responsive my-4">
                <table>
                  <thead>
                    <tr>
                      <?php foreach ($sec['table']['headers'] as $th): ?>
                        <th><?= e($th) ?></th>
                      <?php endforeach; ?>
                    </tr>
                  </thead>
                  <tbody>
                    <?php foreach ($sec['table']['rows'] as $row): ?>
                      <tr>
                        <?php foreach ($row as $td): ?>
                          <td><?= e($td) ?></td>
                        <?php endforeach; ?>
                      </tr>
                    <?php endforeach; ?>
                  </tbody>
                </table>
              </div>
            <?php endif; ?>
          <?php endforeach; ?>

          <?php if ($doc['slug'] === 'cerez-politikasi'): ?>
          <div class="bs-price-strip mt-4">
            <h3 style="margin-top:0;margin-bottom:8px;">Çerez Tercihlerinizi Şimdi Yönetin</h3>
            <p style="margin-bottom:14px;">Zorunlu, Analitik ve Pazarlama çerez tercihlerinizi aşağıdaki düğmeden istediğiniz zaman güncelleyebilirsiniz.</p>
            <button type="button" class="bs-btn bs-btn--accent bs-btn--sm" data-cookie-action="open-settings">
              <i class="fa-solid fa-sliders"></i> Çerez Tercihlerini Yönet
            </button>
          </div>
          <?php endif; ?>
        </div>
      </div>

      <div class="col-lg-4">
        <div class="bs-sidebar-box">
          <h3>Yasal Belgelerimiz</h3>
          <ul class="bs-sidebar-nav">
            <?php foreach ($docs as $d): ?>
            <li>
              <a href="<?= e(url('/' . $d['slug'])) ?>" class="<?= $d['slug'] === $doc['slug'] ? 'active' : '' ?>">
                <span><?= e($d['title']) ?></span>
                <i class="fa-solid fa-angle-right"></i>
              </a>
            </li>
            <?php endforeach; ?>
          </ul>
        </div>

        <div class="bs-sidebar-box">
          <h3>Veri Sorumlusu İletişim</h3>
          <p style="font-size:14px;margin-bottom:10px;"><strong><?= e(site_config('legal.trade_name')) ?></strong></p>
          <p style="font-size:13.5px;margin-bottom:8px;"><?= e(site_config('contact.address_full')) ?></p>
          <p style="font-size:13.5px;margin-bottom:8px;">E-posta: <a href="mailto:<?= e(site_config('legal.kvkk_email')) ?>" style="color:#FF4A17;"><?= e(site_config('legal.kvkk_email')) ?></a></p>
          <p style="font-size:13.5px;margin-bottom:0;">Tel: <a href="<?= e(tel_link()) ?>"><?= e(site_config('contact.phone_display')) ?></a></p>
        </div>
      </div>
    </div>
  </div>
</section>
<div class="cs-height_100 cs-height_lg_60"></div>
