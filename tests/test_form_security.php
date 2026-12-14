<?php
declare(strict_types=1);

/**
 * Katman 4: Form Güvenlik Testi (CSRF 403, Honeypot 400, Turnstile 422, Geçerli Gönderim 200, XSS Kaçış, Rate-Limit 429)
 * Kullanım: php tests/test_form_security.php http://127.0.0.1:8080
 */
$base = rtrim($argv[1] ?? 'http://127.0.0.1:8080', '/');
$cookieJar = sys_get_temp_dir() . '/burak_test_cookies_' . getmypid() . '.txt';
$leadsFile = dirname(__DIR__) . '/storage/leads.jsonl';
$rateDir = dirname(__DIR__) . '/storage/ratelimit';

// Önceki test kalıntılarını temizle
if (is_dir($rateDir)) {
    foreach (glob($rateDir . '/*.json') ?: [] as $f) {
        @unlink($f);
    }
}
$leadsBefore = is_file($leadsFile) ? count(file($leadsFile)) : 0;

function req(string $url, string $cookieJar, ?array $post = null): array
{
    $ch = curl_init($url);
    $opts = [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_COOKIEJAR => $cookieJar,
        CURLOPT_COOKIEFILE => $cookieJar,
        CURLOPT_TIMEOUT => 10,
    ];
    if ($post !== null) {
        $opts[CURLOPT_POST] = true;
        $opts[CURLOPT_POSTFIELDS] = http_build_query($post);
    }
    curl_setopt_array($ch, $opts);
    $body = (string) curl_exec($ch);
    $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    return ['status' => $status, 'body' => $body];
}

$errors = [];

// 1. İletişim sayfasından CSRF token al
$contact = req($base . '/iletisim', $cookieJar);
if (!preg_match('/name="csrf_token"\s+value="([a-f0-9]+)"/', $contact['body'], $m)) {
    echo "BAŞARISIZ: İletişim sayfasında csrf_token bulunamadı\n";
    exit(1);
}
$csrf = $m[1];

// 2. CSRF eksik/hatalı → HTTP 403
$r1 = req($base . '/api/servis-talebi', $cookieJar, ['csrf_token' => 'hatali-token']);
if ($r1['status'] !== 403) {
    $errors[] = "CSRF testi başarısız: HTTP {$r1['status']} (403 bekleniyordu)";
}

// 3. Honeypot dolu → HTTP 400
$r2 = req($base . '/api/servis-talebi', $cookieJar, [
    'csrf_token' => $csrf,
    'website_url' => 'https://spam.example',
]);
if ($r2['status'] !== 400) {
    $errors[] = "Honeypot testi başarısız: HTTP {$r2['status']} (400 bekleniyordu)";
}

// 4. Turnstile token eksik → HTTP 422
$r3 = req($base . '/api/servis-talebi', $cookieJar, [
    'csrf_token' => $csrf,
    'name' => 'Test Kullanıcı',
    'phone' => '05379400121',
    'region' => 'Çayırova',
    'device' => 'Buzdolabı Servisi',
    'kvkk_consent' => '1',
    'cf-turnstile-response' => '',
]);
if ($r3['status'] !== 422) {
    $errors[] = "Eksik Turnstile testi başarısız: HTTP {$r3['status']} (422 bekleniyordu)";
}

// 5. Geçerli gönderim + XSS payload temizliği → HTTP 200
$r4 = req($base . '/api/servis-talebi', $cookieJar, [
    'csrf_token' => $csrf,
    'name' => 'Ahmet <script>alert(1)</script> Yılmaz',
    'phone' => '0537 940 01 21',
    'region' => 'Çayırova',
    'device' => 'Buzdolabı Servisi',
    'brand' => 'Bosch',
    'message' => '<b>Alt bölme</b> soğutmuyor',
    'kvkk_consent' => '1',
    'cf-turnstile-response' => 'XXXX.DUMMY.TOKEN.XXXX',
]);
$j4 = json_decode($r4['body'], true);
if ($r4['status'] !== 200 || empty($j4['ok']) || empty($j4['whatsapp_url'])) {
    $errors[] = "Geçerli form gönderimi başarısız: HTTP {$r4['status']} — {$r4['body']}";
}

// leads.jsonl içine XSS temizlenmiş kayıt düştü mü?
$leadsLines = is_file($leadsFile) ? file($leadsFile, FILE_IGNORE_NEW_LINES) : [];
if (count($leadsLines) <= $leadsBefore) {
    $errors[] = 'storage/leads.jsonl kaydı oluşturulmadı';
} else {
    $last = json_decode(end($leadsLines), true);
    if (str_contains((string) ($last['name'] ?? ''), '<script>') || str_contains((string) ($last['message'] ?? ''), '<b>')) {
        $errors[] = 'XSS temizliği (strip_tags) çalışmadı';
    }
}

// 6. Rate-limit aşımı testi (5 istek sonrası 6. istek HTTP 429)
$hit429 = false;
for ($i = 0; $i < 6; $i++) {
    $rx = req($base . '/api/servis-talebi', $cookieJar, [
        'csrf_token' => $csrf,
        'cf-turnstile-response' => '',
    ]);
    if ($rx['status'] === 429) {
        $hit429 = true;
        break;
    }
}
if (!$hit429) {
    $errors[] = 'Rate-limit 429 tetiklenmedi';
}

// Test kaydını ve rate-limit dosyasını temizle
@unlink($cookieJar);
if (is_dir($rateDir)) {
    foreach (glob($rateDir . '/*.json') ?: [] as $f) {
        @unlink($f);
    }
}
if ($leadsBefore === 0 && is_file($leadsFile)) {
    @unlink($leadsFile);
}

if ($errors) {
    echo "BAŞARISIZ (" . count($errors) . " hata):\n";
    foreach ($errors as $e) {
        echo "  [X] {$e}\n";
    }
    exit(1);
}

echo "OK: Katman 4 tamamlandı — CSRF (403), Honeypot (400), Turnstile (422/200), XSS sanitizasyonu, leads.jsonl kaydı ve Rate-Limit (429) doğrulandı.\n";
