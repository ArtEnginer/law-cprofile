<?php

declare(strict_types=1);

$host = $_SERVER['HTTP_HOST'] ?? '';
$isLocal = $host === 'localhost'
    || str_starts_with($host, '127.0.0.1')
    || str_starts_with($host, 'localhost:');

return [
    /*
     * Driver: 'mail' = PHP mail() (hosting live)
     *         'log'  = simpan ke storage/logs (uji lokal XAMPP)
     * Otomatis 'log' di localhost, 'mail' di server live.
     */
    'driver' => $isLocal ? 'log' : 'mail',

    'to' => 'ahmad.sukri.hasibuan.sh@gmail.com',
    'from_email' => 'noreply@ash-partners.com',
    'from_name' => 'ASH & Partners Website',

    'subject_prefix' => '[Konsultasi Website]',
    'log_path' => ROOT_PATH . '/storage/logs/contact',
];
