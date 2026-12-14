<?php
declare(strict_types=1);

class Mailer
{
    public static function saveLead(array $lead): bool
    {
        $dir = BASE_PATH . '/storage';
        if (!is_dir($dir)) {
            @mkdir($dir, 0750, true);
        }
        $file = $dir . '/leads.jsonl';
        $line = json_encode($lead, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . PHP_EOL;
        return file_put_contents($file, $line, FILE_APPEND | LOCK_EX) !== false;
    }

    public static function sendLeadNotification(array $lead): bool
    {
        $to = (string) site_config('mail.to_email', 'info@buraksogutma.com');
        $from = (string) site_config('mail.from_email', 'info@buraksogutma.com');
        $fromName = (string) site_config('mail.from_name', 'Burak Soğutma Web Formu');

        $subject = 'Yeni Servis Talebi: ' . $lead['device'] . ' — ' . $lead['region'] . ' (' . $lead['name'] . ')';
        $body = "Yeni Web Servis Talebi (buraksogutma.com)\n"
            . "========================================\n"
            . "Tarih: {$lead['created_at']}\n"
            . "Ad Soyad: {$lead['name']}\n"
            . "Telefon: {$lead['phone']}\n"
            . "Bölge: {$lead['region']}\n"
            . "Cihaz: {$lead['device']}\n"
            . "Marka: {$lead['brand']}\n"
            . "Arıza Özeti: {$lead['message']}\n"
            . "IP: {$lead['ip']}\n";

        if (is_local_env() && !site_config('mail.smtp_enabled', false)) {
            return true;
        }

        if (site_config('mail.smtp_enabled', false) && (string) site_config('mail.smtp_pass', '') !== '') {
            return self::sendSmtp($to, $from, $fromName, $subject, $body);
        }

        $headers = [
            'MIME-Version: 1.0',
            'Content-Type: text/plain; charset=UTF-8',
            'From: =?UTF-8?B?' . base64_encode($fromName) . '?= <' . $from . '>',
            'Reply-To: ' . $from,
        ];
        return @mail($to, '=?UTF-8?B?' . base64_encode($subject) . '?=', $body, implode("\r\n", $headers));
    }

    private static function sendSmtp(string $to, string $from, string $fromName, string $subject, string $body): bool
    {
        $host = (string) site_config('mail.smtp_host', 'smtp.hostinger.com');
        $port = (int) site_config('mail.smtp_port', 465);
        $secure = (string) site_config('mail.smtp_secure', 'ssl');
        $user = (string) site_config('mail.smtp_user', '');
        $pass = (string) site_config('mail.smtp_pass', '');

        $remote = ($secure === 'ssl' ? 'ssl://' : '') . $host . ':' . $port;
        $fp = @stream_socket_client($remote, $errno, $errstr, 10);
        if (!$fp) {
            @file_put_contents(BASE_PATH . '/storage/logs/mail.log', date('c') . " SMTP connect error: $errstr\n", FILE_APPEND);
            return false;
        }

        $read = static fn(): string => (string) fgets($fp, 515);
        $cmd = static function (string $line) use ($fp, $read): string {
            fwrite($fp, $line . "\r\n");
            return $read();
        };

        $read();
        $cmd('EHLO buraksogutma.com');
        $cmd('AUTH LOGIN');
        $cmd(base64_encode($user));
        $cmd(base64_encode($pass));
        $cmd('MAIL FROM:<' . $from . '>');
        $cmd('RCPT TO:<' . $to . '>');
        $cmd('DATA');

        $headers = "From: =?UTF-8?B?" . base64_encode($fromName) . "?= <{$from}>\r\n"
            . "To: <{$to}>\r\n"
            . "Subject: =?UTF-8?B?" . base64_encode($subject) . "?=\r\n"
            . "MIME-Version: 1.0\r\n"
            . "Content-Type: text/plain; charset=UTF-8\r\n\r\n";

        fwrite($fp, $headers . str_replace("\n.", "\n..", $body) . "\r\n.\r\n");
        $resp = $read();
        $cmd('QUIT');
        fclose($fp);

        return str_starts_with($resp, '250');
    }
}
