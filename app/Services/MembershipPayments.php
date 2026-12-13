<?php

namespace App\Services;

use App\Models\Payment;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;

/**
 * Alur tagihan member: membuat tagihan dan menerapkan status dari Midtrans.
 */
class MembershipPayments
{
    public function __construct(private Midtrans $midtrans) {}

    /**
     * Harga keanggotaan dalam rupiah sesuai peran akun.
     */
    public function priceFor(User $user): int
    {
        return $user->role === 'employer'
            ? (int) config('membership.hr_price')
            : (int) config('membership.price');
    }

    /**
     * Tagihan yang masih bisa dibayar: yang lama dipakai ulang, kalau tidak ada dibuat baru.
     * Bisa mengembalikan tagihan lunas bila ternyata sudah dibayar sebelumnya.
     * Null bila Midtrans tidak bisa dihubungi.
     */
    public function open(User $user): ?Payment
    {
        $payment = Payment::query()
            ->where('user_id', $user->id)
            ->where('status', Payment::PENDING)
            ->where('amount', $this->priceFor($user))
            ->latest('id')
            ->first();

        if ($payment) {
            // Cek dulu ke Midtrans supaya user tidak diminta membayar dua kali.
            $payment = $this->sync($payment);

            if ($payment->status === Payment::PAID) {
                return $payment;
            }

            if ($payment->isOverdue()) {
                $payment->update(['status' => Payment::EXPIRED]);
            } elseif ($payment->status === Payment::PENDING && $payment->redirect_url) {
                return $payment;
            }
        }

        return $this->create($user);
    }

    /**
     * Ambil status terbaru dari Midtrans dan terapkan.
     */
    public function sync(Payment $payment, ?string $transactionId = null): Payment
    {
        $status = $this->midtrans->status($transactionId ?: $payment->order_id);

        if ($status !== null) {
            $this->apply($payment, $status);
        }

        return $payment->refresh();
    }

    /**
     * Terapkan status dari Midtrans. Aman dipanggil berulang.
     *
     * @param  array<string, mixed>  $status
     */
    public function apply(Payment $payment, array $status): void
    {
        if (($status['order_id'] ?? null) !== $payment->order_id) {
            return;
        }

        $state = $status['transaction_status'] ?? null;
        $isPaid = $state === 'settlement'
            || ($state === 'capture' && ($status['fraud_status'] ?? null) === 'accept');

        DB::transaction(function () use ($payment, $status, $state, $isPaid) {
            $locked = Payment::query()->lockForUpdate()->findOrFail($payment->id);

            if ($locked->status === Payment::PAID) {
                return;
            }

            $locked->method = $status['payment_type'] ?? $locked->method;

            if ($isPaid) {
                if ((int) round((float) ($status['gross_amount'] ?? 0)) !== $locked->amount) {
                    Log::warning('Nominal pembayaran Midtrans tidak cocok.', ['order_id' => $locked->order_id]);

                    return;
                }

                // Tagihan yang sudah dianggap kedaluwarsa tetap diaktifkan bila uangnya masuk.
                $locked->status = Payment::PAID;
                $locked->paid_at = now();

                // forceFill: member_since sengaja tidak fillable agar tidak bisa diisi lewat form.
                $user = User::query()->findOrFail($locked->user_id);

                if (! $user->isMember()) {
                    $user->forceFill(['member_since' => now()])->save();
                }
            } elseif (in_array($state, ['expire', 'cancel'], true)) {
                $locked->status = Payment::EXPIRED;
            }

            $locked->save();
        });
    }

    private function create(User $user): ?Payment
    {
        $expiresAt = now()->addMinutes(config('membership.expiry_minutes'));

        $isEmployer = $user->role === 'employer';
        $amount = $this->priceFor($user);

        $payment = Payment::create([
            'user_id' => $user->id,
            'order_id' => 'MBR-'.Str::ulid(),
            'amount' => $amount,
            'status' => Payment::PENDING,
            'expires_at' => $expiresAt,
        ]);

        try {
            $url = $this->midtrans->createPaymentPage([
                'transaction_details' => [
                    'order_id' => $payment->order_id,
                    'gross_amount' => $payment->amount,
                ],
                'item_details' => [[
                    'id' => $isEmployer ? 'member-hr' : 'member-seeker',
                    'price' => $payment->amount,
                    'quantity' => 1,
                    'name' => $isEmployer ? 'Member HR RIPKI (selamanya)' : 'Member RIPKI (selamanya)',
                ]],
                'customer_details' => [
                    'first_name' => Str::limit($user->name, 50, ''),
                    'email' => $user->email,
                ],
                'enabled_payments' => config('membership.enabled_payments'),
                'expiry' => [
                    'start_time' => now(config('membership.timezone'))->format('Y-m-d H:i:s O'),
                    'unit' => 'minute',
                    'duration' => config('membership.expiry_minutes'),
                ],
                'page_expiry' => ['unit' => 'minute', 'duration' => config('membership.expiry_minutes')],
                'callbacks' => ['finish' => route('member.finish')],
            ]);
        } catch (Throwable $exception) {
            report($exception);
            $payment->delete();

            return null;
        }

        $payment->update(['redirect_url' => $url]);

        return $payment;
    }
}
