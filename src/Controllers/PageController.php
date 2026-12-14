<?php
declare(strict_types=1);

class PageController
{
    public function home(): void
    {
        $services = load_data('services');
        $regions = load_data('regions');
        $brands = load_data('brands');
        $faults = load_data('faults');
        $blog = load_data('blog');
        $reviews = load_data('reviews');
        $gallery = load_data('gallery');
        $faqs = array_slice(load_data('faqs'), 0, 6);

        $seo = Seo::build([
            'path' => '/',
            'title' => "Burak Soğutma Özel Servis | 1996'dan Beri Beyaz Eşya & Soğutma",
            'description' => "1996'dan beri Çayırova, Gebze, Darıca, Bayramoğlu, Tuzla, Pendik ve Köylerde yerinde beyaz eşya, klima, kombi ve ticari soğutma özel teknik servisi. 750 TL başlangıç.",
        ]);

        $schemas = [
            Schema::localBusiness(),
            Schema::faqPage($faqs),
        ];

        View::render('home', compact('seo', 'schemas', 'services', 'regions', 'brands', 'faults', 'blog', 'reviews', 'gallery', 'faqs'));
    }

    public function about(): void
    {
        $reviews = load_data('reviews');
        $breadcrumbs = [
            ['name' => 'Anasayfa', 'url' => '/'],
            ['name' => 'Hakkımızda', 'url' => '/hakkimizda'],
        ];
        $seo = Seo::build([
            'path' => '/hakkimizda',
            'title' => "Hakkımızda | 1996'dan Beri Burak Soğutma Özel Servis",
            'description' => "1996'dan beri Çayırova ve çevre ilçelerde yerinde beyaz eşya, klima, kombi ve ticari soğutma özel servis hizmeti sunan Burak Soğutma'yı tanıyın.",
        ]);
        $schemas = [
            Schema::localBusiness(),
            Schema::breadcrumbs($breadcrumbs),
        ];
        View::render('about', compact('seo', 'schemas', 'breadcrumbs', 'reviews'));
    }

    public function services(): void
    {
        $services = load_data('services');
        $regions = load_data('regions');
        $faqs = array_slice(load_data('faqs'), 0, 6);
        $breadcrumbs = [
            ['name' => 'Anasayfa', 'url' => '/'],
            ['name' => 'Hizmetlerimiz', 'url' => '/hizmetlerimiz'],
        ];
        $seo = Seo::build([
            'path' => '/hizmetlerimiz',
            'title' => 'Hizmetlerimiz | Beyaz Eşya, Klima, Kombi & Ticari Soğutma Servisi',
            'description' => 'Buzdolabı, çamaşır, bulaşık, kurutma, fırın, ankastre, klima, kombi ve ticari soğutma cihazları için yerinde özel teknik servis hizmetlerimiz.',
        ]);
        $schemas = [
            Schema::localBusiness(),
            Schema::breadcrumbs($breadcrumbs),
            Schema::faqPage($faqs),
        ];
        View::render('services', compact('seo', 'schemas', 'breadcrumbs', 'services', 'regions', 'faqs'));
    }

    public function serviceDetail(string $slug): void
    {
        $services = load_data('services');
        $service = find_by_slug($services, $slug);
        if (!$service) {
            $this->notFound();
            return;
        }
        $regions = load_data('regions');
        $brands = load_data('brands');
        $faults = load_data('faults');
        $relatedFault = !empty($service['fault_slug']) ? find_by_slug($faults, $service['fault_slug']) : null;

        $breadcrumbs = [
            ['name' => 'Anasayfa', 'url' => '/'],
            ['name' => 'Hizmetlerimiz', 'url' => '/hizmetlerimiz'],
            ['name' => $service['name'], 'url' => '/hizmetlerimiz/' . $service['slug']],
        ];
        $seo = Seo::build([
            'path' => '/hizmetlerimiz/' . $service['slug'],
            'title' => $service['meta_title'],
            'description' => $service['meta_description'],
            'og_image' => canonical_base() . '/' . ltrim($service['image'], '/'),
        ]);
        $schemas = [
            Schema::localBusiness(),
            Schema::breadcrumbs($breadcrumbs),
            Schema::service($service),
        ];
        if (!empty($service['faqs'])) {
            $schemas[] = Schema::faqPage($service['faqs']);
        }

        View::render('service-detail', compact('seo', 'schemas', 'breadcrumbs', 'service', 'services', 'regions', 'brands', 'relatedFault'));
    }

