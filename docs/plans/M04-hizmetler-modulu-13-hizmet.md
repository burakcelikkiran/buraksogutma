# M04 — Alt Plan: Hizmetler Modülü (14 Sayfa — Ev Tipi + Ticari Soğutma)

**Bağlı Ana Plan:** [ANA-PLAN.md](../../ANA-PLAN.md)  
**Uygulama Fazı:** Faz 3  
**Sayfa Sayısı:** 14 (`/hizmetlerimiz` + 13 hizmet detay sayfası)

---

## M04.1. Hizmetlerimiz Hub Sayfası (`/hizmetlerimiz`)

### Alt-Alt Planlar
- **M04.1.1.** 3 ana gruba ayrılmış hizmet sunumu:
  1. **Ev Tipi Beyaz Eşya & Pişirme (10 Hizmet):** Genel Beyaz Eşya, Buzdolabı, Derin Dondurucu, Çamaşır Makinesi, Kurutma Makinesi, Çamaşır Kurutma (Kombine), Bulaşık Makinesi, Fırın, Ankastre Fırın, Ankastre Ocak
  2. **İklimlendirme & Isıtma (2 Hizmet):** Klima Servisi, Kombi Servisi
  3. **Ticari Soğutma (1 Hizmet):** Ticari Soğutma Servisi (market, kasap, manav, sütlük, kafe/restoran dolapları, soğuk hava deposu)
- **M04.1.2.** Yerinde teknik destek vurgusu, 750 TL servis başlangıç bedeli bilgisi, Nakit/Havale ödeme özeti ve hızlı servis talep CTA'sı.

---

## M04.2. 13 Hizmet Detay Sayfası (`/hizmetlerimiz/{slug}`)

Her hizmet detay sayfası (`views/pages/service-detail.php`) Arino `service-details.html` mimarisinde şu standart ama **her cihaza özel özgün** blokları içerir:
1. Arino Page Hero + Breadcrumb + cihaza özel optimize WebP görsel
2. Kurumsal ama sıcak dille yazılmış **cihaza özel yerinde servis açıklaması** (350–500 kelime)
3. **Sık Giderdiğimiz Arızalar** listesi (cihaza özel 6–8 gerçek arıza maddesi)
4. **Yerinde Teknik Müdahale Süreci** (4 adım) + 750 TL şeffaf başlangıç & işçilik garantisi kutusu
5. **İlgili Arıza Rehberi & Markalar** iç bağlantıları
6. **Hizmet Verdiğimiz 7 Bölge** hızlı geçiş etiketleri
7. **Cihaza Özel SSS Akordeonu** (4–5 soru) + `Service` ve `FAQPage` JSON-LD şeması
8. **Sidebar:** Diğer 12 hizmet listesi + Hemen Ara / WhatsApp kutusu

### Alt-Alt Plan — 13 Sayfa Listesi (`data/services.php`)
- **M04.2.1.** `/hizmetlerimiz/beyaz-esya-servisi` — Beyaz Eşya Servisi
- **M04.2.2.** `/hizmetlerimiz/buzdolabi-servisi` — Buzdolabı Servisi
- **M04.2.3.** `/hizmetlerimiz/derin-dondurucu-servisi` — Derin Dondurucu Servisi
- **M04.2.4.** `/hizmetlerimiz/camasir-makinesi-servisi` — Çamaşır Makinesi Servisi
- **M04.2.5.** `/hizmetlerimiz/kurutma-makinesi-servisi` — Kurutma Makinesi Servisi
- **M04.2.6.** `/hizmetlerimiz/camasir-kurutma-makinesi-servisi` — Çamaşır Kurutma Makinesi (Kombine) Servisi
- **M04.2.7.** `/hizmetlerimiz/bulasik-makinesi-servisi` — Bulaşık Makinesi Servisi
- **M04.2.8.** `/hizmetlerimiz/firin-servisi` — Fırın Servisi
- **M04.2.9.** `/hizmetlerimiz/ankastre-firin-servisi` — Ankastre Fırın Servisi
- **M04.2.10.** `/hizmetlerimiz/ankastre-ocak-servisi` — Ankastre Ocak Servisi
- **M04.2.11.** `/hizmetlerimiz/klima-servisi` — Klima Servisi
- **M04.2.12.** `/hizmetlerimiz/kombi-servisi` — Kombi Servisi
- **M04.2.13.** `/hizmetlerimiz/ticari-sogutma-servisi` — Ticari Soğutma Servisi

---

## Modül TODO Listesi
- [ ] `data/services.php` içinde 13 hizmetin tam içerik, arıza listesi, meta title/desc ve SSS verilerinin yazılması
- [ ] `views/pages/services.php` hub şablonunun oluşturulması
- [ ] `views/pages/service-detail.php` detay şablonunun oluşturulması
- [ ] Her hizmet sayfasında `Service` + `FAQPage` + `BreadcrumbList` JSON-LD doğrulaması
