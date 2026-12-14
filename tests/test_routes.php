<?php
declare(strict_types=1);

/**
 * Katman 1: PHP Sözdizimi, 71 Rota HTTP 200, 404, Sitemap XML ve Robots.txt Testi
 * Kullanım: php tests/test_routes.php http://127.0.0.1:8080
 */
$base = rtrim($argv[1] ?? 'http://127.0.0.1:8080', '/');
define('BASE_PATH', dirname(__DIR__));

function http_get(string $url): array
{
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => false,
        CURLOPT_TIMEOUT => 10,
        CURLOPT_HEADER => false,
    ]);
    $body = (string) curl_exec($ch);
    $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    return ['status' => $status, 'body' => $body];
}

$errors = [];

// 1. Sitemap XML kontrolü
$sm = http_get($base . '/sitemap.xml');
if ($sm['status'] !== 200) {
    $errors[] = "/sitemap.xml HTTP {$sm['status']} döndü";
}
$xml = @simplexml_load_string($sm['body']);
if (!$xml) {
    $errors[] = '/sitemap.xml geçerli XML değil';
    exit(1);
}

$paths = [];
foreach ($xml->url as $u) {
    $loc = (string) $u->loc;
    $p = parse_url($loc, PHP_URL_PATH) ?: '/';
    $paths[] = $p;
}
$paths = array_values(array_unique($paths));
echo "Sitemap URL sayısı: " . count($paths) . "\n";
if (count($paths) < 70) {
    $errors[] = "Beklenen en az 70 sayfa, bulunan: " . count($paths);
}

// 2. Tüm 71 sayfa HTTP 200 + PHP hata taraması
$phpErrorPattern = '/(Fatal error|Parse error|Warning:|Notice:|Deprecated:)\s+.*on line \d+/i';
foreach ($paths as $p) {
    $res = http_get($base . $p);
    if ($res['status'] !== 200) {
        $errors[] = "{$p} → HTTP {$res['status']} (200 bekleniyordu)";
        continue;
    }
    if (preg_match($phpErrorPattern, $res['body'], $m)) {
        $errors[] = "{$p} → PHP hatası tespit edildi: {$m[0]}";
    }
}

// 3. 404 testi
$nf = http_get($base . '/olmayan-sayfa-test-404');
if ($nf['status'] !== 404) {
    $errors[] = "404 testi başarısız: HTTP {$nf['status']} döndü";
}

// 4. robots.txt testi
$rb = http_get($base . '/robots.txt');
if ($rb['status'] !== 200 || !str_contains($rb['body'], 'Sitemap: https://buraksogutma.com/sitemap.xml')) {
    $errors[] = 'robots.txt eksik veya Sitemap direktifi yok';
}

// 5. Hassas dosya erişim engeli (403) testi
foreach (['/config/site.php', '/storage/leads.jsonl', '/ANA-PLAN.md'] as $blocked) {
    $r = http_get($base . $blocked);
    if ($r['status'] !== 403) {
        $errors[] = "Güvenlik ihlali: {$blocked} → HTTP {$r['status']} (403 bekleniyordu)";
    }
}

if ($errors) {
    echo "BAŞARISIZ (" . count($errors) . " hata):\n";
    foreach ($errors as $e) {
        echo "  [X] {$e}\n";
    }
    exit(1);
}

echo "OK: Katman 1 tamamlandı — " . count($paths) . " sayfa HTTP 200, 404, sitemap.xml, robots.txt ve 403 koruma doğrulandı.\n";
