<laravel-boost-guidelines>
# Laravel Application

Proyek ini adalah aplikasi Laravel. Aturan kerja lengkap ada di `AGENTS.md`; baca file itu dulu.

## Prasyarat

Pastikan PHP dan Composer tersedia:

```sh
php -v
composer -V
```

Jika salah satunya belum ada, minta pengguna memasangnya lewat panduan resmi di
https://laravel.com/docs/installation. Jangan mengunduh lalu langsung menjalankan skrip dari internet
(mis. `curl ... | bash`) atas inisiatif sendiri.

## Laravel Boost (opsional)

Laravel Boost menambah panduan dan tool khusus aplikasi. Memasangnya mengubah `composer.json`,
jadi lakukan hanya setelah pengguna menyetujui:

```sh
composer require laravel/boost --dev
php artisan boost:install
```
</laravel-boost-guidelines>
