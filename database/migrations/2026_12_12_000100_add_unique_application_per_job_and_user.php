<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Satu pelamar hanya boleh melamar sekali per lowongan, dijaga di level database
     * supaya dua request bersamaan tidak bisa lolos pengecekan di aplikasi.
     */
    public function up(): void
    {
        $duplicates = DB::table('applications')
            ->whereNotNull('user_id')
            ->select('job_post_id', 'user_id')
            ->groupBy('job_post_id', 'user_id')
            ->havingRaw('COUNT(*) > 1')
            ->count();

        if ($duplicates > 0) {
            throw new RuntimeException(
                "Ada {$duplicates} pasangan (lowongan, pelamar) dengan lamaran ganda di tabel applications. "
                .'Rapikan datanya secara manual (tentukan lamaran mana yang dipertahankan) lalu jalankan migrasi lagi.'
            );
        }

        Schema::table('applications', function (Blueprint $table) {
            $table->unique(['job_post_id', 'user_id'], 'applications_job_post_user_unique');
        });
    }

    public function down(): void
    {
        Schema::table('applications', function (Blueprint $table) {
            $table->dropUnique('applications_job_post_user_unique');
        });
    }
};
