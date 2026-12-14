<?php
declare(strict_types=1);
/** @var array $faqs */
$heading = $heading ?? 'Sıkça Sorulan Sorular';
$subtitle = $subtitle ?? 'Merak Edilenler';
?>
<?php if (!empty($faqs)): ?>
<section>
  <div class="container">
    <div class="cs-section_heading cs-style1 text-center">
      <h3 class="cs-section_subtitle"><?= e($subtitle) ?></h3>
      <h2 class="cs-section_title"><?= e($heading) ?></h2>
    </div>
    <div class="cs-height_50 cs-height_lg_30"></div>
    <div class="row justify-content-center">
      <div class="col-lg-10">
        <div class="cs-accordians cs-style1">
          <?php foreach ($faqs as $idx => $faq): ?>
          <div class="cs-accordian <?= $idx === 0 ? 'active' : '' ?>">
            <div class="cs-accordian_head">
              <h3 class="cs-accordian_title" style="font-size:20px;"><?= e($faq['q']) ?></h3>
              <span class="cs-accordian_toggle cs-accent_color">
                <svg width="15" height="8" viewBox="0 0 15 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M0 0L7.5 7.5L15 0H0Z" fill="currentColor" />
                </svg>
              </span>
            </div>
            <div class="cs-accordian_body">
              <p><?= e($faq['a']) ?></p>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</section>
<?php endif; ?>
