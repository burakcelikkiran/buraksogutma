<?php
declare(strict_types=1);

if (!defined('BASE_PATH')) {
    http_response_code(403);
    exit('Forbidden');
}

$config = [
    'site_name' => 'Burak Soğutma Özel Servis',
    'short_name' => 'Burak Soğutma',
    'tagline' => "1996'dan Beri Yerinde Beyaz Eşya ve Soğutma Teknik Servisi",
    'founded_year' => 1996,
    'experience_years' => (int) date('Y') - 1996,
    'domain' => 'buraksogutma.com',
    'production_url' => 'https://buraksogutma.com',
    'locale' => 'tr_TR',
    'lang' => 'tr',
    'asset_version' => '1.0.4',

    // Şahıs Şirketi Yasal Künye (Canlıya alırken VKN/Veri Sorumlusu adı isteğe göre güncellenebilir)
    'legal' => [
        'entity_type' => 'Şahıs Şirketi',
        'trade_name' => 'Burak Soğutma Özel Servis (Şahıs İşletmesi)',
        'data_controller' => 'Burak Soğutma Özel Servis — Veri Sorumlusu',
        'kvkk_email' => 'info@buraksogutma.com',
        'independent_notice' => 'Burak Soğutma, bu web sitesinde adı geçen markaların yetkili servisi değildir. 1996 yılından bu yana garanti dışı beyaz eşya, klima, kombi ve ticari soğutma cihazları için bağımsız özel teknik servis olarak hizmet vermektedir. Marka adları yalnızca servis kapsamındaki cihazları tanımlamak amacıyla kullanılmaktadır.',
    ],

    // İletişim & Adres
    'contact' => [
        'phone_display' => '0537 940 01 21',
        'phone_raw' => '+905379400121',
        'whatsapp_number' => '905379400121',
        'email' => 'info@buraksogutma.com',
        'address_full' => 'Fatih Caddesi, Yeni Mah., 5105. Sk. No:80, 41400 Çayırova/Kocaeli',
        'street_address' => 'Fatih Caddesi, Yeni Mah., 5105. Sk. No:80',
        'district' => 'Çayırova',
        'city' => 'Kocaeli',
        'postal_code' => '41400',
        'country' => 'TR',
        'lat' => 40.8234487,
        'lng' => 29.3716767,
        'maps_embed_url' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3019.2055434199488!2d29.371676700000002!3d40.8234487!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14cadf1d86df9473%3A0x8eac26041597d9a9!2sBurak%20So%C4%9Futma%20%C3%96zel%20Servis!5e0!3m2!1str!2str!4v1797244455364!5m2!1str!2str',
        'maps_profile_url' => 'https://www.google.com/maps/place/Burak+So%C4%9Futma+%C3%96zel+Servis/@40.8234487,29.3716767,17z/data=!4m8!3m7!1s0x14cadf1d86df9473:0x8eac26041597d9a9!8m2!3d40.8234487!4d29.3716767!9m1!1b1!16s%2Fg%2F11c4nyy1tf?entry=ttu',
    ],

    // Çalışma Saatleri
    'hours' => [
        ['day' => 'Pazartesi', 'hours' => '09:00–18:00', 'open' => true],
        ['day' => 'Salı',      'hours' => '09:00–18:00', 'open' => true],
        ['day' => 'Çarşamba',  'hours' => '09:00–18:00', 'open' => true],
        ['day' => 'Perşembe',  'hours' => '09:00–18:00', 'open' => true],
        ['day' => 'Cuma',      'hours' => '09:00–18:00', 'open' => true],
        ['day' => 'Cumartesi', 'hours' => '09:00–18:00', 'open' => true],
        ['day' => 'Pazar',     'hours' => 'Kapalı',      'open' => false],
    ],
    'hours_short' => 'Pzt–Cmt 09:00–18:00 · Pazar Kapalı (WhatsApp ön randevu açık)',

    // Fiyat & Ödeme Politikası
    'pricing' => [
        'starting_fee_tl' => 750,
        'starting_fee_display' => '750 TL',
        'payment_methods' => ['Nakit', 'Havale / EFT'],
        'payment_summary' => 'Yerinde Nakit veya Havale / EFT',
        'warranty_note' => 'Tüm onarımlarda işin niteliğine göre işçilik garantisi sunulur; garanti süresi içinde aynı arızanın tekrarında ücretsiz müdahale yapılır.',
    ],

    // Sosyal Medya (Hesap adresleri kesinleştiğinde güncellenebilir)
    'social' => [
        'instagram' => 'https://www.instagram.com/buraksogutma/',
        'facebook' => 'https://www.facebook.com/buraksogutma/',
    ],

    // Cloudflare Turnstile (Canlıya alırken Cloudflare Dashboard'dan alınan gerçek anahtarlarla değiştirin)
    // Varsayılan değerler Cloudflare'in resmi "Always Passes" test anahtarlarıdır (yalnızca yerel test için).
    'turnstile' => [
        'enabled' => true,
        'site_key' => '1x00000000000000000000AA',
        'secret_key' => '1x0000000000000000000000000000000AA',
    ],

    // Hostinger SMTP E-posta Ayarları (Canlıda doldurulur; boş bırakılırsa leads.jsonl + PHP mail fallback kullanılır)
    'mail' => [
        'to_email' => 'info@buraksogutma.com',
        'from_email' => 'info@buraksogutma.com',
        'from_name' => 'Burak Soğutma Web Formu',
        'smtp_enabled' => false,
        'smtp_host' => 'smtp.hostinger.com',
        'smtp_port' => 465,
        'smtp_secure' => 'ssl',
        'smtp_user' => 'info@buraksogutma.com',
        'smtp_pass' => '',
    ],

    // Google Search Console, GA4, GTM, Google Ads (Yayından sonra tek satırda aktif edilir)
    'integrations' => [
        'google_site_verification' => '', // Örn: 'abc123...'
        'ga4_measurement_id' => '',       // Örn: 'G-XXXXXXXXXX' (yalnızca Analitik çerez onayıyla yüklenir)
        'gtm_container_id' => '',         // Örn: 'GTM-XXXXXXX'
        'google_ads_id' => '',            // Örn: 'AW-XXXXXXXXX' (yalnızca Pazarlama çerez onayıyla yüklenir)
    ],
];

// Canlı sunucu gizli ayarları (Turnstile secret, SMTP şifresi vb.) Git'e eklenmeyen config/local.php üzerinden ezilebilir
if (is_file(__DIR__ . '/local.php')) {
    $local = require __DIR__ . '/local.php';
    if (is_array($local)) {
        $config = array_replace_recursive($config, $local);
    }
}

return $config;
