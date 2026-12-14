<?php
declare(strict_types=1);

class Security
{
    public static function csrfToken(): string
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return (string) $_SESSION['csrf_token'];
    }

    public static function verifyCsrf(?string $token): bool
    {
        $expected = $_SESSION['csrf_token'] ?? '';
        if ($expected === '' || !$token) {
            return false;
        }
        return hash_equals($expected, $token);
    }

    public static function clientIp(): string
    {
        $ip = $_SERVER['HTTP_CF_CONNECTING_IP']
            ?? $_SERVER['REMOTE_ADDR']
            ?? '127.0.0.1';
        return preg_replace('/[^a-fA-F0-9:\.]/', '', (string) $ip) ?: '127.0.0.1';
    }

    public static function checkRateLimit(string $bucket = 'service_form', int $maxRequests = 5, int $windowSeconds = 600): bool
    {
        $dir = BASE_PATH . '/storage/ratelimit';
        if (!is_dir($dir)) {
            @mkdir($dir, 0750, true);
        }
        $key = hash('sha256', $bucket . '|' . self::clientIp());
        $file = $dir . '/' . $key . '.json';
        $now = time();
        $timestamps = [];

        if (is_file($file)) {
            $raw = @file_get_contents($file);
            $decoded = json_decode((string) $raw, true);
            if (is_array($decoded)) {
                $timestamps = array_values(array_filter(
                    $decoded,
                    static fn($ts): bool => is_int($ts) && ($now - $ts) < $windowSeconds
                ));
            }
        }

        if (count($timestamps) >= $maxRequests) {
            return false;
        }

        $timestamps[] = $now;
        @file_put_contents($file, json_encode($timestamps), LOCK_EX);
        return true;
    }

    public static function cleanText(mixed $input, int $maxLength = 500): string
    {
        $str = trim((string) ($input ?? ''));
        $str = strip_tags($str);
        $str = preg_replace('/\s+/u', ' ', $str) ?? $str;
        if (mb_strlen($str, 'UTF-8') > $maxLength) {
            $str = mb_substr($str, 0, $maxLength, 'UTF-8');
        }
        return $str;
    }
}
