<?php

namespace App\Http\Controllers;

use App\Models\CvProfile;
use App\Models\EmployeeProfile;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Barryvdh\DomPDF\PDF as DomPdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CvBuilderController extends Controller
{
    /**
     * Form pembuat CV (terisi otomatis kalau pernah disimpan).
     */
    public function show(Request $request): View
    {
        $user = $request->user();
        $saved = $user->cvProfile()->first();
        $employeeProfile = $user->employeeProfile()->first();

        return view('employee.cv-builder', [
            'user' => $user,
            'hasSavedCv' => $saved !== null,
            'hasProfileData' => $this->hasImportableProfileData($employeeProfile),
            'savedAt' => $saved?->updated_at,
            'data' => $saved?->data ?? [
                'name' => $user->name,
                'email' => $user->email,
                'lang' => 'id',
            ],
        ]);
    }

    /**
     * Impor data dari halaman Profil Pelamar ke formulir CV ATS tanpa menimpa data tersimpan sebelum user klik Simpan.
     */
    public function importFromProfile(Request $request): RedirectResponse
    {
        $user = $request->user();
        $employeeProfile = $user->employeeProfile()->first();

        if (! $this->hasImportableProfileData($employeeProfile)) {
            return redirect()
                ->route('employee.cv.builder')
                ->with('cv_import_error', 'Belum ada data di Profil Anda. Lengkapi halaman Profil terlebih dahulu.');
        }

        $saved = $user->cvProfile()->first();
        $base = $saved?->data ?? [
            'name' => $user->name,
            'email' => $user->email,
            'lang' => 'id',
        ];

        $imported = $this->extractFromEmployeeProfile($user, $employeeProfile);
        $merged = array_merge($base, $imported);

        return redirect()
            ->route('employee.cv.builder')
            ->withInput($merged)
            ->with('cv_import_status', 'Data dari Profil berhasil diimpor ke formulir. Periksa kembali lalu klik Simpan Data.');
    }

    /**
     * Simpan data CV tanpa membuat PDF.
     */
    public function save(Request $request): RedirectResponse
    {
        $this->store($request, $this->cleaned($request));

        return back()->with('cv_status', 'Data CV ATS berhasil disimpan dan siap digunakan untuk melamar.');
    }

    /**
     * Buat PDF ATS. ?download=1 untuk unduh, selain itu tampil di tab baru.
     */
    public function pdf(Request $request): Response
    {
        $data = $this->cleaned($request);
        $this->store($request, $data);

        $pdf = self::renderPdf($data);
        $slug = Str::slug($data['name']) ?: 'pelamar';
        $filename = 'CV-'.$slug.'.pdf';

        return $request->boolean('download')
            ? $pdf->download($filename)
            : $pdf->stream($filename);
    }

    /**
     * Render dokumen PDF ATS dari array data CV tersimpan.
     *
     * @param  array<string, mixed>  $data
     */
    public static function renderPdf(array $data): DomPdf
    {
        return Pdf::loadView('employee.cv-pdf', ['cv' => self::forPdf($data)])
            ->setPaper('a4');
    }

    /**
     * Cek apakah profil pelamar memiliki minimal satu data yang bisa diimpor ke CV.
     */
    private function hasImportableProfileData(?EmployeeProfile $profile): bool
    {
        if (! $profile) {
            return false;
        }

        return filled($profile->bio)
            || filled($profile->about)
            || ! empty($profile->experiences)
            || ! empty($profile->educations)
            || ! empty($profile->skills)
            || ! empty($profile->certifications);
    }

    /**
     * Petakan data EmployeeProfile menjadi format field formulir CV ATS.
     *
     * @return array<string, mixed>
     */
    private function extractFromEmployeeProfile(User $user, EmployeeProfile $profile): array
    {
        $mapped = [
            'name' => Str::limit(trim($user->name), 100, ''),
            'email' => $user->email,
        ];

        if (filled($profile->bio)) {
            $mapped['headline'] = Str::limit(trim((string) $profile->bio), 100, '');
        }

        if (filled($profile->about)) {
            $mapped['summary'] = Str::limit(trim((string) $profile->about), 800, '');
        }

        if (! empty($profile->experiences)) {
            $mapped['experiences'] = collect($profile->experiences)
                ->filter(fn ($row) => is_array($row) && (filled($row['role'] ?? null) || filled($row['company'] ?? null)))
                ->take(10)
                ->map(function (array $row): array {
                    [$start, $end] = $this->splitPeriod($row['period'] ?? null);

                    return [
                        'title' => Str::limit(trim((string) ($row['role'] ?? '')), 120, ''),
                        'company' => Str::limit(trim((string) ($row['company'] ?? '')), 120, ''),
                        'location' => '',
                        'start' => $start,
                        'end' => $end,
                        'bullets' => Str::limit(trim((string) ($row['description'] ?? '')), 1500, ''),
                    ];
                })
                ->values()
                ->all();
        }

        if (! empty($profile->educations)) {
            $mapped['educations'] = collect($profile->educations)
                ->filter(fn ($row) => is_array($row) && (filled($row['school'] ?? null) || filled($row['degree'] ?? null)))
                ->take(6)
                ->map(function (array $row): array {
                    [$start, $end] = $this->splitPeriod($row['period'] ?? null);

                    return [
                        'school' => Str::limit(trim((string) ($row['school'] ?? '')), 150, ''),
                        'degree' => Str::limit(trim((string) ($row['degree'] ?? '')), 150, ''),
                        'start' => $start,
                        'end' => $end,
                        'gpa' => '',
                    ];
                })
                ->values()
                ->all();
        }

        if (! empty($profile->skills)) {
            $skills = collect($profile->skills)
                ->map(fn ($item) => trim((string) $item))
                ->filter()
                ->implode(', ');

            if ($skills !== '') {
                $mapped['skills'] = Str::limit($skills, 600, '');
            }
        }

        if (! empty($profile->certifications)) {
            $certLines = collect($profile->certifications)
                ->filter(fn ($cert) => is_array($cert) && filled($cert['name'] ?? null))
                ->map(function (array $cert): string {
                    $line = trim((string) $cert['name']);

                    if (filled($cert['issuer'] ?? null)) {
                        $line .= ' - '.trim((string) $cert['issuer']);
                    }

                    if (filled($cert['issue_date'] ?? null)) {
                        $line .= ' ('.trim((string) $cert['issue_date']).')';
                    }

                    return $line;
                })
                ->implode("\n");

            if ($certLines !== '') {
                $mapped['certifications'] = Str::limit($certLines, 600, '');
            }
        }

        return $mapped;
    }

    /**
     * Pisahkan string periode profil (mis. "Jan 2023 - Sekarang") menjadi [mulai, selesai].
     *
     * @return array{0: string, 1: string}
     */
    private function splitPeriod(?string $period): array
    {
        $raw = trim((string) $period);
        if ($raw === '') {
            return ['', ''];
        }

        $parts = preg_split('/\s*(?:–|—|-|\bs\.?d\.?\b|\bs\/d\b)\s*/iu', $raw, 2) ?: [$raw];
        $start = Str::limit(trim($parts[0]), 30, '');
        $end = isset($parts[1]) ? trim($parts[1]) : '';

        if (in_array(mb_strtolower($end), ['sekarang', 'present', 'saat ini', 'now', 'current'], true)) {
            $end = '';
        } else {
            $end = Str::limit($end, 30, '');
        }

        return [$start, $end];
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function store(Request $request, array $data): void
    {
        CvProfile::updateOrCreate(
            ['user_id' => $request->user()->id],
            ['data' => $data],
        );
    }

    /**
     * @return array<string, array<int, string>>
     */
    private function rules(): array
    {
        return [
            'lang' => ['nullable', 'in:id,en'],
            'name' => ['required', 'string', 'max:100'],
            'headline' => ['nullable', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['required', 'string', 'max:30'],
            'city' => ['nullable', 'string', 'max:100'],
            'linkedin' => ['nullable', 'string', 'max:200'],
            'summary' => ['nullable', 'string', 'max:800'],
            'skills' => ['nullable', 'string', 'max:600'],
            'languages' => ['nullable', 'string', 'max:300'],
            'certifications' => ['nullable', 'string', 'max:600'],

            'experiences' => ['nullable', 'array', 'max:10'],
            'experiences.*.title' => ['nullable', 'string', 'max:120'],
            'experiences.*.company' => ['nullable', 'string', 'max:120'],
            'experiences.*.location' => ['nullable', 'string', 'max:100'],
            'experiences.*.start' => ['nullable', 'string', 'max:30'],
            'experiences.*.end' => ['nullable', 'string', 'max:30'],
            'experiences.*.bullets' => ['nullable', 'string', 'max:1500'],

            'educations' => ['nullable', 'array', 'max:6'],
            'educations.*.school' => ['nullable', 'string', 'max:150'],
            'educations.*.degree' => ['nullable', 'string', 'max:150'],
            'educations.*.start' => ['nullable', 'string', 'max:30'],
            'educations.*.end' => ['nullable', 'string', 'max:30'],
            'educations.*.gpa' => ['nullable', 'string', 'max:20'],
        ];
    }

    /**
     * @return array<string, string>
     */
    private function messages(): array
    {
        return [
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.max' => 'Nama lengkap maksimal 100 karakter.',
            'email.required' => 'Email aktif wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'phone.required' => 'Nomor HP / WhatsApp wajib diisi.',
            'phone.max' => 'Nomor HP maksimal 30 karakter.',
            'summary.max' => 'Ringkasan profesional maksimal 800 karakter.',
            'lang.in' => 'Bahasa CV harus Indonesia atau English.',
        ];
    }

    /**
     * Validasi, lalu buang baris pengalaman/pendidikan yang kosong.
     *
     * @return array<string, mixed>
     */
    private function cleaned(Request $request): array
    {
        $data = $request->validate($this->rules(), $this->messages());
        $data['lang'] = $data['lang'] ?? 'id';

        $required = [
            'experiences' => ['title', 'company'],
            'educations' => ['school', 'degree'],
        ];

        foreach ($required as $key => $fields) {
            $data[$key] = collect($data[$key] ?? [])
                ->filter(fn ($row) => is_array($row) && collect($fields)->contains(fn ($f) => filled($row[$f] ?? null)))
                ->values()
                ->all();
        }

        return $data;
    }

    /**
     * Susun data mentah menjadi bentuk siap cetak.
     *
     * @param  array<string, mixed>  $d
     * @return array<string, mixed>
     */
    public static function forPdf(array $d): array
    {
        $present = ($d['lang'] ?? 'id') === 'en' ? 'Present' : 'Sekarang';

        $lines = fn (?string $v) => collect(preg_split('/\R/', (string) $v) ?: [])
            ->map(fn ($l) => trim((string) preg_replace('/^[\-\*•·]+\s*/u', '', trim($l))))
            ->filter()
            ->values()
            ->all();

        $csv = fn (?string $v) => collect(preg_split('/[,\n]/', (string) $v) ?: [])
            ->map(fn ($s) => trim($s))
            ->filter()
            ->values()
            ->all();

        $period = fn (?string $s, ?string $e) => filled($s)
            ? trim((string) $s).' - '.(filled($e) ? trim((string) $e) : $present)
            : trim((string) $e);

        $d['contact'] = array_values(array_filter([
            $d['city'] ?? null,
            $d['phone'] ?? null,
            $d['email'] ?? null,
            $d['linkedin'] ?? null,
        ], fn ($item) => filled($item)));

        $d['experiences'] = array_map(fn ($x) => $x + [
            'period' => $period($x['start'] ?? null, $x['end'] ?? null),
            'bullet_list' => $lines($x['bullets'] ?? null),
        ], $d['experiences'] ?? []);

        $d['educations'] = array_map(fn ($x) => $x + [
            'period' => $period($x['start'] ?? null, $x['end'] ?? null),
        ], $d['educations'] ?? []);

        $d['skill_list'] = $csv($d['skills'] ?? null);
        $d['language_list'] = $csv($d['languages'] ?? null);
        $d['cert_list'] = $lines($d['certifications'] ?? null);

        return $d;
    }
}
