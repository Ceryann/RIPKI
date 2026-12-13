<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['user_id', 'name', 'type', 'body'])]
class ReplyTemplate extends Model
{
    public const MAX_PER_USER = 30;

    public const TYPES = [
        'undang' => 'Undang wawancara',
        'tolak' => 'Tolak lamaran',
        'umum' => 'Umum',
    ];

    /**
     * Template bawaan yang tersedia untuk semua HR tanpa perlu disimpan.
     * Placeholder: {nama}, {posisi}, {perusahaan}.
     *
     * @var array<int, array{name: string, type: string, body: string}>
     */
    public const DEFAULTS = [
        [
            'name' => 'Undang wawancara',
            'type' => 'undang',
            'body' => "Halo {nama},\n\nTerima kasih sudah melamar posisi {posisi} di {perusahaan}. Profil Anda menarik bagi kami dan kami ingin mengundang Anda untuk wawancara.\n\nJadwal dan lokasi akan muncul di halaman lamaran Anda lewat fitur Jadwal Wawancara. Mohon konfirmasi ketersediaan Anda di sana.\n\nSalam,\n{perusahaan}",
        ],
        [
            'name' => 'Tolak lamaran dengan sopan',
            'type' => 'tolak',
            'body' => "Halo {nama},\n\nTerima kasih sudah meluangkan waktu melamar posisi {posisi} di {perusahaan}. Setelah mempertimbangkan dengan seksama, kami belum bisa melanjutkan proses lamaran Anda saat ini.\n\nKami menghargai minat Anda dan berharap Anda melamar kembali untuk posisi lain yang sesuai. Semoga sukses dalam pencarian kerja Anda.\n\nSalam,\n{perusahaan}",
        ],
        [
            'name' => 'Minta dokumen tambahan',
            'type' => 'umum',
            'body' => "Halo {nama},\n\nTerima kasih atas lamaran Anda untuk posisi {posisi}. Agar proses seleksi bisa dilanjutkan, mohon kirimkan dokumen atau informasi tambahan berikut lewat percakapan ini:\n\n- \n\nSalam,\n{perusahaan}",
        ],
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Ganti placeholder pada teks template dengan data lamaran.
     */
    public static function render(string $body, Application $application): string
    {
        return strtr($body, [
            '{nama}' => $application->name,
            '{posisi}' => $application->jobPost->title,
            '{perusahaan}' => $application->jobPost->company,
        ]);
    }
}
