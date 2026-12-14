<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class HrVerificationController extends Controller
{
    /**
     * Ajukan (atau ajukan ulang) verifikasi HRD untuk ditinjau oleh Admin RIPKI.
     */
    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user->hasVerifiedCompany()) {
            return redirect()
                ->route('hr.dashboard')
                ->with('status', 'Akun HRD Anda sudah terverifikasi oleh Admin.');
        }

        $validated = $request->validateWithBag('verification', [
            'company_website' => ['required', 'url:http,https', 'max:255'],
            'company_phone' => ['required', 'string', 'max:40'],
            'company_legal_number' => ['nullable', 'string', 'max:100'],
            'company_verification_submitted_note' => ['nullable', 'string', 'max:500'],
            'company_verification_document' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'company_website.required' => 'Situs web resmi perusahaan wajib diisi.',
            'company_website.url' => 'Situs web perusahaan harus berupa URL valid (diawali https:// atau http://).',
            'company_phone.required' => 'Nomor telepon kantor atau PIC HRD wajib diisi.',
            'company_phone.max' => 'Nomor telepon maksimal 40 karakter.',
            'company_legal_number.max' => 'Nomor NIB / NPWP maksimal 100 karakter.',
            'company_verification_submitted_note.max' => 'Catatan pengajuan maksimal 500 karakter.',
            'company_verification_document.mimes' => 'Dokumen pendukung harus berupa PDF, JPG, PNG, atau WEBP.',
            'company_verification_document.max' => 'Ukuran dokumen pendukung maksimal 5 MB.',
        ]);

        $docPath = $user->company_verification_document_path;
        $docName = $user->company_verification_document_name;

        if ($request->hasFile('company_verification_document')) {
            if ($docPath) {
                Storage::disk(User::VERIFICATION_DISK)->delete($docPath);
            }

            $file = $request->file('company_verification_document');
            $ext = strtolower($file->getClientOriginalExtension() ?: 'pdf');
            $docPath = $file->storeAs(
                User::VERIFICATION_DIR,
                $user->id.'-'.Str::ulid().'.'.$ext,
                User::VERIFICATION_DISK
            );
            $docName = Str::limit($file->getClientOriginalName(), 150, '');
        }

        $user->forceFill([
            'company_verification_status' => 'pending',
            'company_verification_requested_at' => now(),
            'company_website' => trim($validated['company_website']),
            'company_phone' => trim($validated['company_phone']),
            'company_legal_number' => filled($validated['company_legal_number'] ?? null)
                ? trim($validated['company_legal_number'])
                : null,
            'company_verification_submitted_note' => filled($validated['company_verification_submitted_note'] ?? null)
                ? trim($validated['company_verification_submitted_note'])
                : null,
            'company_verification_document_path' => $docPath,
            'company_verification_document_name' => $docName,
        ])->save();

        return redirect()
            ->route('hr.dashboard')
            ->with('status', 'Pengajuan verifikasi HRD berhasil dikirim. Tim Admin RIPKI akan segera meninjau data perusahaan Anda.');
    }
}
