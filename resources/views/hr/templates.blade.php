@extends('panel.layout')

@section('title', 'Template balasan')

@section('content')
    <h1 class="text-2xl font-bold">Template balasan</h1>
    <p class="mb-6 mt-1 text-sm text-slate-600">
        Simpan pesan yang sering dipakai. Gunakan <code class="rounded bg-slate-100 px-1">{nama}</code>, <code class="rounded bg-slate-100 px-1">{posisi}</code>, dan <code class="rounded bg-slate-100 px-1">{perusahaan}</code>; kolom itu terisi otomatis saat template dipilih di halaman lamaran.
    </p>

    <div class="grid gap-6 lg:grid-cols-5">
        <section class="lg:col-span-2">
            <form method="POST" action="{{ route('hr.templates.store') }}" class="space-y-3 rounded-lg border border-slate-200 bg-white p-4">
                @csrf
                <h2 class="font-semibold">Template baru</h2>
                <div>
                    <label for="name" class="mb-1 block text-sm font-medium">Nama template</label>
                    <input id="name" name="name" value="{{ old('name') }}" maxlength="100" required class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label for="type" class="mb-1 block text-sm font-medium">Jenis</label>
                    <select id="type" name="type" class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm">
                        @foreach ($types as $value => $label)
                            <option value="{{ $value }}" @selected(old('type') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="body" class="mb-1 block text-sm font-medium">Isi pesan</label>
                    <textarea id="body" name="body" rows="8" maxlength="2000" required class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm">{{ old('body') }}</textarea>
                </div>
                <button type="submit" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">Simpan template</button>
                <p class="text-xs text-slate-500">{{ $templates->count() }} dari {{ $limit }} template terpakai.</p>
            </form>

            <div class="mt-6 rounded-lg border border-slate-200 bg-white p-4">
                <h2 class="font-semibold">Template bawaan</h2>
                <p class="mb-2 text-xs text-slate-500">Selalu tersedia di halaman lamaran dan tidak bisa diubah.</p>
                <ul class="space-y-1 text-sm text-slate-700">
                    @foreach ($defaults as $default)
                        <li>{{ $default['name'] }} <x-panel.badge>{{ $types[$default['type']] }}</x-panel.badge></li>
                    @endforeach
                </ul>
            </div>
        </section>

        <section class="space-y-4 lg:col-span-3">
            @forelse ($templates as $template)
                <details class="rounded-lg border border-slate-200 bg-white">
                    <summary class="flex cursor-pointer items-center justify-between gap-3 px-4 py-3">
                        <span class="font-medium">{{ $template->name }}</span>
                        <x-panel.badge>{{ $types[$template->type] ?? $template->type }}</x-panel.badge>
                    </summary>
                    <div class="space-y-3 border-t border-slate-100 p-4">
                        <form method="POST" action="{{ route('hr.templates.update', $template) }}" class="space-y-3">
                            @csrf
                            @method('PATCH')
                            <input name="name" value="{{ $template->name }}" maxlength="100" required aria-label="Nama template" class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm">
                            <select name="type" aria-label="Jenis" class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm">
                                @foreach ($types as $value => $label)
                                    <option value="{{ $value }}" @selected($template->type === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                            <textarea name="body" rows="7" maxlength="2000" required aria-label="Isi pesan" class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm">{{ $template->body }}</textarea>
                            <button type="submit" class="rounded-md bg-indigo-600 px-3 py-2 text-sm font-medium text-white hover:bg-indigo-700">Simpan perubahan</button>
                        </form>
                        <form method="POST" action="{{ route('hr.templates.destroy', $template) }}" onsubmit="return confirm('Hapus template ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-sm font-medium text-red-700 hover:underline">Hapus template</button>
                        </form>
                    </div>
                </details>
            @empty
                <p class="rounded-lg border border-dashed border-slate-300 bg-white p-8 text-center text-sm text-slate-500">Belum ada template buatan Anda. Buat yang pertama di samping, atau pakai template bawaan.</p>
            @endforelse
        </section>
    </div>
@endsection