    public function regions(): void
    {
        $regions = load_data('regions');
        $services = load_data('services');
        $breadcrumbs = [
            ['name' => 'Anasayfa', 'url' => '/'],
            ['name' => 'Bölgelerimiz', 'url' => '/bolgelerimiz'],
        ];
        $seo = Seo::build([
            'path' => '/bolgelerimiz',
            'title' => 'Hizmet Bölgelerimiz | Çayırova, Gebze, Darıca, Tuzla, Pendik',
            'description' => 'Kocaeli (Çayırova, Gebze, Darıca, Bayramoğlu, Köyler) ve İstanbul (Tuzla, Pendik, Köyler) bölgelerinde aynı gün yerinde beyaz eşya ve soğutma servisi.',
        ]);
        $schemas = [
            Schema::localBusiness(),
            Schema::breadcrumbs($breadcrumbs),
        ];
        View::render('regions', compact('seo', 'schemas', 'breadcrumbs', 'regions', 'services'));
    }

    public function regionDetail(string $slug): void
    {
        $regions = load_data('regions');
        $region = find_by_slug($regions, $slug);
        if (!$region) {
            $this->notFound();
            return;
        }
        $services = load_data('services');
        $brands = load_data('brands');
        $reviews = load_data('reviews');

        $breadcrumbs = [
            ['name' => 'Anasayfa', 'url' => '/'],
            ['name' => 'Bölgelerimiz', 'url' => '/bolgelerimiz'],
            ['name' => $region['name'], 'url' => '/bolgelerimiz/' . $region['slug']],
        ];
        $seo = Seo::build([
            'path' => '/bolgelerimiz/' . $region['slug'],
            'title' => $region['meta_title'],
            'description' => $region['meta_description'],
        ]);
        $schemas = [
            Schema::localBusiness(),
            Schema::breadcrumbs($breadcrumbs),
        ];
        if (!empty($region['faqs'])) {
            $schemas[] = Schema::faqPage($region['faqs']);
        }

        View::render('region-detail', compact('seo', 'schemas', 'breadcrumbs', 'region', 'regions', 'services', 'brands', 'reviews'));
    }

    public function brands(): void
    {
        $brands = load_data('brands');
        $services = load_data('services');
        $breadcrumbs = [
            ['name' => 'Anasayfa', 'url' => '/'],
            ['name' => 'Markalar', 'url' => '/markalar'],
        ];
        $seo = Seo::build([
            'path' => '/markalar',
            'title' => 'Hizmet Verdiğimiz Markalar | 20 Marka Bağımsız Özel Servis',
            'description' => 'Bosch, Siemens, Arçelik, Beko, Vestel, Samsung, LG, Electrolux, Miele, Liebherr ve 20 marka için yerinde bakım ve onarım özel teknik servisi.',
        ]);
        $schemas = [
            Schema::localBusiness(),
            Schema::breadcrumbs($breadcrumbs),
        ];
        View::render('brands', compact('seo', 'schemas', 'breadcrumbs', 'brands', 'services'));
    }

    public function brandDetail(string $slug): void
    {
        $brands = load_data('brands');
        $brand = find_by_slug($brands, $slug);
        if (!$brand) {
            $this->notFound();
            return;
        }
        $services = load_data('services');
        $regions = load_data('regions');

        $breadcrumbs = [
            ['name' => 'Anasayfa', 'url' => '/'],
            ['name' => 'Markalar', 'url' => '/markalar'],
            ['name' => $brand['name'] . ' Özel Servis', 'url' => '/markalar/' . $brand['slug']],
        ];
        $seo = Seo::build([
            'path' => '/markalar/' . $brand['slug'],
            'title' => $brand['meta_title'],
            'description' => $brand['meta_description'],
        ]);
        $schemas = [
            Schema::localBusiness(),
            Schema::breadcrumbs($breadcrumbs),
        ];
        if (!empty($brand['faqs'])) {
            $schemas[] = Schema::faqPage($brand['faqs']);
        }

        View::render('brand-detail', compact('seo', 'schemas', 'breadcrumbs', 'brand', 'brands', 'services', 'regions'));
    }

