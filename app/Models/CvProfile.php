<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['user_id', 'data'])]
class CvProfile extends Model
{
    /**
     * Data CV disimpan sebagai JSON dan otomatis menjadi array.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['data' => 'array'];
    }

    /**
     * Pemilik CV (akun pelamar).
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
