# buraksogutma.com — Master TODO Listesi (Güncel Durum)

---

## Faz 0: Hazırlık & Tema Seçimi
- [x] İşletme bilgileri, hizmetler, bölgeler, 20 marka ve teknik kararların netleştirilmesi
- [x] Tema seçiminin yapılması (**Arino — Bootstrap 5.2.0**)
- [x] Arino dosyalarının `/Users/burakcelikkiran/Projects/buraksogutma` içine kopyalanması
- [x] Arino vurgu rengi kararının onaylanması (**Orijinal Arino paleti: `#181818` / `#FF4A17`**)

---

## Faz 1: Proje Temizliği, Dizin Mimarisi ve PHP Çekirdeği (M01)
- [x] Kullanılmayan Arino demo dosyalarının temizlenmesi (`__MACOSX/`, `Arino - Documentation/`, `assets/video/`, `assets/img/shop/`, `assets/img/demo/`, statik demo `*.html`)
- [x] Klasör yapısının oluşturulması (`config/`, `src/`, `src/Controllers/`, `data/`, `views/`, `storage/`, `tests/`)
- [x] `config/site.php` oluşturulması (1996 kuruluş, adres, saatler, `0537 940 01 21`, `info@buraksogutma.com`, 750 TL servis başlangıç bedeli, Nakit/Havale, sosyal medya, Turnstile, SMTP, GSC/GA4/GTM/Ads yuvaları)
- [x] `.htaccess` ve `storage/.htaccess` oluşturulması
- [x] `index.php` (Front Controller) ve `router_dev.php` yazılması
- [x] `src/Router.php`, `src/View.php`, `src/Helpers.php`, `src/Seo.php`, `src/Schema.php` yazılması
- [x] Yerel PHP 8.4 sunucusunda `/` ve `/404` doğrulaması

---

## Faz 2: Arino Tasarım Sistemi ve PHP Layout/Partial Dönüşümü (M02)
- [x] `views/layouts/main.php` ve `assets/css/burak-custom.css` oluşturulması
- [x] `views/partials/header.php` (`cs-site_header` + `cs-side_header`) ve `views/partials/footer.php`
- [x] 12 yeniden kullanılabilir Arino partial (`page-hero`, `funfacts`, `process-steps`, `why-us`, `guarantees`, `reviews-slider`, `brands-marquee`, `faq-accordion`, `cta-banner`, `service-form`, `mobile-sticky-bar`, `cookie-banner`)
- [x] `views/pages/404.php`

---

## Faz 3: Kurumsal + 13 Hizmet + 7 Bölge Sayfası (M03, M04, M05)
- [x] `data/reviews.php`, `data/faqs.php` (16 soru), `views/pages/home.php`, `about.php`, `faq.php`, `contact.php` (Google Maps iframe dahil)
- [x] `data/services.php` — 13 hizmetin tamamı (12 ev tipi + **Ticari Soğutma Servisi**) + `views/pages/services.php` ve `service-detail.php`
- [x] `data/regions.php` — 7 bölge (`Çayırova`, `Gebze`, `Darıca`, `Bayramoğlu`, `Tuzla`, `Pendik`, `Köyler`) + `views/pages/regions.php` ve `region-detail.php`

---

## Faz 4: 20 Marka + 8 Arıza Kategorisi + 10 SEO Blog Yazısı (M06, M07)
- [x] `data/brands.php` — 20 markanın tamamı (`Bosch` … `Altus`) + bağımsız özel servis beyanı + `views/pages/brands.php` ve `brand-detail.php`
- [x] `data/faults.php` — 8 cihaz kategorisi arıza rehberi + `views/pages/faults.php` ve `fault-detail.php`
- [x] `data/blog.php` — 10 kapsamlı humanizer SEO blog yazısı + `views/pages/blog.php` ve `blog-detail.php`

---

## Faz 5: Görsel Üretim, Çalışmalarımız Galerisi ve Medya Optimizasyonu (M08)
- [x] 11 ana sahne için yapay zekâ destekli gerçekçi teknik servis fotoğrafı üretimi
- [x] 34 adet optimize WebP görselin `assets/img/generated/` ve `assets/img/gallery/` klasörlerine işlenmesi
- [x] `data/gallery.php` ve `views/pages/gallery.php` (`/calismalarimiz` — Isotope filtre + LightGallery lightbox)

---

## Faz 6: Servis Formu (Turnstile), Şahıs Şirketi Yasal Sayfaları ve Çerez Yönetimi (M09)
- [x] `src/Security.php`, `src/Turnstile.php`, `src/Mailer.php`, `src/Controllers/FormController.php`
- [x] `views/partials/service-form.php` ve `assets/js/service-form.js`
- [x] `data/legal.php` ve `views/pages/legal.php` (KVKK Aydınlatma, Gizlilik, Kullanım Koşulları, Çerez Politikası — Şahıs Şirketi uyumlu)
- [x] `views/partials/cookie-banner.php` ve `assets/js/cookie-consent.js` (Zorunlu / Analitik / Pazarlama çerez kilidi)

---

## Faz 7: Teknik SEO, Test Süiti ve Hostinger Yayına Alma (M10)
- [x] `src/Controllers/SitemapController.php` (72 URL dinamik `/sitemap.xml`) ve `robots.txt`
- [x] **Katman 1 (`tests/test_routes.php`):** PHP `-l` (0 hata), 72/72 sayfa HTTP 200, 404, sitemap, robots, 403 koruma — **GEÇTİ**
- [x] **Katman 2 (`tests/test_links_and_media.php`):** 88 iç link + 32 görsel, 0 kırık link/görsel, tüm `alt`/`tel:`/`wa.me` — **GEÇTİ**
- [x] **Katman 3 (`tests/test_seo.php`):** 72 tekil title/description, tek H1, canonical, 227 geçerli JSON-LD, 20 marka özel servis uyarısı — **GEÇTİ**
- [x] **Katman 4 (`tests/test_form_security.php`):** CSRF 403, Honeypot 400, Turnstile 422/200, XSS temizliği, leads.jsonl, Rate-Limit 429 — **GEÇTİ**
- [x] **Katman 5–6 (`tests/test_cookie_and_ui_markup.php` + `node --check`):** 3 kategorili çerez kilidi, mobil CTA, Isotope/LightGallery, Maps, JS syntax — **GEÇTİ**
- [x] `DEPLOY_AND_SEO_CHECKLIST.md` oluşturuldu
- [x] Harici Chrome tarayıcısında (`http://buraksogutma.test/`) masaüstü (1440px) & mobil (390px) görsel, 0 konsol hatası, çerez modalı/kalıcılığı ve Isotope galeri kontrolü — **GEÇTİ**
- [ ] Hostinger `public_html` yüklemesi, canlı Turnstile/SMTP anahtarları ve Google Search Console `sitemap.xml` gönderimi
