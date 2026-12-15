<?php
declare(strict_types=1);
/** @var array $seo */
/** @var array $schemas */
/** @var string $content */
$useGalleryAssets = $useGalleryAssets ?? false;
$integrations = [
    'ga4' => (string) site_config('integrations.ga4_measurement_id', ''),
    'gtm' => (string) site_config('integrations.gtm_container_id', ''),
    'ads' => (string) site_config('integrations.google_ads_id', ''),
];
?>
<!DOCTYPE html>
<html class="no-js" lang="tr">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#181818">
    <?= Seo::renderMeta($seo) ?>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="icon" type="image/png" href="<?= e(asset('assets/img/favicon.png')) ?>">
    <link rel="apple-touch-icon" href="<?= e(asset('assets/img/apple-touch-icon.png')) ?>">

    <link rel="stylesheet" href="<?= e(asset('assets/css/plugins/bootstrap.min.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset('assets/css/plugins/fontawesome.min.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset('assets/css/plugins/slick.css')) ?>">
    <?php if ($useGalleryAssets): ?>
    <link rel="stylesheet" href="<?= e(asset('assets/css/plugins/lightgallery.min.css')) ?>">
    <?php endif; ?>
    <link rel="stylesheet" href="<?= e(asset('assets/css/plugins/animate.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset('assets/css/style.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset('assets/css/burak-custom.css')) ?>">

    <?= Schema::render($schemas ?? []) ?>
  </head>
  <body>
    <?php View::partial('header'); ?>

    <main id="main-content">
      <?= $content ?>
    </main>

    <?php View::partial('footer'); ?>
    <?php View::partial('mobile-sticky-bar'); ?>
    <?php View::partial('cookie-banner'); ?>

    <span class="cs-scrollup" aria-label="Yukarı Çık">
      <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M0 10L1.7625 11.7625L8.75 4.7875V20H11.25V4.7875L18.225 11.775L20 10L10 0L0 10Z" fill="currentColor" />
      </svg>
    </span>

    <script>
      window.BURAK_INTEGRATIONS = <?= json_encode($integrations, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>;
    </script>
    <script src="<?= e(asset('assets/js/plugins/jquery-3.6.0.min.js')) ?>"></script>
    <?php if ($useGalleryAssets): ?>
    <script src="<?= e(asset('assets/js/plugins/isotope.pkg.min.js')) ?>"></script>
    <script src="<?= e(asset('assets/js/plugins/lightgallery.min.js')) ?>"></script>
    <?php endif; ?>
    <script src="<?= e(asset('assets/js/plugins/jquery.slick.min.js')) ?>"></script>
    <script src="<?= e(asset('assets/js/plugins/jquery.counter.min.js')) ?>"></script>
    <script src="<?= e(asset('assets/js/plugins/wow.min.js')) ?>"></script>
    <script src="<?= e(asset('assets/js/plugins/gsap.min.js')) ?>"></script>
    <script src="<?= e(asset('assets/js/main.js')) ?>"></script>
    <script src="<?= e(asset('assets/js/burak-sliders.js')) ?>"></script>
    <script src="<?= e(asset('assets/js/cookie-consent.js')) ?>"></script>
    <script src="<?= e(asset('assets/js/service-form.js')) ?>"></script>
    <?php if (site_config('turnstile.enabled', true) && !empty($GLOBALS['HAS_SERVICE_FORM'])): ?>
    <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
    <?php endif; ?>
  </body>
</html>
