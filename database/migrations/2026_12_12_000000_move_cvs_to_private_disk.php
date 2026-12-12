<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

return new class extends Migration
{
    /**
     * Pindahkan CV yang sebelumnya tersimpan di disk "public" (bisa dibuka lewat /storage/...)
     * ke disk "local" yang privat. Path di database tidak berubah.
     */
    public function up(): void
    {
        $public = Storage::disk('public');
        $private = Storage::disk('local');

        DB::table('applications')->select('id', 'cv_path')->orderBy('id')->each(function ($application) use ($public, $private) {
            $path = $application->cv_path;

            if (! $public->exists($path)) {
                return;
            }

            // Salin dulu, hapus salinan publik hanya jika salinan privat sudah ada.
            if (! $private->exists($path)) {
                $private->put($path, $public->get($path));
            }

            if ($private->exists($path)) {
                $public->delete($path);
            }
        });
    }

    /**
     * Sengaja tidak dikembalikan ke disk publik: itu akan membuka kembali CV ke akses umum.
     */
    public function down(): void
    {
        //
    }
};
