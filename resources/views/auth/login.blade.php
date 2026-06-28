<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin — {{ config('app.name') }}</title>
    <link rel="icon" href="{{ asset('assets/img/logo/logo.png') }}" type="image/x-icon">
    <link rel="shortcut icon" href="{{ asset('assets/img/logo/logo.png') }}" type="image/x-icon">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500&family=IBM+Plex+Sans:wght@300;400;500;600&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <script src="https://www.google.com/recaptcha/api.js?render={{ config('services.recaptcha.site_key') }}"></script>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --ink:       #0f0f0f;
            --ink-2:     #1c1c1c;
            --ink-3:     #2e2e2e;
            --rule:      #e0ddd7;
            --rule-2:    #c8c4bc;
            --paper:     #f5f2ec;
            --paper-2:   #ede9e1;
            --accent:    #b5390a;
            --accent-2:  #8c2c07;
            --gold:      #c8960c;
            --muted:     #6e6b64;
            --muted-2:   #9e9b94;
            --danger:    #c0392b;
            --success:   #1e7e34;
            --mono:      'IBM Plex Mono', monospace;
            --sans:      'IBM Plex Sans', sans-serif;
            --serif:     'Playfair Display', serif;
            --radius:    4px;
        }

        html { height: 100%; }

        body {
            background: var(--paper);
            font-family: var(--sans);
            min-height: 100vh;
            color: var(--ink);
            display: grid;
            grid-template-columns: 1fr 1fr;
            position: relative;
        }

        /* ─── LEFT PANEL ─────────────────────────────── */
        .panel-left {
            background: var(--ink);
            color: var(--paper);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 3rem 3.5rem;
            position: relative;
            overflow: hidden;
            min-height: 100vh;
        }

        .panel-left::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image: radial-gradient(circle, rgba(245,242,236,0.04) 1px, transparent 1px);
            background-size: 18px 18px;
            pointer-events: none;
        }

        .panel-left::after {
            content: 'ADM';
            position: absolute;
            bottom: -2rem;
            right: -1rem;
            font-family: var(--serif);
            font-size: 14rem;
            font-weight: 700;
            color: rgba(255,255,255,0.03);
            line-height: 1;
            pointer-events: none;
            user-select: none;
            letter-spacing: -0.05em;
        }

        .panel-left-top { position: relative; z-index: 1; }
        .panel-left-bottom { position: relative; z-index: 1; }

        /* ── Badge dengan logo ── */
        .inst-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            border: 1px solid rgba(245,242,236,0.18);
            border-radius: 2px;
            padding: 0.35rem 0.75rem 0.35rem 0.5rem;
            font-size: 0.7rem;
            font-family: var(--mono);
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: var(--muted-2);
            margin-bottom: 3rem;
        }

        .inst-badge .badge-logo {
            width: 24px;
            height: 24px;
            object-fit: contain;
            flex-shrink: 0;
            display: block;
        }

        /* fallback jika gambar gagal load: tampilkan dot */
        .inst-badge .badge-logo-fallback {
            display: none;
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--accent);
            flex-shrink: 0;
        }
        .inst-badge .badge-logo.img-error {
            display: none;
        }
        .inst-badge .badge-logo.img-error ~ .badge-logo-fallback {
            display: inline-block;
        }

        .panel-headline {
            font-family: var(--serif);
            font-size: clamp(2rem, 3.5vw, 2.75rem);
            font-weight: 700;
            line-height: 1.15;
            color: var(--paper);
            letter-spacing: -0.02em;
            margin-bottom: 1.25rem;
        }
        .panel-headline em {
            font-style: italic;
            color: var(--gold);
        }

        .panel-desc {
            font-size: 0.85rem;
            color: var(--muted-2);
            line-height: 1.7;
            max-width: 280px;
            font-weight: 300;
        }

        .panel-rule {
            width: 2rem;
            height: 2px;
            background: var(--accent);
            margin: 1.5rem 0;
        }

        .panel-meta {
            display: flex;
            flex-direction: column;
            gap: 0.4rem;
        }
        .panel-meta-item {
            font-family: var(--mono);
            font-size: 0.68rem;
            color: rgba(245,242,236,0.3);
            letter-spacing: 0.05em;
        }
        .panel-meta-item strong {
            color: rgba(245,242,236,0.55);
            font-weight: 500;
        }

        /* ─── RIGHT PANEL ────────────────────────────── */
        .panel-right {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 3rem 3.5rem;
            background: var(--paper);
            min-height: 100vh;
        }

        .form-container {
            width: 100%;
            max-width: 380px;
        }

        .form-header {
            margin-bottom: 2.5rem;
        }

        .form-step {
            font-family: var(--mono);
            font-size: 0.68rem;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: var(--muted-2);
            margin-bottom: 0.6rem;
        }

        .form-title {
            font-family: var(--serif);
            font-size: 1.7rem;
            font-weight: 700;
            color: var(--ink);
            letter-spacing: -0.03em;
            line-height: 1.15;
            margin-bottom: 0.35rem;
        }

        .form-sub {
            font-size: 0.82rem;
            color: var(--muted);
            font-weight: 300;
        }

        /* ── Alerts ── */
        .alert-box {
            display: flex;
            align-items: flex-start;
            gap: 0.6rem;
            padding: 0.75rem 1rem;
            border-radius: var(--radius);
            font-size: 0.8rem;
            margin-bottom: 1.5rem;
            border-left: 3px solid;
            line-height: 1.5;
        }
        .alert-box i { margin-top: 1px; flex-shrink: 0; }
        .alert-box.danger  { background: #fdf0ef; border-color: var(--danger); color: var(--danger); }
        .alert-box.success { background: #eff7f0; border-color: var(--success); color: var(--success); }

        /* ── Google SSO ── */
        .btn-google {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.65rem;
            width: 100%;
            padding: 0.7rem 1rem;
            background: #fff;
            border: 1px solid var(--rule-2);
            border-radius: var(--radius);
            color: var(--ink-2);
            font-size: 0.85rem;
            font-weight: 500;
            text-decoration: none;
            font-family: var(--sans);
            transition: border-color 0.15s, box-shadow 0.15s;
        }
        .btn-google:hover {
            border-color: var(--ink-3);
            box-shadow: 0 1px 4px rgba(0,0,0,0.08);
            color: var(--ink);
        }

        /* ── Divider ── */
        .divider {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin: 1.25rem 0;
            color: var(--muted-2);
            font-size: 0.72rem;
            font-family: var(--mono);
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }
        .divider::before, .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: var(--rule);
        }

        /* ── Fields ── */
        .field { margin-bottom: 1.1rem; }

        .field label {
            display: block;
            font-size: 0.72rem;
            font-weight: 500;
            font-family: var(--mono);
            color: var(--muted);
            margin-bottom: 0.45rem;
            letter-spacing: 0.1em;
            text-transform: uppercase;
        }

        .field-wrap { position: relative; }

        .field-wrap input {
            width: 100%;
            background: #fff;
            border: 1px solid var(--rule-2);
            border-radius: var(--radius);
            padding: 0.72rem 0.9rem 0.72rem 2.6rem;
            color: var(--ink);
            font-size: 0.88rem;
            font-family: var(--sans);
            transition: border-color 0.15s, box-shadow 0.15s;
            outline: none;
            -webkit-appearance: none;
        }
        .field-wrap input::placeholder { color: var(--muted-2); font-weight: 300; }
        .field-wrap input:focus {
            border-color: var(--ink);
            box-shadow: 0 0 0 2px rgba(15,15,15,0.07);
        }
        .field-wrap input.is-invalid {
            border-color: var(--danger);
            background: #fdf9f9;
        }

        .field-icon {
            position: absolute;
            left: 0.875rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--muted-2);
            font-size: 0.78rem;
            pointer-events: none;
            transition: color 0.15s;
        }
        .field-wrap input:focus ~ .field-icon,
        .field-wrap input:focus + .field-icon { color: var(--ink); }

        .invalid-msg {
            font-size: 0.72rem;
            color: var(--danger);
            margin-top: 0.3rem;
            font-family: var(--mono);
        }

        /* ── Remember ── */
        .remember-row {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 1.75rem;
        }

        .cb-wrap {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            cursor: pointer;
            user-select: none;
        }
        .cb-wrap input[type=checkbox] {
            width: 14px; height: 14px;
            appearance: none;
            -webkit-appearance: none;
            border: 1.5px solid var(--rule-2);
            border-radius: 2px;
            background: #fff;
            cursor: pointer;
            position: relative;
            flex-shrink: 0;
            transition: border-color 0.15s, background 0.15s;
        }
        .cb-wrap input[type=checkbox]:checked {
            background: var(--ink);
            border-color: var(--ink);
        }
        .cb-wrap input[type=checkbox]:checked::after {
            content: '';
            position: absolute;
            left: 3px; top: 1px;
            width: 5px; height: 8px;
            border: 1.5px solid #fff;
            border-top: none;
            border-left: none;
            transform: rotate(40deg);
            display: block;
        }
        .cb-wrap label {
            font-size: 0.8rem;
            color: var(--muted);
            cursor: pointer;
        }

        /* ── Submit ── */
        .btn-submit {
            width: 100%;
            padding: 0.8rem;
            background: var(--ink);
            border: 2px solid var(--ink);
            border-radius: var(--radius);
            color: var(--paper);
            font-family: var(--sans);
            font-size: 0.88rem;
            font-weight: 600;
            letter-spacing: 0.02em;
            cursor: pointer;
            transition: background 0.15s, color 0.15s, border-color 0.15s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }
        .btn-submit:hover:not(:disabled) {
            background: var(--accent);
            border-color: var(--accent);
        }
        .btn-submit:disabled { opacity: 0.5; cursor: not-allowed; }

        .spinner {
            width: 13px; height: 13px;
            border: 2px solid rgba(245,242,236,0.3);
            border-top-color: var(--paper);
            border-radius: 50%;
            animation: spin 0.65s linear infinite;
            display: none;
        }
        .btn-submit.loading .spinner { display: block; }
        .btn-submit.loading .btn-label { display: none; }

        /* ── reCAPTCHA ── */
        .recaptcha-notice {
            text-align: center;
            font-size: 0.68rem;
            color: var(--muted-2);
            margin-top: 1rem;
            font-family: var(--mono);
        }
        .recaptcha-notice a { color: var(--muted); text-decoration: underline; }
        .grecaptcha-badge { visibility: hidden !important; }

        /* ── Back link ── */
        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            margin-top: 2rem;
            font-size: 0.78rem;
            font-family: var(--mono);
            color: var(--muted);
            text-decoration: none;
            letter-spacing: 0.04em;
            transition: color 0.15s;
        }
        .back-link:hover { color: var(--accent); }

        /* ─── ANIMATIONS ─────────────────────────────── */
        @keyframes spin { to { transform: rotate(360deg); } }
        @keyframes slideIn {
            from { opacity: 0; transform: translateY(12px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .panel-left-top { animation: slideIn 0.5s ease both; }
        .form-container  { animation: slideIn 0.5s ease 0.08s both; }

        /* ─── RESPONSIVE ─────────────────────────────── */
        @media (max-width: 900px) {
            body { grid-template-columns: 1fr; grid-template-rows: auto 1fr; }

            .panel-left {
                min-height: auto;
                padding: 1.5rem 2rem;
                flex-direction: row;
                align-items: center;
                flex-wrap: wrap;
                gap: 1rem;
            }
            .panel-left::after { display: none; }
            .inst-badge { margin-bottom: 0; }
            .panel-headline { font-size: 1.4rem; margin-bottom: 0; }
            .panel-desc, .panel-rule, .panel-meta { display: none; }
            .panel-left-top { display: flex; align-items: center; gap: 1rem; flex-wrap: wrap; }
            .panel-left-bottom { display: none; }

            .panel-right { padding: 2.5rem 2rem 3rem; align-items: flex-start; min-height: auto; }
        }

        @media (max-width: 540px) {
            .panel-left { padding: 1.25rem; }
            .inst-badge { font-size: 0.62rem; padding: 0.28rem 0.5rem; }
            .inst-badge .badge-logo { width: 20px; height: 20px; }
            .panel-headline { font-size: 1.15rem; }
            .panel-right { padding: 1.75rem 1.25rem 2.5rem; }
            .form-title { font-size: 1.4rem; }
        }

        @media (max-width: 360px) {
            .panel-left { padding: 1rem; }
            .panel-right { padding: 1.25rem 1rem 2rem; }
        }
    </style>
</head>
<body>

    {{-- ── LEFT PANEL ── --}}
    <div class="panel-left">
        <div class="panel-left-top">
            <div class="inst-badge">
                <img
                    src="{{ asset('assets/img/logo/logo.png') }}"
                    alt="Logo FEB UNSAP"
                    class="badge-logo"
                    onerror="this.classList.add('img-error')"
                >
                <span class="badge-logo-fallback"></span>
                Feb Unsap &mdash; Panel Admin
            </div>
            <div class="panel-headline">
                Sistem Informasi<br>
                <em>Administrasi</em><br>
                Akademik
            </div>
            <div class="panel-rule"></div>
            <p class="panel-desc">
                Portal manajemen terpusat untuk staf dan tenaga kependidikan
                Fakultas Ekonomi dan Bisnis Universitas Sebelas April.
            </p>
        </div>

        <div class="panel-left-bottom">
            <div class="panel-meta">
                <div class="panel-meta-item"><strong>Institusi</strong> &mdash; Universitas Sebelas April</div>
                <div class="panel-meta-item"><strong>Fakultas</strong> &mdash; Ekonomi dan Bisnis</div>
                <div class="panel-meta-item"><strong>Akses</strong> &mdash; Khusus Admin &amp; Staf</div>
            </div>
        </div>
    </div>

    {{-- ── RIGHT PANEL ── --}}
    <div class="panel-right">
        <div class="form-container">

            <div class="form-header">
                <div class="form-step">Autentikasi / Langkah 01</div>
                <div class="form-title">Selamat datang kembali</div>
                <div class="form-sub">Masuk ke panel administrasi dengan akun Anda.</div>
            </div>

            {{-- Alerts --}}
            @if(session('success'))
            <div class="alert-box success">
                <i class="fas fa-check-circle"></i>
                <span>{{ session('success') }}</span>
            </div>
            @endif

            @if(session('error'))
            <div class="alert-box danger">
                <i class="fas fa-exclamation-circle"></i>
                <span>{{ session('error') }}</span>
            </div>
            @endif

            @if(session('recaptcha_error'))
            <div class="alert-box danger">
                <i class="fas fa-shield-alt"></i>
                <span>{{ session('recaptcha_error') }}</span>
            </div>
            @endif

            {{-- Google SSO --}}
            <a href="{{ route('auth.google') }}" class="btn-google">
                <svg width="16" height="16" viewBox="0 0 24 24">
                    <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                    <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                    <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                    <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                </svg>
                Lanjutkan dengan Google
            </a>

            <div class="divider">atau email</div>

            {{-- Form --}}
            <form method="POST" action="{{ route('login') }}" id="adminLoginForm">
                @csrf
                <input type="hidden" name="recaptcha_token" id="recaptcha_token_admin">

                <div class="field">
                    <label for="email">Alamat Email</label>
                    <div class="field-wrap">
                        <input type="email" name="email" id="email"
                               value="{{ old('email') }}" required autocomplete="email"
                               placeholder="nama@unsap.ac.id"
                               class="{{ $errors->has('email') ? 'is-invalid' : '' }}">
                        <i class="fas fa-at field-icon"></i>
                    </div>
                    @error('email')
                        <div class="invalid-msg">{{ $message }}</div>
                    @enderror
                </div>

                <div class="field">
                    <label for="password">Kata Sandi</label>
                    <div class="field-wrap">
                        <input type="password" name="password" id="password"
                               required autocomplete="current-password"
                               placeholder="••••••••"
                               class="{{ $errors->has('password') ? 'is-invalid' : '' }}">
                        <i class="fas fa-lock field-icon"></i>
                    </div>
                    @error('password')
                        <div class="invalid-msg">{{ $message }}</div>
                    @enderror
                </div>

                <div class="remember-row">
                    <label class="cb-wrap">
                        <input type="checkbox" name="remember" id="remember">
                        <span>Ingat saya selama 30 hari</span>
                    </label>
                </div>

                <button type="submit" class="btn-submit" id="adminLoginBtn">
                    <div class="spinner"></div>
                    <span class="btn-label">Masuk ke Dashboard</span>
                </button>

                <p class="recaptcha-notice">
                    Protected by reCAPTCHA &mdash;
                    <a href="https://policies.google.com/privacy" target="_blank">Privacy</a> &amp;
                    <a href="https://policies.google.com/terms" target="_blank">Terms</a>
                </p>
            </form>

            <a href="{{ route('home') }}" class="back-link">
                <i class="fas fa-arrow-left" style="font-size:0.7em;"></i>
                Kembali ke Beranda
            </a>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    document.getElementById('adminLoginForm').addEventListener('submit', function(e) {
        e.preventDefault();

        const btn = document.getElementById('adminLoginBtn');
        btn.disabled = true;
        btn.classList.add('loading');

        grecaptcha.ready(function() {
            grecaptcha.execute('{{ config('services.recaptcha.site_key') }}', { action: 'admin_login' })
                .then(function(token) {
                    document.getElementById('recaptcha_token_admin').value = token;
                    document.getElementById('adminLoginForm').submit();
                })
                .catch(function() {
                    document.getElementById('adminLoginForm').submit();
                });
        });
    });
    </script>
</body>
</html>