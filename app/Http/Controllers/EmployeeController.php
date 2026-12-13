<?php

namespace App\Http\Controllers;

use App\Mail\PasswordOtpMail;
use App\Models\Application;
use App\Models\JobPost;
use App\Models\PasswordOtp;
use App\Models\User;
use App\Services\ApplicationQuota;
use App\Services\PasswordOtpService;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class EmployeeController extends Controller
{
    /**
     * Disk privat untuk CV: tidak punya URL publik, hanya bisa dibuka lewat controller.
     */
    public const CV_DISK = Application::CV_DISK;

    /**
     * Tampilkan dashboard profil dan riwayat lamaran pelamar.
     */
    public function dashboard(Request $request): View
    {
        $user = $request->user();

        $applications = $user->applications()
            ->with('jobPost')
            ->latest()
            ->get();

        return view('employee.dashboard', [
            'user' => $user,
            'applications' => $applications,
            'hasSavedCv' => $user->cvProfile()->exists(),
        ]);
    }

    /**
     * Perbarui nama profil user employee/pelamar.
     */
    public function updateProfile(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.max' => 'Nama lengkap maksimal 255 karakter.',
        ]);

        $request->user()->update([
            'name' => $validated['name'],
        ]);

        return back()->with('profile_status', 'Nama profil berhasil diperbarui.');
    }

    private const PASSWORD_CHANGE_TTL_MINUTES = 15;

    /**
     * Langkah 1 ubah sandi: cek kata sandi saat ini, kirim OTP, lalu pindah ke halaman OTP.
     */
    public function startPasswordChange(Request $request, PasswordOtpService $otpService): RedirectResponse
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
        ], [
            'current_password.required' => 'Kata sandi saat ini wajib diisi.',
            'current_password.current_password' => 'Kata sandi saat ini tidak sesuai.',
        ]);

        $user = $request->user();
        $result = $otpService->send($user, PasswordOtpMail::PURPOSE_CHANGE);

        if ($result === 'failed') {
            return back()->withErrors(['current_password' => 'Gagal mengirim email kode OTP. Periksa konfigurasi email atau coba beberapa saat lagi.']);
        }

        $request->session()->forget('password_change.verified_until');
        $request->session()->put('password_change.user_id', $user->id);
        $request->session()->put(
            'password_change.started_until',
            now()->addMinutes(PasswordOtp::TTL_MINUTES + 5)->timestamp
        );

        $message = $result === 'cooldown'
            ? 'Gunakan kode OTP yang baru saja dikirim atau tunggu sebentar untuk meminta kode baru.'
            : 'Kode OTP sudah dikirim ke email Anda. Periksa kotak masuk Anda.';

        return redirect()
            ->route('employee.password.verify')
            ->with('status', $message);
    }

    /**
     * Langkah 2 ubah sandi: tampilkan halaman input kode OTP.
     */
    public function showPasswordVerify(Request $request, PasswordOtpService $otpService): View|RedirectResponse
    {
        if (! $this->hasStartedPasswordChange($request)) {
            return $this->redirectToPasswordStart();
        }

        return view('employee.password.verify', [
            'maskedEmail' => $otpService->maskEmail($request->user()->email),
            'ttl' => PasswordOtp::TTL_MINUTES,
        ]);
    }

    /**
     * Langkah 2 ubah sandi: verifikasi kode OTP lalu arahkan ke halaman sandi baru.
     */
    public function verifyPasswordOtp(Request $request, PasswordOtpService $otpService): RedirectResponse
    {
        if (! $this->hasStartedPasswordChange($request)) {
            return $this->redirectToPasswordStart();
        }

        $data = $request->validate([
            'otp' => ['required', 'digits:6'],
        ], [
            'otp.required' => 'Kode OTP wajib diisi.',
            'otp.digits' => 'Kode OTP terdiri dari 6 angka.',
        ]);

        $error = $otpService->verify($request->user()->email, $data['otp']);

        if ($error !== null) {
            return back()->withErrors(['otp' => $error]);
        }

        $request->session()->put(
            'password_change.verified_until',
            now()->addMinutes(self::PASSWORD_CHANGE_TTL_MINUTES)->timestamp
        );
        $request->session()->regenerate();

        return redirect()->route('employee.password.reset');
    }

    /**
     * Langkah 2 (ulang): kirim ulang kode OTP ke email pelamar.
     */
    public function resendPasswordOtp(Request $request, PasswordOtpService $otpService): RedirectResponse
    {
        if (! $this->hasStartedPasswordChange($request)) {
            return $this->redirectToPasswordStart();
        }

        $result = $otpService->send($request->user(), PasswordOtpMail::PURPOSE_CHANGE);

        if ($result === 'failed') {
            return back()->withErrors(['otp' => 'Gagal mengirim ulang email kode OTP. Silakan coba beberapa saat lagi.']);
        }

        $message = $result === 'cooldown'
            ? 'Tunggu sebentar sebelum meminta kode baru.'
            : 'Kode OTP baru sudah dikirim ke email Anda.';

        return back()->with('status', $message);
    }

    /**
     * Langkah 3 ubah sandi: tampilkan form kata sandi baru (hanya setelah OTP terverifikasi).
     */
    public function showPasswordReset(Request $request, PasswordOtpService $otpService): View|RedirectResponse
    {
        if (! $this->isPasswordChangeVerified($request)) {
            return $this->hasStartedPasswordChange($request)
                ? redirect()->route('employee.password.verify')
                : $this->redirectToPasswordStart();
        }

        return view('employee.password.reset', [
            'maskedEmail' => $otpService->maskEmail($request->user()->email),
        ]);
    }

    /**
     * Langkah 3 ubah sandi: simpan kata sandi baru ke database.
     */
    public function updatePassword(Request $request): RedirectResponse
    {
        if (! $this->isPasswordChangeVerified($request)) {
            return $this->redirectToPasswordStart();
        }

        $validated = $request->validate([
            'password' => ['bail', 'required', 'string', 'min:8', Password::defaults(), 'confirmed'],
        ], [
            'password.required' => 'Kata sandi baru wajib diisi.',
            'password.min' => 'Kata sandi baru minimal 8 karakter.',
            'password.uncompromised' => 'Kata sandi ini pernah muncul dalam kebocoran data. Pilih kata sandi lain.',
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
        ]);

        $request->user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        $request->session()->forget('password_change');
        $request->session()->regenerate();

        return redirect()
            ->route('employee.dashboard')
            ->with('password_status', 'Kata sandi berhasil diperbarui.');
    }

    private function hasStartedPasswordChange(Request $request): bool
    {
        $userId = $request->session()->get('password_change.user_id');
        $until = $request->session()->get('password_change.started_until');

        return $userId === $request->user()?->id
            && is_int($until)
            && $until > now()->timestamp;
    }

    private function isPasswordChangeVerified(Request $request): bool
    {
        if ($request->session()->get('password_change.user_id') !== $request->user()?->id) {
            return false;
        }

        $until = $request->session()->get('password_change.verified_until');

        return is_int($until) && $until > now()->timestamp;
    }

    private function redirectToPasswordStart(): RedirectResponse
    {
        return redirect()
            ->route('employee.dashboard')
            ->withErrors(['current_password' => 'Masukkan kata sandi saat ini terlebih dahulu untuk memulai ubah kata sandi.']);
    }

    /**
     * Simpan lamaran kerja dari halaman bursa lowongan ke tabel applications.
     */
    public function apply(Request $request, JobPost $jobPost, ApplicationQuota $quota): RedirectResponse
    {
        $user = $request->user();

        if ($jobPost->isHidden()) {
            return redirect()->route('loker')->with('apply_error', 'Lowongan ini sedang ditinjau dan belum bisa dilamar.');
        }

        if ($jobPost->hasReachedFreeApplicantLimit()) {
            return redirect()->route('loker')->with('apply_error', 'Kuota pelamar untuk lowongan ini sudah penuh.');
        }

        $alreadyApplied = Application::query()
            ->where('job_post_id', $jobPost->id)
            ->where('user_id', $user->id)
            ->exists();

        if ($alreadyApplied) {
            return back()->with('apply_error', 'Anda sudah mengajukan lamaran untuk lowongan ini.');
        }

        $quotaMessage = 'Kuota harian habis: non-member hanya bisa melamar ke '.$quota->limit().' perusahaan per hari. Jadi member untuk melamar tanpa batas, atau coba lagi besok.';

        if (! $quota->allows($user, $jobPost->company)) {
            return back()->with('apply_error', $quotaMessage);
        }

        $cvSource = $request->input('cv_source', 'upload');

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'cv_source' => ['nullable', Rule::in(['upload', 'ats'])],
            'consent' => ['accepted'],
            'cv' => [
                Rule::requiredIf(fn () => $cvSource !== 'ats'),
                'nullable',
                'file',
                'mimes:pdf',
                'max:5120',
            ],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email aktif wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'phone.required' => 'Nomor WhatsApp wajib diisi.',
            'cv_source.in' => 'Sumber CV tidak valid.',
            'consent.accepted' => 'Anda harus menyetujui pemrosesan data pribadi untuk dapat melamar.',
            'cv.required' => 'File CV (PDF) wajib diunggah.',
            'cv.mimes' => 'File CV harus berformat PDF.',
            'cv.max' => 'Ukuran file CV maksimal 5 MB.',
        ]);

        if ($cvSource === 'ats') {
            $cvProfile = $user->cvProfile()->first();

            if (! $cvProfile) {
                throw ValidationException::withMessages([
                    'cv' => 'Anda belum memiliki CV ATS tersimpan. Buat CV ATS terlebih dahulu atau unggah file PDF.',
                ]);
            }

            $cvPath = 'cvs/ats-'.$user->id.'-'.Str::uuid().'.pdf';
            Storage::disk(self::CV_DISK)->put(
                $cvPath,
                CvBuilderController::renderPdf($cvProfile->data)->output(),
            );
        } else {
            $cvPath = $request->file('cv')->store('cvs', self::CV_DISK);
        }

        try {
            $created = DB::transaction(function () use ($user, $jobPost, $quota, $validated, $cvPath) {
                // Kunci baris user supaya request bersamaan tidak bisa melewati kuota.
                User::query()->lockForUpdate()->findOrFail($user->id);

                if (! $quota->allows($user, $jobPost->company)) {
                    return false;
                }

                Application::create([
                    'job_post_id' => $jobPost->id,
                    'user_id' => $user->id,
                    'name' => $validated['name'],
                    'email' => $validated['email'],
                    'phone' => $validated['phone'],
                    'cv_path' => $cvPath,
                    'status' => 'baru',
                    'consented_at' => now(),
                ]);

                return true;
            });
        } catch (UniqueConstraintViolationException) {
            // Dua request bersamaan lolos cek di atas; constraint unik di database yang menentukan.
            Storage::disk(self::CV_DISK)->delete($cvPath);

            return back()->with('apply_error', 'Anda sudah mengajukan lamaran untuk lowongan ini.');
        }

        if (! $created) {
            Storage::disk(self::CV_DISK)->delete($cvPath);

            return back()->with('apply_error', $quotaMessage);
        }

        return redirect()
            ->route('loker')
            ->with('apply_success', 'Lamaran untuk posisi '.$jobPost->title.' berhasil dikirim! Pantau statusnya di Dashboard Pelamar.');
    }

    /**
     * Hapus akun pelamar beserta seluruh data pribadinya: lamaran (nama, email, telepon),
     * file CV, CV ATS tersimpan, dan sesi login. Tidak bisa dibatalkan.
     */
    public function destroyAccount(Request $request): RedirectResponse
    {
        $user = $request->user();

        // Akun yang dibuat lewat Google tidak punya kata sandi: konfirmasi dengan mengetik HAPUS.
        $rules = $user->password === null
            ? ['confirmation' => ['required', Rule::in(['HAPUS'])]]
            : ['current_password' => ['required', 'current_password']];

        $request->validateWithBag('deleteAccount', $rules, [
            'current_password.required' => 'Masukkan kata sandi Anda untuk menghapus akun.',
            'current_password.current_password' => 'Kata sandi tidak sesuai.',
            'confirmation.required' => 'Ketik HAPUS untuk mengonfirmasi.',
            'confirmation.in' => 'Ketik HAPUS (huruf besar) untuk mengonfirmasi.',
        ]);

        $userId = $user->id;
        $email = $user->email;
        $cvPaths = $user->applications()->pluck('cv_path');

        // Logout lebih dulu: untuk user dengan "ingat saya", logout menyimpan ulang remember token,
        // dan itu akan menghidupkan kembali baris user kalau dilakukan setelah dihapus.
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        DB::transaction(function () use ($user, $email) {
            // Hapus barisnya, bukan sekadar melepas user_id (nama/email/telepon tetap data pribadi).
            $user->applications()->delete();
            PasswordOtp::where('email', $email)->delete();
            $user->delete(); // cv_profiles ikut terhapus lewat cascade
        });

        // File dihapus setelah database berhasil, supaya tidak ada baris yang kehilangan filenya.
        $cvPaths->each(fn (?string $path) => $path ? Storage::disk(self::CV_DISK)->delete($path) : null);

        if (config('session.driver') === 'database') {
            DB::table(config('session.table', 'sessions'))->where('user_id', $userId)->delete();
        }

        return redirect()
            ->route('home')
            ->with('status', 'Akun dan seluruh data lamaran Anda telah dihapus.');
    }

    /**
     * Unduh / lihat file CV milik pelamar sendiri.
     */
    public function downloadCv(Request $request, Application $application): StreamedResponse
    {
        abort_unless($application->user_id === $request->user()->id, 403);
        abort_unless(Storage::disk(self::CV_DISK)->exists($application->cv_path), 404);

        return Storage::disk(self::CV_DISK)->response($application->cv_path, null, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="cv-'.$application->id.'.pdf"',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store',
        ]);
    }
}
