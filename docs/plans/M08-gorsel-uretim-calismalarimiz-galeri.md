# M08 — Alt Plan: Görsel Üretim, Çalışmalarımız Galerisi ve Medya Optimizasyonu

**Bağlı Ana Plan:** [ANA-PLAN.md](../../ANA-PLAN.md)  
**Uygulama Fazı:** Faz 5  
**Sayfa / Çıktı:** 1 Galeri Sayfası (`/calismalarimiz`) + 30+ Optimize WebP Görsel

---

## M08.1. Sayfalara Özel Özgün Görsel Üretimi

### Alt-Alt Planlar
- **M08.1.1. Kurumsal & Hero Görselleri (`assets/img/generated/`):**
  - Ana sayfa Hero arka planı (temiz, modern evde yerinde beyaz eşya teknik servisi, Arino koyu temasıyla uyumlu sinematik aydınlatma)
  - Hakkımızda / 1996'dan beri tecrübe görseli
  - İç sayfa banner dokusu (`page-hero-bg.webp`)
- **M08.1.2. 13 Hizmet Kategorisi Görselleri:**
  - Buzdolabı, Derin Dondurucu, Çamaşır Makinesi, Kurutma Makinesi, Kombine Çamaşır-Kurutma, Bulaşık Makinesi, Fırın, Ankastre Fırın, Ankastre Ocak, Klima, Kombi, Genel Beyaz Eşya ve **Ticari Soğutma** (market/reyon dolabı & soğuk hava deposu).
- **M08.1.3. 10 Blog Kapak Görseli:** Her makalenin konusuna özel, yüksek kaliteli, tutarlı fotoğraf stilinde kapak görselleri.
- **M08.1.4. Çalışmalarımız Başlangıç Saha Görselleri (`assets/img/gallery/`):** Gerçekçi yerinde servis kareleri (kullanıcı kendi gerçek saha fotoğraflarını tek klasöre atıp `data/gallery.php`'de güncelleyebilecek yapıda).

---

## M08.2. WebP Dönüşümü ve Core Web Vitals Optimizasyonu

### Alt-Alt Planlar
- **M08.2.1.** Üretilen tüm PNG/JPG görsellerin **WebP** formatına (kalite ~82) dönüştürülmesi ve maksimum genişlik sınırlarının uygulanması (Hero ≤ 1600px, Hizmet/Blog kartları ≤ 1200px, Galeri ≤ 1000px).
- **M08.2.2.** Tüm `<img>` etiketlerinde açık `width` ve `height` tanımları (CLS = 0), hero dışındaki tüm görsellerde `loading="lazy"` ve `decoding="async"`, hero görselinde `fetchpriority="high"`.
- **M08.2.3.** Her görselde açıklayıcı, anahtar kelime dostu Türkçe `alt` metni.

---

## M08.3. "Çalışmalarımız" Galerisi (`/calismalarimiz`)

### Alt-Alt Planlar
- **M08.3.1.** Arino `portfolio.html` + `isotope.pkgd.min.js` kategori filtreleme barı:
  - *Tümü · Buzdolabı & Soğutma · Çamaşır & Bulaşık · Fırın & Ankastre · Klima & Kombi · Ticari Soğutma*
- **M08.3.2.** Arino `lightgallery.min.js` tam ekran yakınlaştırmalı lightbox görünümü.
- **M08.3.3.** `data/gallery.php` veri şeması (görsel yolu, başlık, kategori, ilçe etiketi, yapılan işlem özeti).

---

## Modül TODO Listesi
- [ ] Hero, Hakkımızda ve 13 hizmet görselinin üretilmesi
- [ ] 10 blog kapak görseli ve Çalışmalarımız başlangıç görsellerinin üretilmesi
- [ ] Tüm görsellerin WebP optimizasyonunun yapılması
- [ ] `data/gallery.php` ve `views/pages/gallery.php` (`/calismalarimiz`) oluşturulması
- [ ] Isotope filtreleme ve LightGallery lightbox testi
