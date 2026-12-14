# M10 — Alt Plan: Teknik SEO, JSON-LD, Search Console, 6 Katmanlı Test ve Hostinger Yayını

**Bağlı Ana Plan:** [ANA-PLAN.md](../../ANA-PLAN.md)  
**Uygulama Fazı:** Faz 7

---

## M10.1. Teknik SEO ve Yapısal Veri Motoru (`src/Seo.php`, `src/Schema.php`)

### Alt-Alt Planlar
- **M10.1.1.** 71 sayfanın tamamında benzersiz `<title>` (50–60 karakter), `<meta name="description">` (140–160 karakter), `<link rel="canonical">`, Open Graph (`og:title`, `og:description`, `og:image`, `og:url`, `og:locale="tr_TR"`) ve Twitter Card etiketleri.
- **M10.1.2.** Otomatik JSON-LD şemaları:
  - `HomeAndConstructionBusiness` / `LocalBusiness`: Burak Soğutma Özel Servis, `1996` kuruluş, adres (`Fatih Caddesi, Yeni Mah., 5105. Sk. No:80, 41400 Çayırova/Kocaeli`), geo (`40.8234487`, `29.3716767`), `0537 940 01 21`, çalışma saatleri (`Mo-Sa 09:00-18:00`), 7 hizmet bölgesi (`areaServed`), `priceRange: "₺₺"`, ödeme (`Cash, BankTransfer`).
  - `BreadcrumbList` (tüm iç sayfalarda)
  - `Service` (13 hizmet sayfasında)
  - `Article` (10 blog yazısında)
  - `FAQPage` (SSS bulunan tüm sayfalarda)
- **M10.1.3.** Dinamik `/sitemap.xml` (`SitemapController.php` — tüm 71 URL + `<lastmod>` + `<priority>`) ve `/robots.txt`.

---

## M10.2. 6 Katmanlı Test ve Doğrulama Süiti (`tests/`)

### Alt-Alt Planlar
- **M10.2.1. Katman 1 — PHP Sözdizimi & Rota Testi (`tests/test_routes.php`):**
  - Tüm `.php` dosyalarında `php -l` sıfır hata
  - 71 sayfanın tamamında `HTTP 200` + sıfır PHP Notice/Warning/Fatal
  - Geçersiz URL'lerde `HTTP 404`
  - `/sitemap.xml` geçerli XML (71 URL) ve `/robots.txt` geçerlilik kontrolü
- **M10.2.2. Katman 2 — Kırık Link & Medya Testi (`tests/test_links_and_media.php`):**
  - Tüm iç `href` linkleri HTTP 200
  - Tüm `<img>` dosyaları mevcut, WebP ve dolu `alt` etiketli
  - `tel:+905379400121` ve `wa.me/905379400121` format doğrulaması
- **M10.2.3. Katman 3 — SEO & JSON-LD Testi (`tests/test_seo.php`):**
  - 71 sayfada kopyasız `title` & `description`
  - Her sayfada tam 1 adet `<h1>`
  - Tüm `application/ld+json` bloklarının geçerli JSON ayrıştırması
  - 20 marka sayfasının tamamında bağımsız "özel servis" uyarısının varlığı
- **M10.2.4. Katman 4 — Form & Güvenlik Testi (`tests/test_form_security.php`):**
  - CSRF eksik/hatalı → `HTTP 403`
  - Honeypot dolu → reddetme
  - Turnstile eksik/hatalı → reddetme; resmi test anahtarıyla geçerli gönderim → başarı + `storage/leads.jsonl` kaydı
  - XSS payload kaçış doğrulaması
  - Rate-limit aşımı → `HTTP 429`
- **M10.2.5. Katman 5 — KVKK & Çerez Yönetimi Testi:**
  - Onay öncesi Analitik/Pazarlama script engellemesi, kategori bazlı kayıt/kalıcılık ve footer'dan yeniden açma
- **M10.2.6. Katman 6 — Manuel UI/UX & Mobil Kontrol:**
  - 1440px / 768px / 390px kırılımlarında yatay taşma = 0
  - Mobil sabit Ara/WhatsApp barı, Arino `cs-side_header`, Google Maps iframe, Isotope/LightGallery kontrolü

---

## M10.3. Hostinger ve Google Search Console Yayına Alma Rehberi

### Alt-Alt Planlar
- **M10.3.1.** `DEPLOY_AND_SEO_CHECKLIST.md` oluşturulması:
  - Hostinger hPanel PHP 8.2+ ayarı ve SSL aktivasyonu
  - `public_html` yükleme listesi (`tests/` ve `docs/` hariç)
  - Cloudflare Turnstile Site Key / Secret Key oluşturma ve `config/site.php` girişi
  - Hostinger SMTP e-posta (`info@buraksogutma.com`) bilgilerinin girilmesi
  - Google Search Console doğrulama, `https://buraksogutma.com/sitemap.xml` gönderimi, URL Denetimi, Zengin Sonuçlar Testi ve GA4 bağlantısı

---

## Modül TODO Listesi
- [ ] `src/Seo.php`, `src/Schema.php`, `src/Controllers/SitemapController.php` ve `robots.txt` tamamlanması
- [ ] `tests/test_routes.php`, `tests/test_links_and_media.php`, `tests/test_seo.php`, `tests/test_form_security.php` yazılması ve çalıştırılması
- [ ] Tarayıcı üzerinden Katman 5 (Çerez) ve Katman 6 (UI/UX & Mobil) manuel doğrulamasının tamamlanması
- [ ] `DEPLOY_AND_SEO_CHECKLIST.md` dosyasının oluşturulması
