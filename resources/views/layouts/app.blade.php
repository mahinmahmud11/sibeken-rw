{{--
  SI BEKEN — Master Layout
  resources/views/layouts/app.blade.php

  Penggunaan:
    @extends('layouts.app')
    @section('page-title', 'Dashboard')
    @section('content') ... @endsection
--}}
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('page-title', 'Dashboard') — SI BEKEN</title>

  {{-- Preconnect fonts --}}
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

  {{-- Design System --}}
  <link rel="stylesheet" href="{{ asset('css/app.css') }}">

  {{-- Vite (jika pakai) --}}
  {{-- @vite(['resources/css/app.css', 'resources/js/app.js']) --}}

  @stack('styles')
</head>
<body>

<div class="app-shell">

  {{-- ═══════════ SIDEBAR ═══════════ --}}
  <aside class="sidebar" id="sidebar" role="navigation" aria-label="Menu utama">

    {{-- Logo --}}
    <div class="sidebar__logo">
      <img
        src="{{ asset('images/sibeken-logo.png') }}"
        alt="SI BEKEN"
        onerror="this.style.display='none'; this.nextElementSibling.style.display='block'"
      >
      <span class="sidebar__logo-text" style="display:none">
        SI BEKEN<br>
        <span style="font-weight:400">Sistem Informasi Bekasi Keren</span>
      </span>
    </div>

    {{-- Navigation --}}
    <nav class="sidebar__nav">

      <div class="nav-group__label">Utama</div>

      <a href="{{ route('dashboard') }}"
         class="nav-item {{ request()->routeIs('dashboard') ? 'is-active' : '' }}"
         title="Dashboard">
        <span class="nav-item__icon">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/>
            <rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/>
          </svg>
        </span>
        <span class="nav-item__label">Dashboard</span>
      </a>

      <a href="{{ route('warga.index') }}"
         class="nav-item {{ request()->routeIs('warga.*') ? 'is-active' : '' }}"
         title="Data Warga">
        <span class="nav-item__icon">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
            <circle cx="9" cy="7" r="4"/>
            <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
            <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
          </svg>
        </span>
        <span class="nav-item__label">Data Warga</span>
      </a>

      <div class="nav-group__label">Layanan</div>

      <a href="{{ route('surat.index') }}"
         class="nav-item {{ request()->routeIs('surat.*') ? 'is-active' : '' }}"
         title="Administrasi Surat">
        <span class="nav-item__icon">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
            <polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/>
            <line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/>
          </svg>
        </span>
        <span class="nav-item__label">Surat Menyurat</span>
        @php $suratPending = \App\Models\Surat::where('status','menunggu')->count(); @endphp
        @if($suratPending > 0)
          <span class="nav-item__badge">{{ $suratPending }}</span>
        @endif
      </a>

      <a href="{{ route('pengaduan.index') }}"
         class="nav-item {{ request()->routeIs('pengaduan.*') ? 'is-active' : '' }}"
         title="Pengaduan Warga">
        <span class="nav-item__icon">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/>
            <line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/>
          </svg>
        </span>
        <span class="nav-item__label">Pengaduan</span>
        @php $pengaduanBaru = \App\Models\Pengaduan::where('status','baru')->count(); @endphp
        @if($pengaduanBaru > 0)
          <span class="nav-item__badge">{{ $pengaduanBaru }}</span>
        @endif
      </a>

      <a href="{{ route('bansos.index') }}"
         class="nav-item {{ request()->routeIs('bansos.*') ? 'is-active' : '' }}"
         title="Bantuan Sosial">
        <span class="nav-item__icon">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
          </svg>
        </span>
        <span class="nav-item__label">Bantuan Sosial</span>
      </a>

      <div class="nav-group__label">Komunitas</div>

      <a href="{{ route('agenda.index') }}"
         class="nav-item {{ request()->routeIs('agenda.*') ? 'is-active' : '' }}"
         title="Agenda & Kegiatan">
        <span class="nav-item__icon">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
            <line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/>
            <line x1="3" y1="10" x2="21" y2="10"/>
          </svg>
        </span>
        <span class="nav-item__label">Agenda & Kegiatan</span>
      </a>

      <a href="{{ route('forum.index') }}"
         class="nav-item {{ request()->routeIs('forum.*') ? 'is-active' : '' }}"
         title="Forum Warga">
        <span class="nav-item__icon">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
          </svg>
        </span>
        <span class="nav-item__label">Forum Warga</span>
      </a>

      {{-- Pengaturan (hanya tampil untuk admin/ketua RW) --}}
      {{-- @can('admin')
      <div class="nav-group__label">Pengaturan</div>
      <a href="{{ route('settings.index') }}"
         class="nav-item {{ request()->routeIs('settings.*') ? 'is-active' : '' }}">
        <span class="nav-item__icon">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="12" r="3"/>
            <path d="M19.07 4.93a10 10 0 0 1 0 14.14M12 2a10 10 0 0 1 10 10"/>
          </svg>
        </span>
        <span class="nav-item__label">Pengaturan</span>
      </a>
      @endcan --}}

    </nav>

    {{-- User identity footer --}}
    <div class="sidebar__footer">
      <div class="sidebar__footer-avatar avatar avatar--md"
           style="background: {{ auth()->user()->avatarColor() ?? 'var(--prim-teal-600)' }}">
        {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
      </div>
      <div class="sidebar__footer-info">
        <div class="sidebar__footer-name">{{ auth()->user()->name }}</div>
        <div class="sidebar__footer-role">{{ auth()->user()->role_label }}</div>
      </div>
      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="sidebar__footer-menu" title="Logout">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
            <polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/>
          </svg>
        </button>
      </form>
    </div>

  </aside>

  <div class="app-content">
    <header class="app-header" role="banner">

    {{-- Mobile toggle --}}
    <button
      class="icon-btn"
      id="sidebar-toggle"
      aria-label="Toggle menu"
      aria-expanded="false"
      aria-controls="sidebar"
      style="display:none"
    >
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="18" x2="21" y2="18"/>
      </svg>
    </button>

    <h1 class="app-header__title">@yield('page-title', 'Dashboard')</h1>

    {{-- Global search --}}
    <div class="app-header__search" role="search">
      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
      </svg>
      <input
        type="search"
        placeholder="Cari warga, surat, pengaduan..."
        id="global-search"
        autocomplete="off"
        aria-label="Pencarian global"
      >
    </div>

    <div class="app-header__actions">
      {{-- Notifications --}}
      <button class="icon-btn" id="notif-btn" aria-label="Notifikasi" aria-haspopup="true">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
          <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
        </svg>
        @php $unreadNotif = auth()->user()->unreadNotifications()->count(); @endphp
        @if($unreadNotif > 0)
          <span class="icon-btn__dot" aria-label="{{ $unreadNotif }} notifikasi baru"></span>
        @endif
      </button>

      {{-- Avatar / user menu --}}
      <div class="header-avatar"
           style="background: {{ auth()->user()->avatarColor() ?? 'var(--color-brand)' }}"
           title="{{ auth()->user()->name }}"
           role="button"
           tabindex="0"
           aria-haspopup="true">
        {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
      </div>
    </div>

  </header>

  {{-- ═══════════ MAIN CONTENT ═══════════ --}}
  <main class="app-main" id="main-content" role="main">

    {{-- Flash messages --}}
    @if(session('success'))
      <div style="padding: var(--space-4) var(--space-6) 0">
        <div class="alert alert--success" role="alert">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0;margin-top:2px">
            <polyline points="20 6 9 17 4 12"/>
          </svg>
          <span>{{ session('success') }}</span>
        </div>
      </div>
    @endif

    @if(session('error'))
      <div style="padding: var(--space-4) var(--space-6) 0">
        <div class="alert alert--danger" role="alert">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0;margin-top:2px">
            <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
          </svg>
          <span>{{ session('error') }}</span>
        </div>
      </div>
    @endif

    @if($errors->any())
      <div style="padding: var(--space-4) var(--space-6) 0">
        <div class="alert alert--danger" role="alert">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0;margin-top:2px">
            <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
          </svg>
          <div>
            <div style="font-weight:700;margin-bottom:4px">Terdapat kesalahan input:</div>
            <ul style="margin:0;padding-left:16px;font-size:var(--text-xs)">
              @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        </div>
      </div>
    @endif

    {{-- Page content --}}
    @yield('content')

  </main>

  </div>{{-- .app-content --}}

</div>{{-- .app-shell --}}

{{-- Toast container (untuk notifikasi JS) --}}
<div class="toast-container" id="toast-container" aria-live="polite" aria-atomic="true"></div>

{{-- Core JS --}}
<script>
// ── Mobile sidebar toggle ──────────────────────────────────
(function() {
  const toggle  = document.getElementById('sidebar-toggle');
  const sidebar = document.getElementById('sidebar');

  // Tampilkan toggle di mobile
  function checkMobile() {
    if (window.innerWidth <= 768) {
      if (toggle) toggle.style.display = 'flex';
    } else {
      if (toggle) toggle.style.display = 'none';
      if (sidebar) sidebar.classList.remove('is-open');
    }
  }

  checkMobile();
  window.addEventListener('resize', checkMobile);

  if (toggle) {
    toggle.addEventListener('click', function() {
      const isOpen = sidebar.classList.toggle('is-open');
      this.setAttribute('aria-expanded', isOpen);
    });
  }

  // Tutup sidebar saat klik di luar
  document.addEventListener('click', function(e) {
    if (window.innerWidth > 768) return;
    if (!sidebar.contains(e.target) && !toggle.contains(e.target)) {
      sidebar.classList.remove('is-open');
      if (toggle) toggle.setAttribute('aria-expanded', 'false');
    }
  });
})();

// ── Toast helper ───────────────────────────────────────────
window.showToast = function(message, type = 'default', duration = 3500) {
  const container = document.getElementById('toast-container');
  const toast = document.createElement('div');
  toast.className = `toast toast--${type}`;
  const icons = {
    success: '✓',
    danger: '✕',
    info: 'ℹ',
    default: '·'
  };
  toast.innerHTML = `<span>${icons[type] || icons.default}</span><span>${message}</span>`;
  container.appendChild(toast);
  setTimeout(() => {
    toast.style.animation = 'none';
    toast.style.opacity = '0';
    toast.style.transform = 'translateX(40px)';
    toast.style.transition = 'opacity 200ms, transform 200ms';
    setTimeout(() => toast.remove(), 220);
  }, duration);
};

// ── Auto-dismiss flash alerts ──────────────────────────────
document.querySelectorAll('.alert').forEach(function(el) {
  setTimeout(function() {
    el.style.transition = 'opacity 400ms';
    el.style.opacity = '0';
    setTimeout(function() { el.parentElement && el.parentElement.remove(); }, 420);
  }, 5000);
});

// ── Global search (stub — implementasi di controller) ──────
(function() {
  const input = document.getElementById('global-search');
  if (!input) return;
  let timer;
  input.addEventListener('input', function() {
    clearTimeout(timer);
    timer = setTimeout(function() {
      if (input.value.length < 2) return;
      // TODO: fetch('/api/search?q=' + encodeURIComponent(input.value))
    }, 350);
  });
})();
</script>

@stack('scripts')

</body>
</html>
