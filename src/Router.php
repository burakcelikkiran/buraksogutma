<?php
declare(strict_types=1);

class Router
{
    public function dispatch(string $method, string $requestUri): void
    {
        $path = parse_url($requestUri, PHP_URL_PATH) ?: '/';
        $path = '/' . trim($path, '/');
        if ($path !== '/') {
            $path = rtrim($path, '/');
        }

        if ($method === 'POST' && $path === '/api/servis-talebi') {
            (new FormController())->submitServiceRequest();
            return;
        }

        if ($method !== 'GET' && $method !== 'HEAD') {
            http_response_code(405);
            echo 'Method Not Allowed';
            return;
        }

        if ($path === '/sitemap.xml') {
            (new SitemapController())->index();
            return;
        }

        $pages = new PageController();

        $staticMap = [
            '/' => 'home',
            '/hakkimizda' => 'about',
            '/hizmetlerimiz' => 'services',
            '/bolgelerimiz' => 'regions',
            '/markalar' => 'brands',
            '/arizalar' => 'faults',
            '/calismalarimiz' => 'gallery',
            '/blog' => 'blog',
            '/sss' => 'faq',
            '/iletisim' => 'contact',
            '/kvkk-aydinlatma-metni' => ['legal', 'kvkk-aydinlatma-metni'],
            '/gizlilik-politikasi' => ['legal', 'gizlilik-politikasi'],
            '/kullanim-kosullari' => ['legal', 'kullanim-kosullari'],
            '/cerez-politikasi' => ['legal', 'cerez-politikasi'],
        ];

        if (isset($staticMap[$path])) {
            $target = $staticMap[$path];
            if (is_array($target)) {
                $pages->{$target[0]}($target[1]);
            } else {
                $pages->{$target}();
            }
            return;
        }

        // Dinamik SEO rotaları
        if (preg_match('#^/hizmetlerimiz/([a-z0-9-]+)$#', $path, $m)) {
            $pages->serviceDetail($m[1]);
            return;
        }
        if (preg_match('#^/bolgelerimiz/([a-z0-9-]+)$#', $path, $m)) {
            $pages->regionDetail($m[1]);
            return;
        }
        if (preg_match('#^/markalar/([a-z0-9-]+)$#', $path, $m)) {
            $pages->brandDetail($m[1]);
            return;
        }
        if (preg_match('#^/arizalar/([a-z0-9-]+)$#', $path, $m)) {
            $pages->faultDetail($m[1]);
            return;
        }
        if (preg_match('#^/blog/([a-z0-9-]+)$#', $path, $m)) {
            $pages->blogDetail($m[1]);
            return;
        }

        $pages->notFound();
    }
}
