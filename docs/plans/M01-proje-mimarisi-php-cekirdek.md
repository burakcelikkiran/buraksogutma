# M01 — Alt Plan: Proje Temizliği, Dizin Mimarisi ve Hostinger PHP Çekirdeği

**Bağlı Ana Plan:** [ANA-PLAN.md](../../ANA-PLAN.md)  
**Uygulama Fazı:** Faz 1

---

## M01.1. `Projects/buraksogutma` Klasör Temizliği ve Hostinger Yapısı

### Alt-Alt Planlar
- **M01.1.1. Arino Demo Dosyalarının Temizlenmesi:**
  - Kaldırılacak gereksiz demo varlıklar: `__MACOSX/`, `Arino - Documentation/`, `assets/video/`, `assets/img/shop/`, `assets/img/demo/`, statik demo `*.html` dosyaları (sadece referans bittiğinde veya `index.php` devreye alındığında temizlenir).
  - Korunacak Arino çekirdek varlıkları: `assets/css/plugins/bootstrap.min.css`, `fontawesome.min.css`, `slick.css`, `lightgallery.min.css`, `animate.css`, `assets/css/style.css`, `assets/fonts/`, `assets/js/main.js`, `assets/js/plugins/` (gerekli olanlar).
- **M01.1.2. Dizin Mimarisi:**
  ```text
  /Users/burakcelikkiran/Projects/buraksogutma/
  ├── index.php                  # Front Controller (Hostinger public_html kökü)
  ├── router_dev.php             # Yerel php -S geliştirme yönlendiricisi
  ├── .htaccess                  # HTTPS, temiz URL, cache, güvenlik, klasör koruması
  ├── robots.txt                 # Arama motoru kuralları + Sitemap
  ├── config/
  │   └── site.php               # Merkezi işletme, SEO, Turnstile, SMTP ayarları
  ├── src/
  │   ├── Router.php
  │   ├── View.php
  │   ├── Helpers.php
  │   ├── Seo.php
  │   ├── Schema.php
  │   ├── Security.php
  │   ├── Turnstile.php
  │   ├── Mailer.php
  │   └── Controllers/
  │       ├── PageController.php
  │       ├── FormController.php
  │       └── SitemapController.php
  ├── data/
  │   ├── services.php
  │   ├── regions.php
  │   ├── brands.php
  │   ├── faults.php
  │   ├── blog.php
  │   ├── reviews.php
  │   ├── gallery.php
  │   ├── faqs.php
  │   └── legal.php
  ├── views/
  │   ├── layouts/main.php
  │   ├── partials/*.php
  │   └── pages/*.php
  ├── assets/
  │   ├── css/burak-custom.css
  │   ├── js/cookie-consent.js
  │   ├── js/service-form.js
  │   └── img/generated/ & gallery/
  ├── storage/                   # .htaccess ile web erişimine tamamen kapalı
  │   ├── .htaccess
  │   ├── leads.jsonl
  │   ├── ratelimit/
  │   └── logs/
  └── tests/                     # Otomatik test süiti
  ```
- **M01.1.3. Erişim Güvenliği:** `config/`, `src/`, `data/`, `views/`, `storage/`, `docs/`, `tests/` klasörleri ile `.md` dosyaları `.htaccess` üzerinden doğrudan HTTP erişimine kapatılır.

---

## M01.2. `.htaccess` ve Front-Controller Routing

### Alt-Alt Planlar
- **M01.2.1.** Hostinger LiteSpeed/Apache uyumlu `.htaccess`:
  - `RewriteEngine On`
  - Üretim ortamında HTTPS + `www` → non-`www` (`https://buraksogutma.com`) 301 yönlendirmesi
  - Fiziksel dosya/klasör değilse `index.php` yönlendirmesi
  - Sıkıştırma (`mod_deflate`) ve statik dosyalar için uzun süreli `mod_expires`
  - Güvenlik başlıkları (`X-Content-Type-Options: nosniff`, `X-Frame-Options: SAMEORIGIN`, `Referrer-Policy: strict-origin-when-cross-origin`)
- **M01.2.2.** `src/Router.php`:
  - Statik rotalar (`/`, `/hakkimizda`, `/hizmetlerimiz`, `/bolgelerimiz`, `/markalar`, `/arizalar`, `/calismalarimiz`, `/blog`, `/sss`, `/iletisim`, 4 yasal sayfa, `/sitemap.xml`)
  - Parametrik dinamik rotalar (`/hizmetlerimiz/{slug}`, `/bolgelerimiz/{slug}`, `/markalar/{slug}`, `/arizalar/{slug}`, `/blog/{slug}`)
  - `POST /api/servis-talebi`
  - Eşleşmeyen tüm URL'ler için `http_response_code(404)` + Arino 404 görünümü
- **M01.2.3.** `router_dev.php`: Yerel `php -S 127.0.0.1:8080` ile statik assetleri doğrudan sunup diğer tüm istekleri `index.php`'ye yönlendiren geliştirme betiği.

---

## M01.3. Konfigürasyon ve Yardımcı Katman

### Alt-Alt Planlar
- **M01.3.1.** `config/site.php`: İşletme adı, kuruluş (`1996`), şahıs şirketi yasal bilgileri, adres, çalışma saatleri, `0537 940 01 21`, `info@buraksogutma.com`, **750 TL** servis başlangıç ücreti, Nakit/Havale ödeme, sosyal medya, Google Maps embed URL, Turnstile anahtarları, SMTP ayarları, GSC/GA4/GTM/Ads yuvaları.
- **M01.3.2.** `src/View.php` ve `src/Helpers.php`: XSS-safe `e()`, `url()`, `asset()`, `wa_link()`, `tel_link()`, aktif menü denetleyicisi `is_active()`.

---

## Modül TODO Listesi
- [ ] Demo dosyalarının temizlenmesi
- [ ] Klasör ağacının oluşturulması
- [ ] `.htaccess` ve `storage/.htaccess` yazılması
- [ ] `config/site.php` yazılması
- [ ] `index.php` ve `router_dev.php` yazılması
- [ ] `src/Router.php`, `src/View.php`, `src/Helpers.php` yazılması
- [ ] PHP sözdizimi (`php -l`) ve yerel HTTP 200/404 ilk doğrulaması
