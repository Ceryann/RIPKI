<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['user_id', 'order_id', 'amount', 'method', 'status', 'expires_at', 'paid_at'])]
class Payment extends Model
{
    public const PENDING = 'pending';

    public const PAID = 'paid';

    public const EXPIRED = 'expired';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'amount' => 'integer',
            'expires_at' => 'datetime',
            'paid_at' => 'datetime',
        ];
    }

    /**
     * Tagihan belum dibayar yang batas waktunya sudah lewat.
     */
    public function isOverdue(): bool
    {
        return $this->status === self::PENDING && $this->expires_at?->isPast() === true;
    }

    public function methodLabel(): string
    {
        return config("membership.methods.{$this->method}.label", '-');
    }

    /**
     * Kode bayar karangan. Sengaja diawali "SIM" supaya tidak bisa ditransfer sungguhan.
     */
    public function paymentCode(): string
    {
        return 'SIM-'.strtoupper((string) $this->method).'-'.str_pad((string) $this->id, 6, '0', STR_PAD_LEFT);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
