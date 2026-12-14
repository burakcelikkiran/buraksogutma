# M07 — Alt Plan: En Sık Görülen Arızalar ve 10 SEO Blog Yazısı (19 Sayfa)

**Bağlı Ana Plan:** [ANA-PLAN.md](../../ANA-PLAN.md)  
**Uygulama Fazı:** Faz 4  
**Sayfa Sayısı:** 19 (`/arizalar` + 8 kategori + `/blog` + 10 blog yazısı)

---

## M07.1. En Sık Görülen Beyaz Eşya Arızaları Modülü (9 Sayfa)

### Alt-Alt Planlar
- **M07.1.1. `/arizalar` Hub Sayfası:** 8 cihaz kategorisine göre arıza dizini, elektrik/gaz güvenliği uyarısı ve hızlı teknik servis çağrı bağlantısı.
- **M07.1.2. 8 Kategori Detay Sayfası (`/arizalar/{slug}`):**
  Her kategori altında 5–6 sık karşılaşılan arıza şu 4'lü yapıda işlenir: **Arıza Belirtisi → Olası Teknik Nedenler → Evde Güvenli Ön Kontrol → Yerinde Teknik Servis Çözümü**:
  1. `/arizalar/buzdolabi-arizalari` *(soğutmama, alt soğutmuyor üst buzlanıyor, su akıtma, aşırı ses, motor durmuyor, kapı lastiği)*
  2. `/arizalar/camasir-makinesi-arizalari` *(su almıyor, sıkma yapmıyor, su boşaltmıyor, kapak kilitli kaldı, şiddetli sarsıntı, ısıtmıyor)*
  3. `/arizalar/bulasik-makinesi-arizalari` *(kirli/lekeli yıkama, suyu ısıtmıyor, su tahliye etmiyor, altından su kaçırıyor, deterjan kapağı açılmıyor)*
  4. `/arizalar/kurutma-makinesi-arizalari` *(çamaşır ıslak çıkıyor, ısıtmıyor, su tankı uyarısı, tambur dönmüyor, program yarıda duruyor)*
  5. `/arizalar/firin-ankastre-arizalari` *(alt/üst eşit pişirmiyor, hiç ısıtmıyor, sigorta attırıyor, ocak çakmağı ateşlemiyor, gaz hemen kesiliyor)*
  6. `/arizalar/klima-arizalari` *(soğutmuyor/ısıtmıyor, iç üniteden su damlıyor, kötü koku, dış ünite devreye girmiyor, hata kodu)*
  7. `/arizalar/kombi-arizalari` *(sıcak su dalgalanıyor/gelmiyor, petekler ısınmıyor, su basıncı sürekli düşüyor, ateşleme/arıza kodu)*
  8. `/arizalar/ticari-sogutma-arizalari` *(market/kasap dolabı derece tutmuyor, evaporatör buzlanması, kompresör termik atması, fan arızası)*

---

## M07.2. 10 Kapsamlı SEO Blog Yazısı (`/blog` + `/blog/{slug}` — 11 Sayfa)

### Alt-Alt Planlar
- **M07.2.1.** Arino `blog.html` & `blog-details.html` (sidebar: arama/kategoriler, son yazılar, hızlı servis kutusu, ilgili hizmet linkleri).
- **M07.2.2.** 10 Özgün Humanizer SEO Makalesi (`data/blog.php` — her biri 900–1300 kelime, H2/H3 hiyerarşisi, özet ipuçları, iç bağlantılar, `Article` + `FAQPage` JSON-LD):
  1. `buzdolabi-neden-sogutmaz-7-kontrol` — Buzdolabı Neden Soğutmaz? Servis Çağırmadan Önce Kontrol Etmeniz Gereken 7 Şey
  2. `camasir-makinesi-sikma-yapmiyor-su-bosaltmiyor` — Çamaşır Makinesi Sıkma Yapmıyor veya Su Boşaltmıyorsa Ne Yapılmalı?
  3. `bulasik-makinesi-neden-lekeli-kirli-yikar` — Bulaşık Makinesi Neden Lekeli ve Kirli Yıkar? Pratik Çözüm Rehberi
  4. `cayirova-gebze-darica-ozel-beyaz-esya-servisi-secimi` — Çayırova, Gebze ve Darıca'da Güvenilir Özel Beyaz Eşya Servisi Nasıl Seçilir?
  5. `derin-dondurucu-karlanma-buzlanma-onleme` — Derin Dondurucu Aşırı Karlanma ve Buzlanma Sorunu Nasıl Önlenir?
  6. `klima-bakimi-neden-yilda-bir-yapilmali` — Klima Bakımı Neden Yılda En Az Bir Kez Yapılmalı? Sağlık ve Enerji Tasarrufu Etkisi
  7. `kombi-bakimi-ne-zaman-yapilir-nelere-bakilir` — Kışa Hazırlık: Kombi Bakımı Ne Zaman Yapılır ve Nelere Bakılır?
  8. `ankastre-firin-alti-pisiriyor-ustu-pisirmiyor` — Ankastre Fırın Altı Pişiriyor Üstü Pişirmiyorsa Sorun Nedir?
  9. `ticari-sogutma-dolaplarinda-periyodik-bakim-rehberi` — Market, Kasap ve Kafe İşletmeleri İçin Ticari Soğutma Dolaplarında Bakım Rehberi
  10. `beyaz-esya-tamir-mi-yeni-cihaz-mi-tarafsiz-rehber` — Beyaz Eşya Tamir mi Edilmeli, Yenisi mi Alınmalı? 30 Yıllık Tecrübeyle Tarafsız Hesaplama

---

## M07.3. Humanizer (İnsan Yazısı) Kalite Standardı

### Alt-Alt Planlar
- **M07.3.1.** Ton: **Kurumsal ama sıcak** — abartısız, dürüst, sahadaki usta tecrübesini yansıtan anlaşılır Türkçe.
- **M07.3.2.** Yasaklı yapay zeka kalıpları ("günümüz modern dünyasında", "sonuç olarak özetlemek gerekirse", aşırı pazarlama jargonu) kesinlikle kullanılmaz.

---

## Modül TODO Listesi
- [ ] `data/faults.php` (8 kategori × 5–6 arıza) yazılması
- [ ] `views/pages/faults.php` ve `views/pages/fault-detail.php` oluşturulması
- [ ] `data/blog.php` (10 tam kapsamlı SEO makalesi) yazılması
- [ ] `views/pages/blog.php` ve `views/pages/blog-detail.php` oluşturulması
- [ ] Blog ve arıza sayfalarından hizmet/bölge sayfalarına doğal iç linkleme kontrolü
