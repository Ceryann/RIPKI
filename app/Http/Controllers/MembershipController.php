<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\User;
use App\Services\ApplicationQuota;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MembershipController extends Controller
{
    public function index(Request $request, ApplicationQuota $quota): View
    {
        $user = $request->user();

        return view('membership.index', [
            'user' => $user,
            'price' => config('membership.price'),
            'limit' => $quota->limit(),
            'remaining' => $quota->remaining($user),
            'simulation' => (bool) config('membership.simulation'),
            'receipt' => Payment::query()
                ->where('user_id', $user->id)
                ->where('status', Payment::PAID)
                ->latest('paid_at')
                ->first(),
        ]);
    }

    /**
     * Buat tagihan. Tagihan yang belum dibayar dipakai ulang supaya tidak menumpuk.
     */
    public function checkout(Request $request): RedirectResponse
    {
        abort_unless(config('membership.simulation'), 404);

        $user = $request->user();

        if ($user->isMember()) {
            return redirect()->route('member.index');
        }

        $payment = Payment::query()
            ->where('user_id', $user->id)
            ->where('status', Payment::PENDING)
            ->where('amount', config('membership.price'))
            ->latest('id')
            ->first();

        if ($payment?->isOverdue()) {
            $payment->update(['status' => Payment::EXPIRED]);
            $payment = null;
        }

        $payment ??= Payment::create([
            'user_id' => $user->id,
            'order_id' => 'MBR-'.Str::ulid(),
            'amount' => config('membership.price'),
            'status' => Payment::PENDING,
        ]);

        return redirect()->route('member.payment', $payment);
    }

    /**
     * Pilih metode (belum ada metode, atau ?ganti=1), selain itu tampilkan instruksi bayar.
     */
    public function payment(Request $request, Payment $payment): View|RedirectResponse
    {
        abort_unless(config('membership.simulation'), 404);
        abort_unless($payment->user_id === $request->user()->id, 403);

        if ($closed = $this->redirectIfClosed($payment)) {
            return $closed;
        }

        if ($payment->method === null || $request->boolean('ganti')) {
            return view('membership.method', [
                'payment' => $payment,
                'methods' => config('membership.methods'),
            ]);
        }

        return view('membership.payment', [
            'payment' => $payment,
            'type' => config("membership.methods.{$payment->method}.type"),
        ]);
    }

    public function chooseMethod(Request $request, Payment $payment): RedirectResponse
    {
        abort_unless(config('membership.simulation'), 404);
        abort_unless($payment->user_id === $request->user()->id, 403);

        if ($closed = $this->redirectIfClosed($payment)) {
            return $closed;
        }

        $data = $request->validate([
            'method' => ['required', Rule::in(array_keys(config('membership.methods')))],
        ], [
            'method.required' => 'Pilih metode pembayaran dulu.',
            'method.in' => 'Metode pembayaran tidak tersedia.',
        ]);

        // Ganti metode tidak memperpanjang batas waktu yang sudah berjalan.
        $payment->update([
            'method' => $data['method'],
            'expires_at' => $payment->expires_at ?? now()->addMinutes(config('membership.expiry_minutes')),
        ]);

        return redirect()->route('member.payment', $payment);
    }

    /**
     * Simulasi "bayar berhasil". Aman diulang: tagihan lunas tidak diproses dua kali.
     */
    public function pay(Request $request, Payment $payment): RedirectResponse
    {
        abort_unless(config('membership.simulation'), 404);
        abort_unless($payment->user_id === $request->user()->id, 403);

        if ($closed = $this->redirectIfClosed($payment)) {
            return $closed;
        }

        if ($payment->method === null) {
            return redirect()->route('member.payment', $payment);
        }

        DB::transaction(function () use ($payment) {
            $locked = Payment::query()->lockForUpdate()->findOrFail($payment->id);

            if ($locked->status !== Payment::PENDING) {
                return;
            }

            $locked->update(['status' => Payment::PAID, 'paid_at' => now()]);

            // forceFill: member_since sengaja tidak fillable agar tidak bisa diisi lewat form.
            User::query()->findOrFail($locked->user_id)
                ->forceFill(['member_since' => now()])
                ->save();
        });

        return redirect()->route('member.receipt', $payment);
    }

    public function receipt(Request $request, Payment $payment): View
    {
        abort_unless($payment->user_id === $request->user()->id, 403);
        abort_unless($payment->status === Payment::PAID, 404);

        return view('membership.receipt', ['payment' => $payment]);
    }

    /**
     * Tagihan yang sudah lunas atau kedaluwarsa tidak bisa diproses lagi.
     */
    private function redirectIfClosed(Payment $payment): ?RedirectResponse
    {
        if ($payment->status === Payment::PAID) {
            return redirect()->route('member.receipt', $payment);
        }

        if ($payment->isOverdue()) {
            $payment->update(['status' => Payment::EXPIRED]);
        }

        if ($payment->status === Payment::EXPIRED) {
            return redirect()
                ->route('member.index')
                ->with('member_notice', 'Waktu pembayaran habis. Silakan buat pembayaran baru.');
        }

        return null;
    }
}
