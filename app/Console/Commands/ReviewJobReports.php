<?php

namespace App\Console\Commands;

use App\Models\JobPost;
use App\Models\JobReport;
use Illuminate\Console\Command;

class ReviewJobReports extends Command
{
    protected $signature = 'reports:review
                            {--dismiss= : ID lowongan yang laporannya dinyatakan tidak terbukti (lowongan tayang kembali)}';

    protected $description = 'Tinjau lowongan yang dilaporkan pelamar.';

    public function handle(): int
    {
        if ($this->option('dismiss') !== null) {
            $job = JobPost::find((int) $this->option('dismiss'));

            if ($job === null) {
                $this->error('Lowongan tidak ditemukan.');

                return self::FAILURE;
            }

            $now = now();
            $total = $job->openReports()->update([
                'dismissed_at' => $now,
                'status' => JobReport::STATUS_DISMISSED,
                'handled_at' => $now,
            ]);
            $this->info("{$total} laporan pada lowongan #{$job->id} diabaikan.");

            return self::SUCCESS;
        }

        $jobs = JobPost::query()->whereHas('openReports')->with('openReports')->get();

        if ($jobs->isEmpty()) {
            $this->info('Tidak ada laporan yang menunggu tinjauan.');

            return self::SUCCESS;
        }

        $this->table(
            ['ID', 'Posisi', 'Perusahaan', 'Laporan', 'Alasan', 'Disembunyikan'],
            $jobs->map(fn (JobPost $job) => [
                $job->id,
                $job->title,
                $job->company,
                $job->openReports->count(),
                $job->openReports->pluck('reason')->unique()->implode(', '),
                $job->isHidden() ? 'ya' : 'tidak',
            ])->all(),
        );

        return self::SUCCESS;
    }
}
