# M03 — Alt Plan: Kurumsal Sayfalar ve Güven Bileşenleri (1996'dan Beri)

**Bağlı Ana Plan:** [ANA-PLAN.md](../../ANA-PLAN.md)  
**Uygulama Fazı:** Faz 3  
**Sayfa Sayısı:** 4 (`/`, `/hakkimizda`, `/sss`, `/iletisim`)

---

## M03.1. Ana Sayfa (`/`) — Yüksek Dönüşümlü Arino Akışı

### Alt-Alt Planlar
- **M03.1.1. Hero (`cs-hero cs-style1`):**
  - H1: Çayırova, Gebze, Darıca, Tuzla ve Pendik'te Yerinde Beyaz Eşya & Soğutma Özel Servisi
  - Güven rozetleri: 1996'dan beri 30 yıllık tecrübe · Aynı gün yerinde teknik destek · **750 TL** servis başlangıç bedeli · Nakit & Havale/EFT
  - Birincil CTA: `0537 940 01 21 Hemen Ara`, ikincil CTA: `WhatsApp'tan Randevu Al`, üçüncül: `Online Talep Oluştur`
- **M03.1.2. FunFact Şeridi (`cs-funfact_wrap`):** `30+` Yıl Tecrübe (1996), `13` Hizmet Alanı, `20` Marka Özel Servis, `7` Hizmet Bölgesi.
- **M03.1.3. Hizmetlerimiz Özeti:** 13 hizmetin öne çıkan kartları (Ev Tipi Beyaz Eşya + Klima/Kombi + Ticari Soğutma) ve `/hizmetlerimiz` bağlantısı.
- **M03.1.4. Beyaz Eşya Tamir Servisi Nasıl İlerliyor? (Humanizer):**
  1. *Arızayı Dinliyoruz* — Marka, model, belirti ve bölge bilgisini telefonda/WhatsApp'ta netleştiriyoruz.
  2. *Yerinde Kontrol Ediyoruz* — Cihazı atölyeye taşımadan, adresinizde teknik ölçümlerle arızayı tespit ediyoruz.
  3. *İşlemi Açıklıyoruz* — Yapılacak işlem, parça seçeneği, toplam tutar ve garanti kapsamını başlamadan paylaşıyoruz.
  4. *Onayınızla Uyguluyoruz* — Onayınız olmadan vida dahi sökmüyor; onarım sonrası cihazı birlikte test edip teslim ediyoruz.
- **M03.1.5. Neden Burak Soğutma? (Humanizer):** *Şeffaf Fiyat (750 TL Başlangıç)*, *İşçilik Garantisi*, *30 Yıllık Uzmanlık (1996'dan Beri)*, *Bölgesel Hız (Çayırova merkezli yakın çevre odağı)*.
- **M03.1.6. Garanti ve Taahhütlerimiz (Humanizer):** *İşçilik Garantisi*, *Şeffaf Fiyatlandırma*, *Kaliteli Parça (Önce Orijinal, Muadilse Ön Bilgilendirme)*, *Tarafsız Değerlendirme (Tamir vs. Yeni Cihaz Dürüstlüğü)*.
- **M03.1.7. Alt Bölümler:** Çalışmalarımız önizleme, 20 marka şeridi, 7 bölge kartı, Google Müşteri Yorumları, En Sık Görülen Arızalar özeti, Son 3 Blog yazısı, SSS akordeonu ve Hızlı Servis Formu.

---

## M03.2. Hakkımızda (`/hakkimizda`) ve SSS (`/sss`)

### Alt-Alt Planlar
- **M03.2.1. `/hakkimizda`:** 1996 kuruluş hikâyesi, Çayırova merkez atölye ve mobil servis araçları, ev tipi beyaz eşya + ticari soğutma (market/kasap/kafe/soğuk hava) uzmanlığı, Neden Burak Soğutma, Garanti ve Taahhütlerimiz, bağımsız özel servis bilgilendirmesi.
- **M03.2.2. `/sss`:** 16+ kategorize soru-cevap (`FAQPage` JSON-LD ile):
  - Servis başlangıç ücreti nedir? (**750 TL**)
  - Ödeme nasıl yapılır? (**Nakit ve Havale/EFT**)
  - Pazar günü açık mısınız? (Pazar kapalı, WhatsApp'tan Pazartesi için ön randevu alınır)
  - Garanti süresi ne kadar? (İşin niteliğine göre belirlenir, aynı arıza tekrarında ücretsiz müdahale)
  - Yetkili servis misiniz? (Bağımsız özel teknik servis)
  - Ticari soğutma dolaplarına bakıyor musunuz? (Evet)

---

## M03.3. İletişim (`/iletisim`) ve Google Müşteri Yorumları

### Alt-Alt Planlar
- **M03.3.1. `/iletisim`:** Adres (`Fatih Caddesi, Yeni Mah., 5105. Sk. No:80, 41400 Çayırova/Kocaeli`), 7 günlük çalışma saatleri tablosu, telefon & WhatsApp (`0537 940 01 21`), e-posta (`info@buraksogutma.com`), Instagram/Facebook, **kullanıcının verdiği Google Maps iframe** (`loading="lazy"`), Cloudflare Turnstile korumalı servis talep formu.
- **M03.3.2. `data/reviews.php`:** Google İşletme Profili yorumlarının yapılandırılabilir listesi (isim, ilçe, hizmet, 5 yıldız, yorum metni, Google Haritalar profil linki).

---

## Modül TODO Listesi
- [ ] `data/reviews.php` ve `data/faqs.php` oluşturulması
- [ ] `views/pages/home.php` oluşturulması
- [ ] `views/pages/about.php` oluşturulması
- [ ] `views/pages/faq.php` oluşturulması
- [ ] `views/pages/contact.php` oluşturulması (Google Maps iframe dahil)
- [ ] Tüm humanizer metinlerin doğal Türkçe kontrolü
