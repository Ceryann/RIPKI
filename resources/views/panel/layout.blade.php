@php
    $authUser = auth()->user();
    $role = $authUser?->role;
    $isAdminPanel = $authUser?->isAdmin() ?? false;

    $adminGroups = [
        'Pengawasan' => [
            ['admin.dashboard', 'Dashboard', 'admin.dashboard'],
            ['admin.jobs.index', 'Lowongan', 'admin.jobs.*'],
            ['admin.users.index', 'Pengguna', 'admin.users.*'],
            ['admin.companies.index', 'Perusahaan', 'admin.companies.*'],
            ['admin.reports.index', 'Laporan', 'admin.reports.*'],
            ['admin.audit-logs.index', 'Log Audit', 'admin.audit-logs.*'],
        ],
        'Bagian ACD' => [
            ['admin.payments.index', 'Transaksi Pembayaran', 'admin.payments.*'],
            ['admin.memberships.index', 'Kelola Membership', 'admin.memberships.*'],
        ],
        'Keamanan' => [
            ['two-factor.show', 'Pengaturan 2FA', 'two-factor.*'],
            ['security.activity', 'Aktivitas Login', 'security.*'],
        ],
    ];

    // [nama rute, label, pola rute aktif] untuk panel non-admin
    $nav = match ($role) {
        'employer' => [
            ['hr.dashboard', 'Dashboard HR', 'hr.dashboard'],
            ['hr.lamaran.index', 'Pelamar & pesan', 'hr.lamaran.*'],
            ['hr.templates.index', 'Template balasan', 'hr.templates.*'],
            ['hr.pasang', 'Pasang lowongan', 'hr.pasang*'],
            ['security.activity', 'Keamanan', 'security.*'],
        ],
        default => [
            ['employee.dashboard', 'Dashboard', 'employee.dashboard'],
            ['loker', 'Bursa lowongan', 'loker*'],
            ['security.activity', 'Keamanan', 'security.*'],
        ],
    };
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'RIPKI') - RIPKI</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-slate-50 text-slate-800 antialiased">
    <header class="border-b border-slate-200 bg-white">
        <div class="mx-auto flex max-w-6xl flex-wrap items-center gap-x-6 gap-y-2 px-4 py-3">
            <a href="{{ $isAdminPanel ? route('admin.dashboard') : route('home') }}" class="text-lg font-bold text-indigo-700">RIPKI</a>
            @unless ($isAdminPanel)
                <nav class="flex flex-wrap items-center gap-1 text-sm">
                    @foreach ($nav as [$routeName, $label, $pattern])
                        <a href="{{ route($routeName) }}"
                           @class([
                               'rounded-md px-3 py-1.5 font-medium',
                               'bg-indigo-50 text-indigo-700' => request()->routeIs($pattern),
                               'text-slate-600 hover:bg-slate-100' => ! request()->routeIs($pattern),
                           ])>{{ $label }}</a>
                    @endforeach
                </nav>
            @else
                <span class="rounded bg-indigo-50 px-2.5 py-0.5 text-xs font-semibold text-indigo-700">Panel Admin</span>
            @endunless
            <div class="ml-auto flex items-center gap-3 text-sm text-slate-600">
                <span class="hidden sm:inline">{{ $authUser?->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="rounded-md border border-slate-300 px-3 py-1.5 font-medium hover:bg-slate-100">Keluar</button>
                </form>
            </div>
        </div>
    </header>

    @if ($isAdminPanel)
        <div class="mx-auto flex w-full max-w-6xl flex-1 flex-col gap-6 px-4 py-6 lg:flex-row">
            <aside class="w-full shrink-0 lg:w-60" aria-label="Navigasi admin">
                <nav class="space-y-5 rounded-lg border border-slate-200 bg-white p-4 text-sm">
                    @foreach ($adminGroups as $groupLabel => $items)
                        <div>
                            <p class="mb-2 px-2 text-xs font-semibold uppercase tracking-wider text-slate-400">{{ $groupLabel }}</p>
                            <div class="space-y-1">
                                @foreach ($items as [$routeName, $label, $pattern])
                                    <a href="{{ route($routeName) }}"
                                       @class([
                                           'block rounded-md px-3 py-2 font-medium',
                                           'bg-indigo-50 text-indigo-700' => request()->routeIs($pattern),
                                           'text-slate-600 hover:bg-slate-100' => ! request()->routeIs($pattern),
                                       ])>{{ $label }}</a>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </nav>
            </aside>

            <main class="min-w-0 flex-1">
                @if (session('status'))
                    <div class="mb-4 rounded-md border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800" role="status">{{ session('status') }}</div>
                @endif
                @if ($errors->any())
                    <div class="mb-4 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800" role="alert">
                        <ul class="list-disc space-y-1 pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    @else
        <main class="mx-auto w-full max-w-6xl flex-1 px-4 py-6">
            @if (session('status'))
                <div class="mb-4 rounded-md border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800" role="status">{{ session('status') }}</div>
            @endif
            @if ($errors->any())
                <div class="mb-4 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800" role="alert">
                    <ul class="list-disc space-y-1 pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    @endif

    <x-footer />
</body>
</html>
