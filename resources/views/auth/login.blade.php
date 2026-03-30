{{--
  SI BEKEN — Login Page
  resources/views/auth/login.blade.php
--}}
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Masuk — SI BEKEN</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=DM+Sans:wght@400;500&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/app.css') }}">
  <style>
    html, body { height: 100%; overflow: hidden; }

    .auth-shell {
      display: grid;
      grid-template-columns: 1fr 480px;
      height: 100vh;
    }

    /* ── Left panel — illustrated ── */
    .auth-panel {
      background: var(--prim-blue-800);
      position: relative;
      display: flex;
      flex-direction: column;
      justify-content: flex-end;
      padding: 56px;
      overflow: hidden;
    }

    .auth-panel__bg {
      position: absolute;
      inset: 0;
      background:
        radial-gradient(ellipse 80% 60% at 20% 110%, rgba(0,131,143,0.45) 0%, transparent 60%),
        radial-gradient(ellipse 60% 80% at 90% -10%, rgba(105,240,174,0.15) 0%, transparent 50%),
        linear-gradient(160deg, #0D47A1 0%, #1565C0 50%, #0D47A1 100%);
    }

    /* Geometric grid overlay */
    .auth-panel__grid {
      position: absolute;
      inset: 0;
      background-image:
        linear-gradient(rgba(255,255,255,0.04) 1px, transparent 1px),
        linear-gradient(90deg, rgba(255,255,255,0.04) 1px, transparent 1px);
      background-size: 48px 48px;
    }

    /* Floating circles */
    .auth-panel__circle {
      position: absolute;
      border-radius: 50%;
      border: 1px solid rgba(255,255,255,0.08);
    }
    .auth-panel__circle--1 {
      width: 360px; height: 360px;
      top: -80px; right: -60px;
    }
    .auth-panel__circle--2 {
      width: 200px; height: 200px;
      top: 40%; left: 10%;
      border-color: rgba(105,240,174,0.15);
    }
    .auth-panel__circle--3 {
      width: 120px; height: 120px;
      bottom: 30%; right: 15%;
      border-color: rgba(255,255,255,0.06);
    }

    .auth-panel__content { position: relative; z-index: 2; }

    .auth-panel__badge {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      background: rgba(105,240,174,0.15);
      border: 1px solid rgba(105,240,174,0.3);
      color: #69F0AE;
      font-size: 12px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.1em;
      padding: 6px 14px;
      border-radius: 20px;
      margin-bottom: 24px;
      font-family: var(--font-display);
    }

    .auth-panel__headline {
      font-family: var(--font-display);
      font-size: 42px;
      font-weight: 800;
      color: #fff;
      line-height: 1.15;
      margin-bottom: 16px;
    }

    .auth-panel__headline span {
      color: #69F0AE;
    }

    .auth-panel__desc {
      font-size: 15px;
      color: rgba(255,255,255,0.65);
      line-height: 1.7;
      max-width: 420px;
      margin-bottom: 40px;
    }

    .auth-panel__features {
      display: flex;
      flex-direction: column;
      gap: 14px;
    }

    .feature-item {
      display: flex;
      align-items: center;
      gap: 12px;
      color: rgba(255,255,255,0.8);
      font-size: 14px;
    }

    .feature-item__dot {
      width: 32px;
      height: 32px;
      border-radius: 8px;
      background: rgba(255,255,255,0.1);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 15px;
      flex-shrink: 0;
    }

    .auth-panel__footer {
      position: relative;
      z-index: 2;
      margin-top: 48px;
      padding-top: 24px;
      border-top: 1px solid rgba(255,255,255,0.1);
      font-size: 12px;
      color: rgba(255,255,255,0.35);
    }

    /* ── Right panel — form ── */
    .auth-form-panel {
      background: var(--color-surface);
      display: flex;
      flex-direction: column;
      justify-content: center;
      padding: 48px 56px;
      overflow-y: auto;
    }

    .auth-logo {
      display: flex;
      align-items: center;
      gap: 12px;
      margin-bottom: 48px;
    }

    .auth-logo__mark {
      width: 42px;
      height: 42px;
      background: var(--color-brand);
      border-radius: 10px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: var(--font-display);
      font-size: 16px;
      font-weight: 800;
      color: #fff;
    }

    .auth-logo__text-main {
      font-family: var(--font-display);
      font-size: 20px;
      font-weight: 800;
      color: var(--color-brand);
      line-height: 1;
    }
    .auth-logo__text-sub {
      font-size: 11px;
      color: var(--color-text-secondary);
      margin-top: 2px;
    }

    .auth-form__heading {
      font-family: var(--font-display);
      font-size: 26px;
      font-weight: 800;
      color: var(--color-text-primary);
      margin-bottom: 6px;
    }

    .auth-form__subheading {
      font-size: 14px;
      color: var(--color-text-secondary);
      margin-bottom: 36px;
      line-height: 1.5;
    }

    .form-field {
      margin-bottom: 20px;
    }

    .form-field label {
      display: block;
      font-size: 12px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.07em;
      color: var(--color-text-secondary);
      margin-bottom: 8px;
      font-family: var(--font-display);
    }

    .form-field .input-wrap {
      position: relative;
    }

    .form-field input {
      width: 100%;
      padding: 12px 42px 12px 42px;
      border: 1.5px solid var(--color-border-strong);
      border-radius: 10px;
      font-family: var(--font-body);
      font-size: 14px;
      color: var(--color-text-primary);
      background: var(--color-bg);
      outline: none;
      transition: border-color 180ms, box-shadow 180ms, background 180ms;
    }

    .form-field input:focus {
      border-color: var(--color-brand);
      background: #fff;
      box-shadow: 0 0 0 3px rgba(21,101,192,0.10);
    }

    .form-field input.is-error {
      border-color: var(--color-danger);
    }

    .input-icon {
      position: absolute;
      left: 13px;
      top: 50%;
      transform: translateY(-50%);
      color: var(--color-text-tertiary);
      pointer-events: none;
      display: flex;
    }

    .input-toggle {
      position: absolute;
      right: 12px;
      top: 50%;
      transform: translateY(-50%);
      background: none;
      border: none;
      cursor: pointer;
      color: var(--color-text-tertiary);
      padding: 4px;
      display: flex;
      border-radius: 4px;
      transition: color 150ms;
    }
    .input-toggle:hover { color: var(--color-brand); }

    .field-error {
      font-size: 12px;
      color: var(--color-danger);
      font-weight: 600;
      margin-top: 6px;
    }

    .form-options {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 28px;
    }

    .remember-label {
      display: flex;
      align-items: center;
      gap: 8px;
      font-size: 13px;
      color: var(--color-text-secondary);
      cursor: pointer;
      user-select: none;
    }

    .remember-label input[type=checkbox] {
      width: 16px;
      height: 16px;
      accent-color: var(--color-brand);
      cursor: pointer;
    }

    .forgot-link {
      font-size: 13px;
      color: var(--color-brand);
      font-weight: 600;
      text-decoration: none;
    }
    .forgot-link:hover { text-decoration: underline; }

    .btn-login {
      width: 100%;
      padding: 13px;
      background: var(--color-brand);
      color: #fff;
      border: none;
      border-radius: 10px;
      font-family: var(--font-display);
      font-size: 15px;
      font-weight: 700;
      cursor: pointer;
      transition: background 180ms, box-shadow 180ms, transform 100ms;
      box-shadow: 0 2px 10px rgba(21,101,192,0.3);
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      position: relative;
    }
    .btn-login:hover {
      background: var(--color-brand-dark);
      box-shadow: 0 4px 16px rgba(21,101,192,0.4);
    }
    .btn-login:active { transform: scale(0.98); }
    .btn-login:disabled {
      opacity: 0.6;
      cursor: not-allowed;
      transform: none;
    }

    /* Loading spinner */
    .spinner {
      width: 16px;
      height: 16px;
      border: 2px solid rgba(255,255,255,0.3);
      border-top-color: #fff;
      border-radius: 50%;
      animation: spin 0.7s linear infinite;
      display: none;
    }
    @keyframes spin { to { transform: rotate(360deg); } }

    .divider-or {
      display: flex;
      align-items: center;
      gap: 12px;
      margin: 24px 0;
      color: var(--color-text-tertiary);
      font-size: 12px;
    }
    .divider-or::before,
    .divider-or::after {
      content: '';
      flex: 1;
      height: 1px;
      background: var(--color-border);
    }

    .btn-google {
      width: 100%;
      padding: 11px;
      background: var(--color-surface);
      border: 1.5px solid var(--color-border-strong);
      border-radius: 10px;
      font-family: var(--font-display);
      font-size: 14px;
      font-weight: 600;
      color: var(--color-text-primary);
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
      transition: border-color 150ms, background 150ms;
    }
    .btn-google:hover {
      border-color: var(--color-brand);
      background: var(--prim-blue-50);
    }

    .auth-alert {
      background: var(--color-danger-bg);
      border: 1px solid var(--color-danger-border);
      border-left: 4px solid var(--color-danger);
      color: var(--color-danger);
      border-radius: 8px;
      padding: 12px 14px;
      font-size: 13px;
      font-weight: 500;
      margin-bottom: 24px;
      display: flex;
      gap: 10px;
      align-items: flex-start;
    }

    /* Responsive */
    @media (max-width: 860px) {
      .auth-shell { grid-template-columns: 1fr; }
      .auth-panel { display: none; }
      .auth-form-panel { padding: 40px 32px; }
    }

    @media (max-width: 480px) {
      .auth-form-panel { padding: 32px 24px; }
    }
  </style>
</head>
<body>

<div class="auth-shell">

  {{-- ── Left — Illustrated ── --}}
  <div class="auth-panel">
    <div class="auth-panel__bg"></div>
    <div class="auth-panel__grid"></div>
    <div class="auth-panel__circle auth-panel__circle--1"></div>
    <div class="auth-panel__circle auth-panel__circle--2"></div>
    <div class="auth-panel__circle auth-panel__circle--3"></div>

    <div class="auth-panel__content">
      <div class="auth-panel__badge">
        <span>✦</span> Bekasi Keren
      </div>

      <h2 class="auth-panel__headline">
        Transformasi Digital<br>
        <span>Rukun Warga</span><br>
        Kota Bekasi
      </h2>

      <p class="auth-panel__desc">
        Platform terintegrasi untuk administrasi, pengaduan, dan komunikasi
        warga di tingkat RW. Efisien, transparan, dan partisipatif.
      </p>

      <div class="auth-panel__features">
        <div class="feature-item">
          <div class="feature-item__dot">📄</div>
          Surat menyurat digital dengan tanda tangan elektronik
        </div>
        <div class="feature-item">
          <div class="feature-item__dot">📢</div>
          Pengaduan warga terlacak hingga selesai
        </div>
        <div class="feature-item">
          <div class="feature-item__dot">🤝</div>
          Penyaluran bantuan sosial berbasis NIK terverifikasi
        </div>
        <div class="feature-item">
          <div class="feature-item__dot">📊</div>
          Laporan keuangan RW yang transparan dan akuntabel
        </div>
      </div>
    </div>

    <div class="auth-panel__footer">
      © {{ date('Y') }} Pemerintah Kota Bekasi · Dikembangkan oleh PT. Dwisesa Solusi Digitalindo
    </div>
  </div>

  {{-- ── Right — Form ── --}}
  <div class="auth-form-panel">

    {{-- Logo --}}
    <div class="auth-logo">
      <div class="auth-logo__mark">SI</div>
      <div>
        <div class="auth-logo__text-main">BEKEN</div>
        <div class="auth-logo__text-sub">Sistem Informasi Bekasi Keren</div>
      </div>
    </div>

    <h1 class="auth-form__heading">Masuk ke akun Anda</h1>
    <p class="auth-form__subheading">
      Gunakan email dan kata sandi yang telah didaftarkan oleh admin RW Anda.
    </p>

    {{-- Error message --}}
    @if($errors->any() || session('error'))
      <div class="auth-alert" role="alert">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0;margin-top:1px">
          <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
        </svg>
        <span>
          {{ session('error') ?? $errors->first() }}
        </span>
      </div>
    @endif

    {{-- Status --}}
    @if(session('status'))
      <div class="auth-alert" style="background:var(--color-success-bg);border-color:var(--color-success-border);border-left-color:var(--color-success);color:var(--color-success)">
        ✓ {{ session('status') }}
      </div>
    @endif

    <form method="POST" action="{{ route('login') }}" id="login-form" novalidate>
      @csrf

      {{-- Email --}}
      <div class="form-field">
        <label for="email">Alamat Email</label>
        <div class="input-wrap">
          <span class="input-icon">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
              <polyline points="22,6 12,13 2,6"/>
            </svg>
          </span>
          <input
            type="email"
            id="email"
            name="email"
            value="{{ old('email') }}"
            placeholder="nama@example.com"
            required
            autocomplete="email"
            autofocus
            class="{{ $errors->has('email') ? 'is-error' : '' }}"
          >
        </div>
        @error('email')
          <div class="field-error">{{ $message }}</div>
        @enderror
      </div>

      {{-- Password --}}
      <div class="form-field">
        <label for="password">Kata Sandi</label>
        <div class="input-wrap">
          <span class="input-icon">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
              <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
            </svg>
          </span>
          <input
            type="password"
            id="password"
            name="password"
            placeholder="Masukkan kata sandi"
            required
            autocomplete="current-password"
            class="{{ $errors->has('password') ? 'is-error' : '' }}"
          >
          <button type="button" class="input-toggle" id="toggle-password" aria-label="Tampilkan kata sandi">
            <svg id="eye-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
              <circle cx="12" cy="12" r="3"/>
            </svg>
          </button>
        </div>
        @error('password')
          <div class="field-error">{{ $message }}</div>
        @enderror
      </div>

      {{-- Options --}}
      <div class="form-options">
        <label class="remember-label">
          <input type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
          Ingat saya
        </label>
        @if(Route::has('password.request'))
          <a class="forgot-link" href="{{ route('password.request') }}">Lupa kata sandi?</a>
        @endif
      </div>

      {{-- Submit --}}
      <button type="submit" class="btn-login" id="btn-login">
        <span class="spinner" id="spinner"></span>
        <span id="btn-text">Masuk ke Sistem</span>
        <svg id="btn-arrow" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
          <line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/>
        </svg>
      </button>
    </form>

    {{-- Google OAuth --}}
    @if(config('services.google.client_id'))
      <div class="divider-or">atau</div>
      <a href="{{ route('auth.google') }}" class="btn-google">
        <svg width="18" height="18" viewBox="0 0 24 24">
          <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
          <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
          <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/>
          <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
        </svg>
        Masuk dengan Akun Google
      </a>
    @endif

    <p style="margin-top:32px;font-size:12px;color:var(--color-text-tertiary);text-align:center;line-height:1.6">
      Belum punya akun? Hubungi pengurus RW atau admin untuk pendaftaran.<br>
      <a href="mailto:admin@sibeken.id" style="color:var(--color-brand)">admin@sibeken.id</a>
    </p>

  </div>
</div>

<script>
// Password toggle
(function(){
  const btn = document.getElementById('toggle-password');
  const input = document.getElementById('password');
  if (!btn || !input) return;
  btn.addEventListener('click', function() {
    const isPass = input.type === 'password';
    input.type = isPass ? 'text' : 'password';
    document.getElementById('eye-icon').innerHTML = isPass
      ? '<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/>'
      : '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>';
  });
})();

// Loading state on submit
(function(){
  const form = document.getElementById('login-form');
  const btn  = document.getElementById('btn-login');
  if (!form) return;
  form.addEventListener('submit', function(e) {
    const email    = document.getElementById('email').value.trim();
    const password = document.getElementById('password').value;
    if (!email || !password) return; // browser validation handles this
    btn.disabled = true;
    document.getElementById('spinner').style.display = 'block';
    document.getElementById('btn-text').textContent = 'Memverifikasi...';
    document.getElementById('btn-arrow').style.display = 'none';
  });
})();
</script>

</body>
</html>
