<?php
declare(strict_types=1);

/**
 * Katman 2: Kırık İç Link, Görsel Bütünlük, Alt Etiketi ve Tel/WhatsApp Doğrulama Testi
 * Kullanım: php tests/test_links_and_media.php http://127.0.0.1:8080
 */
$base = rtrim($argv[1] ?? 'http://127.0.0.1:8080', '/');
$rootDir = dirname(__DIR__);

function fetch_url(string $url): array
{
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => false,
        CURLOPT_TIMEOUT => 10,
    ]);
    $body = (string) curl_exec($ch);
    $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    return ['status' => $status, 'body' => $body];
}

$sm = fetch_url($base . '/sitemap.xml');
$xml = simplexml_load_string($sm['body']);
$pages = [];
foreach ($xml->url as $u) {
    $pages[] = parse_url((string) $u->loc, PHP_URL_PATH) ?: '/';
}

$checkedLinks = [];
$checkedImages = [];
$errors = [];

foreach ($pages as $page) {
    $res = fetch_url($base . $page);
    $html = $res['body'];

    // İç href kontrolleri
    if (preg_match_all('/href=["\']([^"\']+)["\']/i', $html, $m)) {
        foreach ($m[1] as $href) {
            if ($href === '#' || str_starts_with($href, '#') || str_starts_with($href, 'mailto:') || str_starts_with($href, 'javascript:')) {
                continue;
            }
            if (str_starts_with($href, 'tel:')) {
                if ($href !== 'tel:+905379400121') {
                    $errors[] = "{$page}: Hatalı tel linki: {$href}";
                }
                continue;
            }
            if (str_contains($href, 'wa.me/')) {
                if (!str_starts_with($href, 'https://wa.me/905379400121')) {
                    $errors[] = "{$page}: Hatalı WhatsApp linki: {$href}";
                }
                continue;
            }
            if (preg_match('#^https?://#i', $href)) {
                continue;
            }
            $cleanHref = parse_url($href, PHP_URL_PATH) ?: '/';
            if (!isset($checkedLinks[$cleanHref])) {
                $r = fetch_url($base . $cleanHref);
                $checkedLinks[$cleanHref] = $r['status'];
            }
            if ($checkedLinks[$cleanHref] !== 200) {
                $errors[] = "{$page}: Kırık iç link {$cleanHref} (HTTP {$checkedLinks[$cleanHref]})";
            }
        }
    }

    // <img> src ve alt kontrolleri
    if (preg_match_all('/<img\b[^>]*>/i', $html, $imgs)) {
        foreach ($imgs[0] as $tag) {
            if (!preg_match('/alt=["\']([^"\']+)["\']/i', $tag, $am) || trim($am[1]) === '') {
                $errors[] = "{$page}: Eksik/boş alt etiketi: {$tag}";
            }
            if (preg_match('/src=["\']([^"\']+)["\']/i', $tag, $smImg)) {
                $src = parse_url($smImg[1], PHP_URL_PATH) ?: '';
                if ($src !== '' && !str_starts_with($src, 'http')) {
                    $diskPath = $rootDir . '/' . ltrim($src, '/');
                    if (!isset($checkedImages[$src])) {
                        $checkedImages[$src] = is_file($diskPath) && filesize($diskPath) > 0;
                    }
                    if (!$checkedImages[$src]) {
                        $errors[] = "{$page}: Eksik/boş görsel dosyası: {$src}";
                    }
                }
            }
        }
    }

    // data-src arka plan görselleri
    if (preg_match_all('/data-src=["\']([^"\']+)["\']/i', $html, $ds)) {
        foreach ($ds[1] as $bg) {
            $bgPath = parse_url($bg, PHP_URL_PATH) ?: '';
            if ($bgPath !== '' && !str_starts_with($bgPath, 'http')) {
                $diskPath = $rootDir . '/' . ltrim($bgPath, '/');
                if (!is_file($diskPath) || filesize($diskPath) === 0) {
                    $errors[] = "{$page}: Eksik arka plan görseli (data-src): {$bgPath}";
                }
            }
        }
    }
}

if ($errors) {
    echo "BAŞARISIZ (" . count($errors) . " hata):\n";
    foreach (array_slice(array_unique($errors), 0, 30) as $e) {
        echo "  [X] {$e}\n";
    }
    exit(1);
}

echo "OK: Katman 2 tamamlandı — " . count($checkedLinks) . " benzersiz iç link ve " . count($checkedImages) . " benzersiz görsel doğrulandı, kırık link/görsel = 0.\n";
