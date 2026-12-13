{{--
  Navbar seragam RIPKI.
  Pemakaian: <x-navbar />
  Bar atas = halaman kerja utama; dropdown profil = urusan akun saja.
  Halaman yang sedang dibuka ditandai otomatis lewat request()->routeIs().
  Gaya ada di public/css/navbar.css
--}}
@php
    $user = auth()->user();
    $isAdmin = $user?->isAdmin() ?? false;
    $isEmployer = $user?->role === 'employer';

    // Menu utama (bar atas): hanya halaman kerja inti, maksimal 3 item.
    // 'label'     = teks menu

    // 'nav_badge' = lencana kecil; 'id' dipertahankan supaya JS lama (navJobBadge) tetap jalan
    if ($isAdmin) {
        $navLinks = [
            ['route' => 'admin.dashboard', 'label' => 'Panel Admin', 'icon' => 'fa-shield-halved'],
        ];
    } elseif ($isEmployer) {
        $activeJobCount = $user->jobPosts()->count();

        $navLinks = [
            ['route' => 'hr.dashboard', 'label' => 'Dashboard', 'icon' => 'fa-gauge-high'],
            ['route' => 'hr.pasang', 'label' => 'Pasang Lowongan', 'icon' => 'fa-circle-plus'],
            ['route' => 'hr.pelamar', 'label' => 'Pelamar', 'icon' => 'fa-users'],
        ];
    } elseif ($user) {
        $navLinks = [
            ['route' => 'employee.dashboard', 'label' => 'Dashboard', 'icon' => 'fa-regular fa-id-badge'],
            ['route' => 'employee.cv.builder', 'label' => 'Buat CV ATS', 'icon' => $user->isMember() ? 'fa-regular fa-file-lines' : 'fa-lock'],
            ['route' => 'loker', 'label' => 'Bursa Lowongan', 'icon' => 'fa-briefcase', 'nav_badge' => ['id' => null, 'text' => '45K+']],
        ];
    } else {
        // Tamu: belum ada dashboard, jadi "Tentang RIPKI" ikut tampil di bar.
        $navLinks = [
            ['route' => 'loker', 'label' => 'Bursa Lowongan', 'icon' => 'fa-briefcase', 'nav_badge' => ['id' => null, 'text' => '45K+']],
            ['route' => 'about', 'label' => 'Tentang RIPKI', 'icon' => 'fa-circle-info'],
        ];
    }

    $iconClass = fn (string $icon) => str_contains($icon, ' ') ? $icon : 'fa-solid '.$icon;
@endphp

<header class="p2-header">
  <div class="p2-nav-container">

    {{-- Kiri: logo --}}
    <a href="{{ route('home') }}" class="p2-brand">
      <div class="p2-logo-icon">
        <img src="{{ asset('assets/logo-growth.png') }}" alt="RIPKI" style="height: 24px; width: auto; object-fit: contain; filter: brightness(0) invert(1);">
      </div>
      <div class="p2-brand-text">
        <span class="p2-brand-name">RIPKI</span>
        <span class="p2-brand-sub">{{ $isAdmin ? 'PANEL ADMIN RIPKI' : ($isEmployer ? 'PORTAL PERUSAHAAN & HR' : 'KARIER INDONESIA') }}</span>
      </div>
    </a>

    {{-- Tengah: menu utama --}}
    <nav class="p2-nav-links" aria-label="Navigasi utama">
      @foreach ($navLinks as $link)
        @php $on = request()->routeIs($link['route']); @endphp
        <a href="{{ route($link['route']) }}"
           class="p2-nav-link {{ $on ? 'active' : '' }}"
           @if ($on) aria-current="page" @endif>
          {{ $link['label'] }}
          @isset($link['nav_badge'])
            <span class="p2-pill-badge" @if (! empty($link['nav_badge']['id'])) id="{{ $link['nav_badge']['id'] }}" @endif>{{ $link['nav_badge']['text'] }}</span>
          @endisset
        </a>
      @endforeach
    </nav>

    {{-- Kanan: aksi + profil --}}
    <div class="p2-nav-actions">
      @auth

        @if ($isAdmin)
          <a href="{{ route('admin.dashboard') }}" class="nav-cta-btn">
            <i class="fa-solid fa-gauge-high"></i> <span>Dashboard Admin</span>
          </a>
        @elseif ($isEmployer)
          <a href="{{ route('hr.pasang') }}" class="nav-cta-btn">
            <i class="fa-solid fa-circle-plus"></i> <span>Pasang Lowongan</span>
          </a>
        @endif

        <button type="button" class="profile-trigger" id="profileMenuBtn" aria-expanded="false" aria-haspopup="true">
          <div class="profile-avatar" id="avatarInitials">
            @if (! $isEmployer && $user->employeeProfile?->photo_path)
              <img src="{{ route('employee.profile.photo') }}" alt="{{ $user->name }}" style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%; display: block;">
            @else
              {{ strtoupper(mb_substr($user->name, 0, 2)) }}
            @endif
          </div>
          <span class="profile-name-short" id="navCompanyName">{{ $user->name }}</span>
          <i class="fa-solid fa-chevron-down" style="font-size: 10px; color: #557082; margin-right: 4px;"></i>
        </button>

        <div class="profile-dropdown" id="profileDropdown">
          <div class="profile-header-info">
            <strong id="dropdownCompanyName">{{ $user->name }}</strong>
            <span id="dropdownCompanyEmail">{{ $user->email }}</span>
          </div>

          {{-- Hanya tampil di layar kecil, saat menu tengah disembunyikan --}}
          <div class="menu-mobile-only">
            @foreach ($navLinks as $link)
              @php $on = request()->routeIs($link['route']); @endphp
              <a href="{{ route($link['route']) }}"
                 class="profile-menu-item {{ $on ? 'active-item' : '' }}"
                 @if ($on) aria-current="page" @endif>
                <i class="{{ $iconClass($link['icon']) }}"></i> {{ $link['label'] }}
              </a>
            @endforeach
            <div class="profile-menu-divider"></div>
          </div>

