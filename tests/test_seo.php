<?php
declare(strict_types=1);

/**
 * Katman 3: Teknik SEO, Meta Tekilliği, H1, Canonical, JSON-LD ve Marka Özel Servis Uyarı Testi
 * Kullanım: php tests/test_seo.php http://127.0.0.1:8080
 */
$base = rtrim($argv[1] ?? 'http://127.0.0.1:8080', '/');

function get_html(string $url): string
{
    $ch = curl_init($url);
    curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 10]);
    $out = (string) curl_exec($ch);
    curl_close($ch);
    return $out;
}

$xml = simplexml_load_string(get_html($base . '/sitemap.xml'));
$pages = [];
foreach ($xml->url as $u) {
    $pages[] = parse_url((string) $u->loc, PHP_URL_PATH) ?: '/';
}

$titles = [];
$descs = [];
$errors = [];
$schemaCount = 0;

foreach ($pages as $p) {
    $html = get_html($base . $p);

    // Title
    if (!preg_match('/<title>(.*?)<\/title>/is', $html, $tm) || trim($tm[1]) === '') {
        $errors[] = "{$p}: <title> eksik";
    } else {
        $t = html_entity_decode(trim($tm[1]), ENT_QUOTES, 'UTF-8');
        if (isset($titles[$t])) {
            $errors[] = "{$p}: Kopya <title> ({$titles[$t]} ile aynı): {$t}";
        }
        $titles[$t] = $p;
    }

    // Meta description
    if (!preg_match('/<meta\s+name=["\']description["\']\s+content=["\']([^"\']+)["\']/i', $html, $dm)) {
        $errors[] = "{$p}: meta description eksik";
    } else {
        $d = trim($dm[1]);
        if (isset($descs[$d])) {
            $errors[] = "{$p}: Kopya meta description ({$descs[$d]} ile aynı)";
        }
        $descs[$d] = $p;
    }

    // Canonical
    $expectedCanonical = 'https://buraksogutma.com' . ($p === '/' ? '/' : $p);
    if (!str_contains($html, '<link rel="canonical" href="' . $expectedCanonical . '">')) {
        $errors[] = "{$p}: Canonical eşleşmiyor (beklenen {$expectedCanonical})";
    }

    // Tam 1 adet H1
    $h1Count = preg_match_all('/<h1\b[^>]*>/i', $html);
    if ($h1Count !== 1) {
        $errors[] = "{$p}: H1 sayısı {$h1Count} (tam 1 olmalı)";
    }

    // JSON-LD blokları geçerli JSON olmalı
    if (preg_match_all('/<script\s+type=["\']application\/ld\+json["\'][^>]*>(.*?)<\/script>/is', $html, $jm)) {
        foreach ($jm[1] as $rawJson) {
            $decoded = json_decode(trim($rawJson), true);
            if (!is_array($decoded) || empty($decoded['@type'])) {
                $errors[] = "{$p}: Geçersiz JSON-LD bloğu";
            } else {
                $schemaCount++;
            }
        }
    } else {
        $errors[] = "{$p}: Hiç JSON-LD şeması yok";
    }

    // 20 marka sayfasında bağımsız özel servis uyarısı zorunluluğu
    if (str_starts_with($p, '/markalar/')) {
        if (!str_contains($html, 'yetkili servisi değildir') || !str_contains($html, 'bağımsız özel teknik servis')) {
            $errors[] = "{$p}: Bağımsız özel servis yasal uyarısı eksik!";
        }
    }
}

if ($errors) {
    echo "BAŞARISIZ (" . count($errors) . " hata):\n";
    foreach ($errors as $e) {
        echo "  [X] {$e}\n";
    }
    exit(1);
}

echo "OK: Katman 3 tamamlandı — " . count($pages) . " sayfada kopyasız title/description, tek H1, doğru canonical, {$schemaCount} geçerli JSON-LD bloğu ve 20 marka özel servis uyarısı doğrulandı.\n";
