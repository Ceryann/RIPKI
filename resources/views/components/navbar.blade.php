{{--
  Navbar seragam RIPKI.
  Pemakaian: <x-navbar />
  Halaman yang sedang dibuka ditandai otomatis lewat request()->routeIs().
  Gaya ada di public/css/navbar.css
--}}
@php
    $user = auth()->user();
    $isEmployer = $user?->role === 'employer';

    // 'label'      = teks di bar navigasi
    // 'menu_label' = teks di dropdown profil (opsional, default = label)
    // 'nav_badge'  = lencana kecil di bar navigasi (opsional)
    // 'menu_badge' = lencana di dropdown; 'id' dipertahankan supaya JS lama (navJobBadge) tetap jalan
    if ($isEmployer) {
        $navLinks = [
            ['route' => 'hr.dashboard', 'label' => 'Dashboard HR', 'icon' => 'fa-gauge-high'],
            ['route' => 'hr.lowongan', 'label' => 'Lowongan Aktif', 'icon' => 'fa-briefcase', 'menu_badge' => ['id' => 'navJobBadge', 'text' => '3']],
            ['route' => 'hr.pelamar', 'label' => 'Total Pelamar', 'icon' => 'fa-users', 'menu_badge' => ['id' => null, 'text' => '148']],
            ['route' => 'hr.pasang', 'label' => 'Pasang Lowongan', 'menu_label' => 'Pasang Lowongan Baru', 'icon' => 'fa-circle-plus'],
        ];
    } else {
        $navLinks = [];
        if ($user) {
            $navLinks[] = ['route' => 'employee.dashboard', 'label' => 'Dashboard Pelamar', 'icon' => 'fa-regular fa-id-badge'];
            $navLinks[] = ['route' => 'employee.cv.builder', 'label' => 'Buat CV ATS', 'icon' => 'fa-regular fa-file-lines'];
        }
        $navLinks[] = ['route' => 'loker', 'label' => 'Bursa Lowongan', 'icon' => 'fa-briefcase', 'nav_badge' => '45K+'];
    }
    $navLinks[] = ['route' => 'about', 'label' => 'Tentang RIPKI', 'icon' => 'fa-circle-info'];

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
        <span class="p2-brand-sub">{{ $isEmployer ? 'PORTAL PERUSAHAAN & HR' : 'KARIER INDONESIA' }}</span>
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
            <span class="p2-pill-badge">{{ $link['nav_badge'] }}</span>
          @endisset
        </a>
      @endforeach
    </nav>

    {{-- Kanan: aksi + profil --}}
    <div class="p2-nav-actions">
      @auth
        @unless ($isEmployer)
          <a href="{{ route('loker') }}#portal" class="nav-circle-btn" title="Cari Lowongan">
            <i class="fa-solid fa-magnifying-glass"></i>
          </a>
        @endunless

        <button type="button" class="profile-trigger" id="profileMenuBtn" aria-expanded="false" aria-haspopup="true">
          <div class="profile-avatar" id="avatarInitials">{{ strtoupper(mb_substr($user->name, 0, 2)) }}</div>
          <span class="profile-name-short" id="navCompanyName">{{ $user->name }}</span>
          <i class="fa-solid fa-chevron-down" style="font-size: 10px; color: #557082; margin-right: 4px;"></i>
        </button>

        <div class="profile-dropdown" id="profileDropdown">
          <div class="profile-header-info">
            <strong id="dropdownCompanyName">{{ $user->name }}</strong>
            <span id="dropdownCompanyEmail">{{ $user->email }}</span>
          </div>

          @foreach ($navLinks as $link)
            @php $on = request()->routeIs($link['route']); @endphp
            <a href="{{ route($link['route']) }}"
               class="profile-menu-item {{ $on ? 'active-item' : '' }}"
               @if ($on) aria-current="page" @endif>
              <i class="{{ $iconClass($link['icon']) }}"></i> {{ $link['menu_label'] ?? $link['label'] }}
              @isset($link['menu_badge'])
                <span class="p2-pill-badge" @if (! empty($link['menu_badge']['id'])) id="{{ $link['menu_badge']['id'] }}" @endif>{{ $link['menu_badge']['text'] }}</span>
              @endisset
            </a>
          @endforeach

          <a href="{{ route('home') }}" class="profile-menu-item {{ request()->routeIs('home') ? 'active-item' : '' }}">
            <i class="fa-solid fa-house"></i> Halaman Beranda
          </a>

          <a href="{{ route('two-factor.show') }}"
             class="profile-menu-item {{ request()->routeIs('two-factor.show') ? 'active-item' : '' }}"
             @if (request()->routeIs('two-factor.show')) aria-current="page" @endif>
            <i class="fa-solid fa-shield-halved"></i> Keamanan Akun (2FA)
            @if ($user->hasTwoFactorEnabled())
              <span class="p2-pill-badge">Aktif</span>
            @endif
          </a>

          <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
            @csrf
            <button type="submit" class="profile-menu-item danger" id="logoutBtn">
              <i class="fa-solid fa-right-from-bracket"></i> {{ $isEmployer ? 'Keluar Akun HR' : 'Keluar Akun' }}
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
