<?php
declare(strict_types=1);

class Turnstile
{
    public static function verify(?string $responseToken, string $remoteIp = ''): array
    {
        if (!site_config('turnstile.enabled', true)) {
            return ['success' => true, 'message' => 'disabled'];
        }

        $token = trim((string) ($responseToken ?? ''));
        if ($token === '') {
            return ['success' => false, 'message' => 'Lütfen güvenlik doğrulamasını (Cloudflare Turnstile) tamamlayın.'];
        }

        $secret = (string) site_config('turnstile.secret_key', '');
        if ($secret === '') {
            return ['success' => false, 'message' => 'Güvenlik doğrulama yapılandırması eksik.'];
        }

        // Yerel test ortamında Cloudflare'in resmi "Always Passes" test anahtarı kullanılıyorsa
        // ve ağ erişimi yoksa güvenli test token'ını doğrudan kabul et
        if (is_local_env() && $secret === '1x0000000000000000000000000000000AA' && $token === 'XXXX.DUMMY.TOKEN.XXXX') {
            return ['success' => true, 'message' => 'local_test_pass'];
        }

        $postData = http_build_query([
            'secret' => $secret,
            'response' => $token,
            'remoteip' => $remoteIp,
        ]);

        if (function_exists('curl_init')) {
            $ch = curl_init('https://challenges.cloudflare.com/turnstile/v0/siteverify');
            curl_setopt_array($ch, [
                CURLOPT_POST => true,
                CURLOPT_POSTFIELDS => $postData,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT => 8,
                CURLOPT_SSL_VERIFYPEER => true,
            ]);
            $raw = curl_exec($ch);
            $err = curl_error($ch);
            curl_close($ch);
            if ($raw === false) {
                return ['success' => false, 'message' => 'Güvenlik doğrulama servisine ulaşılamadı: ' . $err];
            }
        } else {
            $ctx = stream_context_create([
                'http' => [
                    'method' => 'POST',
                    'header' => "Content-Type: application/x-www-form-urlencoded\r\n",
                    'content' => $postData,
                    'timeout' => 8,
                ],
            ]);
            $raw = @file_get_contents('https://challenges.cloudflare.com/turnstile/v0/siteverify', false, $ctx);
            if ($raw === false) {
                return ['success' => false, 'message' => 'Güvenlik doğrulama servisine ulaşılamadı.'];
            }
        }

        $result = json_decode($raw, true);
        if (is_array($result) && !empty($result['success'])) {
            return ['success' => true, 'message' => 'verified'];
        }

        return ['success' => false, 'message' => 'Güvenlik doğrulaması geçersiz. Lütfen sayfayı yenileyip tekrar deneyin.'];
    }
}
