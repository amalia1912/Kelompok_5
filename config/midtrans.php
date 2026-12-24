<?php

return [
    // Ambil dari Midtrans Dashboard > Settings > Access Keys (pilih environment Sandbox dulu).
    'server_key' => env('MIDTRANS_SERVER_KEY'),
    'client_key' => env('MIDTRANS_CLIENT_KEY'),
    'is_production' => (bool) env('MIDTRANS_IS_PRODUCTION', false),

    // Kosong = tampilkan semua metode yang aktif di akun Midtrans.
    // Contoh hanya DANA: MIDTRANS_ENABLED_PAYMENTS=dana
    'enabled_payments' => array_values(array_filter(array_map('trim', explode(',', (string) env('MIDTRANS_ENABLED_PAYMENTS', ''))))),

    'premium_price' => 12000,
];
