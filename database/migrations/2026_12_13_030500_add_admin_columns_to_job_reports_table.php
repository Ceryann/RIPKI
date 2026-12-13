<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tambahkan kolom moderasi admin ke tabel job_reports.
     */
    public function up(): void
    {
        Schema::table('job_reports', function (Blueprint $table) {
            if (! Schema::hasColumn('job_reports', 'detail')) {
                $table->text('detail')->nullable()->after('reason');
            }
            if (! Schema::hasColumn('job_reports', 'status')) {
                $table->string('status', 20)->default('baru')->after('detail');
                $table->index('status');
            }
            if (! Schema::hasColumn('job_reports', 'handled_by')) {
                $table->foreignId('handled_by')->nullable()->after('status')->constrained('users')->nullOnDelete();
            }
            if (! Schema::hasColumn('job_reports', 'handled_at')) {
                $table->timestamp('handled_at')->nullable()->after('handled_by');
            }
            if (! Schema::hasColumn('job_reports', 'admin_note')) {
                $table->text('admin_note')->nullable()->after('handled_at');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('job_reports', function (Blueprint $table) {
            $table->dropConstrainedForeignId('handled_by');
            $table->dropIndex(['status']);
            $table->dropColumn(['detail', 'status', 'handled_at', 'admin_note']);
        });
    }
};
