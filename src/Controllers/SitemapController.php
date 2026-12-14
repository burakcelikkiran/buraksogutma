<?php
declare(strict_types=1);

class SitemapController
{
    public function index(): void
    {
        header('Content-Type: application/xml; charset=UTF-8');
        $base = canonical_base();
        $today = date('Y-m-d');

        $urls = [
            ['loc' => $base . '/', 'lastmod' => $today, 'changefreq' => 'weekly', 'priority' => '1.0'],
            ['loc' => $base . '/hakkimizda', 'lastmod' => $today, 'changefreq' => 'monthly', 'priority' => '0.8'],
            ['loc' => $base . '/hizmetlerimiz', 'lastmod' => $today, 'changefreq' => 'weekly', 'priority' => '0.9'],
            ['loc' => $base . '/bolgelerimiz', 'lastmod' => $today, 'changefreq' => 'weekly', 'priority' => '0.9'],
            ['loc' => $base . '/markalar', 'lastmod' => $today, 'changefreq' => 'monthly', 'priority' => '0.8'],
            ['loc' => $base . '/arizalar', 'lastmod' => $today, 'changefreq' => 'weekly', 'priority' => '0.8'],
            ['loc' => $base . '/calismalarimiz', 'lastmod' => $today, 'changefreq' => 'weekly', 'priority' => '0.7'],
            ['loc' => $base . '/blog', 'lastmod' => $today, 'changefreq' => 'weekly', 'priority' => '0.8'],
            ['loc' => $base . '/sss', 'lastmod' => $today, 'changefreq' => 'monthly', 'priority' => '0.7'],
            ['loc' => $base . '/iletisim', 'lastmod' => $today, 'changefreq' => 'monthly', 'priority' => '0.9'],
        ];

        foreach (load_data('services') as $item) {
            $urls[] = ['loc' => $base . '/hizmetlerimiz/' . $item['slug'], 'lastmod' => $today, 'changefreq' => 'monthly', 'priority' => '0.9'];
        }
        foreach (load_data('regions') as $item) {
            $urls[] = ['loc' => $base . '/bolgelerimiz/' . $item['slug'], 'lastmod' => $today, 'changefreq' => 'monthly', 'priority' => '0.9'];
        }
        foreach (load_data('brands') as $item) {
            $urls[] = ['loc' => $base . '/markalar/' . $item['slug'], 'lastmod' => $today, 'changefreq' => 'monthly', 'priority' => '0.8'];
        }
        foreach (load_data('faults') as $item) {
            $urls[] = ['loc' => $base . '/arizalar/' . $item['slug'], 'lastmod' => $today, 'changefreq' => 'monthly', 'priority' => '0.8'];
        }
        foreach (load_data('blog') as $item) {
            $urls[] = ['loc' => $base . '/blog/' . $item['slug'], 'lastmod' => $item['date'] ?? $today, 'changefreq' => 'monthly', 'priority' => '0.7'];
        }
        foreach (load_data('legal') as $item) {
            $urls[] = ['loc' => $base . '/' . $item['slug'], 'lastmod' => $today, 'changefreq' => 'yearly', 'priority' => '0.4'];
        }

        echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach ($urls as $u) {
            echo "  <url>\n";
            echo '    <loc>' . e($u['loc']) . "</loc>\n";
            echo '    <lastmod>' . e($u['lastmod']) . "</lastmod>\n";
            echo '    <changefreq>' . e($u['changefreq']) . "</changefreq>\n";
            echo '    <priority>' . e($u['priority']) . "</priority>\n";
            echo "  </url>\n";
        }
        echo "</urlset>\n";
    }
}
