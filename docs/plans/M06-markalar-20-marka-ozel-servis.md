# M06 — Alt Plan: Markalar Modülü (21 Sayfa — 20 Marka Özel Servis)

**Bağlı Ana Plan:** [ANA-PLAN.md](../../ANA-PLAN.md)  
**Uygulama Fazı:** Faz 4  
**Sayfa Sayısı:** 21 (`/markalar` + 20 marka özel servis detay sayfası)

---

## M06.1. Markalarımız Hub Sayfası (`/markalar`)

### Alt-Alt Planlar
- **M06.1.1.** 20 markanın tamamının şık Arino kartlarıyla listelenmesi ve detay sayfalarına iç bağlantıları.
- **M06.1.2.** Görünür ve net **Bağımsız Özel Servis Yasal Bilgilendirmesi**:
  > *"Burak Soğutma, bu sayfada yer alan markaların yetkili servisi değildir. 1996'dan bu yana tüm bu markaların garanti dışı ürünlerine bağımsız özel teknik servis olarak yerinde bakım ve onarım hizmeti sunmaktayız. Marka isimleri yalnızca servis verilen cihazları tanımlamak amacıyla kullanılmaktadır."*

---

## M06.2. 20 Marka Özel Servis Detay Sayfası (`/markalar/{slug}`)

Google'da thin-content (kopya/ince sayfa) sorununa düşmemek için her marka sayfası (`views/pages/brand-detail.php`) şu özgün içerik bloklarına sahip olacaktır:
1. Markaya özel `<title>`, `<meta description>`, `<h1>` (ör. *Bosch Özel Teknik Servisi — Çayırova, Gebze, Darıca, Tuzla, Pendik*)
2. Üst bölümde net **bağımsız özel servis** yasal bilgilendirme bandı
3. O markanın öne çıkan ürün grupları (buzdolabı, çamaşır, bulaşık, kurutma, ankastre, klima/kombi vb.) ve **markaya özgü tipik arıza senaryoları**
4. Orijinal / yüksek kaliteli muadil yedek parça şeffaflığı + 750 TL servis başlangıç bedeli + işçilik garantisi
5. İlgili hizmetler ve 7 bölge iç linkleri
6. Markaya özel **4–5 SSS** (`FAQPage` JSON-LD)
7. Marka adıyla ön-dolu **WhatsApp & Arama CTA'sı**

### Alt-Alt Plan — 20 Marka Listesi (`data/brands.php`)
- **M06.2.1. Alman & Avrupa Grubu (7):**
  - `/markalar/bosch`, `/markalar/siemens`, `/markalar/profilo`, `/markalar/miele`, `/markalar/liebherr`, `/markalar/aeg`, `/markalar/electrolux`
- **M06.2.2. Türkiye Yaygın Kullanım Grubu (5):**
  - `/markalar/arcelik`, `/markalar/beko`, `/markalar/vestel`, `/markalar/grundig`, `/markalar/altus`
- **M06.2.3. Global & İtalyan/Kore Grubu (8):**
  - `/markalar/samsung`, `/markalar/lg`, `/markalar/whirlpool`, `/markalar/indesit`, `/markalar/hotpoint`, `/markalar/zanussi`, `/markalar/candy`, `/markalar/hoover`

---

## Modül TODO Listesi
- [ ] `data/brands.php` içinde 20 markanın tamamı için özgün açıklama, yaygın arıza noktaları, meta etiketleri ve SSS verilerinin yazılması
- [ ] `views/pages/brands.php` hub şablonunun oluşturulması
- [ ] `views/pages/brand-detail.php` detay şablonunun oluşturulması
- [ ] 20 marka sayfasının tamamında bağımsız "özel servis" yasal uyarısının otomatik testle doğrulanması