    public function faults(): void
    {
        $faults = load_data('faults');
        $services = load_data('services');
        $breadcrumbs = [
            ['name' => 'Anasayfa', 'url' => '/'],
            ['name' => 'En Sık Görülen Arızalar', 'url' => '/arizalar'],
        ];
        $seo = Seo::build([
            'path' => '/arizalar',
            'title' => 'En Sık Görülen Beyaz Eşya Arızaları ve Ön Kontrol Rehberi',
            'description' => 'Buzdolabı, çamaşır, bulaşık, kurutma, fırın, klima, kombi ve ticari soğutma cihazlarında en sık görülen arızalar, nedenleri ve güvenli ön kontroller.',
        ]);
        $schemas = [
            Schema::localBusiness(),
            Schema::breadcrumbs($breadcrumbs),
        ];
        View::render('faults', compact('seo', 'schemas', 'breadcrumbs', 'faults', 'services'));
    }

    public function faultDetail(string $slug): void
    {
        $faults = load_data('faults');
        $fault = find_by_slug($faults, $slug);
        if (!$fault) {
            $this->notFound();
            return;
        }
        $services = load_data('services');
        $relatedService = !empty($fault['service_slug']) ? find_by_slug($services, $fault['service_slug']) : null;

        $breadcrumbs = [
            ['name' => 'Anasayfa', 'url' => '/'],
            ['name' => 'En Sık Görülen Arızalar', 'url' => '/arizalar'],
            ['name' => $fault['title'], 'url' => '/arizalar/' . $fault['slug']],
        ];
        $seo = Seo::build([
            'path' => '/arizalar/' . $fault['slug'],
            'title' => $fault['meta_title'],
            'description' => $fault['meta_description'],
        ]);
        $schemas = [
            Schema::localBusiness(),
            Schema::breadcrumbs($breadcrumbs),
        ];
        if (!empty($fault['faqs'])) {
            $schemas[] = Schema::faqPage($fault['faqs']);
        }

        View::render('fault-detail', compact('seo', 'schemas', 'breadcrumbs', 'fault', 'faults', 'relatedService'));
    }

    public function gallery(): void
    {
        $gallery = load_data('gallery');
        $breadcrumbs = [
            ['name' => 'Anasayfa', 'url' => '/'],
            ['name' => 'Çalışmalarımız', 'url' => '/calismalarimiz'],
        ];
        $seo = Seo::build([
            'path' => '/calismalarimiz',
            'title' => 'Çalışmalarımız | Yerinde Teknik Servis Kareleri — Burak Soğutma',
            'description' => 'Çayırova, Gebze, Darıca, Tuzla ve Pendik bölgelerinde gerçekleştirdiğimiz yerinde beyaz eşya, klima, kombi ve ticari soğutma onarımlarından kareler.',
        ]);
        $schemas = [
            Schema::localBusiness(),
            Schema::breadcrumbs($breadcrumbs),
        ];
        $useGalleryAssets = true;
        View::render('gallery', compact('seo', 'schemas', 'breadcrumbs', 'gallery', 'useGalleryAssets'));
    }

    public function blog(): void
    {
        $posts = load_data('blog');
        $services = load_data('services');
        $breadcrumbs = [
            ['name' => 'Anasayfa', 'url' => '/'],
            ['name' => 'Blog & Teknik Rehber', 'url' => '/blog'],
        ];
        $seo = Seo::build([
            'path' => '/blog',
            'title' => 'Blog & Beyaz Eşya Bakım Rehberi | Burak Soğutma Özel Servis',
            'description' => "Buzdolabı, çamaşır, bulaşık, klima, kombi ve ticari soğutma hakkında 1996'dan beri saha tecrübesiyle hazırlanmış pratik bakım ve arıza yazıları.",
        ]);
        $schemas = [
            Schema::localBusiness(),
            Schema::breadcrumbs($breadcrumbs),
        ];
        View::render('blog', compact('seo', 'schemas', 'breadcrumbs', 'posts', 'services'));
    }

