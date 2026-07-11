<?php

declare(strict_types=1);

return [
    'name' => 'ASH & Partners',
    'tagline' => 'Law Firm · Est. 2018',
    'description' => 'ASH & Partners — Kantor Hukum Profesional di Medan sejak 2018.',
    'base_url' => '/law-cprofile',
    'default_lang' => 'id',
    'default_theme' => 'dark',
    'contact' => [
        'phone' => '061-80101499',
        'whatsapp' => '0813 6925 4795',
        'whatsapp_link' => 'https://wa.me/6281369254795',
        'email' => 'ahmad.sukri.hasibuan.sh@gmail.com',
        'address' => 'Gedung Forum Nine (Plaza CIMB Niaga) Lt. 9 Regus, Jl. Imam Bonjol No. 9, Medan 20112',
        'address_short' => 'Gedung Forum Nine, Jl. Imam Bonjol No.9, Medan',
        'hours' => 'Sen–Jum, 09:00–17:00 WIB',
        'website' => 'ashpartner.com',
    ],
    'routes' => [
        '' => 'home',
        'home' => 'home',
        'tentang' => 'about',
        'layanan' => 'services',
        'kompetensi' => 'competency',
        'tim' => 'team',
        'klien' => 'clients',
        'kontak' => 'contact',
        'honorarium' => 'fees',
    ],
];
