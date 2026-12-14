<?php
declare(strict_types=1);
/** @var string $title */
/** @var array $breadcrumbs */
$subtitle = $subtitle ?? '';
$bgImage = $bgImage ?? 'assets/img/generated/page-hero-bg.webp';
?>
<div class="cs-page_heading cs-style1 cs-center text-center cs-bg" data-src="<?= e(url($bgImage)) ?>">
  <div class="container">
    <div class="cs-page_heading_in">
      <h1 class="cs-page_title cs-font_50 cs-white_color"><?= e($title) ?></h1>
      <?php if ($subtitle !== ''): ?>
      <p style="max-width:700px;margin:14px auto 18px;color:rgba(254,254,254,0.85);font-size:16px;"><?= e($subtitle) ?></p>
      <?php endif; ?>
      <?php if (!empty($breadcrumbs)): ?>
      <ol class="breadcrumb text-uppercase justify-content-center">
        <?php foreach ($breadcrumbs as $idx => $bc): ?>
          <?php $isLast = $idx === count($breadcrumbs) - 1; ?>
          <?php if ($isLast): ?>
            <li class="breadcrumb-item active" aria-current="page"><?= e($bc['name']) ?></li>
          <?php else: ?>
            <li class="breadcrumb-item"><a href="<?= e(url($bc['url'])) ?>"><?= e($bc['name']) ?></a></li>
          <?php endif; ?>
        <?php endforeach; ?>
      </ol>
      <?php endif; ?>
    </div>
  </div>
</div>
