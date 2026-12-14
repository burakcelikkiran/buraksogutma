<?php
declare(strict_types=1);

class FormController
{
    public function submitServiceRequest(): void
    {
        header('Content-Type: application/json; charset=UTF-8');

        $csrf = $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
        if (!Security::verifyCsrf(is_string($csrf) ? $csrf : null)) {
            http_response_code(403);
            echo json_encode([
                'ok' => false,
                'message' => 'Oturum güvenlik doğrulaması başarısız. Lütfen sayfayı yenileyip tekrar deneyin.',
            ], JSON_UNESCAPED_UNICODE);
            return;
        }

        // Honeypot kontrolü
        $honeypot = trim((string) ($_POST['website_url'] ?? ''));
        if ($honeypot !== '') {
            http_response_code(400);
            echo json_encode([
                'ok' => false,
                'message' => 'Geçersiz form gönderimi.',
            ], JSON_UNESCAPED_UNICODE);
            return;
        }

        // Rate limit kontrolü
        if (!Security::checkRateLimit('service_form', 5, 600)) {
            http_response_code(429);
            echo json_encode([
                'ok' => false,
                'message' => 'Çok fazla istek gönderdiniz. Lütfen birkaç dakika bekleyin veya 0537 940 01 21 numarasından doğrudan arayın.',
            ], JSON_UNESCAPED_UNICODE);
            return;
        }

        // Cloudflare Turnstile doğrulaması
        $turnstileToken = $_POST['cf-turnstile-response'] ?? '';
        $turnstile = Turnstile::verify(is_string($turnstileToken) ? $turnstileToken : '', Security::clientIp());
        if (empty($turnstile['success'])) {
            http_response_code(422);
            echo json_encode([
                'ok' => false,
                'message' => $turnstile['message'] ?? 'Güvenlik doğrulaması başarısız.',
            ], JSON_UNESCAPED_UNICODE);
            return;
        }

        // Alanları temizle ve doğrula
        $name = Security::cleanText($_POST['name'] ?? '', 100);
        $phone = Security::cleanText($_POST['phone'] ?? '', 30);
        $region = Security::cleanText($_POST['region'] ?? '', 60);
        $device = Security::cleanText($_POST['device'] ?? '', 80);
        $brand = Security::cleanText($_POST['brand'] ?? 'Belirtilmedi', 60);
        $message = Security::cleanText($_POST['message'] ?? '', 800);
        $kvkk = !empty($_POST['kvkk_consent']);

        $phoneDigits = preg_replace('/\D+/', '', $phone) ?? '';

        if (mb_strlen($name, 'UTF-8') < 2) {
            http_response_code(422);
            echo json_encode(['ok' => false, 'message' => 'Lütfen adınızı ve soyadınızı girin.'], JSON_UNESCAPED_UNICODE);
            return;
        }
        if (strlen($phoneDigits) < 10 || strlen($phoneDigits) > 13) {
            http_response_code(422);
            echo json_encode(['ok' => false, 'message' => 'Lütfen geçerli bir telefon numarası girin (ör. 05XX XXX XX XX).'], JSON_UNESCAPED_UNICODE);
            return;
        }
        if ($region === '' || $device === '') {
            http_response_code(422);
            echo json_encode(['ok' => false, 'message' => 'Lütfen hizmet bölgesi ve cihaz türünü seçin.'], JSON_UNESCAPED_UNICODE);
            return;
        }
        if (!$kvkk) {
            http_response_code(422);
            echo json_encode(['ok' => false, 'message' => 'Devam edebilmek için KVKK Aydınlatma Metni onayını işaretlemeniz gerekir.'], JSON_UNESCAPED_UNICODE);
            return;
        }

        $lead = [
            'id' => bin2hex(random_bytes(8)),
            'created_at' => date('c'),
            'name' => $name,
            'phone' => $phone,
            'region' => $region,
            'device' => $device,
            'brand' => $brand !== '' ? $brand : 'Belirtilmedi',
            'message' => $message !== '' ? $message : 'Arıza bilgisi görüşmede paylaşılacak.',
            'ip' => Security::clientIp(),
        ];

        Mailer::saveLead($lead);
        Mailer::sendLeadNotification($lead);

        $waText = "Merhaba Burak Soğutma, web sitenizden servis talebi oluşturdum.\n"
            . "Ad Soyad: {$lead['name']}\n"
            . "Bölge: {$lead['region']}\n"
            . "Cihaz: {$lead['device']} ({$lead['brand']})\n"
            . "Arıza: {$lead['message']}";

        echo json_encode([
            'ok' => true,
            'message' => 'Servis talebiniz alındı! Ekibimiz çalışma saatleri içinde en kısa sürede sizi arayacaktır.',
            'whatsapp_url' => wa_link($waText),
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }
}
