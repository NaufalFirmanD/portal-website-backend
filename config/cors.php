<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Cross-Origin Resource Sharing (CORS) Configuration
    |--------------------------------------------------------------------------
    |
    | Di sini Anda dapat mengonfigurasi pengaturan untuk cross-origin resource sharing
    | atau "CORS". Ini menentukan operasi lintas-asal apa yang dapat dieksekusi
    | di browser web. Anda bebas menyesuaikan pengaturan ini sesuai kebutuhan.
    |
    | Untuk mempelajari lebih lanjut: https://developer.mozilla.org/en-US/docs/Web/HTTP/CORS
    |
    */

    'paths' => ['api/*', 'sanctum/csrf-cookie'],

    'allowed_methods' => ['*'],

    /**
     * ✅ REKOMENDASI UTAMA ADA DI SINI.
     * Menggunakan variabel env('FRONTEND_URL') membuat konfigurasi ini aman dan fleksibel.
     * URL yang diizinkan akan dibaca dari file .env Anda, sehingga berbeda antara
     * server development (lokal) dan server produksi (online).
     * Nilai 'http://localhost:3000' adalah fallback/default jika FRONTEND_URL tidak ada di .env.
     */
    'allowed_origins' => [env('FRONTEND_URL', 'http://localhost:3000')],

    'allowed_origins_patterns' => [],

    'allowed_headers' => ['*'],

    'exposed_headers' => [],

    'max_age' => 0,

    /**
     * ✅ Penting untuk API yang membutuhkan login/otentikasi.
     * Atur ke `true` jika frontend Anda perlu mengirim cookie atau header otorisasi
     * (misalnya saat menggunakan Laravel Sanctum, JWT, dll.).
     * Saat ini `true`, 'allowed_origins' TIDAK BISA diisi '*'.
     */
    'supports_credentials' => true,

];
