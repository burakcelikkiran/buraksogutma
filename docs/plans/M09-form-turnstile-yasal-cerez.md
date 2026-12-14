# M09 — Alt Plan: Servis Formu (Turnstile), Şahıs Şirketi Yasal Sözleşmeleri ve Çerez Yönetimi

**Bağlı Ana Plan:** [ANA-PLAN.md](../../ANA-PLAN.md)  
**Uygulama Fazı:** Faz 6  
**Sayfa / Çıktı:** 4 Yasal Sayfa + `POST /api/servis-talebi` + 3 Kategorili Çerez Yöneticisi

---

## M09.1. Servis Talep / Randevu Formu ve Cloudflare Turnstile

### Alt-Alt Planlar
- **M09.1.1. Form Alanları (`views/partials/service-form.php`):**
  - Ad Soyad (zorunlu)
  - Telefon (zorunlu, TR telefon doğrulama)
  - İlçe (seçim: Çayırova, Gebze, Darıca, Bayramoğlu, Tuzla, Pendik, Köyler)
  - Cihaz Türü (13 hizmet seçeneği)
  - Marka (20 marka + Diğer)
  - Arıza Özeti (kısa açıklama)
  - KVKK Aydınlatma Metni okudum/onaylıyorum kutusu (zorunlu)
  - Cloudflare Turnstile widget (`cf-turnstile`)
  - Gizli CSRF token + gizli honeypot alanı (`website_url`)
- **M09.1.2. Sunucu Güvenlik Katmanları (`src/Security.php`, `src/Turnstile.php`):**
  - PHP Session **CSRF** doğrulaması (başarısızda `HTTP 403`)
  - **Honeypot** kontrolü
  - IP bazlı **Rate Limiting** (`storage/ratelimit/`, ör. 10 dakikada max 5 istek, aşımda `HTTP 429`)
  - **Cloudflare Turnstile** cURL `https://challenges.cloudflare.com/turnstile/v0/siteverify` doğrulaması (yerel test için Cloudflare resmi test anahtarları desteklenir)
- **M09.1.3. Bildirim ve Yedekleme (`src/Mailer.php`, `src/Controllers/FormController.php`):**
  - Yapılandırılmış SMTP e-posta gönderimi (`info@buraksogutma.com`)
  - Her geçerli talebin `storage/leads.jsonl` dosyasına tarih/IP/detay ile yedeklenmesi
  - Başarı yanıtında (`assets/js/service-form.js`) talebi özetleyen hazır metinli **WhatsApp ile Hızlı İlet** butonu

---

## M09.2. Şahıs Şirketi Uyumlu 4 Yasal Sayfa (`data/legal.php`, `views/pages/legal.php`)

6698 sayılı KVKK ve güncel Türk mevzuatına göre **Şahıs Şirketi** yapısına uygun olarak hazırlanır; işletme künyesi (Veri Sorumlusu, adres, telefon, `info@buraksogutma.com`) `config/site.php`'den dinamik okunur:
- **M09.2.1.** `/kvkk-aydinlatma-metni` — KVKK Aydınlatma Metni (Veri sorumlusu şahıs işletmesi, işlenen veriler, işleme amaçları, hukuki sebepler, aktarım, saklama süreleri, KVKK md. 11 hakları ve başvuru yöntemi)
- **M09.2.2.** `/gizlilik-politikasi` — Gizlilik Politikası (servis formu, WhatsApp/telefon iletişimi, üçüncü taraf servisler: Cloudflare Turnstile, Google Maps)
- **M09.2.3.** `/kullanim-kosullari` — Kullanım Koşulları (**bağımsız özel teknik servis** beyanı, listelenen 20 markanın yetkili servisi olunmadığı, 750 TL servis başlangıç bedeli bilgilendirmesi, Nakit ve Havale/EFT ödeme koşulları, içerik telif hakları)
- **M09.2.4.** `/cerez-politikasi` — Çerez Politikası (Zorunlu, Analitik ve Pazarlama çerezlerinin detaylı tablosu + sayfa içi **"Çerez Tercihlerini Yönet"** düğmesi)

---

## M09.3. 3 Kategorili KVKK Çerez Yönetim Sistemi

### Alt-Alt Planlar
- **M09.3.1.** `views/partials/cookie-banner.php` + `assets/js/cookie-consent.js`:
  - Alt bantta açılan banner: **Tümünü Kabul Et**, **Yalnızca Zorunlu**, **Tercihleri Yönet**
  - Tercih modalında 3 anahtar:
    - **Zorunlu Çerezler** (daima açık / kilitli — PHP oturumu, CSRF, Turnstile, çerez tercihi)
    - **Analitik Çerezler** (opsiyonel — GA4)
    - **Pazarlama Çerezleri** (opsiyonel — Google Ads / Meta)
- **M09.3.2.** Gerçek Script Kilidi (*Consent Gating*): `config/site.php` içine ileride GA4/GTM/Ads ID'leri girildiğinde, tarayıcıda ilgili kategori onaylanmadan script DOM'a enjekte edilmez.
- **M09.3.3.** Tercihlerin `burak_cookie_consent` çerezi / `localStorage` ile 180 gün saklanması ve footer'daki "Çerez Tercihleri" bağlantısıyla her zaman değiştirilebilmesi.

---

## Modül TODO Listesi
- [ ] `src/Security.php`, `src/Turnstile.php`, `src/Mailer.php` oluşturulması
- [ ] `src/Controllers/FormController.php` ve `POST /api/servis-talebi` yazılması
- [ ] `views/partials/service-form.php` ve `assets/js/service-form.js` oluşturulması
- [ ] `data/legal.php` ve `views/pages/legal.php` (4 Şahıs Şirketi yasal sayfası) oluşturulması
- [ ] `views/partials/cookie-banner.php` ve `assets/js/cookie-consent.js` oluşturulması
- [ ] Güvenlik ve çerez kilidi testlerinin geçilmesi
