<?php

return [

    // Harga member pencari kerja dalam rupiah, sekali bayar untuk selamanya.
    'price' => 5000,

    // Harga member HR / perusahaan dalam rupiah, sekali bayar untuk selamanya.
    'hr_price' => 50000,

    // Batas lowongan aktif dan pelamar per lowongan untuk HR non-member.
    'hr_max_jobs' => 5,
    'hr_max_applicants_per_job' => 80,

    // Batas jumlah perusahaan berbeda yang bisa dilamar non-member per hari.
    'daily_company_limit' => 5,

    // Zona waktu penentu pergantian hari kuota (aplikasi menyimpan waktu dalam UTC).
    'timezone' => 'Asia/Jakarta',

    // Batas waktu membayar satu tagihan.
    'expiry_minutes' => 60,

    // Metode yang ditawarkan di halaman bayar Midtrans (hanya yang sudah aktif di akun yang muncul).
    // Biaya virtual account bersifat tetap per transaksi, jadi mahal untuk nominal kecil.
    'enabled_payments' => array_values(array_filter(array_map('trim', explode(',', (string) env(
        'MIDTRANS_PAYMENTS',
        'other_qris,gopay,shopeepay,dana,ovo,bca_va,bni_va,bri_va,echannel',
    ))))),

];
