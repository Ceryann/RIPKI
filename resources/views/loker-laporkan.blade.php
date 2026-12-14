


@extends('panel.layout')

@section('title', 'Laporkan lowongan')

@section('content')
    <div class="mx-auto max-w-xl">
        <a href="{{ route('loker.show', $job) }}" class="text-sm text-indigo-700 hover:underline">&larr; Kembali ke lowongan</a>

        <h1 class="mt-3 text-2xl font-bold">Laporkan lowongan</h1>
        <p class="mt-1 text-sm text-slate-600">{{ $job->title }} · {{ $job->company }}</p>

        @if (session('report_success'))
            <div class="mt-6 rounded-lg border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800" role="status">
                <p class="font-medium">Laporan Anda sudah kami terima.</p>
                <p class="mt-1">Tim RIPKI akan menelaah lowongan ini. Terima kasih sudah membantu menjaga bursa lowongan tetap aman.</p>
                <a href="{{ route('loker') }}" class="mt-3 inline-block font-medium underline">Kembali ke bursa lowongan</a>
            </div>
        @elseif ($alreadyReported)
            <div class="mt-6 rounded-lg border border-slate-200 bg-white p-4 text-sm text-slate-700">
                Anda sudah melaporkan lowongan ini. Tim kami sedang menelaahnya.
            </div>
        @else
            <form method="POST" action="{{ route('loker.report.store', $job) }}" class="mt-6 space-y-4 rounded-lg border border-slate-200 bg-white p-4">
                @csrf
                <fieldset>
                    <legend class="mb-2 text-sm font-medium">Apa yang salah dengan lowongan ini?</legend>
                    <div class="space-y-2">
                        @foreach ($reasons as $value => $label)
                            <label class="flex items-start gap-2 text-sm">
                                <input type="radio" name="reason" value="{{ $value }}" @checked(old('reason') === $value) required class="mt-0.5">
                                <span>{{ $label }}</span>
                            </label>
                        @endforeach
                    </div>
                </fieldset>
                <div>
                    <label for="detail" class="mb-1 block text-sm font-medium">Keterangan tambahan</label>
                    <textarea id="detail" name="detail" rows="4" maxlength="1000" class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm" placeholder="Contoh: diminta transfer biaya administrasi sebelum wawancara.">{{ old('detail') }}</textarea>
                    <p class="mt-1 text-xs text-slate-500">Wajib diisi bila Anda memilih "Alasan lain".</p>
                </div>
                <button type="submit" class="rounded-md bg-red-600 px-4 py-2 text-sm font-medium text-white hover:bg-red-700">Kirim laporan</button>
            </form>
        @endif
    </div>
@endsection
