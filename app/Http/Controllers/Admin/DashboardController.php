<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JobPost;
use App\Models\JobReport;
use App\Models\Payment;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Ringkasan angka penting dan laporan yang menunggu ditelaah.
     */
    public function index(): View
    {
        $reportThreshold = (int) config('hiring.report_hide_threshold');
        $pendingReports = JobReport::query()->where('status', JobReport::STATUS_NEW)->count();

        $totalPaidRevenue = (int) Payment::query()
            ->where('status', Payment::PAID)
            ->sum('amount');

        $activeMembers = User::query()
            ->whereNotIn('role', ['admin'])
            ->whereNotNull('member_since')
            ->count();

        $pendingPayments = Payment::query()
            ->where('status', Payment::PENDING)
            ->count();

        return view('admin.dashboard', [
            'stats' => [
                [
                    'label' => 'Pencari kerja',
                    'value' => User::query()->whereIn('role', ['seeker', 'employee'])->count(),
                    'url' => route('admin.users.index', ['role' => 'seeker']),
                ],
                [
                    'label' => 'Penyedia kerja (HR)',
                    'value' => User::query()->where('role', 'employer')->count(),
                    'url' => route('admin.users.index', ['role' => 'employer']),
                ],
                [
                    'label' => 'Perusahaan terverifikasi',
                    'value' => User::query()->where('role', 'employer')->whereNotNull('company_verified_at')->count(),
                    'url' => route('admin.companies.index', ['filter' => 'verified']),
                ],
                [
                    'label' => 'Lowongan tayang',
                    'value' => JobPost::query()->visible()->count(),
                    'url' => route('admin.jobs.index'),
                ],
                [
                    'label' => 'Lowongan disembunyikan',
                    'value' => JobPost::query()
                        ->where(function ($query) use ($reportThreshold): void {
                            $query->whereNotNull('hidden_at')
                                ->orHas('openReports', '>=', $reportThreshold);
                        })
                        ->count(),
                    'url' => route('admin.jobs.index', ['hidden' => '1']),
                ],
                [
                    'label' => 'Akun dinonaktifkan',
                    'value' => User::query()->whereNotNull('disabled_at')->count(),
                    'url' => route('admin.users.index', ['status' => 'nonaktif']),
                ],
                [
                    'label' => 'Laporan menunggu ditelaah',
                    'value' => $pendingReports,
                    'url' => route('admin.reports.index'),
                ],
            ],
            'acdStats' => [
                [
                    'label' => 'Total pendapatan lunas',
                    'display' => 'Rp '.number_format($totalPaidRevenue, 0, ',', '.'),
                    'url' => route('admin.payments.index', ['status' => Payment::PAID]),
                ],
                [
                    'label' => 'Member aktif',
                    'display' => number_format($activeMembers, 0, ',', '.'),
                    'url' => route('admin.memberships.index', ['membership' => 'member']),
                ],
                [
                    'label' => 'Tagihan pending',
                    'display' => number_format($pendingPayments, 0, ',', '.'),
                    'url' => route('admin.payments.index', ['status' => Payment::PENDING]),
                ],
            ],
            'pendingReports' => $pendingReports,
            'latestReports' => JobReport::query()
                ->where('status', JobReport::STATUS_NEW)
                ->with('jobPost:id,title,company')
                ->latest()
                ->limit(5)
                ->get(),
        ]);
    }
}
