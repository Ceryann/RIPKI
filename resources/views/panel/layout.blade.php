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
        'Lintas Portal' => [
            ['loker', 'Bursa Loker', 'loker*'],
            ['employee.dashboard', 'Area Pencari Kerja', 'employee.*'],
            ['hr.dashboard', 'Area HRD', 'hr.*'],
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
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('assets/favicon-192.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('css/arctic-theme.css') }}">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        }
    </style>
</head>
<body class="arctic-panel-body min-h-screen bg-[#F4F7FA] text-[#193546] antialiased">
    @if ($isAdminPanel)
        <div class="min-h-screen lg:flex">
            <aside class="w-full shrink-0 border-b border-[#0F2430] bg-[#193546] text-[#DCE7F0] lg:w-60 lg:border-b-0 lg:border-r" aria-label="Navigasi admin">
                <div class="flex items-center justify-between border-b border-[#23465B] px-5 py-4">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                        <img src="{{ asset('assets/favicon-192.png') }}" alt="RIPKI" class="h-8 w-8 rounded-[6px] object-contain">
                        <div class="leading-tight">
                            <span class="block text-base font-extrabold tracking-tight text-white">RIPKI</span>
                            <span class="block text-[10px] font-bold uppercase tracking-[0.14em] text-[#0DB8D3]">ADMIN PANEL</span>
                        </div>
                    </a>
                    <span class="rounded-[4px] border border-[#0DB8D3] bg-[#122937] px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wider text-[#9EEAF5] lg:hidden">Admin</span>
                </div>

                <nav class="space-y-5 px-3 py-4 text-sm">
                    @foreach ($adminGroups as $groupLabel => $items)
                        <div>
                            <p class="mb-1.5 px-3 text-[11px] font-bold uppercase tracking-[0.08em] text-[#8BA7B9]">{{ $groupLabel }}</p>
                            <div class="space-y-0.5">
                                @foreach ($items as [$routeName, $label, $pattern])
                                    @php($isActive = request()->routeIs($pattern))
                                    <a href="{{ route($routeName) }}"
                                       @class([
                                           'block rounded-r-[6px] border-l-[3px] px-3 py-2 transition-colors',
                                           'border-[#0DB8D3] bg-[#23465B] font-semibold text-white' => $isActive,
                                           'border-transparent font-medium text-[#D0DEE9] hover:bg-[#23465B] hover:text-white' => ! $isActive,
                                       ])
                                       @if ($isActive) aria-current="page" @endif>{{ $label }}</a>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </nav>
            </aside>

            <div class="flex min-w-0 flex-1 flex-col">
                <header class="border-b border-[#D8E2EC] bg-white">
                    <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-3 lg:px-6">
                        <div class="flex items-center gap-2 text-xs font-semibold uppercase tracking-[0.06em] text-[#4A6274]">
                            <span class="inline-block h-2 w-2 rounded-[2px] bg-[#0DB8D3]" aria-hidden="true"></span>
                            <span>@yield('title', 'Panel Admin')</span>
                        </div>
                        <div class="ml-auto flex items-center gap-3 text-sm">
                            <span class="hidden font-medium text-[#193546] sm:inline">{{ $authUser?->name }}</span>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="inline-flex h-[34px] items-center justify-center rounded-[6px] border border-[#C5D3E0] bg-white px-3 text-xs font-semibold text-[#193546] transition-colors hover:border-[#065B98] hover:bg-[#F0F6FA]">Keluar</button>
                            </form>
                        </div>
                    </div>
                </header>

                <main class="mx-auto w-full min-w-0 max-w-7xl flex-1 px-4 py-6 lg:px-6">
                    @if (session('status'))
                        <div class="mb-4 rounded-[6px] border border-emerald-200 border-l-[3px] border-l-emerald-600 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-900" role="status">{{ session('status') }}</div>
                    @endif
                    @if ($errors->any())
                        <div class="mb-4 rounded-[6px] border border-red-200 border-l-[3px] border-l-[#DC2626] bg-red-50 px-4 py-3 text-sm text-red-900" role="alert">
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
        </div>
    @else
        <header class="border-b border-[#0F2430] bg-[#193546] text-white">
            <div class="mx-auto flex max-w-7xl flex-wrap items-center gap-x-6 gap-y-2 px-4 py-3">
                <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                    <img src="{{ asset('assets/favicon-192.png') }}" alt="RIPKI" class="h-8 w-8 rounded-[6px] object-contain">
                    <span class="text-base font-extrabold tracking-tight text-white">RIPKI</span>
                </a>
                <nav class="flex flex-wrap items-center gap-1 text-sm">
                    @foreach ($nav as [$routeName, $label, $pattern])
                        @php($isActive = request()->routeIs($pattern))
                        <a href="{{ route($routeName) }}"
                           @class([
                               'rounded-[6px] border-b-2 px-3 py-1.5 text-sm font-medium transition-colors',
                               'border-[#0DB8D3] bg-[#23465B] font-semibold text-white' => $isActive,
                               'border-transparent text-[#D0DEE9] hover:bg-[#23465B] hover:text-white' => ! $isActive,
                           ])>{{ $label }}</a>
                    @endforeach
                </nav>
                <div class="ml-auto flex items-center gap-3 text-sm">
                    <span class="hidden text-[#DCE7F0] sm:inline">{{ $authUser?->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="inline-flex h-[34px] items-center justify-center rounded-[6px] border border-[#C5D3E0] bg-white px-3 text-xs font-semibold text-[#193546] transition-colors hover:border-[#065B98] hover:bg-[#F0F6FA]">Keluar</button>
                    </form>
                </div>
            </div>
        </header>

        <main class="mx-auto w-full min-w-0 max-w-7xl px-4 py-6">
            @if (session('status'))
                <div class="mb-4 rounded-[6px] border border-emerald-200 border-l-[3px] border-l-emerald-600 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-900" role="status">{{ session('status') }}</div>
            @endif
            @if ($errors->any())
                <div class="mb-4 rounded-[6px] border border-red-200 border-l-[3px] border-l-[#DC2626] bg-red-50 px-4 py-3 text-sm text-red-900" role="alert">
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