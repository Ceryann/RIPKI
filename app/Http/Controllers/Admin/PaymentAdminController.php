<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Services\AdminAuditLogger;
use App\Services\MembershipPayments;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PaymentAdminController extends Controller
{
    /**
     * Daftar metode pembayaran yang tersedia untuk filter transaksi ACD.
     *
     * @var array<string, string>
     */
    private const METHOD_OPTIONS = [
        'qris' => 'QRIS',
        'gopay' => 'GoPay',
        'shopeepay' => 'ShopeePay',
        'dana' => 'DANA',
        'ovo' => 'OVO',
        'bank_transfer' => 'Virtual Account',
        'echannel' => 'Mandiri Bill',
    ];

    public function __construct(private readonly AdminAuditLogger $audit) {}

    /**
     * Ringkasan keuangan dan daftar transaksi pembayaran Midtrans untuk Bagian ACD.
     */
    public function index(Request $request): View
    {
        $filters = $this->filters($request);

        $summary = [
            'total_paid_amount' => (int) Payment::query()
                ->where('status', Payment::PAID)
                ->sum('amount'),
            'monthly_paid_amount' => (int) Payment::query()
                ->where('status', Payment::PAID)
                ->whereMonth('paid_at', now()->month)
                ->whereYear('paid_at', now()->year)
                ->sum('amount'),
            'pending_count' => Payment::query()
                ->where('status', Payment::PENDING)
                ->count(),
            'expired_count' => Payment::query()
                ->where('status', Payment::EXPIRED)
                ->count(),
        ];

        $payments = $this->filteredQuery($filters)
            ->with('user:id,name,email,role')
            ->latest('id')
            ->paginate(20)
            ->withQueryString();

        return view('admin.payments', [
            'summary' => $summary,
            'payments' => $payments,
            'filters' => $filters,
            'methodOptions' => self::METHOD_OPTIONS,
        ]);
    }

    /**
     * Rekonsiliasi status satu transaksi langsung ke API Midtrans.
     */
    public function sync(Request $request, Payment $payment, MembershipPayments $payments): RedirectResponse
    {
        $statusBefore = $payment->status;
        $methodBefore = $payment->method;

        $synced = $payments->sync($payment);

        $this->audit->log(
            $request->user(),
            'payment.synced',
            $synced,
            null,
            [
                'order_id' => $synced->order_id,
                'user_id' => $synced->user_id,
                'status_before' => $statusBefore,
                'status_after' => $synced->status,
                'method_before' => $methodBefore,
                'method_after' => $synced->method,
            ],
            $request,
        );

        $statusLabel = match ($synced->status) {
            Payment::PAID => 'Lunas (paid)',
            Payment::EXPIRED => 'Kedaluwarsa (expired)',
            default => 'Menunggu pembayaran (pending)',
        };

        return back()->with('status', "Sinkronisasi {$synced->order_id} selesai. Status terbaru: {$statusLabel}.");
    }

    /**
     * Ekspor laporan transaksi sesuai filter aktif ke format CSV yang aman dari CSV injection.
     */
    public function export(Request $request): StreamedResponse
    {
        $filters = $this->filters($request);
        $filename = 'laporan-transaksi-acd-'.now()->format('Y-m-d').'.csv';

        return response()->streamDownload(function () use ($filters): void {
            $output = fopen('php://output', 'w');

            if ($output === false) {
                return;
            }

            fputcsv($output, [
                'Order ID',
                'Nama Pengguna',
                'Email',
                'Peran',
                'Nominal (Rp)',
                'Metode',
                'Status',
                'Dibuat Pada',
                'Dibayar Pada',
                'Kedaluwarsa Pada',
            ]);

            $this->filteredQuery($filters)
                ->with('user:id,name,email,role')
                ->latest('id')
                ->chunk(500, function ($chunk) use ($output): void {
                    foreach ($chunk as $payment) {
                        fputcsv($output, [
                            $this->sanitizeCsvCell($payment->order_id),
                            $this->sanitizeCsvCell($payment->user?->name ?? 'Akun dihapus'),
                            $this->sanitizeCsvCell($payment->user?->email ?? ''),
                            $this->sanitizeCsvCell($payment->user?->role ?? ''),
                            $payment->amount,
                            $this->sanitizeCsvCell($payment->methodLabel()),
                            $this->sanitizeCsvCell($payment->status),
                            $this->sanitizeCsvCell($payment->created_at?->format('Y-m-d H:i:s')),
                            $this->sanitizeCsvCell($payment->paid_at?->format('Y-m-d H:i:s')),
                            $this->sanitizeCsvCell($payment->expires_at?->format('Y-m-d H:i:s')),
                        ]);
                    }
                });

            fclose($output);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * @return array{status: string, method: string, from: string, to: string, q: string}
     */
    private function filters(Request $request): array
    {
        $status = $request->query('status');
        $status = is_string($status) && in_array($status, [Payment::PENDING, Payment::PAID, Payment::EXPIRED], true)
            ? $status
            : '';

        $method = $request->query('method');
        $method = is_string($method) ? trim($method) : '';

        $from = $request->query('from');
        $from = is_string($from) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $from) === 1 ? $from : '';

        $to = $request->query('to');
        $to = is_string($to) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $to) === 1 ? $to : '';

        $q = $request->query('q');
        $q = is_string($q) ? trim($q) : '';

        return [
            'status' => $status,
            'method' => $method,
            'from' => $from,
            'to' => $to,
            'q' => $q,
        ];
    }

    /**
     * @param  array{status: string, method: string, from: string, to: string, q: string}  $filters
     * @return Builder<Payment>
     */
    private function filteredQuery(array $filters): Builder
    {
        return Payment::query()
            ->when($filters['status'] !== '', fn (Builder $query) => $query->where('status', $filters['status']))
            ->when($filters['method'] !== '', function (Builder $query) use ($filters): void {
                if ($filters['method'] === 'va') {
                    $query->whereIn('method', ['va', 'bank_transfer']);
                } else {
                    $query->where('method', $filters['method']);
                }
            })
            ->when($filters['from'] !== '', fn (Builder $query) => $query->whereDate('created_at', '>=', $filters['from']))
            ->when($filters['to'] !== '', fn (Builder $query) => $query->whereDate('created_at', '<=', $filters['to']))
            ->when($filters['q'] !== '', fn (Builder $query) => $query->where(function (Builder $w) use ($filters): void {
                $like = '%'.addcslashes($filters['q'], '%_\\').'%';
                $w->where('order_id', 'like', $like)
                    ->orWhereHas('user', fn (Builder $userQuery) => $userQuery
                        ->where('name', 'like', $like)
                        ->orWhere('email', 'like', $like));
            }));
    }

    /**
     * Cegah CSV formula injection pada aplikasi spreadsheet.
     */
    private function sanitizeCsvCell(string|int|null $value): string
    {
        if ($value === null) {
            return '';
        }

        $text = (string) $value;

        if ($text !== '' && preg_match('/^[=+\-@\t\r]/', $text) === 1) {
            return "'".$text;
        }

        return $text;
    }
}
