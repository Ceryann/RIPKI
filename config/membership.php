<?php

return [

    // Harga member pencari kerja dalam rupiah, sekali bayar untuk selamanya.
    'price' => 5000,

    // Batas jumlah perusahaan berbeda yang bisa dilamar non-member per hari.
    'daily_company_limit' => 5,

    // Zona waktu penentu pergantian hari kuota (aplikasi menyimpan waktu dalam UTC).
    'timezone' => 'Asia/Jakarta',

    // Pembayaran simulasi: tidak ada uang sungguhan. Default mati di production,
    // karena siapa pun bisa menjadi member tanpa membayar.
    'simulation' => env('MEMBERSHIP_SIMULATION', env('APP_ENV') !== 'production'),

];
