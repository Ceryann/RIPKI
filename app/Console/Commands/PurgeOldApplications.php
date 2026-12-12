<?php

namespace App\Console\Commands;

use App\Models\Application;
use Illuminate\Console\Command;

class PurgeOldApplications extends Command
{
    protected $signature = 'applications:purge
                            {--months= : Hapus lamaran yang lebih tua dari jumlah bulan ini (default: config privacy.retention_months)}
                            {--dry-run : Hanya tampilkan jumlahnya tanpa menghapus}';

    protected $description = 'Hapus lamaran (beserta file CV) yang melewati masa simpan data.';

    public function handle(): int
    {
        $months = (int) ($this->option('months') ?: config('privacy.retention_months'));

        if ($months < 1) {
            $this->error('Masa simpan harus minimal 1 bulan.');

            return self::FAILURE;
        }

        $cutoff = now()->subMonths($months);
        $query = Application::query()->where('created_at', '<', $cutoff);
        $total = (clone $query)->count();

        if ($this->option('dry-run')) {
            $this->info("{$total} lamaran lebih tua dari {$months} bulan (dry run, tidak ada yang dihapus).");

            return self::SUCCESS;
        }

        // Dihapus lewat model supaya file CV ikut terhapus (lihat Application::booted).
        // chunkById (bukan each/chunk biasa): aman dipakai sambil menghapus, tidak melewatkan baris.
        $query->chunkById(200, function ($applications) {
            $applications->each(fn (Application $application) => $application->delete());
        });

        $this->info("{$total} lamaran lebih tua dari {$months} bulan telah dihapus.");

        return self::SUCCESS;
    }
}
