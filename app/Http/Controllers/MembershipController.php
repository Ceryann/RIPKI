<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\User;
use App\Services\ApplicationQuota;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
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

        $payment = Payment::query()->firstOrCreate(
            [
                'user_id' => $user->id,
                'status' => Payment::PENDING,
                'amount' => config('membership.price'),
            ],
            ['order_id' => 'MBR-'.Str::ulid()],
        );

        return redirect()->route('member.payment', $payment);
    }

    public function payment(Request $request, Payment $payment): View|RedirectResponse
    {
        abort_unless(config('membership.simulation'), 404);
        abort_unless($payment->user_id === $request->user()->id, 403);

        if ($payment->status === Payment::PAID) {
            return redirect()->route('member.index');
        }

        return view('membership.payment', ['payment' => $payment]);
    }

    /**
     * Simulasi "bayar berhasil". Aman diulang: tagihan lunas tidak diproses dua kali.
     */
    public function pay(Request $request, Payment $payment): RedirectResponse
    {
        abort_unless(config('membership.simulation'), 404);
        abort_unless($payment->user_id === $request->user()->id, 403);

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

        return redirect()
            ->route('member.index')
            ->with('member_status', 'Pembayaran berhasil (simulasi). Anda sekarang member RIPKI.');
    }
}
