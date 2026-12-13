<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['application_id', 'user_id', 'sender_role', 'body', 'read_at'])]
class ApplicationMessage extends Model
{
    public const ROLE_HR = 'hr';

    public const ROLE_SEEKER = 'seeker';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'read_at' => 'datetime',
        ];
    }

    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    public function sender(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Peran percakapan untuk sebuah akun: employer = HR, selain itu pelamar.
     */
    public static function roleFor(User $user): string
    {
        return $user->role === 'employer' ? self::ROLE_HR : self::ROLE_SEEKER;
    }

    public function senderLabel(): string
    {
        return $this->sender_role === self::ROLE_HR ? 'HR' : 'Pelamar';
    }
}
