<?php
declare(strict_types=1);

$addr = site_config('contact.address_full');
$phone = site_config('contact.phone_display');
$email = site_config('legal.kvkk_email');
$trade = site_config('legal.trade_name');

return [
    [
        'slug' => 'kvkk-aydinlatma-metni',
        'title' => 'KVKK Aydınlatma Metni',
        'updated_at' => '14 Aralık 2026',
        'meta_title' => 'KVKK Aydınlatma Metni | Burak Soğutma Özel Servis',
        'meta_description' => '6698 sayılı Kişisel Verilerin Korunması Kanunu kapsamında Burak Soğutma Özel Servis (Şahıs İşletmesi) KVKK Aydınlatma Metni.',
        'sections' => [
            [
                'h2' => '1. Veri Sorumlusunun Kimliği',
                'paragraphs' => [
                    "6698 sayılı Kişisel Verilerin Korunması Kanunu (\"KVKK\") uyarınca, kişisel verileriniz veri sorumlusu sıfatıyla {$trade} (\"Burak Soğutma\") tarafından aşağıda açıklanan kapsamda hukuka ve dürüstlük kurallarına uygun olarak işlenmektedir.",
                    "Adres: {$addr} · Telefon: {$phone} · E-posta: {$email}",
                ],
            ],
            [
                'h2' => '2. İşlenen Kişisel Verileriniz',
                'paragraphs' => [
                    'Web sitemizde yer alan servis talep formları, telefon görüşmeleri, WhatsApp iletişim hattı ve saha teknik servis süreçleri aracılığıyla aşağıdaki kişisel verileriniz işlenebilmektedir:',
                ],
                'bullets' => [
                    'Kimlik Bilgileri: Ad, soyad.',
                    'İletişim Bilgileri: Telefon numarası, e-posta adresi (paylaşılması halinde), servis verilecek açık adres/bölge bilgisi.',
                    'Servis ve İşlem Bilgileri: Cihaz türü, marka, arıza açıklaması, randevu tarihi ve onarım geçmişi.',
                    'İşlem Güvenliği Bilgileri: Form gönderim zamanı, IP adresi, spam koruma (Cloudflare Turnstile) doğrulama kayıtları ve çerez tercih kayıtları.',
                ],
            ],
            [
                'h2' => '3. Kişisel Verilerin İşlenme Amaçları ve Hukuki Sebepleri',
                'paragraphs' => [
                    'Kişisel verileriniz KVKK\'nın 5. maddesinde belirtilen "bir sözleşmenin kurulması veya ifasıyla doğrudan doğruya ilgili olması", "veri sorumlusunun hukuki yükümlülüğünü yerine getirebilmesi" ve "ilgili kişinin temel hak ve özgürlüklerine zarar vermemek kaydıyla veri sorumlusunun meşru menfaatleri" hukuki sebeplerine dayanarak işlenir:',
                ],
                'bullets' => [
                    'Yerinde beyaz eşya, klima, kombi ve ticari soğutma servis randevularının planlanması ve gerçekleştirilmesi,',
                    'Arıza tespiti, fiyat bilgilendirmesi, işçilik garantisi takibi ve müşteri memnuniyeti iletişiminin sağlanması,',
                    'Web sitesi form güvenliğinin sağlanması, yetkisiz ve otomatik spam gönderimlerinin önlenmesi,',
                    'Vergi, ticaret ve tüketici mevzuatı kapsamındaki yasal saklama ve belgeleme yükümlülüklerinin yerine getirilmesi.',
                ],
            ],
            [
                'h2' => '4. Kişisel Verilerin Aktarılması',
                'paragraphs' => [
                    'Kişisel verileriniz üçüncü kişilere satılmaz veya izniniz olmaksızın pazarlama amacıyla paylaşılmaz. Verileriniz yalnızca hizmetin ifası ve yasal zorunluluklar çerçevesinde yetkili kamu kurum ve kuruluşlarına, e-posta/barındırma altyapı sağlayıcılarına (Hostinger) ve form güvenliği için Cloudflare Turnstile doğrulama servisine gerekli ölçüde aktarılabilir.',
                ],
            ],
            [
                'h2' => '5. Saklama Süresi',
                'paragraphs' => [
                    'Kişisel verileriniz, ilgili servis ilişkisinin, işçilik garantisi takibinin ve Türk Ticaret Kanunu / Vergi Usul Kanunu kapsamındaki zamanaşımı sürelerinin gerektirdiği süre boyunca saklanır; sürenin bitiminde güvenli biçimde silinir veya anonim hale getirilir.',
                ],
            ],
            [
                'h2' => '6. KVKK 11. Madde Kapsamındaki Haklarınız',
                'paragraphs' => [
                    'KVKK\'nın 11. maddesi uyarınca veri sorumlusu olarak işletmemize başvurarak kişisel verilerinizin işlenip işlenmediğini öğrenme, işlenmişse bilgi talep etme, işlenme amacını öğrenme, eksik veya yanlış işlenmişse düzeltilmesini isteme, silinmesini veya yok edilmesini talep etme ve zarara uğramanız halinde giderilmesini isteme haklarına sahipsiniz.',
                    "Taleplerinizi kimliğinizi doğrulayacak bilgilerle birlikte {$email} e-posta adresine veya {$addr} adresine yazılı olarak iletebilirsiniz. Başvurularınız en geç 30 gün içinde ücretsiz olarak yanıtlanır.",
                ],
            ],
        ],
    ],
    [
        'slug' => 'gizlilik-politikasi',
        'title' => 'Gizlilik Politikası',
        'updated_at' => '14 Aralık 2026',
        'meta_title' => 'Gizlilik Politikası | Burak Soğutma Özel Servis',
        'meta_description' => 'buraksogutma.com web sitesi ziyaretçi gizliliği, iletişim formu verileri, Cloudflare Turnstile ve üçüncü taraf hizmet bilgilendirmesi.',
        'sections' => [
            [
                'h2' => '1. Genel İlkelerimiz',
                'paragraphs' => [
                    "{$trade} olarak buraksogutma.com ziyaretçilerinin ve müşterilerimizin gizliliğine önem veriyoruz. Bu politika, web sitemizi ziyaret ettiğinizde veya bizimle iletişime geçtiğinizde paylaştığınız bilgilerin nasıl korunduğunu açıklar.",
                ],
            ],
            [
                'h2' => '2. Toplanan Bilgiler ve Kullanım Amacı',
                'paragraphs' => [
                    'Web sitemizde herhangi bir üyelik sistemi veya çevrimiçi kredi kartı tahsilatı bulunmamaktadır. Yalnızca kendi isteğinizle servis talep formunu doldurduğunuzda, telefonla aradığınızda veya WhatsApp üzerinden yazdığınızda paylaştığınız ad, telefon, bölge, cihaz ve arıza bilgilerini size teknik destek sunabilmek için kullanırız.',
                ],
            ],
            [
                'h2' => '3. Güvenlik Önlemleri',
                'paragraphs' => [
                    'Web sitemiz HTTPS (SSL/TLS) şifrelemesi ile korunmaktadır. Servis talep formlarında CSRF oturum koruması, hız sınırlama (rate-limiting) ve Cloudflare Turnstile bot koruması uygulanır. Form kayıtları doğrudan dış erişime kapalı sunucu dizininde tutulur.',
                ],
            ],
            [
                'h2' => '4. Üçüncü Taraf Hizmetler ve Bağlantılar',
                'paragraphs' => [
                    'Sitemizde işletme konumumuzu göstermek amacıyla Google Haritalar (Google Maps) gömülü haritası, bot koruması için Cloudflare Turnstile ve hızlı mesajlaşma için WhatsApp yönlendirme bağlantıları yer alır. Analitik (GA4) veya pazarlama araçları ise yalnızca çerez tercihlerinizde açıkça onay vermeniz halinde devreye girer.',
                ],
            ],
            [
                'h2' => '5. İletişim',
                'paragraphs' => [
                    "Gizlilik politikamızla ilgili her türlü soru için {$email} adresinden veya {$phone} numarasından bizimle iletişime geçebilirsiniz.",
                ],
            ],
        ],
    ],
    [
        'slug' => 'kullanim-kosullari',
        'title' => 'Kullanım Koşulları',
        'updated_at' => '14 Aralık 2026',
        'meta_title' => 'Kullanım Koşulları & Özel Servis Beyanı | Burak Soğutma',
        'meta_description' => 'buraksogutma.com kullanım koşulları, bağımsız özel teknik servis yasal beyanı, 750 TL servis başlangıç bedeli ve ödeme esasları.',
        'sections' => [
            [
                'h2' => '1. Bağımsız Özel Teknik Servis Beyanı',
                'paragraphs' => [
                    "{$trade}, 1996 yılından bu yana faaliyet gösteren bağımsız bir özel teknik servistir. Web sitemizde adı geçen Bosch, Siemens, Arçelik, Beko, Vestel, Samsung, LG, Electrolux, Whirlpool, Indesit, Hotpoint, Grundig, Profilo, Zanussi, AEG, Candy, Hoover, Liebherr, Miele, Altus veya diğer hiçbir markanın yetkili servisi değildir.",
                    'Site genelinde yer alan marka isimleri yalnızca bakım ve onarım desteği sunulan garanti dışı cihazları tanımlamak amacıyla bilgilendirme niteliğinde kullanılmaktadır; ilgili tüm marka ve logoların hakları kendi tescil sahiplerine aittir.',
                ],
            ],
            [
                'h2' => '2. Hizmet Kapsamı, Ücretlendirme ve Ödeme Koşulları',
                'paragraphs' => [
                    'Web sitemizde yer alan arıza rehberleri ve blog yazıları genel bilgilendirme amaçlıdır. Kesin teknik teşhis, yalnızca cihazın yerinde incelenmesi ve ölçülmesiyle yapılır.',
                ],
                'bullets' => [
                    'Yerinde servis başlangıç bedeli 750 TL olarak uygulanır.',
                    'Arıza tespiti sonrasında yapılacak işlem, parça tercihi (orijinal veya ön bilgilendirmeli kaliteli muadil) ve toplam bedel müşteriye açıkça sunulur; müşteri onayı alınmadan onarım yapılmaz.',
                    'Ödemeler işlem tamamlandığında yerinde Nakit veya Havale/EFT yöntemiyle gerçekleştirilir.',
                    'İşçilik garantisi yapılan işlemin niteliğine göre belirlenir ve garanti süresi içinde aynı arızanın tekrarında ücretsiz müdahale yapılır.',
                ],
            ],
            [
                'h2' => '3. Güvenlik ve Sorumluluk Sınırı',
                'paragraphs' => [
                    'Arıza rehberlerimizde yer alan ön kontroller yalnızca kullanıcının güvenli biçimde yapabileceği basit gözlemlerle sınırlıdır (priz, sigorta, su vanası kontrolü gibi). Elektrik, gaz ve soğutucu akışkan devrelerine yetkisiz müdahalelerden doğabilecek zararlardan işletmemiz sorumlu tutulamaz.',
                ],
            ],
            [
                'h2' => '4. Fikri Mülkiyet Hakları',
                'paragraphs' => [
                    'buraksogutma.com üzerinde yer alan tüm özgün metinler, rehberler, blog yazıları, görseller ve düzenlemeler Burak Soğutma Özel Servis\'e aittir. İzinsiz kopyalanması veya ticari amaçla çoğaltılması yasaktır.',
                ],
            ],
        ],
    ],
    [
        'slug' => 'cerez-politikasi',
        'title' => 'Çerez Politikası ve Yönetimi',
        'updated_at' => '14 Aralık 2026',
        'meta_title' => 'Çerez Politikası ve Çerez Yönetimi | Burak Soğutma Özel Servis',
        'meta_description' => 'buraksogutma.com Zorunlu, Analitik ve Pazarlama çerezleri hakkında bilgilendirme ve KVKK uyumlu çerez tercih yönetimi.',
        'sections' => [
            [
                'h2' => '1. Çerez (Cookie) Nedir?',
                'paragraphs' => [
                    'Çerezler, bir web sitesini ziyaret ettiğinizde tarayıcınız aracılığıyla cihazınıza kaydedilen küçük metin dosyalarıdır. Sitenin güvenli çalışması, form güvenliği ve (yalnızca onay vermeniz halinde) ziyaretçi istatistiklerinin ölçülmesi amacıyla kullanılır.',
                ],
            ],
            [
                'h2' => '2. Sitemizde Kullanılan Çerez Kategorileri',
                'paragraphs' => [
                    'buraksogutma.com üzerinde çerezler 3 net kategoriye ayrılmıştır. Zorunlu çerezler dışındaki Analitik ve Pazarlama çerezleri sizin açık onayınız olmadan kesinlikle tarayıcınıza yüklenmez:',
                ],
                'table' => [
                    'headers' => ['Kategori', 'Çerez / Araç', 'Amaç', 'Durum'],
                    'rows' => [
                        ['Zorunlu', 'PHPSESSID', 'Oturum ve CSRF form güvenliği', 'Her Zaman Aktif'],
                        ['Zorunlu', 'burak_cookie_consent', 'Çerez tercihlerinizin 180 gün hatırlanması', 'Her Zaman Aktif'],
                        ['Zorunlu', 'Cloudflare Turnstile', 'Formlarda otomatik spam ve bot koruması', 'Her Zaman Aktif'],
                        ['Analitik', 'Google Analytics 4 (GA4)', 'Anonimleştirilmiş trafik ve sayfa performansı ölçümü', 'Açık Onayınıza Bağlı'],
                        ['Pazarlama', 'Google Ads Dönüşüm', 'Reklam kampanyalarının etkinlik ölçümü', 'Açık Onayınıza Bağlı'],
                    ],
                ],
            ],
            [
                'h2' => '3. Çerez Tercihlerinizi Nasıl Değiştirebilirsiniz?',
                'paragraphs' => [
                    'İlk ziyaretinizde açılan çerez yönetim çubuğundan, her sayfanın alt kısmındaki "Çerez Tercihleri" bağlantısından veya aşağıdaki düğmeden Analitik ve Pazarlama çerezlerini dilediğiniz zaman açıp kapatabilirsiniz. Ayrıca tarayıcı ayarlarınız üzerinden kayıtlı çerezleri tamamen silebilirsiniz.',
                ],
            ],
        ],
    ],
];
