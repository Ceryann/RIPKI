<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tambah kolom wilayah untuk peta pulau di bursa lowongan.
     * Kolom dibuat nullable karena lowongan lama belum punya data wilayah;
     * kewajiban mengisi alamat dijaga lewat validasi form HR.
     * Setiap kolom dicek dulu supaya aman dijalankan walau sebagian sudah ada.
     */
    public function up(): void
    {
        Schema::table('job_posts', function (Blueprint $table) {
            if (! Schema::hasColumn('job_posts', 'island')) {
                $table->string('island', 30)->nullable()->after('location');
            }
            if (! Schema::hasColumn('job_posts', 'province')) {
                $table->string('province', 60)->nullable()->after('island');
            }
            if (! Schema::hasColumn('job_posts', 'city')) {
                $table->string('city', 80)->nullable()->after('province');
            }
            if (! Schema::hasColumn('job_posts', 'address')) {
                $table->string('address', 255)->nullable()->after('city');
            }
        });

        if (! Schema::hasIndex('job_posts', ['province', 'city'])) {
            Schema::table('job_posts', function (Blueprint $table) {
                $table->index(['province', 'city']);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasIndex('job_posts', ['province', 'city'])) {
            Schema::table('job_posts', function (Blueprint $table) {
                $table->dropIndex(['province', 'city']);
            });
        }

        $columns = array_values(array_filter(
            ['island', 'province', 'city', 'address'],
            fn (string $column) => Schema::hasColumn('job_posts', $column),
        ));

        if ($columns !== []) {
            Schema::table('job_posts', function (Blueprint $table) use ($columns) {
                $table->dropColumn($columns);
            });
        }
    }
};
