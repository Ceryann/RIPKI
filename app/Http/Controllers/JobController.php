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

    public const INDUSTRIES = [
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

        $mapData = $this->buildMapData($appliedJobIds);

        return view('loker', [
            'jobs' => $jobs,
            'appliedJobIds' => $appliedJobIds,
            'cat' => $cat,
            'q' => $q,
            'industry' => $industry,
            'loc' => $loc,
            'industries' => self::INDUSTRIES,
            'locations' => self::LOCATIONS,
            'mapData' => $mapData,
            'mapTotal' => array_sum(array_column($mapData, 'total')),
        ]);
    }

    /**
     * Susun lowongan menjadi pohon pulau > provinsi > kota > lowongan
     * untuk peta interaktif. Hanya lowongan yang sudah punya alamat wilayah
     * yang ikut tampil. Peta tidak terpengaruh filter pencarian di atasnya.
     *
     * @param  array<int, int>  $appliedJobIds
     * @return array<string, array{label: string, total: int, provinces: array<int, array<string, mixed>>}>
     */
    private function buildMapData(array $appliedJobIds): array
    {
        $regions = config('regions');

        $jobs = JobPost::query()
            ->whereNotNull('island')
            ->whereNotNull('province')
            ->whereNotNull('city')
            ->orderByDesc('id')
            ->get();

        $map = [];

        foreach ($regions as $islandKey => $island) {
            $islandJobs = $jobs->where('island', $islandKey);

            $provinces = $islandJobs
                ->groupBy('province')
                ->map(function ($provinceJobs, $province) use ($appliedJobIds) {
                    $cities = $provinceJobs
                        ->groupBy('city')
                        ->map(function ($cityJobs, $city) use ($appliedJobIds) {
                            return [
                                'name' => $city,
                                'total' => $cityJobs->count(),
                                'jobs' => $cityJobs->map(fn (JobPost $job) => [
                                    'id' => $job->id,
                                    'title' => $job->title,
                                    'company' => $job->company,
                                    'salary' => $job->salary,
                                    'type' => $job->job_type,
                                    'badge' => $job->badge,
                                    'address' => $job->address,
                                    'applied' => in_array($job->id, $appliedJobIds, true),
                                ])->values()->all(),
                            ];
                        })
                        ->sortByDesc('total')
                        ->values()
                        ->all();

                    return [
                        'name' => $province,
                        'total' => $provinceJobs->count(),
                        'cities' => $cities,
                    ];
                })
                ->sortByDesc('total')
                ->values()
                ->all();

            $map[$islandKey] = [
                'label' => $island['label'],
                'total' => $islandJobs->count(),
                'provinces' => $provinces,
            ];
        }

        return $map;
    }
}
