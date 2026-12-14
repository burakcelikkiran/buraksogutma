<?php
declare(strict_types=1);

/**
 * Katman 5 & 6 Otomatik HTML/DOM/JS Doğrulama Testi:
 * - Çerez Banner & 3 kategori modal elemanları
 * - Analitik/Pazarlama scriptlerinin onay öncesi HTML içine doğrudan gömülmediği (consent gating)
 * - Mobil sabit Ara & WhatsApp barı
 * - Google Maps iframe & Arino CSS/JS varlıklarının HTTP 200 dönmesi
 * - Isotope & LightGallery sınıflarının /calismalarimiz sayfasında mevcut olması
 */
$base = rtrim($argv[1] ?? 'http://127.0.0.1:8788', '/');

function get_page(string $url): array
{
    $ch = curl_init($url);
    curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 10]);
    $body = (string) curl_exec($ch);
    $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    return ['status' => $status, 'body' => $body];
}

$errors = [];

// 1. Anasayfa kontrolleri
$home = get_page($base . '/');
$h = $home['body'];
foreach ([
    'id="bs-cookie-banner"' => 'Çerez banner eksik',
    'id="bs-cookie-modal"' => 'Çerez tercih modalı eksik',
    'id="bs-cookie-analytics"' => 'Analitik çerez anahtarı eksik',
    'id="bs-cookie-marketing"' => 'Pazarlama çerez anahtarı eksik',
    'data-cookie-action="open-settings"' => 'Footer çerez ayarları açma düğmesi eksik',
    'class="bs-mobile-sticky"' => 'Mobil sabit Ara/WhatsApp barı eksik',
    'burak-custom.css' => 'burak-custom.css yüklü değil',
    'cookie-consent.js' => 'cookie-consent.js yüklü değil',
    'service-form.js' => 'service-form.js yüklü değil',
    '750 TL' => '750 TL servis başlangıç bedeli görünmüyor',
    '1996' => '1996 kuruluş yılı görünmüyor',
] as $needle => $err) {
    if (!str_contains($h, (string) $needle)) {
        $errors[] = "Anasayfa: {$err}";
    }
}

// Onay öncesi GA4 / Ads scripti DOM'da olmamalı
if (str_contains($h, 'googletagmanager.com/gtag/js') || str_contains($h, 'googletagmanager.com/gtm.js')) {
    $errors[] = 'KVKK ihlali: Analitik/Pazarlama scripti çerez onayı olmadan HTML içine gömülmüş!';
}

// 2. Çalışmalarımız Isotope & LightGallery kontrolü
$gal = get_page($base . '/calismalarimiz');
foreach (['cs-isotop_filter', 'cs-lightgallery', 'isotope.pkg.min.js', 'lightgallery.min.js', '.ticari'] as $needle) {
    if (!str_contains($gal['body'], $needle)) {
        $errors[] = "/calismalarimiz: {$needle} eksik";
    }
}

// 3. İletişim Google Maps iframe & Turnstile widget kontrolü
$con = get_page($base . '/iletisim');
foreach (['google.com/maps/embed', 'cf-turnstile', 'id="burak-service-form"', '0537 940 01 21', 'info@buraksogutma.com'] as $needle) {
    if (!str_contains($con['body'], $needle)) {
        $errors[] = "/iletisim: {$needle} eksik";
    }
}

// 4. Statik CSS/JS varlıklarının HTTP 200 dönmesi
foreach ([
    '/assets/css/plugins/bootstrap.min.css',
    '/assets/css/plugins/fontawesome.min.css',
    '/assets/css/style.css',
    '/assets/css/burak-custom.css',
    '/assets/js/main.js',
    '/assets/js/plugins/isotope.pkg.min.js',
    '/assets/js/plugins/lightgallery.min.js',
    '/assets/js/cookie-consent.js',
    '/assets/js/service-form.js',
] as $assetPath) {
    $r = get_page($base . $assetPath);
    if ($r['status'] !== 200) {
        $errors[] = "Statik varlık HTTP {$r['status']}: {$assetPath}";
    }
}

if ($errors) {
    echo "BAŞARISIZ (" . count($errors) . " hata):\n";
    foreach ($errors as $e) {
        echo "  [X] {$e}\n";
    }
    exit(1);
}

echo "OK: Katman 5 & 6 otomatik DOM/JS/Varlık doğrulaması geçti (3 kategorili çerez kilidi, mobil CTA barı, Isotope/LightGallery, Google Maps, Turnstile widget ve tüm Arino CSS/JS varlıkları HTTP 200).\n";
