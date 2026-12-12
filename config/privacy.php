<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Kontak Pelindungan Data
    |--------------------------------------------------------------------------
    |
    | Email yang ditampilkan di halaman Kebijakan Privasi untuk permintaan
    | akses, perbaikan, atau penghapusan data pribadi. Kosongkan bila belum ada.
    |
    */

    'contact_email' => env('PRIVACY_CONTACT_EMAIL'),

    /*
    |--------------------------------------------------------------------------
    | Masa Simpan Data Lamaran (bulan)
    |--------------------------------------------------------------------------
    |
    | Lamaran yang lebih tua dari ini dihapus oleh perintah
    | `php artisan applications:purge` (termasuk file CV-nya). Angka yang sama
    | ditampilkan di Kebijakan Privasi, jadi ubah di sini saja.
    |
    */

    'retention_months' => (int) env('APPLICATION_RETENTION_MONTHS', 24),

];
