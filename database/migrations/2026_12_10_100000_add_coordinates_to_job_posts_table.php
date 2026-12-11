<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Titik koordinat lokasi kantor/penempatan, dipakai untuk menaruh pin
     * lowongan secara akurat di peta kota. Nullable karena lowongan lama
     * belum punya titik (peta akan memakai pusat kota sebagai perkiraan).
     */
    public function up(): void
    {
        Schema::table('job_posts', function (Blueprint $table) {
            if (! Schema::hasColumn('job_posts', 'latitude')) {
                $table->decimal('latitude', 10, 7)->nullable()->after('address');
            }
            if (! Schema::hasColumn('job_posts', 'longitude')) {
                $table->decimal('longitude', 10, 7)->nullable()->after('latitude');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $columns = array_values(array_filter(
            ['latitude', 'longitude'],
            fn (string $column) => Schema::hasColumn('job_posts', $column),
        ));

        if ($columns !== []) {
            Schema::table('job_posts', function (Blueprint $table) use ($columns) {
                $table->dropColumn($columns);
            });
        }
    }
};
