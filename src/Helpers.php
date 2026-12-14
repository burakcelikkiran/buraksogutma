<?php
declare(strict_types=1);

function site_config(?string $key = null, mixed $default = null): mixed
{
    $cfg = $GLOBALS['SITE_CONFIG'] ?? [];
    if ($key === null) {
        return $cfg;
    }
    $parts = explode('.', $key);
    $val = $cfg;
    foreach ($parts as $p) {
        if (!is_array($val) || !array_key_exists($p, $val)) {
            return $default;
        }
        $val = $val[$p];
    }
    return $val;
}

function is_local_env(): bool
{
    $host = $_SERVER['HTTP_HOST'] ?? '127.0.0.1';
    return str_contains($host, '127.0.0.1') || str_contains($host, 'localhost');
}

function base_url(): string
{
    if (is_local_env()) {
        $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        $host = $_SERVER['HTTP_HOST'] ?? '127.0.0.1:8080';
        return $scheme . '://' . $host;
    }
    return rtrim((string) site_config('production_url', 'https://buraksogutma.com'), '/');
}

function canonical_base(): string
{
    return rtrim((string) site_config('production_url', 'https://buraksogutma.com'), '/');
}

function e(mixed $value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function url(string $path = '/'): string
{
    if ($path === '' || $path === '/') {
        return '/';
    }
    if (preg_match('#^https?://#i', $path)) {
        return $path;
    }
    return '/' . ltrim($path, '/');
}

function asset(string $path): string
{
    $clean = ltrim($path, '/');
    $ver = (string) site_config('asset_version', '1.0.0');
    return '/' . $clean . '?v=' . rawurlencode($ver);
}

function tel_link(): string
{
    return 'tel:' . (string) site_config('contact.phone_raw', '+905379400121');
}

function wa_link(string $message = 'Merhaba, Burak Soğutma teknik servis için bilgi ve randevu almak istiyorum.'): string
{
    $num = (string) site_config('contact.whatsapp_number', '905379400121');
    return 'https://wa.me/' . $num . '?text=' . rawurlencode($message);
}

function current_path(): string
{
    $uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    $uri = '/' . trim($uri, '/');
    return $uri === '/' ? '/' : rtrim($uri, '/');
}

function is_active(string $prefix): bool
{
    $cur = current_path();
    if ($prefix === '/') {
        return $cur === '/';
    }
    return $cur === $prefix || str_starts_with($cur, $prefix . '/');
}

function load_data(string $name): array
{
    static $cache = [];
    if (isset($cache[$name])) {
        return $cache[$name];
    }
    $path = BASE_PATH . '/data/' . $name . '.php';
    if (!is_file($path)) {
        return [];
    }
    $data = require $path;
    $cache[$name] = is_array($data) ? $data : [];
    return $cache[$name];
}

function find_by_slug(array $items, string $slug): ?array
{
    foreach ($items as $item) {
        if (($item['slug'] ?? '') === $slug) {
            return $item;
        }
    }
    return null;
}
