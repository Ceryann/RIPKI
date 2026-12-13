<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Services\ApplicationQuota;
use App\Services\MembershipPayments;
use App\Services\Midtrans;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MembershipController extends Controller
{
    public function index(Request $request, ApplicationQuota $quota, Midtrans $midtrans, MembershipPayments $payments): View
    {
        $user = $request->user();
        $isEmployer = $user->role === 'employer';

        return view('membership.index', [
            'user' => $user,
            'isEmployer' => $isEmployer,
            'price' => $payments->priceFor($user),
            'limit' => $quota->limit(),
            'remaining' => $isEmployer ? null : $quota->remaining($user),
            'activeJobsCount' => $isEmployer ? $user->jobPosts()->count() : null,
            'maxJobs' => (int) config('membership.hr_max_jobs'),
            'maxApplicantsPerJob' => (int) config('membership.hr_max_applicants_per_job'),
            'ready' => $midtrans->isConfigured(),
            'receipt' => Payment::query()
                ->where('user_id', $user->id)
                ->where('status', Payment::PAID)
                ->latest('paid_at')
                ->first(),
        ]);
    }

    /**
     * Arahkan ke halaman pembayaran Midtrans.
     */
    public function checkout(Request $request, MembershipPayments $payments, Midtrans $midtrans): RedirectResponse
    {
        abort_unless($midtrans->isConfigured(), 404);

        $user = $request->user();

        if ($user->isMember()) {
            return redirect()->route('member.index');
        }

        $payment = $payments->open($user);

        if ($payment === null) {
            return redirect()
                ->route('member.index')
                ->with('member_notice', 'Pembayaran sedang tidak bisa diproses. Coba beberapa saat lagi.');
        }

        return $payment->status === Payment::PAID
            ? redirect()->route('member.receipt', $payment)
            : redirect()->away($payment->redirect_url);
    }

    /**
     * Tujuan setelah user kembali dari Midtrans. Parameter di URL tidak dipercaya:
     * statusnya selalu ditanyakan ulang ke Midtrans.
     */
    public function finish(Request $request): RedirectResponse
    {
        $payment = Payment::query()
            ->where('user_id', $request->user()->id)
            ->where('order_id', (string) $request->query('order_id'))
            ->first();

        return $payment
            ? redirect()->route('member.payment', $payment)
            : redirect()->route('member.index');
    }

    /**
     * Status satu tagihan.
     */
    public function payment(Request $request, Payment $payment, MembershipPayments $payments): View|RedirectResponse
    {
        abort_unless($payment->user_id === $request->user()->id, 403);

        if ($payment->status !== Payment::PAID) {
            $payment = $payments->sync($payment);
        }

        if ($payment->status === Payment::PAID) {
            return redirect()->route('member.receipt', $payment);
        }

        return view('membership.payment', [
            'payment' => $payment,
            'open' => $payment->status === Payment::PENDING && ! $payment->isOverdue(),
        ]);
    }

    public function receipt(Request $request, Payment $payment): View
    {
        abort_unless($payment->user_id === $request->user()->id, 403);
        abort_unless($payment->status === Payment::PAID, 404);

        return view('membership.receipt', ['payment' => $payment]);
    }

    /**
     * Notifikasi server-ke-server dari Midtrans.
     */
    public function notification(Request $request, Midtrans $midtrans, MembershipPayments $payments): JsonResponse
    {
        $payload = $request->all();

        abort_unless($midtrans->hasValidSignature($payload), 403);

        $payment = Payment::query()->where('order_id', $payload['order_id'])->first();

        if ($payment === null) {
            return response()->json(['message' => 'diabaikan']);
        }

        $transactionId = is_string($payload['transaction_id'] ?? null) ? $payload['transaction_id'] : null;
        $status = $midtrans->status($transactionId ?: $payment->order_id);

        // Jawab gagal supaya Midtrans mengirim ulang nanti.
        abort_if($status === null, 503);

        $payments->apply($payment, $status);

        return response()->json(['message' => 'diterima']);
    }
}
