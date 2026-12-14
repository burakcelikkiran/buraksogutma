# buraksogutma.com — ANA PLAN (Arino + PHP 8.2+ / Hostinger)

**Proje:** Burak Soğutma Özel Servis Kurumsal & Yerel SEO Web Sitesi  
**Alan Adı:** `https://buraksogutma.com`  
**Çalışma Dizini:** `/Users/burakcelikkiran/Projects/buraksogutma`  
**Tema:** Arino (Bootstrap 5.2.0, FontAwesome 6, Slick, Isotope, LightGallery, `Poppins` + `Open Sans`)  
**Yayın Ortamı:** Hostinger (PHP 8.2+, Apache/LiteSpeed `.htaccess`, veritabanısız hızlı PHP veri mimarisi)  
**Toplam Hedef Sayfa:** **71 benzersiz içerik sayfası** (+ `/sitemap.xml`, `/robots.txt`, `/404`)

---

## 1. Kesinleşen İşletme ve Teknik Künye

| Parametre | Değer |
| :--- | :--- |
| **Marka / Ünvan** | Burak Soğutma Özel Servis (Şahıs Şirketi — bağımsız özel teknik servis) |
| **Kuruluş / Tecrübe** | 1996'dan beri (**30 yıllık sektör tecrübesi**) |
| **Adres** | Fatih Caddesi, Yeni Mah., 5105. Sk. No:80, 41400 Çayırova/Kocaeli |
| **Çalışma Saatleri** | Pazartesi–Cumartesi `09:00–18:00` · Pazar `Kapalı` (WhatsApp'tan Pazartesi için ön randevu) |
| **Telefon & WhatsApp** | `0537 940 01 21` (`+905379400121`) |
| **E-posta & Sosyal** | `info@buraksogutma.com` · Instagram · Facebook · Google İşletme Profili |
| **Servis Başlangıç Bedeli** | **750 TL** (onay alınmadan işlem yapılmaz, şeffaf fiyatlandırma) |
| **Ödeme Yöntemleri** | Yerinde **Nakit** ve **Havale / EFT** |
| **Garanti Politikası** | İşin niteliğine göre işçilik garantisi; garanti süresinde aynı arıza tekrarında ücretsiz müdahale |
| **Spam & Form Güvenliği** | **Cloudflare Turnstile** + PHP CSRF + Honeypot + Rate-Limit + SMTP/Log |
| **Gizlilik & Çerez** | Şahıs Şirketi uyumlu 4 yasal sayfa + **Zorunlu / Analitik / Pazarlama** yönetilebilir çerez onayı |
| **İçerik Dili (Humanizer)** | Kurumsal ama sıcak, doğal insan yazısı Türkçe |

---

## 2. Ana Modüller ve Alt Plan Dosyaları (10 Modül)

| Kod | Ana Modül | Sayfa / Çıktı | Alt Plan Dosyası | Durum |
| :---: | :--- | :---: | :--- | :---: |
| **M01** | Proje Temizliği, Dizin Mimarisi ve Hostinger PHP Çekirdeği | Çekirdek Motor | [docs/plans/M01-proje-mimarisi-php-cekirdek.md](docs/plans/M01-proje-mimarisi-php-cekirdek.md) | ✅ Tamamlandı |
| **M02** | Arino Tasarım Sistemi ve PHP Layout / Partial Dönüşümü | Layout + 14 Partial | [docs/plans/M02-arino-tasarim-sistemi-layout.md](docs/plans/M02-arino-tasarim-sistemi-layout.md) | ✅ Tamamlandı |
| **M03** | Kurumsal Sayfalar ve Güven Bileşenleri (1996'dan Beri) | 4 Sayfa | [docs/plans/M03-kurumsal-sayfalar-guven-bilesenleri.md](docs/plans/M03-kurumsal-sayfalar-guven-bilesenleri.md) | ✅ Tamamlandı |
| **M04** | Hizmetler Modülü (12 Ev Tipi + Ticari Soğutma) | 14 Sayfa | [docs/plans/M04-hizmetler-modulu-13-hizmet.md](docs/plans/M04-hizmetler-modulu-13-hizmet.md) | ✅ Tamamlandı |
| **M05** | Hizmet Bölgeleri ve Yerel SEO Modülü | 8 Sayfa | [docs/plans/M05-bolgeler-yerel-seo.md](docs/plans/M05-bolgeler-yerel-seo.md) | ✅ Tamamlandı |
| **M06** | Markalar Modülü (20 Marka Özel Servis) | 21 Sayfa | [docs/plans/M06-markalar-20-marka-ozel-servis.md](docs/plans/M06-markalar-20-marka-ozel-servis.md) | ✅ Tamamlandı |
| **M07** | En Sık Görülen Arızalar ve 10 SEO Blog Yazısı | 19 Sayfa | [docs/plans/M07-arizalar-ve-10-seo-blog.md](docs/plans/M07-arizalar-ve-10-seo-blog.md) | ✅ Tamamlandı |
| **M08** | Görsel Üretim, Çalışmalarımız Galerisi ve Medya | 1 Galeri + 34 WebP | [docs/plans/M08-gorsel-uretim-calismalarimiz-galeri.md](docs/plans/M08-gorsel-uretim-calismalarimiz-galeri.md) | ✅ Tamamlandı |
| **M09** | Servis Formu (Turnstile), Yasal Sözleşmeler ve Çerez Yönetimi | 4 Yasal Sayfa + API | [docs/plans/M09-form-turnstile-yasal-cerez.md](docs/plans/M09-form-turnstile-yasal-cerez.md) | ✅ Tamamlandı |
| **M10** | Teknik SEO, JSON-LD, Search Console, Test ve Hostinger Yayını | Sitemap + 6 Katman Test | [docs/plans/M10-teknik-seo-test-hostinger-yayin.md](docs/plans/M10-teknik-seo-test-hostinger-yayin.md) | ✅ Tamamlandı |

---

## 3. Uygulama Aşamaları (Fazlar)

| Faz | Kapsam | Bağımlılık | Çıkış Kriteri |
| :--- | :--- | :--- | :--- |
| **Faz 0** | Tema seçimi (Arino) ve `Projects/buraksogutma` kopyalama | — | ✅ Tamamlandı |
| **Faz 1** | M01 — Arino demo temizliği, klasör yapısı, `.htaccess`, `Router`, `View`, `Seo`, `Schema`, `config/site.php` | Faz 0 | Yerel PHP sunucusu `/` ve `/404` hatasız döner |
| **Faz 2** | M02 — Arino `main.php` layout, 14 `cs-*` partial, `burak-custom.css`, mobil sabit CTA barı | Faz 1 | Masaüstü & mobil iskelet hatasız render |
| **Faz 3** | M03 + M04 + M05 — 4 Kurumsal + 14 Hizmet + 8 Bölge sayfası (26 sayfa) | Faz 2 | 26 sayfa humanized içerikle yayına hazır |
| **Faz 4** | M06 + M07 — 21 Marka + 9 Arıza + 11 Blog sayfası (41 sayfa) | Faz 3 | 67 içerik + galeri + yasal = 71 sayfa tam |
| **Faz 5** | M08 — AI görsel üretimi, WebP optimizasyonu, Isotope + LightGallery Çalışmalarımız | Faz 4 | Tüm sayfalarda WebP görsel ve dolu `alt` |
| **Faz 6** | M09 — Turnstile servis formu, SMTP/log, 4 Şahıs Şirketi sözleşmesi, 3 kategorili çerez yöneticisi | Faz 2 | Güvenlik & çerez kilidi testten geçmiş |
| **Faz 7** | M10 — Dinamik `sitemap.xml`, `robots.txt`, 6 katmanlı test süiti, `DEPLOY_AND_SEO_CHECKLIST.md` | Faz 1–6 | Tüm testler %100 yeşil |

---

## 4. 71 Sayfalık Tam URL Haritası Özeti

- **Kurumsal (4):** `/`, `/hakkimizda`, `/sss`, `/iletisim`
- **Çalışmalarımız (1):** `/calismalarimiz`
- **Hizmetlerimiz (14):** `/hizmetlerimiz` + 13 detay (`/hizmetlerimiz/{slug}`)
- **Bölgelerimiz (8):** `/bolgelerimiz` + 7 detay (`cayirova`, `gebze`, `darica`, `bayramoglu`, `tuzla`, `pendik`, `koyler`)
- **Markalar (21):** `/markalar` + 20 detay (`bosch` ... `altus`)
- **En Sık Görülen Arızalar (9):** `/arizalar` + 8 cihaz arıza kategorisi (`/arizalar/{slug}`)
- **Blog (11):** `/blog` + 10 SEO blog yazısı (`/blog/{slug}`)
- **Yasal (4):** `/kvkk-aydinlatma-metni`, `/gizlilik-politikasi`, `/kullanim-kosullari`, `/cerez-politikasi`
- **Sistem & API:** `/sitemap.xml`, `/robots.txt`, `/api/servis-talebi`, `/404`

Tüm görev takibi için: **[TODO.md](TODO.md)**
