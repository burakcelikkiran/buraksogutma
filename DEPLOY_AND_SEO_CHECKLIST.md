# buraksogutma.com — Hostinger Canlıya Alma & Google Search Console Kontrol Listesi

Bu rehber, projenin **Hostinger** üzerinde sorunsuz yayına alınması, **Cloudflare Turnstile** + **SMTP** yapılandırması ve **Google Search Console / GA4** aktivasyonu için hazırlanmıştır.

---

## 1. Hostinger `public_html` Yükleme Adımları

1. Hostinger **hPanel → Web Siteleri → buraksogutma.com → PHP Yapılandırması** bölümünden **PHP 8.2** veya **PHP 8.3** sürümünü seçin.
2. **hPanel → SSL** bölümünden `buraksogutma.com` için ücretsiz Let's Encrypt SSL sertifikasının aktif olduğundan emin olun.
3. Aşağıdaki dosya ve klasörleri `public_html/` dizinine yükleyin:
   - `index.php`, `.htaccess`, `robots.txt`
   - `assets/`, `config/`, `data/`, `src/`, `views/`, `storage/`
   - *(Yüklemenize gerek olmayan geliştirme dosyaları: `router_dev.php`, `tests/`, `docs/`, `ANA-PLAN.md`, `TODO.md`)*
4. `storage/`, `storage/ratelimit/` ve `storage/logs/` klasör izinlerinin yazılabilir (`755` veya `750`) olduğunu doğrulayın.

---

## 2. `config/site.php` Canlı Ayarları

Hostinger'a yükledikten sonra `config/site.php` dosyasını açıp şu 4 bölümü canlı bilgilerinizle güncelleyin:

### A) Cloudflare Turnstile (Gerçek Anahtarlar)
1. [Cloudflare Turnstile](https://dash.cloudflare.com/) paneline girin → **Turnstile → Add widget**.
2. Alan adı olarak `buraksogutma.com` ekleyin (Widget Mode: *Managed*).
3. Üretilen **Site Key** ve **Secret Key** değerlerini `config/site.php` içindeki `'turnstile'` alanına yapıştırın.

### B) Hostinger E-posta (SMTP)
1. hPanel'de `info@buraksogutma.com` e-posta hesabının şifresini alın.
2. `config/site.php` içindeki `'mail'` alanında:
   - `'smtp_enabled' => true`
   - `'smtp_pass' => 'E-POSTA_SIFRENIZ'`

### C) Sosyal Medya ve Google Profili
- `social.instagram`, `social.facebook` ve `contact.maps_profile_url` adreslerini kesin hesap bağlantılarınızla doğrulayın.

### D) Google Search Console, GA4 & Google Ads (Site Açıldıktan Sonra)
- `'google_site_verification' => '...'` (Search Console HTML etiketi doğrulama kodu)
- `'ga4_measurement_id' => 'G-XXXXXXXXXX'` *(yalnızca Analitik çerez onayıyla yüklenir)*
- `'google_ads_id' => 'AW-XXXXXXXXX'` *(yalnızca Pazarlama çerez onayıyla yüklenir)*

---

## 3. Google Search Console Kurulum Adımları

1. [Google Search Console](https://search.google.com/search-console) panelinde `https://buraksogutma.com` mülkünü ekleyin.
2. **HTML Etiketi** yöntemini seçip `content="..."` değerini `config/site.php` → `google_site_verification` alanına yapıştırın ve doğrulayın.
3. Sol menüden **Site Haritaları (Sitemaps)** bölümüne girip `sitemap.xml` gönderin (`https://buraksogutma.com/sitemap.xml` — 71 URL).
4. **URL Denetimi** aracıyla ana sayfa (`/`), ana hizmetler (`/hizmetlerimiz/buzdolabi-servisi`, `/hizmetlerimiz/ticari-sogutma-servisi`) ve bölgeler (`/bolgelerimiz/cayirova`, `/bolgelerimiz/gebze`) için **"Dizine Eklenmesini İste"** işlemini başlatın.
5. [Google Rich Results Test](https://search.google.com/test/rich-results) aracıyla `LocalBusiness`, `Service`, `Article`, `FAQPage` ve `BreadcrumbList` şemalarını doğrulayın.

---

## 4. Canlı Yayın Sonrası Hızlı Doğrulama

- `https://buraksogutma.com` açılıyor ve `http://` / `www.` istekleri otomatik `https://buraksogutma.com`'a 301 yönleniyor.
- `https://buraksogutma.com/config/site.php` ve `https://buraksogutma.com/storage/leads.jsonl` → **403 Forbidden** dönüyor.
- İletişim formundan gerçek bir deneme gönderimi yapıp `info@buraksogutma.com` kutusuna e-postanın düştüğünü doğrulayın.
- Telefondan açıp alt sabit **Hemen Ara** ve **WhatsApp** düğmelerini test edin.