@unless ($isEmployer || $isAdmin)
            <a href="{{ route('employee.profile.show') }}"
               class="profile-menu-item {{ request()->routeIs('employee.profile.*') ? 'active-item' : '' }}"
               @if (request()->routeIs('employee.profile.*')) aria-current="page" @endif>
              <i class="fa-regular fa-user"></i> Profil
            </a>
          @endunless

          @unless ($isAdmin)
            <a href="{{ route('member.index') }}" class="profile-menu-item {{ request()->routeIs('member.*') ? 'active-item' : '' }}">
              <i class="fa-solid fa-crown"></i> {{ $isEmployer ? 'Member HR' : 'Member' }}
              @if ($user->isMember())
                <span class="p2-pill-badge">Aktif</span>
              @endif
            </a>
          @endunless

          <a href="{{ route('two-factor.show') }}"
             class="profile-menu-item {{ request()->routeIs('two-factor.show', 'hr.ganti-sandi.*', 'employee.password.*') ? 'active-item' : '' }}"
             @if (request()->routeIs('two-factor.show', 'hr.ganti-sandi.*', 'employee.password.*')) aria-current="page" @endif>
            <i class="fa-solid fa-shield-halved"></i> Keamanan Akun
            @if ($user->hasTwoFactorEnabled())
              <span class="p2-pill-badge">Aktif</span>
            @endif
          </a>

          <a href="{{ route('about') }}"
             class="profile-menu-item {{ request()->routeIs('about') ? 'active-item' : '' }}"
             @if (request()->routeIs('about')) aria-current="page" @endif>
            <i class="fa-solid fa-circle-info"></i> Tentang RIPKI
          </a>

          <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
            @csrf
            <button type="submit" class="profile-menu-item danger" id="logoutBtn">
              <i class="fa-solid fa-right-from-bracket"></i> {{ $isAdmin ? 'Keluar Akun Admin' : ($isEmployer ? 'Keluar Akun HR' : 'Keluar Akun') }}
            </button>
          </form>
        </div>
      @else
        <a href="{{ route('login') }}" class="btn-login-pill">
          <i class="fa-solid fa-arrow-right-to-bracket"></i> Masuk
        </a>
      @endauth
    </div>
  </div>
</header>

<script>
  (function () {
    var btn = document.getElementById('profileMenuBtn');
    var menu = document.getElementById('profileDropdown');
    if (!btn || !menu) return;

    function close() {
      menu.classList.remove('show');
      btn.setAttribute('aria-expanded', 'false');
    }

    btn.addEventListener('click', function (e) {
      e.stopPropagation();
      btn.setAttribute('aria-expanded', menu.classList.toggle('show') ? 'true' : 'false');
    });
    document.addEventListener('click', function (e) {
      if (!menu.contains(e.target) && !btn.contains(e.target)) close();
    });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') close();
    });
  })();
</script>
