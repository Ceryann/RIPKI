<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('job_posts', function (Blueprint $table) {
            $table->string('badge')->nullable()->after('salary');
            $table->string('job_type')->default('Full-Time')->after('badge');
            $table->string('perk')->nullable()->after('job_type');
            $table->string('image_url', 500)->nullable()->after('perk');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('job_posts', function (Blueprint $table) {
            $table->dropColumn(['badge', 'job_type', 'perk', 'image_url']);
        });
    }
};