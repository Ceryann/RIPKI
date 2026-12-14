<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\JobPost;
use App\Services\ApplicationQuota;
use App\Services\EmployerResponsiveness;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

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
     * Tampilkan gambar sampul lowongan yang diunggah oleh HR.
     */
    public function image(string $filename): StreamedResponse
    {
        abort_unless((bool) preg_match('/^[A-Za-z0-9\-]+\.(jpg|jpeg|png|webp)$/', $filename), 404);

        $path = JobPost::IMAGE_DIR.'/'.$filename;
        abort_unless(Storage::disk(JobPost::IMAGE_DISK)->exists($path), 404);

        return Storage::disk(JobPost::IMAGE_DISK)->response($path, null, [
            'Cache-Control' => 'public, max-age=86400',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    /**
     * Halaman bursa lowongan dengan filter di sisi server.
     */
    public function index(Request $request): View|RedirectResponse
    {
        // HR dan admin tidak memakai bursa pencari kerja, arahkan ke dashboard masing-masing
        if (in_array($request->user()?->role, ['employer', 'admin'], true)) {
            return redirect()->route($request->user()->homeRoute());
        }

        $cat = $request->query('cat');
        $cat = is_string($cat) && in_array($cat, self::TABS, true) ? $cat : 'all';

        $q = $request->query('q');
        $q = is_string($q) ? trim($q) : '';

        $industry = $request->query('industry');
        $industry = is_string($industry) && isset(self::INDUSTRIES[$industry]) ? $industry : '';

        $loc = $request->query('loc');
        $loc = is_string($loc) && isset(self::LOCATIONS[$loc]) ? $loc : '';

        $verifiedOnly = $request->boolean('verified');

        $jobs = JobPost::query()
            ->visible()
            ->with('employer:id,company_verified_at')
            ->when($verifiedOnly, fn ($query) => $query->whereHas('employer', fn ($employer) => $employer->whereNotNull('company_verified_at')))
            ->when($cat !== 'all', fn ($query) => $query->where('category', 'like', $this->like($cat)))
            ->when($industry !== '', fn ($query) => $query->where('category', 'like', $this->like($industry)))
            ->when($loc === 'remote', fn ($query) => $query->where('category', 'like', $this->like('remote')))
            ->when($loc !== '' && $loc !== 'remote', fn ($query) => $query->where('location', 'like', $this->like($loc)))
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($w) use ($q) {
                    $w->where('title', 'like', $this->like($q))
                        ->orWhere('company', 'like', $this->like($q))
                        ->orWhere('location', 'like', $this->like($q))
                        ->orWhere('perk', 'like', $this->like($q));
                });
            })
            ->orderByRaw("CASE WHEN image_url IS NOT NULL AND image_url != '' THEN 0 ELSE 1 END ASC")
            ->orderByDesc('id')
            ->get();

        $appliedJobIds = $request->user()
            ? Application::query()
                ->where('user_id', $request->user()->id)
                ->pluck('job_post_id')
                ->all()
            : [];

        $mapJobs = $this->buildMapJobs($appliedJobIds);
        $cvProfile = $request->user()?->cvProfile()->first();

        return view('loker', [
            'jobs' => $jobs,
            'employerReports' => app(EmployerResponsiveness::class)->forEmployers($jobs->pluck('user_id')->filter()->all()),
            'appliedJobIds' => $appliedJobIds,
            'cvProfile' => $cvProfile,
            'quotaRemaining' => app(ApplicationQuota::class)->remaining($request->user()),
            'cat' => $cat,
            'q' => $q,
            'industry' => $industry,
            'loc' => $loc,
            'verifiedOnly' => $verifiedOnly,
            'industries' => self::INDUSTRIES,
            'locations' => self::LOCATIONS,
            'mapJobs' => $mapJobs,
            'mapVersion' => $this->mapVersion(),
        ]);
    }

    /**
     * Halaman detail satu lowongan.
     */
    public function show(Request $request, JobPost $jobPost): View|RedirectResponse
    {
        // HR dan admin tidak memakai bursa pencari kerja, arahkan ke dashboard masing-masing
        if (in_array($request->user()?->role, ['employer', 'admin'], true)) {
            return redirect()->route($request->user()->homeRoute());
        }

        $jobPost->loadMissing('employer:id,company_verified_at,member_since');

        $alreadyApplied = Application::query()
            ->where('job_post_id', $jobPost->id)
            ->where('user_id', $request->user()->id)
            ->exists();

        // Lowongan yang sedang ditinjau atau kuota pelamarnya penuh (HR non-member)
        // hanya masih bisa dibuka oleh yang sudah melamar.
        abort_if(($jobPost->isHidden() || $jobPost->hasReachedFreeApplicantLimit()) && ! $alreadyApplied, 404);

        // Lowongan serupa: yang kategorinya punya kata kunci sama
        $tokens = array_values(array_filter(explode(' ', (string) $jobPost->category)));

        $related = JobPost::query()
            ->visible()
            ->with('employer:id,company_verified_at')
            ->where('id', '!=', $jobPost->id)
            ->when($tokens !== [], function ($query) use ($tokens) {
                $query->where(function ($w) use ($tokens) {
                    foreach ($tokens as $token) {
                        $w->orWhere('category', 'like', $this->like($token));
                    }
                });
            })
            ->orderByDesc('id')
            ->limit(3)
            ->get();

        return view('loker-detail', [
            'job' => $jobPost,
            'employerReport' => $jobPost->user_id ? app(EmployerResponsiveness::class)->for($jobPost->user_id) : null,
            'alreadyApplied' => $alreadyApplied,
            'related' => $related,
            'quotaRemaining' => app(ApplicationQuota::class)->remaining($request->user()),
            'cvProfile' => $request->user()?->cvProfile()->first(),
        ]);
    }

    /**
     * Escape karakter khusus LIKE (% dan _) dari input pengguna.
     */
    private function like(string $value): string
    {
        return '%'.addcslashes($value, '%_\\').'%';
    }

    /**
     * Data lowongan untuk peta 3D (JSON). Dipanggil berkala oleh peta di /loker
     * supaya lowongan baru atau yang ditutup langsung ikut berubah tanpa memuat ulang halaman.
     */
    public function mapData(Request $request): JsonResponse
    {
        $appliedJobIds = Application::query()
            ->where('user_id', $request->user()->id)
            ->pluck('job_post_id')
            ->all();

        return response()
            ->json([
                'version' => $this->mapVersion(),
                'generated_at' => now()->toIso8601String(),
                'jobs' => $this->buildMapJobs($appliedJobIds),
            ])
            ->header('Cache-Control', 'no-store');
    }

    /**
     * Penanda perubahan data peta. Berubah bila ada lowongan baru, diedit, atau dihapus.
     */
    private function mapVersion(): string
    {
        $rows = JobPost::query()
            ->visible()
            ->whereNotNull('province')
            ->whereNotNull('city')
            ->orderBy('id')
            ->get(['id', 'updated_at']);

        return md5($rows->map(fn (JobPost $job) => $job->id.'-'.$job->updated_at?->timestamp)->implode(','));
    }

    /**
     * Daftar lowongan datar untuk peta. Pengelompokan pulau > provinsi > kota
     * dilakukan di sisi browser. Lowongan tanpa titik koordinat ditaruh di sekitar
     * pusat kotanya dan ditandai `approx` (lokasi perkiraan).
     *
     * @param  array<int, int>  $appliedJobIds
     * @return array<int, array<string, mixed>>
     */
    private function buildMapJobs(array $appliedJobIds): array
    {
        $regions = config('regions');

        return JobPost::query()
            ->visible()
            ->with('employer:id,company_verified_at')
            ->whereNotNull('island')
            ->whereNotNull('province')
            ->whereNotNull('city')
            ->orderByDesc('id')
            ->limit(2000)
            ->get()
            ->filter(fn (JobPost $job) => isset($regions[$job->island]['provinces'][$job->province][$job->city]))
            ->map(function (JobPost $job) use ($regions, $appliedJobIds) {
                $hasPoint = $job->latitude !== null && $job->longitude !== null;
                $lat = $job->latitude;
                $lng = $job->longitude;

                if (! $hasPoint) {
                    [$cityLat, $cityLng] = $regions[$job->island]['provinces'][$job->province][$job->city];

                    // Sebar secara deterministik di sekitar pusat kota agar pin tidak menumpuk.
                    $angle = deg2rad(fmod($job->id * 137.5, 360));
                    $radiusKm = 0.6 + ($job->id % 5) * 0.35;
                    $lat = $cityLat + ($radiusKm * sin($angle)) / 111.32;
                    $lng = $cityLng + ($radiusKm * cos($angle)) / (111.32 * cos(deg2rad($cityLat)));
                }

                return [
                    'id' => $job->id,
                    'title' => $job->title,
                    'company' => $job->company,
                    'verified' => $job->employer?->hasVerifiedCompany() ?? false,
                    'salary' => $job->salary,
                    'type' => $job->job_type,
                    'badge' => $job->badge,
                    'address' => $job->address,
                    'island' => $job->island,
                    'province' => $job->province,
                    'city' => $job->city,
                    'lat' => round($lat, 6),
                    'lng' => round($lng, 6),
                    'approx' => ! $hasPoint,
                    'posted' => $job->created_at?->diffForHumans(),
                    'applied' => in_array($job->id, $appliedJobIds, true),
                    'url' => route('loker.show', $job),
                ];
            })
            ->values()
            ->all();
    }
}
