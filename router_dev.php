<?php
declare(strict_types=1);

/**
 * Yerel gelistirme sunucusu yonlendiricisi:
 * php -S 127.0.0.1:8080 router_dev.php
 */
$uri = urldecode(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/');

// Hassas klasor ve dosyalari yerelde de engelle
if (preg_match('#^/(config|src|data|views|storage|docs|tests)(/|$)#i', $uri) || preg_match('#\.(md|jsonl|log)$#i', $uri)) {
    http_response_code(403);
    echo '403 Forbidden';
    return true;
}

$file = __DIR__ . $uri;
if ($uri !== '/' && is_file($file)) {
    return false;
}

require __DIR__ . '/index.php';
return true;
