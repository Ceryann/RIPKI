<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tambahkan kolom pengajuan verifikasi HRD pada tabel users.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('company_verification_status', 20)->nullable()->after('company_verification_note');
            $table->timestamp('company_verification_requested_at')->nullable()->after('company_verification_status');
            $table->string('company_website', 255)->nullable()->after('company_verification_requested_at');
            $table->string('company_phone', 40)->nullable()->after('company_website');
            $table->string('company_legal_number', 100)->nullable()->after('company_phone');
            $table->string('company_verification_document_path', 255)->nullable()->after('company_legal_number');
            $table->string('company_verification_document_name', 150)->nullable()->after('company_verification_document_path');
            $table->string('company_verification_submitted_note', 500)->nullable()->after('company_verification_document_name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'company_verification_status',
                'company_verification_requested_at',
                'company_website',
                'company_phone',
                'company_legal_number',
                'company_verification_document_path',
                'company_verification_document_name',
                'company_verification_submitted_note',
            ]);
        });
    }
};
