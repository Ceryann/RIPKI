<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tambah kolom untuk halaman detail lowongan.
     */
    public function up(): void
    {
        Schema::table('job_posts', function (Blueprint $table) {
            if (! Schema::hasColumn('job_posts', 'education')) {
                $table->string('education')->nullable();
            }
            if (! Schema::hasColumn('job_posts', 'experience')) {
                $table->string('experience')->nullable();
            }
            if (! Schema::hasColumn('job_posts', 'responsibilities')) {
                $table->json('responsibilities')->nullable();
            }
            if (! Schema::hasColumn('job_posts', 'requirements')) {
                $table->json('requirements')->nullable();
            }
            if (! Schema::hasColumn('job_posts', 'benefits')) {
                $table->json('benefits')->nullable();
            }
            if (! Schema::hasColumn('job_posts', 'apply_url')) {
                $table->string('apply_url')->nullable();
            }
            if (! Schema::hasColumn('job_posts', 'apply_note')) {
                $table->text('apply_note')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $columns = array_values(array_filter(
            ['education', 'experience', 'responsibilities', 'requirements', 'benefits', 'apply_url', 'apply_note'],
            fn (string $column) => Schema::hasColumn('job_posts', $column),
        ));

        if ($columns !== []) {
            Schema::table('job_posts', function (Blueprint $table) use ($columns) {
                $table->dropColumn($columns);
            });
        }
    }
};
