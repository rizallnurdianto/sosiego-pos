<?php

// Pengaturan khusus aplikasi Sosiego. Nilai rahasia dibaca dari .env.
return [

    'kasir' => [
        'pin' => (string) env('KASIR_PIN', '1234'),
        'session_hours' => (int) env('KASIR_SESSION_HOURS', 12),
    ],

    // Ganti gambar QRIS: taruh file (mis. qris.png) di folder public/ lalu ubah nilai ini.
    'qris_image' => 'QRIS-SosiegoMinuman.jpeg',
];
