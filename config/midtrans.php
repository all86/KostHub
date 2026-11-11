<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Midtrans Payment Gateway Configuration
    |--------------------------------------------------------------------------
    |
    | Digunakan untuk integrasi Midtrans Snap API (QRIS, Bank Virtual Account,
    | E-Wallet GoPay/ShopeePay, Kartu Kredit, Minimarket).
    | Jika SERVER_KEY belum diisi, KosHub otomatis menyediakan Interactive Simulator.
    |
    */
    'merchant_id' => env('MIDTRANS_MERCHANT_ID', ''),
    'client_key' => env('MIDTRANS_CLIENT_KEY', 'SB-Mid-client-koshub-demo-key'),
    'server_key' => env('MIDTRANS_SERVER_KEY', ''),
    'is_production' => env('MIDTRANS_IS_PRODUCTION', false),
    'is_sanitized' => true,
    'is_3ds' => true,
];

