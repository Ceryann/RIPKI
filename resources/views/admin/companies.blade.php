@extends('panel.layout')

@section('title', 'Verifikasi Perusahaan')

@section('content')
    <div class="mb-5 border-b border-[#D8E2EC] pb-4">
        <h1 class="text-2xl font-extrabold tracking-tight text-[#193546]">Verifikasi Perusahaan</h1>
        <p class="mt-1 text-sm text-[#4A6274]">Beri lencana "Terverifikasi" hanya setelah Anda memastikan perusahaan itu nyata (mis. lewat situs resmi, email domain perusahaan, atau telepon).</p>
    </div>

    <form method="GET" action="{{ route('admin.companies.index') }}" class="mb-4 flex flex-wrap items-end gap-3 rounded-[8px] border border-[#D8E2EC] bg-white p-4">
        <div class="min-w-[200px] flex-1">
            <label for="q" class="mb-1 block text-xs font-semibold text-[#193546]">Cari nama atau email</label>
            <input id="q" name="q" value="{{ $q }}" placeholder="Ketik nama perusahaan atau email HR..." class="h-[34px] w-full rounded-[6px] border border-[#C5D3E0] bg-white px-3 text-xs text-[#193546] focus:border-[#065B98] focus:outline-none">
        </div>
        <div>
            <label for="filter" class="mb-1 block text-xs font-semibold text-[#193546]">Status</label>
            <select id="filter" name="filter" class="h-[34px] rounded-[6px] border border-[#C5D3E0] bg-white px-3 text-xs text-[#193546] focus:border-[#065B98] focus:outline-none">
                <option value="">Semua</option>
                <option value="verified" @selected($filter === 'verified')>Terverifikasi</option>
                <option value="unverified" @selected($filter === 'unverified')>Belum terverifikasi</option>
            </select>
        </div>
        <div class="flex items-center gap-2">
            <button type="submit" class="inline-flex h-[34px] items-center justify-center rounded-[6px] bg-[#193546] px-3.5 text-xs font-semibold text-white transition-colors hover:bg-[#065B98]">Cari</button>
            @if ($q !== '' || $filter !== '')
                <a href="{{ route('admin.companies.index') }}" class="inline-flex h-[34px] items-center justify-center rounded-[6px] border border-[#C5D3E0] bg-white px-3 text-xs font-semibold text-[#193546] transition-colors hover:border-[#065B98] hover:text-[#065B98]">Reset</a>
            @endif
        </div>
    </form>

    <div class="rounded-[8px] border border-[#D8E2EC] bg-white">
        <div class="w-full overflow-x-auto">
            <table class="w-full divide-y divide-[#D8E2EC] text-sm">
                <thead class="bg-[#EEF3F8] text-left text-[11px] font-bold uppercase tracking-[0.06em] text-[#193546]">
                    <tr>
                        <th class="px-4 py-3">Perusahaan</th>
                        <th class="px-4 py-3">Lowongan</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Tindakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#D8E2EC]">
                    @forelse ($companies as $company)
                        <tr class="align-top hover:bg-[#F8FAFC]">
                            <td class="px-4 py-3">
                                <p class="font-semibold text-[#193546]">{{ $company->name }}</p>
                                <p class="text-xs text-[#4A6274]">{{ $company->email }}</p>
                            </td>
                            <td class="px-4 py-3 font-semibold text-[#193546] tabular-nums">{{ $company->job_posts_count }}</td>
                            <td class="px-4 py-3">
                                @if ($company->hasVerifiedCompany())
                                    <x-verified-badge :user="$company" />
                                    <p class="mt-1 text-xs text-[#4A6274] tabular-nums">
                                        sejak {{ $company->company_verified_at->format('d/m/Y') }}
                                        @if ($company->verifiedBy) &middot; oleh {{ $company->verifiedBy->name }} @endif
                                    </p>
                                    @if (filled($company->company_verification_note))
                                        <p class="mt-1 max-w-[200px] text-xs text-[#4A6274]">{{ $company->company_verification_note }}</p>
                                    @endif
                                @else
                                    <x-panel.badge>Belum terverifikasi</x-panel.badge>
                                    @if (filled($company->company_verification_note))
                                        <p class="mt-1 max-w-[200px] text-xs text-[#4A6274]">Catatan terakhir: {{ $company->company_verification_note }}</p>
                                    @endif
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right">
                                @if ($company->hasVerifiedCompany())
                                    <form method="POST" action="{{ route('admin.companies.revoke', $company) }}" class="flex items-center justify-end gap-2" onsubmit="return confirm('Cabut lencana Terverifikasi?')">
                                        @csrf
                                        @method('DELETE')
                                        <input name="reason" required maxlength="255" placeholder="Alasan pencabutan" aria-label="Alasan pencabutan verifikasi" class="h-[34px] w-36 rounded-[6px] border border-[#C5D3E0] bg-white px-2.5 text-xs text-[#193546] focus:border-[#065B98] focus:outline-none">
                                        <button type="submit" class="inline-flex h-[34px] items-center justify-center whitespace-nowrap rounded-[6px] bg-[#D97706] px-3 text-xs font-semibold text-white transition-colors hover:bg-[#B45309]">Cabut lencana</button>
                                    </form>
                                @else
                                    <form method="POST" action="{{ route('admin.companies.verify', $company) }}" class="flex items-center justify-end gap-2">
                                        @csrf
                                        <input name="note" maxlength="255" placeholder="Catatan verifikasi (opsional)" aria-label="Catatan verifikasi perusahaan" class="h-[34px] w-36 rounded-[6px] border border-[#C5D3E0] bg-white px-2.5 text-xs text-[#193546] focus:border-[#065B98] focus:outline-none">
                                        <button type="submit" class="inline-flex h-[34px] items-center justify-center whitespace-nowrap rounded-[6px] bg-[#1B7FDC] px-3 text-xs font-semibold text-white transition-colors hover:bg-[#065B98]">Tandai terverifikasi</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-10 text-center text-sm text-[#4A6274]">Tidak ada perusahaan yang cocok.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">{{ $companies->links() }}</div>
@endsection
