# M02 — Alt Plan: Arino Tasarım Sistemi ve PHP Layout/Partial Dönüşümü

**Bağlı Ana Plan:** [ANA-PLAN.md](../../ANA-PLAN.md)  
**Uygulama Fazı:** Faz 2

---

## M02.1. Arino Master Layout (`views/layouts/main.php`)

### Alt-Alt Planlar
- **M02.1.1.** `<head>` yapısı: `lang="tr"`, UTF-8, viewport, `Seo::renderMeta()`, `preconnect` (`fonts.googleapis.com`, `fonts.gstatic.com`), Arino CSS zinciri (`bootstrap.min.css`, `fontawesome.min.css`, `slick.css`, `lightgallery.min.css`, `animate.css`, `style.css`, `burak-custom.css`), Google Search Console doğrulama meta yuvası, JSON-LD çıktısı.
- **M02.1.2.** Performans optimizasyonu:
  - LCP hızını düşüren tam ekran `cs-preloader` kaldırılır/devre dışı bırakılır.
  - Kullanılmayan ağır eklentiler (`ripples.min.js`, `jquery-ui.min.js`, `swiper.min.js`) yüklenmez.
  - `isotope.pkgd.min.js` ve `lightgallery.min.js` sadece galeri/filtre gerektiren sayfalarda koşullu yüklenir.
- **M02.1.3.** `assets/css/burak-custom.css`:
  - Seçilen vurgu rengi override token'ları (`--bs-accent`, `--bs-whatsapp`, `--bs-card-bg`, `--bs-border`)
  - Uzun okuma sayfaları (blog, hizmet, arıza, yasal) için yüksek kontrastlı metin ve tablo stilleri
  - Mobil sabit CTA barı ve çerez banner/modal stilleri

---

## M02.2. Arino Bileşenlerinin PHP Partials'a Parçalanması

### Alt-Alt Planlar
- **M02.2.1.** `views/partials/header.php`:
  - Arino `cs-site_header cs-style1 cs-sticky_header`
  - Sol: Özel SVG/metin **Burak Soğutma** logosu ("1996'dan Beri Özel Servis")
  - Orta: Ana menü (*Anasayfa, Hakkımızda, Hizmetlerimiz [dropdown], Bölgelerimiz [dropdown], Markalar, Arızalar, Çalışmalarımız, Blog, İletişim*)
  - Sağ: Hızlı `0537 940 01 21` arama düğmesi + Arino `cs-side_header` bilgi çekmecesi (adres, çalışma saatleri, 750 TL başlangıç, WhatsApp, sosyal medya)
- **M02.2.2.** `views/partials/footer.php`:
  - Arino `cs-fooer` 4 sütun:
    1. Burak Soğutma özeti + bağımsız **özel servis** beyanı + Instagram/Facebook
    2. Popüler Hizmetler (Buzdolabı, Çamaşır, Bulaşık, Klima, Kombi, Ticari Soğutma)
    3. Hizmet Bölgeleri (Çayırova, Gebze, Darıca, Bayramoğlu, Tuzla, Pendik, Köyler)
    4. İletişim (Adres, `0537 940 01 21`, `info@buraksogutma.com`, saatler)
  - Alt telif şeridi: `© 1996–2026 Burak Soğutma Özel Servis` + KVKK, Gizlilik, Kullanım Koşulları, Çerez Politikası + **"Çerez Tercihleri"** butonu
- **M02.2.3.** Yeniden Kullanılabilir Arino Partials (`views/partials/`):
  - `page-hero.php` (`cs-page_heading cs-style1` + H1 + Breadcrumb)
  - `funfacts.php` (`cs-funfact_wrap` — 1996/30 Yıl, 13 Hizmet, 20 Marka, 750 TL Başlangıç)
  - `process-steps.php` (`cs-iconbox` 4 adımlı servis süreci)
  - `why-us.php` (Neden Burak Soğutma? 4 kart)
  - `guarantees.php` (Garanti ve Taahhütlerimiz 4 kart)
  - `reviews-slider.php` (`cs-testimonial` Google yorumları)
  - `brands-marquee.php` (`cs-moving_text_wrap` + 20 marka şeridi)
  - `faq-accordion.php` (`cs-accordians cs-style1`)
  - `cta-banner.php` (`cs-cta cs-style1` — Ara + WhatsApp)
  - `mobile-sticky-bar.php` (Mobilde ekran altı sabit Ara + WhatsApp barı)
  - `service-form.php` (Turnstile korumalı form)
  - `cookie-banner.php` (3 kategorili Çerez Yönetimi)

---

## Modül TODO Listesi
- [ ] `views/layouts/main.php` oluşturulması
- [ ] `assets/css/burak-custom.css` oluşturulması
- [ ] `header.php` ve `cs-side_header` dönüşümü
- [ ] `footer.php` dönüşümü
- [ ] 12 yeniden kullanılabilir Arino partial dosyasının yazılması
- [ ] `views/pages/404.php` sayfasının yazılması
- [ ] Masaüstü (1440px), tablet (768px) ve mobil (390px) iskelet kontrolü
