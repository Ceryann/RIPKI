<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Kolom untuk panel admin: akun dinonaktifkan, perusahaan terverifikasi,
     * dan lowongan yang disembunyikan moderator.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->timestamp('disabled_at')->nullable();
            $table->timestamp('company_verified_at')->nullable();
        });

        Schema::table('job_posts', function (Blueprint $table) {
            $table->timestamp('hidden_at')->nullable();
            $table->string('hidden_reason')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('job_posts', function (Blueprint $table) {
            $table->dropColumn(['hidden_at', 'hidden_reason']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['disabled_at', 'company_verified_at']);
        });
    }
};
