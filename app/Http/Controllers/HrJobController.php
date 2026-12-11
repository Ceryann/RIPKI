<?php

namespace App\Http\Controllers;

use App\Models\JobPost;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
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
     * Form pasang lowongan.
     */
    public function create(): View
    {
        return view('hr.pasang-lowongan', [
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
    public function store(Request $request): RedirectResponse
    {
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
