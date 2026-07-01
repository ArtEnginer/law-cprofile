<?php

declare(strict_types=1);

namespace App\Services;

final class ContactMailer
{
    /**
     * @param array{name:string,email:string,topic:string,message:string} $data
     */
    public function send(array $data): bool
    {
        $emailSent = $this->sendViaConfiguredMail($data);
        $whatsappSent = $this->sendViaWhatsApp($data);

        return $emailSent || $whatsappSent;
    }

    /**
     * @param array{name:string,email:string,topic:string,message:string} $data
     */
    private function sendViaConfiguredMail(array $data): bool
    {
        $driver = (string) config('mail.driver', 'mail');

        if ($driver === 'log') {
            return $this->sendViaLog($data);
        }

        return $this->sendViaMail($data);
    }

    /**
     * @param array{name:string,email:string,topic:string,message:string} $data
     */
    private function sendViaMail(array $data): bool
    {
        $to = (string) config('mail.to', config('contact.email'));
        $fromEmail = (string) config('mail.from_email', 'noreply@localhost');
        $fromName = (string) config('mail.from_name', config('name'));
        $prefix = (string) config('mail.subject_prefix', '[Website]');

        $subject = $prefix . ' ' . $data['topic'] . ' — ' . $data['name'];
        $body = $this->buildBody($data);
        $encodedSubject = '=?UTF-8?B?' . base64_encode($subject) . '?=';

        $headers = [
            'MIME-Version: 1.0',
            'Content-Type: text/plain; charset=UTF-8',
            'Content-Transfer-Encoding: 8bit',
            'From: ' . $this->encodeAddress($fromName, $fromEmail),
            'Reply-To: ' . $this->encodeAddress($data['name'], $data['email']),
            'X-Mailer: PHP/' . PHP_VERSION,
        ];

        return @mail($to, $encodedSubject, $body, implode("\r\n", $headers));
    }

    /**
     * @param array{name:string,email:string,topic:string,message:string} $data
     */
    private function sendViaLog(array $data): bool
    {
        $dir = (string) config('mail.log_path', ROOT_PATH . '/storage/logs/contact');

        if (!is_dir($dir) && !mkdir($dir, 0755, true) && !is_dir($dir)) {
            return false;
        }

        $filename = $dir . '/contact_' . date('Y-m-d_H-i-s') . '_' . bin2hex(random_bytes(4)) . '.txt';
        $content = $this->buildBody($data) . "\n\n---\nSent at: " . date('Y-m-d H:i:s');

        return file_put_contents($filename, $content) !== false;
    }

    /**
     * @param array{name:string,email:string,topic:string,message:string} $data
     */
    private function sendViaWhatsApp(array $data): bool
    {
        $enabled = filter_var(config('mail.whatsapp.enabled', false), FILTER_VALIDATE_BOOL);

        if (!$enabled) {
            return false;
        }

        $endpoint = trim((string) config('mail.whatsapp.endpoint', ''));
        $recipient = trim((string) config('mail.whatsapp.recipient', ''));
        $apiKey = trim((string) config('mail.whatsapp.api_key', ''));

        if ($endpoint === '' || $recipient === '') {
            return false;
        }

        $payload = [
            'recipient' => $recipient,
            'sender_name' => (string) config('mail.whatsapp.sender_name', config('name')),
            'message' => $this->buildWhatsAppMessage($data),
            'contact' => [
                'name' => $data['name'],
                'email' => $data['email'],
                'topic' => $data['topic'],
            ],
        ];

        $headers = [
            'Content-Type: application/json',
        ];

        if ($apiKey !== '') {
            $headers[] = 'Authorization: Bearer ' . $apiKey;
        }

        return $this->postJson($endpoint, $payload, $headers);
    }

    /**
     * @param array{name:string,email:string,topic:string,message:string} $data
     */
    private function buildBody(array $data): string
    {
        $lines = [
            'Pesan baru dari formulir kontak website',
            str_repeat('=', 42),
            '',
            'Nama    : ' . $data['name'],
            'Email   : ' . $data['email'],
            'Topik   : ' . $data['topic'],
            '',
            'Pesan:',
            $data['message'],
            '',
            str_repeat('-', 42),
            'Dikirim dari: ' . ($_SERVER['HTTP_HOST'] ?? 'localhost') . ($_SERVER['REQUEST_URI'] ?? ''),
            'IP          : ' . ($_SERVER['REMOTE_ADDR'] ?? '-'),
            'Waktu       : ' . date('d M Y, H:i:s'),
        ];

        return implode("\n", $lines);
    }

    /**
     * @param array{name:string,email:string,topic:string,message:string} $data
     */
    private function buildWhatsAppMessage(array $data): string
    {
        $lines = [
            'Pesan baru dari formulir kontak website',
            'Nama: ' . $data['name'],
            'Email: ' . $data['email'],
            'Topik: ' . $data['topic'],
            '',
            'Pesan:',
            $data['message'],
        ];

        return implode("\n", $lines);
    }

    /**
     * @param array<string, mixed> $payload
     * @param array<int, string> $headers
     */
    private function postJson(string $endpoint, array $payload, array $headers = []): bool
    {
        $body = json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        if ($body === false) {
            return false;
        }

        $context = stream_context_create([
            'http' => [
                'method' => 'POST',
                'header' => implode("\r\n", $headers),
                'content' => $body,
                'timeout' => 10,
                'ignore_errors' => true,
            ],
        ]);

        $result = @file_get_contents($endpoint, false, $context);

        return $result !== false;
    }

    private function encodeAddress(string $name, string $email): string
    {
        $safeName = str_replace(['"', '\\'], '', $name);
        $safeEmail = filter_var($email, FILTER_SANITIZE_EMAIL);

        if ($safeName === '') {
            return $safeEmail;
        }

        return '=?UTF-8?B?' . base64_encode($safeName) . '?= <' . $safeEmail . '>';
    }
}
