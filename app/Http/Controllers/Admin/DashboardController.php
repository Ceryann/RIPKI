<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JobPost;
use App\Models\JobReport;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Ringkasan angka penting dan laporan yang menunggu ditelaah.
     */
    public function index(): View
    {
        return view('admin.dashboard', [
            'stats' => [
                'Pencari kerja' => User::query()->whereIn('role', ['seeker', 'employee'])->count(),
                'Penyedia kerja (HR)' => User::query()->where('role', 'employer')->count(),
                'Perusahaan terverifikasi' => User::query()->where('role', 'employer')->whereNotNull('company_verified_at')->count(),
                'Lowongan tayang' => JobPost::query()->visible()->count(),
                'Lowongan disembunyikan' => JobPost::query()->whereNotNull('hidden_at')->count(),
                'Akun dinonaktifkan' => User::query()->whereNotNull('disabled_at')->count(),
            ],
            'pendingReports' => JobReport::query()->where('status', JobReport::STATUS_NEW)->count(),
            'latestReports' => JobReport::query()
                ->where('status', JobReport::STATUS_NEW)
                ->with('jobPost:id,title,company')
                ->latest()
                ->limit(5)
                ->get(),
        ]);
    }
}
