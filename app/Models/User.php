<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'google_id'])]
#[Hidden(['password', 'remember_token', 'two_factor_secret', 'two_factor_recovery_codes'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const VERIFICATION_DISK = 'local';

    public const VERIFICATION_DIR = 'company-verifications';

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
            'disabled_at' => 'datetime',
            'company_verified_at' => 'datetime',
            'company_verification_requested_at' => 'datetime',
        ];
    }

    /**
     * Nama rute halaman utama sesuai peran akun.
     */
    public function homeRoute(): string
    {
        return match ($this->role) {
            'employer' => 'hr.dashboard',
            'admin' => 'admin.dashboard',
            default => 'employee.dashboard',
        };
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Akun dinonaktifkan oleh admin: tidak bisa login dan sesinya dicabut.
     */
    public function isDisabled(): bool
    {
        return $this->disabled_at !== null;
    }

    /**
     * Perusahaan (akun employer) yang sudah dicek admin: tampil lencana "Terverifikasi".
     */
    public function hasVerifiedCompany(): bool
    {
        return $this->company_verified_at !== null;
    }

    /**
     * Apakah HRD sudah mengajukan verifikasi dan sedang menunggu peninjauan Admin.
     */
    public function hasPendingCompanyVerification(): bool
    {
        return ! $this->hasVerifiedCompany() && $this->company_verification_status === 'pending';
    }

    /**
     * Apakah pengajuan verifikasi HRD ditolak Admin dan bisa diajukan ulang.
     */
    public function hasRejectedCompanyVerification(): bool
    {
        return ! $this->hasVerifiedCompany() && $this->company_verification_status === 'rejected';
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
     * Admin yang memverifikasi perusahaan ini (untuk employer).
     */
    public function verifiedBy(): BelongsTo
    {
        return $this->belongsTo(self::class, 'company_verified_by');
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
     * Riwayat login berhasil akun ini.
     */
    public function loginActivities(): HasMany
    {
        return $this->hasMany(LoginActivity::class);
    }

    /**
     * Data CV tersimpan milik pelamar (untuk fitur CV Builder ATS).
     */
    public function cvProfile(): HasOne
    {
        return $this->hasOne(CvProfile::class);
    }

    /**
     * Profil pelamar (foto, bio, about, pengalaman, pendidikan, sertifikat, skill).
     */
    public function employeeProfile(): HasOne
    {
        return $this->hasOne(EmployeeProfile::class);
    }
}
