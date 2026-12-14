@extends('panel.layout')

@section('title', 'Verifikasi perusahaan')

@section('content')
    <h1 class="text-2xl font-bold">Verifikasi perusahaan</h1>
    <p class="mb-4 mt-1 text-sm text-slate-600">Beri lencana "Terverifikasi" hanya setelah Anda memastikan perusahaan itu nyata (mis. lewat situs resmi, email domain perusahaan, atau telepon).</p>

    <form method="GET" action="{{ route('admin.companies.index') }}" class="mb-4 flex flex-wrap items-end gap-3 rounded-lg border border-slate-200 bg-white p-4">
        <div class="flex-1">
            <label for="q" class="mb-1 block text-sm font-medium">Cari nama atau email</label>
            <input id="q" name="q" value="{{ $q }}" class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm">
        </div>
        <div>
            <label for="filter" class="mb-1 block text-sm font-medium">Status</label>
            <select id="filter" name="filter" class="rounded-md border border-slate-300 px-3 py-2 text-sm">
                <option value="">Semua</option>
                <option value="pending" @selected($filter === 'pending')>Menunggu persetujuan</option>
                <option value="verified" @selected($filter === 'verified')>Terverifikasi</option>
                <option value="unverified" @selected($filter === 'unverified')>Belum terverifikasi</option>
            </select>
        </div>
        <button type="submit" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">Cari</button>
    </form>

    <div class="overflow-x-auto rounded-lg border border-slate-200 bg-white">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-left text-slate-600">
                <tr>
                    <th class="px-4 py-3 font-medium">Perusahaan</th>
                    <th class="px-4 py-3 font-medium">Lowongan</th>
                    <th class="px-4 py-3 font-medium">Status</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($companies as $company)
                    <tr>
                        <td class="px-4 py-3">
                            <p class="font-medium">{{ $company->name }}</p>
                            <p class="text-slate-500">{{ $company->email }}</p>
                            @if ($company->company_website || $company->company_phone || $company->company_legal_number || $company->company_verification_document_path)
                                <div class="mt-2 space-y-0.5 text-xs text-slate-600">
                                    @if ($company->company_website)
                                        <p>Web: <a href="{{ $company->company_website }}" target="_blank" rel="noopener noreferrer" class="text-indigo-600 underline">{{ $company->company_website }}</a></p>
                                    @endif
                                    @if ($company->company_phone)
                                        <p>Telp/PIC: {{ $company->company_phone }}</p>
                                    @endif
                                    @if ($company->company_legal_number)
                                        <p>NIB/NPWP: {{ $company->company_legal_number }}</p>
                                    @endif
                                    @if ($company->company_verification_submitted_note)
                                        <p class="text-slate-500">Catatan HRD: {{ $company->company_verification_submitted_note }}</p>
                                    @endif
                                    @if ($company->company_verification_document_path)
                                        <p>
                                            <a href="{{ route('admin.companies.document', $company) }}" target="_blank" rel="noopener" class="font-medium text-indigo-600 underline">
                                                Lihat dokumen ({{ $company->company_verification_document_name ?: 'Lampiran' }})
                                            </a>
                                        </p>
                                    @endif
                                </div>
                            @endif
                        </td>
                        <td class="px-4 py-3">{{ $company->job_posts_count }}</td>
                        <td class="px-4 py-3">
                            @if ($company->hasVerifiedCompany())
                                <x-verified-badge :user="$company" :with-label="true" />
                                <p class="mt-1 text-xs text-slate-500">
                                    sejak {{ $company->company_verified_at->format('d/m/Y') }}
                                    @if ($company->verifiedBy) · oleh {{ $company->verifiedBy->name }} @endif
                                </p>
                                @if (filled($company->company_verification_note))
                                    <p class="mt-1 max-w-xs text-xs text-slate-500">{{ $company->company_verification_note }}</p>
                                @endif
                            @elseif ($company->hasPendingCompanyVerification())
                                <x-panel.badge tone="amber">Menunggu peninjauan</x-panel.badge>
                                @if ($company->company_verification_requested_at)
                                    <p class="mt-1 text-xs text-slate-500">diajukan {{ $company->company_verification_requested_at->format('d/m/Y H:i') }}</p>
                                @endif
                            @elseif ($company->hasRejectedCompanyVerification())
                                <x-panel.badge tone="red">Ditolak</x-panel.badge>
                                @if (filled($company->company_verification_note))
                                    <p class="mt-1 max-w-xs text-xs text-slate-500">Alasan: {{ $company->company_verification_note }}</p>
                                @endif
                            @else
                                <x-panel.badge>Belum terverifikasi</x-panel.badge>
                                @if (filled($company->company_verification_note))
                                    <p class="mt-1 max-w-xs text-xs text-slate-500">Catatan terakhir: {{ $company->company_verification_note }}</p>
                                @endif
                            @endif
                        </td>
                        <td class="px-4 py-3 text-right">
                            @if ($company->hasVerifiedCompany())
                                <form method="POST" action="{{ route('admin.companies.revoke', $company) }}" class="flex justify-end gap-2" onsubmit="return confirm('Cabut lencana Terverifikasi?')">
                                    @csrf
                                    @method('DELETE')
                                    <input name="reason" required maxlength="255" placeholder="Alasan pencabutan" aria-label="Alasan pencabutan verifikasi" class="w-44 rounded-md border border-slate-300 px-2 py-1.5 text-xs">
                                    <button type="submit" class="rounded-md border border-slate-300 px-3 py-1.5 text-xs font-medium hover:bg-slate-50">Cabut lencana</button>
                                </form>
                            @else
                                <div class="flex flex-col items-end gap-2">
                                    <form method="POST" action="{{ route('admin.companies.verify', $company) }}" class="flex justify-end gap-2">
                                        @csrf
                                        <input name="note" maxlength="255" placeholder="Catatan verifikasi (opsional)" aria-label="Catatan verifikasi perusahaan" class="w-44 rounded-md border border-slate-300 px-2 py-1.5 text-xs">
                                        <button type="submit" class="rounded-md bg-emerald-600 px-3 py-1.5 text-xs font-medium text-white hover:bg-emerald-700">
                                            {{ $company->hasPendingCompanyVerification() ? 'Setujui & verifikasi' : 'Tandai terverifikasi' }}
                                        </button>
                                    </form>
                                    @if ($company->hasPendingCompanyVerification())
                                        <form method="POST" action="{{ route('admin.companies.reject', $company) }}" class="flex justify-end gap-2">
                                            @csrf
                                            <input name="reason" required maxlength="255" placeholder="Alasan penolakan" aria-label="Alasan penolakan verifikasi" class="w-44 rounded-md border border-slate-300 px-2 py-1.5 text-xs">
                                            <button type="submit" class="rounded-md border border-red-300 px-3 py-1.5 text-xs font-medium text-red-700 hover:bg-red-50">Tolak</button>
                                        </form>
                                    @endif
                                </div>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-4 py-10 text-center text-slate-500">Tidak ada perusahaan yang cocok.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $companies->links() }}</div>
@endsection
