<?php
declare(strict_types=1);

define('BASE_PATH', __DIR__);

// Oturum guvenligi
if (session_status() === PHP_SESSION_NONE) {
    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['SERVER_PORT'] ?? null) == 443);
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => $isHttps,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

// Konfigurasyon ve Cekirdek Siniflar
$GLOBALS['SITE_CONFIG'] = require BASE_PATH . '/config/site.php';

require_once BASE_PATH . '/src/Helpers.php';
require_once BASE_PATH . '/src/View.php';
require_once BASE_PATH . '/src/Seo.php';
require_once BASE_PATH . '/src/Schema.php';
require_once BASE_PATH . '/src/Security.php';
require_once BASE_PATH . '/src/Turnstile.php';
require_once BASE_PATH . '/src/Mailer.php';
require_once BASE_PATH . '/src/Router.php';
require_once BASE_PATH . '/src/Controllers/PageController.php';
require_once BASE_PATH . '/src/Controllers/FormController.php';
require_once BASE_PATH . '/src/Controllers/SitemapController.php';

$router = new Router();
$router->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET', $_SERVER['REQUEST_URI'] ?? '/');
