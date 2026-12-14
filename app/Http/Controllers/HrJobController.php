<?php

namespace App\Http\Controllers;

use App\Models\JobPost;
use App\Services\EmployerResponsiveness;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class HrJobController extends Controller
{
    /** Jenjang karier; kuncinya sama dengan tab kategori di /loker. */
    public const CAREER_LEVELS = [
        'freshgrad' => 'Fresh Graduate',
        'profesional' => 'Profesional',
        'bumn' => 'BUMN & Nasional',
    ];

    public const JOB_TYPES = ['Full-Time', 'Internship'];

    public const WORK_MODES = ['Onsite', 'Hybrid', 'Remote'];

    /**
     * Dashboard utama HR: ringkasan lowongan dan total pelamar dari database.
     */
    public function dashboard(Request $request): View
    {
        $jobs = $request->user()
            ->jobPosts()
            ->withCount('applications')
            ->latest()
            ->get();

        return view('hr.dashboard', [
            'jobs' => $jobs,
            'totalApplicants' => (int) $jobs->sum('applications_count'),
            'badges' => $jobs->pluck('badge')->filter()->unique()->values(),
        ]);
    }

    /**
     * Perbarui detail ringkas lowongan milik HR.
     */
    public function update(Request $request, JobPost $jobPost): RedirectResponse
    {
        abort_unless($jobPost->user_id === $request->user()->id, 403);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'location' => ['required', 'string', 'max:255'],
            'salary' => ['required', 'string', 'max:255'],
            'badge' => ['nullable', 'string', 'max:100'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'image_url' => ['nullable', 'url:http,https', 'max:500'],
            'apply_url' => ['nullable', 'url:http,https', 'max:500'],
        ], [
            'title.required' => 'Nama posisi wajib diisi.',
            'location.required' => 'Lokasi penempatan wajib diisi.',
            'salary.required' => 'Estimasi rentang gaji wajib diisi.',
            'image.image' => 'File gambar sampul harus berupa gambar (JPG, PNG, atau WEBP).',
            'image.mimes' => 'Format gambar sampul harus JPG, PNG, atau WEBP.',
            'image.max' => 'Ukuran gambar sampul maksimal 2 MB.',
            'image_url.url' => 'URL gambar harus berupa tautan yang valid (diawali https:// atau http://).',
            'apply_url.url' => 'Link karier resmi harus berupa tautan yang valid (diawali https:// atau http://).',
        ]);

        $updates = [
            'title' => trim($data['title']),
            'location' => trim($data['location']),
            'salary' => trim($data['salary']),
            'badge' => filled($data['badge'] ?? null) ? trim($data['badge']) : $jobPost->badge,
        ];

        if ($request->exists('apply_url')) {
            $updates['apply_url'] = filled($data['apply_url'] ?? null) ? trim($data['apply_url']) : null;
        }

        $oldRawImage = $jobPost->getRawOriginal('image_url');
        if ($request->hasFile('image')) {
            if (is_string($oldRawImage) && str_starts_with($oldRawImage, JobPost::IMAGE_DIR.'/')) {
                Storage::disk(JobPost::IMAGE_DISK)->delete($oldRawImage);
            }

            $ext = strtolower($request->file('image')->getClientOriginalExtension() ?: 'jpg');
            $updates['image_url'] = $request->file('image')->storeAs(
                JobPost::IMAGE_DIR,
                $request->user()->id.'-'.Str::ulid().'.'.$ext,
                JobPost::IMAGE_DISK
            );
        } elseif ($request->exists('image_url') && filled($data['image_url'] ?? null)) {
            if (is_string($oldRawImage) && str_starts_with($oldRawImage, JobPost::IMAGE_DIR.'/')) {
                Storage::disk(JobPost::IMAGE_DISK)->delete($oldRawImage);
            }

            $updates['image_url'] = trim($data['image_url']);
        }

        $jobPost->update($updates);

        return back()->with('status', 'Lowongan '.$jobPost->title.' berhasil diperbarui.');
    }

    /**
     * Tutup dan hapus lowongan milik HR beserta file CV pelamarnya.
     */
    public function destroy(Request $request, JobPost $jobPost): RedirectResponse
    {
        abort_unless($jobPost->user_id === $request->user()->id, 403);

        $title = $jobPost->title;
        $jobPost->delete();

        return back()->with('status', 'Lowongan '.$title.' telah ditutup dan dihapus.');
    }

    /**
     * Form pasang lowongan.
     */
    public function create(Request $request, EmployerResponsiveness $responsiveness): View
    {
        $user = $request->user();
        $activeJobCount = $user->jobPosts()->count();
        $maxFreeJobs = (int) config('membership.hr_max_jobs');

        return view('hr.pasang-lowongan', [
            'report' => $responsiveness->for($user->id),
            'isMember' => $user->isMember(),
            'activeJobCount' => $activeJobCount,
            'maxFreeJobs' => $maxFreeJobs,
            'maxApplicantsPerJob' => (int) config('membership.hr_max_applicants_per_job'),
            'hrMemberPrice' => (int) config('membership.hr_price'),
            'jobLimitReached' => ! $user->isMember() && $activeJobCount >= $maxFreeJobs,
            'regions' => config('regions'),
            'careerLevels' => self::CAREER_LEVELS,
            'industries' => JobController::INDUSTRIES,
            'jobTypes' => self::JOB_TYPES,
            'workModes' => self::WORK_MODES,
        ]);
    }

    /**
     * Simpan lowongan baru ke tabel job_posts. Alamat wajib diisi,
     * lalu lowongan otomatis muncul di peta pulau pada halaman /loker.
     */
    public function store(Request $request, EmployerResponsiveness $responsiveness): RedirectResponse
    {
        $user = $request->user();

        // HR non-member dibatasi maksimal 5 lowongan aktif.
        $maxFreeJobs = (int) config('membership.hr_max_jobs');
        if (! $user->isMember() && $user->jobPosts()->count() >= $maxFreeJobs) {
            return redirect()
                ->route('hr.pasang')
                ->withInput()
                ->with('member_limit', 'Akun HR non-member dibatasi maksimal '.$maxFreeJobs.' lowongan aktif. Upgrade ke Member HR untuk memasang lowongan tanpa batas.');
        }

        // HR yang menelantarkan banyak lamaran harus membukanya dulu sebelum memasang lowongan baru
        if ($responsiveness->for($user->id)['blocked']) {
            return redirect()->route('hr.pasang')->withInput();
        }

        $regions = config('regions');

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'job_type' => ['required', Rule::in(self::JOB_TYPES)],
            'work_mode' => ['required', Rule::in(self::WORK_MODES)],
            'career_level' => ['required', Rule::in(array_keys(self::CAREER_LEVELS))],
            'industry' => ['required', Rule::in(array_keys(JobController::INDUSTRIES))],
            'island' => ['required', Rule::in(array_keys($regions))],
            'province' => ['required', 'string', 'max:60'],
            'city' => ['required', 'string', 'max:80'],
            'address' => ['required', 'string', 'min:10', 'max:255'],
            'latitude' => ['required', 'numeric', 'between:-11.5,6.5'],
            'longitude' => ['required', 'numeric', 'between:94.5,141.5'],
            'salary' => ['required', 'string', 'max:255'],
            'perk' => ['nullable', 'string', 'max:255'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'image_url' => ['nullable', 'url:http,https', 'max:500'],
            'apply_url' => ['nullable', 'url:http,https', 'max:500'],
            'description' => ['required', 'string', 'max:5000'],
            'requirements' => ['nullable', 'string', 'max:3000'],
        ], [
            'title.required' => 'Nama posisi wajib diisi.',
            'job_type.required' => 'Pilih tipe pekerjaan.',
            'work_mode.required' => 'Pilih sistem kerja.',
            'career_level.required' => 'Pilih jenjang karier.',
            'industry.required' => 'Pilih kategori industri.',
            'island.required' => 'Pilih pulau penempatan.',
            'province.required' => 'Pilih provinsi penempatan.',
            'city.required' => 'Pilih kota penempatan.',
            'address.required' => 'Alamat lengkap wajib diisi.',
            'address.min' => 'Alamat terlalu pendek. Tulis nama jalan, nomor, atau nama gedung.',
            'latitude.required' => 'Tentukan titik lokasi pada peta (geser pin ke lokasi kantor).',
            'longitude.required' => 'Tentukan titik lokasi pada peta (geser pin ke lokasi kantor).',
            'latitude.between' => 'Titik lokasi berada di luar wilayah Indonesia.',
            'longitude.between' => 'Titik lokasi berada di luar wilayah Indonesia.',
            'salary.required' => 'Estimasi rentang gaji wajib diisi.',
            'image.image' => 'File gambar sampul harus berupa gambar (JPG, PNG, atau WEBP).',
            'image.mimes' => 'Format gambar sampul harus JPG, PNG, atau WEBP.',
            'image.max' => 'Ukuran gambar sampul maksimal 2 MB.',
            'image_url.url' => 'URL gambar harus berupa tautan yang valid (diawali https:// atau http://).',
            'apply_url.url' => 'Link karier resmi harus berupa tautan yang valid (diawali https:// atau http://).',
            'description.required' => 'Deskripsi pekerjaan wajib diisi.',
        ]);

        // Pastikan provinsi dan kota benar-benar milik pulau yang dipilih.
        $provinces = $regions[$data['island']]['provinces'];

        if (! array_key_exists($data['province'], $provinces)) {
            throw ValidationException::withMessages([
                'province' => 'Provinsi tidak sesuai dengan pulau yang dipilih.',
            ]);
        }

        if (! array_key_exists($data['city'], $provinces[$data['province']])) {
            throw ValidationException::withMessages([
                'city' => 'Kota tidak sesuai dengan provinsi yang dipilih.',
            ]);
        }

        // Titik pin harus berada di sekitar kota yang dipilih (maks. 120 km dari pusat kota)
        [$cityLat, $cityLng] = $provinces[$data['province']][$data['city']];
        $distanceKm = self::distanceKm($cityLat, $cityLng, (float) $data['latitude'], (float) $data['longitude']);

        if ($distanceKm > 120) {
            throw ValidationException::withMessages([
                'latitude' => 'Titik lokasi terlalu jauh dari kota '.$data['city'].' ('.round($distanceKm).' km). Geser pin ke lokasi yang benar.',
            ]);
        }

        // Kolom category menyimpan beberapa label dipisah spasi,
        // dipakai oleh tab dan filter industri di /loker.
        $category = [$data['career_level'], $data['industry']];
        if ($data['work_mode'] === 'Remote') {
            $category[] = 'remote';
        }

        $description = trim($data['description']);
        if (filled($data['requirements'] ?? null)) {
            $description .= "\n\nKualifikasi & Keahlian:\n".trim($data['requirements']);
        }

        $jobType = $data['job_type'];
        if ($data['work_mode'] !== 'Onsite') {
            $jobType .= ' · '.$data['work_mode'];
        }

        $imageUrl = null;
        if ($request->hasFile('image')) {
            $ext = strtolower($request->file('image')->getClientOriginalExtension() ?: 'jpg');
            $imageUrl = $request->file('image')->storeAs(
                JobPost::IMAGE_DIR,
                $user->id.'-'.Str::ulid().'.'.$ext,
                JobPost::IMAGE_DISK
            );
        } elseif (filled($data['image_url'] ?? null)) {
            $imageUrl = trim($data['image_url']);
        }

        $job = JobPost::create([
            'user_id' => $request->user()->id,
            'title' => trim($data['title']),
            'company' => $request->user()->name,
            'category' => implode(' ', $category),
            'location' => $data['city'].', '.$data['province'],
            'island' => $data['island'],
            'province' => $data['province'],
            'city' => $data['city'],
            'address' => trim($data['address']),
            'latitude' => round((float) $data['latitude'], 7),
            'longitude' => round((float) $data['longitude'], 7),
            'salary' => trim($data['salary']),
            'badge' => self::CAREER_LEVELS[$data['career_level']],
            'job_type' => $jobType,
            'perk' => filled($data['perk'] ?? null) ? trim($data['perk']) : null,
            'image_url' => $imageUrl,
            'apply_url' => filled($data['apply_url'] ?? null) ? trim($data['apply_url']) : null,
            'description' => $description,
        ]);

        return redirect()
            ->route('hr.pasang')
            ->with('post_success', [
                'title' => $job->title,
                'place' => $job->city.', '.$job->province,
            ]);
    }

    /**
     * Jarak dua titik koordinat dalam kilometer (rumus haversine).
     */
    private static function distanceKm(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $earthRadius = 6371.0;
        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);

        $a = sin($dLat / 2) ** 2
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLng / 2) ** 2;

        return $earthRadius * 2 * atan2(sqrt($a), sqrt(1 - $a));
    }
}
