<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tambahkan metadata alasan penonaktifan dan pencatatan verifikasi perusahaan pada tabel users.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('disabled_reason', 255)->nullable()->after('disabled_at');
            $table->foreignId('company_verified_by')->nullable()->after('company_verified_at')->constrained('users')->nullOnDelete();
            $table->string('company_verification_note', 255)->nullable()->after('company_verified_by');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('company_verified_by');
            $table->dropColumn(['disabled_reason', 'company_verification_note']);
        });
    }
};
