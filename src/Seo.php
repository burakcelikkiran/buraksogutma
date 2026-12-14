<?php
declare(strict_types=1);

class Seo
{
    public static function build(array $overrides = []): array
    {
        $siteName = (string) site_config('site_name', 'Burak Soğutma Özel Servis');
        $path = $overrides['path'] ?? current_path();
        $canonical = canonical_base() . ($path === '/' ? '/' : '/' . ltrim($path, '/'));

        return [
            'title' => $overrides['title'] ?? ($siteName . ' | Çayırova, Gebze, Darıca, Tuzla, Pendik'),
            'description' => $overrides['description'] ?? "1996'dan beri Çayırova, Gebze, Darıca, Bayramoğlu, Tuzla, Pendik ve Köylerde yerinde beyaz eşya, klima, kombi ve ticari soğutma özel teknik servisi.",
            'canonical' => $overrides['canonical'] ?? $canonical,
            'robots' => $overrides['robots'] ?? 'index, follow, max-image-preview:large',
            'og_type' => $overrides['og_type'] ?? 'website',
            'og_image' => $overrides['og_image'] ?? (canonical_base() . '/assets/img/generated/hero-main.webp'),
            'published_time' => $overrides['published_time'] ?? null,
        ];
    }

    public static function renderMeta(array $seo): string
    {
        $gsc = (string) site_config('integrations.google_site_verification', '');
        $lines = [
            '<title>' . e($seo['title']) . '</title>',
            '<meta name="description" content="' . e($seo['description']) . '">',
            '<meta name="robots" content="' . e($seo['robots']) . '">',
            '<link rel="canonical" href="' . e($seo['canonical']) . '">',
            '<meta property="og:locale" content="tr_TR">',
            '<meta property="og:type" content="' . e($seo['og_type']) . '">',
            '<meta property="og:site_name" content="' . e(site_config('site_name')) . '">',
            '<meta property="og:title" content="' . e($seo['title']) . '">',
            '<meta property="og:description" content="' . e($seo['description']) . '">',
            '<meta property="og:url" content="' . e($seo['canonical']) . '">',
            '<meta property="og:image" content="' . e($seo['og_image']) . '">',
            '<meta name="twitter:card" content="summary_large_image">',
            '<meta name="twitter:title" content="' . e($seo['title']) . '">',
            '<meta name="twitter:description" content="' . e($seo['description']) . '">',
            '<meta name="twitter:image" content="' . e($seo['og_image']) . '">',
        ];
        if (!empty($seo['published_time'])) {
            $lines[] = '<meta property="article:published_time" content="' . e($seo['published_time']) . '">';
        }
        if ($gsc !== '') {
            $lines[] = '<meta name="google-site-verification" content="' . e($gsc) . '">';
        }
        return implode("\n    ", $lines);
    }
}
