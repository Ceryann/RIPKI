@extends('panel.layout')

@section('title', 'Pelamar')

@section('content')
    <h1 class="mb-4 text-2xl font-bold">Pelamar</h1>

    <form method="GET" action="{{ route('hr.lamaran.index') }}" class="mb-4 grid gap-3 rounded-lg border border-slate-200 bg-white p-4 sm:grid-cols-4">
        <div class="sm:col-span-2">
            <label for="q" class="mb-1 block text-sm font-medium">Cari nama atau email</label>
            <input id="q" name="q" value="{{ $q }}" class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm">
        </div>
        <div>
            <label for="job" class="mb-1 block text-sm font-medium">Lowongan</label>
            <select id="job" name="job" class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm">
                <option value="">Semua lowongan</option>
                @foreach ($jobs as $job)
                    <option value="{{ $job->id }}" @selected($jobId === $job->id)>{{ $job->title }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="status" class="mb-1 block text-sm font-medium">Status</label>
            <select id="status" name="status" class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm">
                <option value="">Semua status</option>
                @foreach ($statuses as $value => $label)
                    <option value="{{ $value }}" @selected($status === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="sm:col-span-4">
            <button type="submit" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">Terapkan filter</button>
            <a href="{{ route('hr.lamaran.index') }}" class="ml-2 text-sm text-slate-600 hover:underline">Atur ulang</a>
        </div>
    </form>

    <div class="overflow-x-auto rounded-lg border border-slate-200 bg-white">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-left text-slate-600">
                <tr>
                    <th class="px-4 py-3 font-medium">Pelamar</th>
                    <th class="px-4 py-3 font-medium">Posisi</th>
                    <th class="px-4 py-3 font-medium">Status</th>
                    <th class="px-4 py-3 font-medium">Wawancara</th>
                    <th class="px-4 py-3 font-medium">Pesan</th>
                    <th class="px-4 py-3 font-medium">Melamar</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($applications as $application)
                    @php($interview = $application->interviews->first())
                    <tr>
                        <td class="px-4 py-3">
                            <p class="font-medium">{{ $application->name }}</p>
                            <p class="text-slate-500">{{ $application->email }}</p>
                        </td>
                        <td class="px-4 py-3">{{ $application->jobPost->title }}</td>
                        <td class="px-4 py-3"><x-panel.badge :tone="$application->statusTone()">{{ $application->statusLabel() }}</x-panel.badge></td>
                        <td class="px-4 py-3">
                            @if ($interview)
                                <p>{{ $interview->scheduleLabel() }}</p>
                                <x-panel.badge :tone="$interview->statusTone()">{{ $interview->statusLabel() }}</x-panel.badge>
                            @else
                                <span class="text-slate-400">Belum dijadwalkan</span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            @if ($application->unread_messages_count > 0)
                                <x-panel.badge tone="blue">{{ $application->unread_messages_count }} baru</x-panel.badge>
                            @else
                                <span class="text-slate-400">-</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-slate-500">{{ $application->created_at->diffForHumans() }}</td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('hr.lamaran.show', $application) }}" class="font-medium text-indigo-700 hover:underline">Buka</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-4 py-10 text-center text-slate-500">Belum ada pelamar yang cocok dengan filter ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $applications->links() }}</div>
@endsection
