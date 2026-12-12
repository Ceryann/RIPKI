<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role', 'google_id'])]
#[Hidden(['password', 'remember_token', 'two_factor_secret', 'two_factor_recovery_codes'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'two_factor_secret' => 'encrypted',
            'two_factor_recovery_codes' => 'array',
            'two_factor_confirmed_at' => 'datetime',
            'two_factor_last_used_step' => 'integer',
            'member_since' => 'datetime',
        ];
    }

    /**
     * Member membayar sekali dan berlaku selamanya.
     */
    public function isMember(): bool
    {
        return $this->member_since !== null;
    }

    /**
     * Apakah user sudah menyelesaikan penyiapan autentikasi dua faktor.
     */
    public function hasTwoFactorEnabled(): bool
    {
        return $this->two_factor_secret !== null && $this->two_factor_confirmed_at !== null;
    }

    /**
     * Jumlah kode pemulihan yang belum terpakai.
     */
    public function remainingRecoveryCodes(): int
    {
        return count($this->two_factor_recovery_codes ?? []);
    }

    /**
     * Lowongan yang dibuat oleh user ini (untuk employer).
     */
    public function jobPosts(): HasMany
    {
        return $this->hasMany(JobPost::class);
    }

    /**
     * Lamaran yang dikirim oleh user ini (untuk pelamar/employee).
     */
    public function applications(): HasMany
    {
        return $this->hasMany(Application::class);
    }

    /**
     * Data CV tersimpan milik pelamar (untuk fitur CV Builder ATS).
     */
    public function cvProfile(): HasOne
    {
        return $this->hasOne(CvProfile::class);
    }
}
