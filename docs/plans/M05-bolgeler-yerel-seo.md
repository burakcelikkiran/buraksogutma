# M05 — Alt Plan: Hizmet Bölgeleri ve Yerel SEO Modülü (8 Sayfa)

**Bağlı Ana Plan:** [ANA-PLAN.md](../../ANA-PLAN.md)  
**Uygulama Fazı:** Faz 3  
**Sayfa Sayısı:** 8 (`/bolgelerimiz` + 7 yerel SEO bölge sayfası)

---

## M05.1. Bölgelerimiz Hub Sayfası (`/bolgelerimiz`)

### Alt-Alt Planlar
- **M05.1.1.** İki ana bölge grubu sunumu:
  - **Kocaeli:** Çayırova *(Merkez)*, Gebze, Darıca, Bayramoğlu, Köyler
  - **İstanbul (Anadolu Yakası):** Tuzla, Pendik, Köyler
- **M05.1.2.** Çayırova merkez atölye konumu (verilen Google Maps iframe embed), aynı gün yerinde ulaşım avantajı, çalışma saatleri (Pzt–Cmt `09:00–18:00`, Pazar WhatsApp ön randevu) ve 750 TL başlangıç şeffaflığı.

---

## M05.2. 7 Bölgeye Özel Yerel SEO Sayfası (`/bolgelerimiz/{slug}`)

Her bölge sayfası (`views/pages/region-detail.php`) yerel arama niyetine uygun özgün içerikle oluşturulur:
- Bölgeye özel başlık (`<h1>` — ör. *Gebze Beyaz Eşya ve Soğutma Özel Servisi*)
- O bölgedeki servis hızı, yerinde teknik destek ve 1996'dan beri bölgesel tecrübe anlatımı (humanizer)
- O bölgede sunulan **13 hizmet** iç bağlantı kartları
- O bölgede servis verilen **20 marka** hızlı bağlantıları
- Bölgeye özel **4–5 yerel SSS** (`FAQPage` JSON-LD)
- O bölge adıyla önceden doldurulmuş **WhatsApp & Arama CTA'sı**
- Sidebar'da diğer bölgeler arası çapraz iç linkleme

### Alt-Alt Plan — 7 Bölge Listesi (`data/regions.php`)
- **M05.2.1.** `/bolgelerimiz/cayirova` — Çayırova Beyaz Eşya ve Soğutma Özel Servisi *(Merkez ilçe — Fatih Cad. Yeni Mah. atölye vurgusu)*
- **M05.2.2.** `/bolgelerimiz/gebze` — Gebze Beyaz Eşya ve Soğutma Özel Servisi
- **M05.2.3.** `/bolgelerimiz/darica` — Darıca Beyaz Eşya ve Soğutma Özel Servisi
- **M05.2.4.** `/bolgelerimiz/bayramoglu` — Bayramoğlu Beyaz Eşya ve Soğutma Özel Servisi
- **M05.2.5.** `/bolgelerimiz/tuzla` — Tuzla Beyaz Eşya ve Soğutma Özel Servisi
- **M05.2.6.** `/bolgelerimiz/pendik` — Pendik Beyaz Eşya ve Soğutma Özel Servisi
- **M05.2.7.** `/bolgelerimiz/koyler` — Köyler Beyaz Eşya ve Soğutma Özel Servisi *(Kocaeli ve İstanbul çevre köyleri — talebiniz doğrultusunda sade "Köyler" başlığıyla)*

---

## Modül TODO Listesi
- [ ] `data/regions.php` içinde 7 bölgenin özgün yerel SEO metinleri, meta etiketleri ve SSS'lerinin yazılması
- [ ] `views/pages/regions.php` hub şablonunun oluşturulması
- [ ] `views/pages/region-detail.php` detay şablonunun oluşturulması
- [ ] Her bölge sayfasında yerel `LocalBusiness` + `BreadcrumbList` + `FAQPage` JSON-LD doğrulaması
