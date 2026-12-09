<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\JobPost;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class JobController extends Controller
{
    private const TABS = ['freshgrad', 'bumn', 'profesional', 'remote'];

    private const INDUSTRIES = [
        'tech' => 'Teknologi & Digital',
        'bumn' => 'BUMN & Finansial Perbankan',
        'fmcg' => 'FMCG & Manufaktur',
        'logistik' => 'Logistik & Supply Chain',
    ];

    private const LOCATIONS = [
        'jakarta' => 'DKI Jakarta',
        'bandung' => 'Bandung',
        'surabaya' => 'Surabaya',
        'medan' => 'Medan',
        'remote' => 'Remote (Seluruh Indonesia)',
    ];

    /**
     * Halaman bursa lowongan dengan filter di sisi server.
     */
    public function index(Request $request): View|RedirectResponse
    {
        // HR (employer) tidak memakai bursa pencari kerja, arahkan ke dashboard HR
        if ($request->user()?->role === 'employer') {
            return redirect()->route('hr.dashboard');
        }

        $cat = $request->query('cat');
        $cat = is_string($cat) && in_array($cat, self::TABS, true) ? $cat : 'all';

        $q = $request->query('q');
        $q = is_string($q) ? trim($q) : '';

        $industry = $request->query('industry');
        $industry = is_string($industry) && isset(self::INDUSTRIES[$industry]) ? $industry : '';

        $loc = $request->query('loc');
        $loc = is_string($loc) && isset(self::LOCATIONS[$loc]) ? $loc : '';

        // Escape karakter khusus LIKE (% dan _) dari input pengguna
        $like = fn (string $value) => '%'.addcslashes($value, '%_\\').'%';

        $jobs = JobPost::query()
            ->when($cat !== 'all', fn ($query) => $query->where('category', 'like', $like($cat)))
            ->when($industry !== '', fn ($query) => $query->where('category', 'like', $like($industry)))
            ->when($loc === 'remote', fn ($query) => $query->where('category', 'like', $like('remote')))
            ->when($loc !== '' && $loc !== 'remote', fn ($query) => $query->where('location', 'like', $like($loc)))
            ->when($q !== '', function ($query) use ($q, $like) {
                $query->where(function ($w) use ($q, $like) {
                    $w->where('title', 'like', $like($q))
                        ->orWhere('company', 'like', $like($q))
                        ->orWhere('location', 'like', $like($q))
                        ->orWhere('perk', 'like', $like($q));
                });
            })
            ->orderByDesc('id')
            ->get();

        $appliedJobIds = $request->user()
            ? Application::query()
                ->where('user_id', $request->user()->id)
                ->pluck('job_post_id')
                ->all()
            : [];

        return view('loker', [
            'jobs' => $jobs,
            'appliedJobIds' => $appliedJobIds,
            'cat' => $cat,
            'q' => $q,
            'industry' => $industry,
            'loc' => $loc,
            'industries' => self::INDUSTRIES,
            'locations' => self::LOCATIONS,
        ]);
    }
}