<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Pengingat wawancara (24 jam sebelumnya) dan pemangkasan log login lama.
// Butuh scheduler berjalan: `php artisan schedule:work` (lokal) atau cron `schedule:run` tiap menit (produksi).
Schedule::command('interviews:remind')->hourly()->withoutOverlapping();
Schedule::command('model:prune')->daily();
