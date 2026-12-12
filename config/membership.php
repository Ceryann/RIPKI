<?php

return [

    // Harga member pencari kerja dalam rupiah, sekali bayar untuk selamanya.
    'price' => 5000,

    // Batas jumlah perusahaan berbeda yang bisa dilamar non-member per hari.
    'daily_company_limit' => 5,

    // Zona waktu penentu pergantian hari kuota (aplikasi menyimpan waktu dalam UTC).
    'timezone' => 'Asia/Jakarta',

    // Batas waktu membayar setelah metode pembayaran dipilih.
    'expiry_minutes' => 15,

    // Pilihan metode pembayaran. 'type' menentukan instruksi yang ditampilkan.
    'methods' => [
        'qris' => ['type' => 'qris', 'label' => 'QRIS'],
        'gopay' => ['type' => 'ewallet', 'label' => 'GoPay'],
        'dana' => ['type' => 'ewallet', 'label' => 'DANA'],
        'ovo' => ['type' => 'ewallet', 'label' => 'OVO'],
        'shopeepay' => ['type' => 'ewallet', 'label' => 'ShopeePay'],
        'bca' => ['type' => 'bank', 'label' => 'BCA Virtual Account'],
        'bni' => ['type' => 'bank', 'label' => 'BNI Virtual Account'],
        'bri' => ['type' => 'bank', 'label' => 'BRI Virtual Account'],
        'mandiri' => ['type' => 'bank', 'label' => 'Mandiri Virtual Account'],
    ],

    // Pembayaran simulasi: tidak ada uang sungguhan. Default mati di production,
    // karena siapa pun bisa menjadi member tanpa membayar.
    'simulation' => env('MEMBERSHIP_SIMULATION', env('APP_ENV') !== 'production'),

];
