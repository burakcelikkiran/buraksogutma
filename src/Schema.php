<?php
declare(strict_types=1);

class Schema
{
    public static function localBusiness(): array
    {
        $base = canonical_base();
        return [
            '@context' => 'https://schema.org',
            '@type' => 'HomeAndConstructionBusiness',
            '@id' => $base . '/#localbusiness',
            'name' => site_config('site_name'),
            'url' => $base . '/',
            'logo' => $base . '/assets/img/logo-icon.webp',
            'image' => $base . '/assets/img/generated/hero-main.webp',
            'telephone' => site_config('contact.phone_raw'),
            'email' => site_config('contact.email'),
            'foundingDate' => (string) site_config('founded_year'),
            'priceRange' => '₺₺',
            'paymentAccepted' => 'Cash, Bank Transfer',
            'currenciesAccepted' => 'TRY',
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => site_config('contact.street_address'),
                'addressLocality' => site_config('contact.district'),
                'addressRegion' => site_config('contact.city'),
                'postalCode' => site_config('contact.postal_code'),
                'addressCountry' => 'TR',
            ],
            'geo' => [
                '@type' => 'GeoCoordinates',
                'latitude' => site_config('contact.lat'),
                'longitude' => site_config('contact.lng'),
            ],
            'openingHoursSpecification' => [
                [
                    '@type' => 'OpeningHoursSpecification',
                    'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'],
                    'opens' => '09:00',
                    'closes' => '18:00',
                ],
            ],
            'areaServed' => [
                ['@type' => 'City', 'name' => 'Çayırova'],
                ['@type' => 'City', 'name' => 'Gebze'],
                ['@type' => 'City', 'name' => 'Darıca'],
                ['@type' => 'Place', 'name' => 'Bayramoğlu'],
                ['@type' => 'City', 'name' => 'Tuzla'],
                ['@type' => 'City', 'name' => 'Pendik'],
                ['@type' => 'Place', 'name' => 'Kocaeli ve İstanbul Çevre Köyleri'],
            ],
            'sameAs' => array_values(array_filter([
                site_config('social.instagram'),
                site_config('social.facebook'),
            ])),
        ];
    }

    public static function breadcrumbs(array $items): array
    {
        $base = canonical_base();
        $list = [];
        foreach ($items as $i => $item) {
            $entry = [
                '@type' => 'ListItem',
                'position' => $i + 1,
                'name' => $item['name'],
            ];
            if (!empty($item['url'])) {
                $entry['item'] = $base . ($item['url'] === '/' ? '/' : '/' . ltrim($item['url'], '/'));
            }
            $list[] = $entry;
        }
        return [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => $list,
        ];
    }

    public static function service(array $service): array
    {
        $base = canonical_base();
        return [
            '@context' => 'https://schema.org',
            '@type' => 'Service',
            'name' => $service['name'],
            'serviceType' => $service['name'],
            'description' => $service['meta_description'],
            'url' => $base . '/hizmetlerimiz/' . $service['slug'],
            'provider' => ['@id' => $base . '/#localbusiness'],
            'areaServed' => ['Çayırova', 'Gebze', 'Darıca', 'Bayramoğlu', 'Tuzla', 'Pendik', 'Köyler'],
            'offers' => [
                '@type' => 'Offer',
                'priceCurrency' => 'TRY',
                'price' => (string) site_config('pricing.starting_fee_tl', 750),
                'description' => 'Yerinde servis başlangıç ve arıza tespit bedeli',
            ],
        ];
    }

    public static function faqPage(array $faqs): array
    {
        $entities = [];
        foreach ($faqs as $f) {
            $entities[] = [
                '@type' => 'Question',
                'name' => $f['q'],
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => $f['a'],
                ],
            ];
        }
        return [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => $entities,
        ];
    }

    public static function article(array $post): array
    {
        $base = canonical_base();
        return [
            '@context' => 'https://schema.org',
            '@type' => 'Article',
            'headline' => $post['title'],
            'description' => $post['meta_description'],
            'image' => $base . '/' . ltrim($post['image'], '/'),
            'datePublished' => $post['date'],
            'dateModified' => $post['date'],
            'author' => [
                '@type' => 'Organization',
                'name' => site_config('site_name'),
                'url' => $base . '/',
            ],
            'publisher' => [
                '@type' => 'Organization',
                'name' => site_config('site_name'),
                'url' => $base . '/',
            ],
            'mainEntityOfPage' => [
                '@type' => 'WebPage',
                '@id' => $base . '/blog/' . $post['slug'],
            ],
        ];
    }

    public static function render(array $schemas): string
    {
        $out = [];
        foreach ($schemas as $schema) {
            if (empty($schema)) {
                continue;
            }
            $json = json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
            if ($json !== false) {
                $out[] = '<script type="application/ld+json">' . "\n" . $json . "\n</script>";
            }
        }
        return implode("\n", $out);
    }
}
