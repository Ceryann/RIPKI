<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\JobPost;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class EmployeeController extends Controller
{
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

    /**
     * Perbarui password user employee/pelamar menggunakan Hash::make.
     */
    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'current_password.required' => 'Kata sandi saat ini wajib diisi.',
            'current_password.current_password' => 'Kata sandi saat ini tidak sesuai.',
            'password.required' => 'Kata sandi baru wajib diisi.',
            'password.min' => 'Kata sandi baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
        ]);

        $request->user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with('password_status', 'Kata sandi berhasil diperbarui.');
    }

    /**
     * Simpan lamaran kerja dari halaman bursa lowongan ke tabel applications.
     */
    public function apply(Request $request, JobPost $jobPost): RedirectResponse
    {
        $user = $request->user();

        $alreadyApplied = Application::query()
            ->where('job_post_id', $jobPost->id)
            ->where('user_id', $user->id)
            ->exists();

        if ($alreadyApplied) {
            return back()->with('apply_error', 'Anda sudah mengajukan lamaran untuk lowongan ini.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'cv' => ['required', 'file', 'mimes:pdf', 'max:5120'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email aktif wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'phone.required' => 'Nomor WhatsApp wajib diisi.',
            'cv.required' => 'File CV (PDF) wajib diunggah.',
            'cv.mimes' => 'File CV harus berformat PDF.',
            'cv.max' => 'Ukuran file CV maksimal 5 MB.',
        ]);

        $cvPath = $request->file('cv')->store('cvs', 'public');

        Application::create([
            'job_post_id' => $jobPost->id,
            'user_id' => $user->id,
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'cv_path' => $cvPath,
            'status' => 'baru',
        ]);

        return redirect()
            ->route('loker')
            ->with('apply_success', 'Lamaran untuk posisi '.$jobPost->title.' berhasil dikirim! Pantau statusnya di Dashboard Pelamar.');
    }

    /**
     * Unduh / lihat file CV milik pelamar sendiri.
     */
    public function downloadCv(Request $request, Application $application): StreamedResponse
    {
        abort_unless($application->user_id === $request->user()->id, 403);
        abort_unless(Storage::disk('public')->exists($application->cv_path), 404);

        return Storage::disk('public')->response($application->cv_path);
    }
}
