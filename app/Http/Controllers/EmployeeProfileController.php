<?php

namespace App\Http\Controllers;

use App\Models\EmployeeProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class EmployeeProfileController extends Controller
{
    /**
     * Halaman Profil Pelamar: nama, foto, bio, about, experience, education,
     * licenses & certifications (portofolio), dan skill.
     */
    public function show(Request $request): View
    {
        $user = $request->user();
        $profile = $user->employeeProfile ?? new EmployeeProfile(['user_id' => $user->id]);

        return view('employee.profile', [
            'user' => $user,
            'profile' => $profile,
        ]);
    }

    /**
     * Perbarui data profil pelamar (nama, foto, bio, about, experience, education, skill).
     */
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'bio' => ['nullable', 'string', 'max:255'],
            'about' => ['nullable', 'string', 'max:3000'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'experiences' => ['nullable', 'array', 'max:20'],
            'experiences.*.role' => ['nullable', 'string', 'max:150'],
            'experiences.*.company' => ['nullable', 'string', 'max:150'],
            'experiences.*.period' => ['nullable', 'string', 'max:100'],
            'experiences.*.description' => ['nullable', 'string', 'max:1000'],
            'educations' => ['nullable', 'array', 'max:20'],
            'educations.*.school' => ['nullable', 'string', 'max:150'],
            'educations.*.degree' => ['nullable', 'string', 'max:150'],
            'educations.*.period' => ['nullable', 'string', 'max:100'],
            'educations.*.description' => ['nullable', 'string', 'max:1000'],
            'skills_text' => ['nullable', 'string', 'max:1500'],
            'skills' => ['nullable', 'array', 'max:40'],
            'skills.*' => ['nullable', 'string', 'max:60'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.max' => 'Nama lengkap maksimal 255 karakter.',
            'photo.image' => 'Foto profil harus berupa gambar (JPG, PNG, atau WEBP).',
            'photo.mimes' => 'Format foto profil harus JPG, PNG, atau WEBP.',
            'photo.max' => 'Ukuran foto profil maksimal 2 MB.',
        ]);

        $user = $request->user();
        $user->update(['name' => trim($validated['name'])]);

        $profile = EmployeeProfile::query()->firstOrNew(['user_id' => $user->id]);

        if ($request->hasFile('photo')) {
            if ($profile->photo_path) {
                Storage::disk(EmployeeProfile::MEDIA_DISK)->delete($profile->photo_path);
            }

            $ext = strtolower($request->file('photo')->getClientOriginalExtension() ?: 'jpg');
            $profile->photo_path = $request->file('photo')->storeAs(
                'profile-photos',
                $user->id.'-'.Str::ulid().'.'.$ext,
                EmployeeProfile::MEDIA_DISK
            );
        }

        if ($request->exists('bio')) {
            $profile->bio = filled($validated['bio'] ?? null) ? trim($validated['bio']) : null;
        }

        if ($request->exists('about')) {
            $profile->about = filled($validated['about'] ?? null) ? trim($validated['about']) : null;
        }

        if ($request->exists('experiences') || $request->boolean('has_profile_sections')) {
            $profile->experiences = $this->cleanEntries(
                $validated['experiences'] ?? [],
                ['role', 'company', 'period', 'description'],
                ['role', 'company']
            );
        }

        if ($request->exists('educations') || $request->boolean('has_profile_sections')) {
            $profile->educations = $this->cleanEntries(
                $validated['educations'] ?? [],
                ['school', 'degree', 'period', 'description'],
                ['school', 'degree']
            );
        }

        if ($request->exists('skills_text')) {
            $rawSkills = explode(',', (string) ($validated['skills_text'] ?? ''));
            $profile->skills = collect($rawSkills)
                ->map(fn (string $item) => trim($item))
                ->filter()
                ->unique(fn (string $item) => mb_strtolower($item))
                ->take(40)
                ->values()
                ->all();
        } elseif ($request->exists('skills')) {
            $profile->skills = collect($validated['skills'] ?? [])
                ->map(fn (?string $item) => trim((string) $item))
                ->filter()
                ->unique(fn (string $item) => mb_strtolower($item))
                ->take(40)
                ->values()
                ->all();
        }

        $profile->save();

        return back()->with('profile_status', 'Profil berhasil diperbarui.');
    }

    /**
     * Tampilkan foto profil milik pelamar yang sedang login.
     */
    public function photo(Request $request): StreamedResponse
    {
        $path = $request->user()->employeeProfile?->photo_path;

        abort_unless($path && Storage::disk(EmployeeProfile::MEDIA_DISK)->exists($path), 404);

        return Storage::disk(EmployeeProfile::MEDIA_DISK)->response($path, null, [
            'Cache-Control' => 'private, max-age=3600',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    /**
     * Hapus foto profil pelamar.
     */
    public function destroyPhoto(Request $request): RedirectResponse
    {
        $profile = $request->user()->employeeProfile;

        if ($profile?->photo_path) {
            Storage::disk(EmployeeProfile::MEDIA_DISK)->delete($profile->photo_path);
            $profile->update(['photo_path' => null]);
        }

        return back()->with('profile_status', 'Foto profil berhasil dihapus.');
    }

    /**
     * Tambahkan lisensi atau sertifikat (beserta unggahan file portofolio opsional).
     */
    public function storeCertification(Request $request): RedirectResponse
    {
        $validated = $request->validateWithBag('certification', [
            'cert_name' => ['required', 'string', 'max:255'],
            'cert_issuer' => ['required', 'string', 'max:255'],
            'cert_issue_date' => ['nullable', 'string', 'max:60'],
            'cert_url' => ['nullable', 'url', 'max:500'],
            'cert_file' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'cert_name.required' => 'Nama lisensi atau sertifikat wajib diisi.',
            'cert_issuer.required' => 'Lembaga penerbit wajib diisi.',
            'cert_url.url' => 'URL kredensial harus berupa tautan yang valid (diawali https://).',
            'cert_file.mimes' => 'File sertifikat harus berupa PDF, JPG, PNG, atau WEBP.',
            'cert_file.max' => 'Ukuran file sertifikat maksimal 5 MB.',
        ]);

        $user = $request->user();
        $profile = EmployeeProfile::query()->firstOrNew(['user_id' => $user->id]);

        $filePath = null;
        $fileName = null;

        if ($request->hasFile('cert_file')) {
            $file = $request->file('cert_file');
            $ext = strtolower($file->getClientOriginalExtension() ?: 'pdf');
            $filePath = $file->storeAs(
                'certificates',
                $user->id.'-'.Str::ulid().'.'.$ext,
                EmployeeProfile::MEDIA_DISK
            );
            $fileName = Str::limit($file->getClientOriginalName(), 120, '');
        }

        $certifications = $profile->certifications ?? [];
        $certifications[] = [
            'id' => (string) Str::ulid(),
            'name' => trim($validated['cert_name']),
            'issuer' => trim($validated['cert_issuer']),
            'issue_date' => filled($validated['cert_issue_date'] ?? null) ? trim($validated['cert_issue_date']) : null,
            'credential_url' => filled($validated['cert_url'] ?? null) ? trim($validated['cert_url']) : null,
            'file_path' => $filePath,
            'file_name' => $fileName,
        ];

        $profile->certifications = $certifications;
        $profile->save();

        return back()->with('cert_status', 'Lisensi & sertifikat berhasil ditambahkan.');
    }

    /**
     * Lihat atau unduh file sertifikat portofolio milik pelamar sendiri.
     */
    public function downloadCertification(Request $request, string $certId): StreamedResponse
    {
        $cert = collect($request->user()->employeeProfile?->certifications ?? [])
            ->firstWhere('id', $certId);

        $path = $cert['file_path'] ?? null;

        abort_unless($path && Storage::disk(EmployeeProfile::MEDIA_DISK)->exists($path), 404);

        return Storage::disk(EmployeeProfile::MEDIA_DISK)->response($path, $cert['file_name'] ?? null, [
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store',
        ]);
    }

    /**
     * Hapus satu lisensi / sertifikat beserta file unggahannya.
     */
    public function destroyCertification(Request $request, string $certId): RedirectResponse
    {
        $profile = $request->user()->employeeProfile;
        abort_unless($profile !== null, 404);

        $remaining = [];
        $found = false;

        foreach ($profile->certifications ?? [] as $cert) {
            if (($cert['id'] ?? null) === $certId) {
                $found = true;
                if (! empty($cert['file_path'])) {
                    Storage::disk(EmployeeProfile::MEDIA_DISK)->delete($cert['file_path']);
                }

                continue;
            }
            $remaining[] = $cert;
        }

        abort_unless($found, 404);

        $profile->update(['certifications' => $remaining]);

        return back()->with('cert_status', 'Lisensi & sertifikat berhasil dihapus.');
    }

    /**
     * Bersihkan daftar baris pengalaman / pendidikan dan buang baris kosong.
     *
     * @param  array<int, array<string, mixed>>  $rows
     * @param  array<int, string>  $fields
     * @param  array<int, string>  $requiredAny
     * @return array<int, array<string, string>>
     */
    private function cleanEntries(array $rows, array $fields, array $requiredAny): array
    {
        $cleaned = [];

        foreach ($rows as $row) {
            if (! is_array($row)) {
                continue;
            }

            $entry = [];
            foreach ($fields as $field) {
                $entry[$field] = trim((string) ($row[$field] ?? ''));
            }

            $hasValue = false;
            foreach ($requiredAny as $key) {
                if ($entry[$key] !== '') {
                    $hasValue = true;
                    break;
                }
            }

            if ($hasValue) {
                $cleaned[] = $entry;
            }
        }

        return $cleaned;
    }
}
