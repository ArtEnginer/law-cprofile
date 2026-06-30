<?php

declare(strict_types=1);

/**
 * Konfigurasi database — aktifkan saat backend siap.
 * Saat ini aplikasi menggunakan data statis dari folder /data.
 */
return [
    'enabled' => false,
    'driver' => 'mysql',
    'host' => '127.0.0.1',
    'port' => 3306,
    'database' => 'ash_partners',
    'username' => 'root',
    'password' => '',
    'charset' => 'utf8mb4',
];