    public function blogDetail(string $slug): void
    {
        $posts = load_data('blog');
        $post = find_by_slug($posts, $slug);
        if (!$post) {
            $this->notFound();
            return;
        }
        $services = load_data('services');
        $regions = load_data('regions');
        $recentPosts = array_values(array_filter($posts, static fn(array $p): bool => $p['slug'] !== $slug));
        $recentPosts = array_slice($recentPosts, 0, 4);

        $breadcrumbs = [
            ['name' => 'Anasayfa', 'url' => '/'],
            ['name' => 'Blog', 'url' => '/blog'],
            ['name' => $post['title'], 'url' => '/blog/' . $post['slug']],
        ];
        $seo = Seo::build([
            'path' => '/blog/' . $post['slug'],
            'title' => $post['meta_title'],
            'description' => $post['meta_description'],
            'og_type' => 'article',
            'og_image' => canonical_base() . '/' . ltrim($post['image'], '/'),
            'published_time' => $post['date'],
        ]);
        $schemas = [
            Schema::localBusiness(),
            Schema::breadcrumbs($breadcrumbs),
            Schema::article($post),
        ];
        if (!empty($post['faqs'])) {
            $schemas[] = Schema::faqPage($post['faqs']);
        }

        View::render('blog-detail', compact('seo', 'schemas', 'breadcrumbs', 'post', 'recentPosts', 'services', 'regions'));
    }

    public function faq(): void
    {
        $faqs = load_data('faqs');
        $breadcrumbs = [
            ['name' => 'Anasayfa', 'url' => '/'],
            ['name' => 'Sıkça Sorulan Sorular', 'url' => '/sss'],
        ];
        $seo = Seo::build([
            'path' => '/sss',
            'title' => 'Sıkça Sorulan Sorular (SSS) | Burak Soğutma Özel Servis',
            'description' => '750 TL servis başlangıç bedeli, Nakit/Havale ödeme, işçilik garantisi, Pazar ön randevusu, ticari soğutma ve özel servis hakkında sık sorulan sorular.',
        ]);
        $schemas = [
            Schema::localBusiness(),
            Schema::breadcrumbs($breadcrumbs),
            Schema::faqPage($faqs),
        ];
        View::render('faq', compact('seo', 'schemas', 'breadcrumbs', 'faqs'));
    }

    public function contact(): void
    {
        $services = load_data('services');
        $regions = load_data('regions');
        $brands = load_data('brands');
        $breadcrumbs = [
            ['name' => 'Anasayfa', 'url' => '/'],
            ['name' => 'İletişim & Randevu', 'url' => '/iletisim'],
        ];
        $seo = Seo::build([
            'path' => '/iletisim',
            'title' => 'İletişim & Servis Randevusu | Burak Soğutma Çayırova/Kocaeli',
            'description' => 'Burak Soğutma Özel Servis adres, telefon (0537 940 01 21), WhatsApp, çalışma saatleri, Google Harita konumu ve online servis talep formu.',
        ]);
        $schemas = [
            Schema::localBusiness(),
            Schema::breadcrumbs($breadcrumbs),
        ];
        View::render('contact', compact('seo', 'schemas', 'breadcrumbs', 'services', 'regions', 'brands'));
    }

    public function legal(string $slug): void
    {
        $docs = load_data('legal');
        $doc = find_by_slug($docs, $slug);
        if (!$doc) {
            $this->notFound();
            return;
        }
        $breadcrumbs = [
            ['name' => 'Anasayfa', 'url' => '/'],
            ['name' => $doc['title'], 'url' => '/' . $doc['slug']],
        ];
        $seo = Seo::build([
            'path' => '/' . $doc['slug'],
            'title' => $doc['meta_title'],
            'description' => $doc['meta_description'],
        ]);
        $schemas = [
            Schema::localBusiness(),
            Schema::breadcrumbs($breadcrumbs),
        ];
        View::render('legal', compact('seo', 'schemas', 'breadcrumbs', 'doc', 'docs'));
    }

    public function notFound(): void
    {
        $seo = Seo::build([
            'path' => current_path(),
            'title' => 'Sayfa Bulunamadı (404) | Burak Soğutma Özel Servis',
            'description' => 'Aradığınız sayfa bulunamadı. Hizmetlerimiz, bölgelerimiz veya iletişim sayfamız üzerinden bize ulaşabilirsiniz.',
            'robots' => 'noindex, follow',
        ]);
        $schemas = [Schema::localBusiness()];
        View::render('404', compact('seo', 'schemas'), 404);
    }
}
