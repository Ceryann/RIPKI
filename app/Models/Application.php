<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['job_post_id', 'user_id', 'name', 'email', 'phone', 'cv_path', 'status'])]
class Application extends Model
{
    /**
     * Lowongan yang dilamar.
     */
    public function jobPost(): BelongsTo
    {
        return $this->belongsTo(JobPost::class);
    }

    /**
     * Akun pelamar (bisa kosong kalau user dihapus).
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}