<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Mahasiswa — {{ config('app.name') }}</title>
    <link rel="icon" href="{{ asset('assets/img/logo/logo.png') }}" type="image/x-icon">
    <link rel="shortcut icon" href="{{ asset('assets/img/logo/logo.png') }}" type="image/x-icon">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,500;0,600;1,500&family=DM+Sans:wght@300;400;500;600&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
    <script src="https://www.google.com/recaptcha/api.js?render={{ config('services.recaptcha.site_key') }}"></script>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --sky:      #e8f0fb;
            --sky-2:    #d4e4f7;
            --blue:     #2355a0;
            --blue-2:   #1a4080;
            --blue-dim: #dce8f5;
            --ink:      #111827;
            --ink-2:    #374151;
            --rule:     #d1dae6;
            --rule-2:   #b8c7d9;
            --paper:    #ffffff;
            --muted:    #6b7c93;
            --muted-2:  #9aaabb;
            --danger:   #c0392b;
            --success:  #1e7e34;
            --gold:     #b07d2a;
            --sans:     'DM Sans', sans-serif;
            --serif:    'Lora', serif;
            --mono:     'DM Mono', monospace;
            --radius:   6px;
        }

        html, body { height: 100%; }

        body {
            font-family: var(--sans);
            background: var(--sky);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
            position: relative;
            overflow-x: hidden;
        }

        /* ── Background pattern: subtle diagonal lines ── */
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background-image: repeating-linear-gradient(
                -45deg,
                transparent,
                transparent 20px,
                rgba(35,85,160,0.03) 20px,
                rgba(35,85,160,0.03) 21px
            );
            pointer-events: none;
            z-index: 0;
        }

        /* ── Decorative circle top-right ── */
        body::after {
            content: '';
            position: fixed;
            width: 500px; height: 500px;
            border-radius: 50%;
            border: 60px solid rgba(35,85,160,0.06);
            top: -180px; right: -180px;
            pointer-events: none;
            z-index: 0;
        }

        .deco-circle-2 {
            position: fixed;
            width: 300px; height: 300px;
            border-radius: 50%;
            border: 40px solid rgba(35,85,160,0.04);
            bottom: -100px; left: -80px;
            pointer-events: none;
            z-index: 0;
        }

        /* ── Card ── */
        .card-wrap {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 440px;
            animation: riseIn 0.55s cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        @keyframes riseIn {
            from { opacity: 0; transform: translateY(20px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* ── Top flag: institution marker ── */
        .card-logo-row {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            margin-bottom: 1rem;
        }

        .card-logo {
            width: 36px;
            height: 36px;
            object-fit: contain;
            flex-shrink: 0;
        }

        .card-logo-label {
            font-family: var(--mono);
            font-size: 0.68rem;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: var(--muted);
            font-weight: 500;
        }

        /* ── Main card ── */
        .login-card {
            background: var(--paper);
            border-radius: 12px;
            border: 1px solid var(--rule);
            box-shadow:
                0 1px 2px rgba(0,0,0,0.04),
                0 8px 24px rgba(35,85,160,0.08),
                0 24px 48px rgba(35,85,160,0.05);
            overflow: hidden;
        }

        /* Top accent bar */
        .card-accent {
            height: 4px;
            background: linear-gradient(90deg, var(--blue) 0%, #4a90d9 100%);
        }

        .card-body {
            padding: 2.25rem 2.5rem 2.5rem;
        }

        /* ── Header inside card ── */
        .card-header-block {
            margin-bottom: 2rem;
            padding-bottom: 1.5rem;
            border-bottom: 1px solid var(--rule);
        }

        .card-eyebrow {
            font-family: var(--mono);
            font-size: 0.68rem;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: var(--muted-2);
            margin-bottom: 0.4rem;
        }

        .card-title {
            font-family: var(--serif);
            font-size: 1.6rem;
            font-weight: 600;
            color: var(--ink);
            line-height: 1.2;
            letter-spacing: -0.02em;
        }
        .card-title em {
            font-style: italic;
            color: var(--blue);
        }

        /* ── Alert ── */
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

        /* ── Fields ── */
        .field { margin-bottom: 1.1rem; }

        .field label {
            display: block;
            font-size: 0.72rem;
            font-weight: 500;
            font-family: var(--mono);
            color: var(--muted);
            margin-bottom: 0.45rem;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        .field-wrap { position: relative; }

        .field-wrap input {
            width: 100%;
            background: var(--paper);
            border: 1.5px solid var(--rule);
            border-radius: var(--radius);
            padding: 0.72rem 0.9rem 0.72rem 2.6rem;
            color: var(--ink);
            font-size: 0.9rem;
            font-family: var(--sans);
            transition: border-color 0.15s, box-shadow 0.15s;
            outline: none;
            -webkit-appearance: none;
        }
        .field-wrap input::placeholder {
            color: var(--muted-2);
            font-weight: 300;
        }
        .field-wrap input:focus {
            border-color: var(--blue);
            box-shadow: 0 0 0 3px rgba(35,85,160,0.1);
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
            font-size: 0.8rem;
            pointer-events: none;
            transition: color 0.15s;
        }
        .field-wrap input:focus + .field-icon,
        .field-wrap input:focus ~ .field-icon { color: var(--blue); }

        .invalid-msg {
            font-size: 0.72rem;
            color: var(--danger);
            margin-top: 0.3rem;
            font-family: var(--mono);
        }

        /* ── Remember row ── */
        .remember-row {
            display: flex;
            align-items: center;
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
            border-radius: 3px;
            background: var(--paper);
            cursor: pointer;
            position: relative;
            flex-shrink: 0;
            transition: border-color 0.15s, background 0.15s;
        }
        .cb-wrap input[type=checkbox]:checked {
            background: var(--blue);
            border-color: var(--blue);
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
        .cb-wrap span {
            font-size: 0.8rem;
            color: var(--muted);
        }

        /* ── Submit button ── */
        .btn-submit {
            width: 100%;
            padding: 0.8rem;
            background: var(--blue);
            border: 2px solid var(--blue);
            border-radius: var(--radius);
            color: #fff;
            font-family: var(--sans);
            font-size: 0.9rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.15s, border-color 0.15s, transform 0.1s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }
        .btn-submit:hover:not(:disabled) {
            background: var(--blue-2);
            border-color: var(--blue-2);
        }
        .btn-submit:active:not(:disabled) { transform: translateY(1px); }
        .btn-submit:disabled { opacity: 0.55; cursor: not-allowed; }

        .spinner {
            width: 13px; height: 13px;
            border: 2px solid rgba(255,255,255,0.3);
            border-top-color: #fff;
            border-radius: 50%;
            animation: spin 0.65s linear infinite;
            display: none;
        }
        .btn-submit.loading .spinner { display: block; }
        .btn-submit.loading .btn-label { display: none; }

        @keyframes spin { to { transform: rotate(360deg); } }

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

        /* ── Info hint ── */
        .info-hint {
            margin-top: 1.5rem;
            padding: 0.9rem 1rem;
            background: var(--blue-dim);
            border-radius: var(--radius);
            border: 1px solid var(--sky-2);
            display: flex;
            gap: 0.6rem;
            align-items: flex-start;
        }
        .info-hint i {
            color: var(--blue);
            font-size: 0.8rem;
            margin-top: 2px;
            flex-shrink: 0;
        }
        .info-hint p {
            margin: 0;
            font-size: 0.79rem;
            color: var(--ink-2);
            line-height: 1.6;
        }
        .info-hint code {
            background: rgba(35,85,160,0.1);
            border-radius: 3px;
            padding: 0 4px;
            font-family: var(--mono);
            font-size: 0.75rem;
            color: var(--blue);
        }

        /* ── Card footer ── */
        .card-footer-block {
            margin-top: 1.75rem;
            padding-top: 1.5rem;
            border-top: 1px solid var(--rule);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            font-size: 0.78rem;
            font-family: var(--mono);
            color: var(--muted);
            text-decoration: none;
            letter-spacing: 0.04em;
            transition: color 0.15s;
        }
        .back-link:hover { color: var(--blue); }
        .back-link i { font-size: 0.7em; }

        /* ─── RESPONSIVE ─────────────────────────────── */
        @media (max-width: 480px) {
            body { padding: 1rem; align-items: flex-start; padding-top: 2rem; }
            .card-body { padding: 1.75rem 1.5rem 2rem; }
            .card-title { font-size: 1.4rem; }
        }

        @media (max-width: 360px) {
            .card-body { padding: 1.5rem 1.25rem; }
        }
    </style>
</head>
<body>
    <div class="deco-circle-2"></div>

    <div class="card-wrap">

        {{-- Main card --}}
        <div class="login-card">
            <div class="card-accent"></div>

            <div class="card-body">

                <div class="card-header-block">
                    <div class="card-logo-row">
                        <img src="{{ asset('assets/img/logo/logo.png') }}"
                             alt="Logo FEB UNSAP"
                             class="card-logo"
                             onerror="this.style.display='none'">
                        <span class="card-logo-label">FEB UNSAP &mdash; Portal Mahasiswa</span>
                    </div>
                    <div class="card-eyebrow">Autentikasi Mahasiswa</div>
                    <div class="card-title">
                        Masuk ke <em>Portal</em>
                    </div>
                </div>

                {{-- Alerts --}}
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

                {{-- Form --}}
                <form method="POST" action="{{ route('student.login') }}" id="studentLoginForm">
                    @csrf
                    <input type="hidden" name="recaptcha_token" id="recaptcha_token_student">

                    <div class="field">
                        <label for="nim">Nomor Induk Mahasiswa</label>
                        <div class="field-wrap">
                            <input type="text" name="nim" id="nim"
                                   placeholder="Masukkan NIM Anda"
                                   required autocomplete="username"
                                   class="{{ $errors->has('nim') ? 'is-invalid' : '' }}">
                            <i class="fas fa-id-card field-icon"></i>
                        </div>
                        @error('nim')
                            <div class="invalid-msg">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="field">
                        <label for="password">Kata Sandi</label>
                        <div class="field-wrap">
                            <input type="password" name="password" id="password"
                                   placeholder="••••••••"
                                   required autocomplete="current-password"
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
                            <span>Ingat saya</span>
                        </label>
                    </div>

                    <button type="submit" class="btn-submit" id="studentLoginBtn">
                        <div class="spinner"></div>
                        <span class="btn-label">Masuk ke Portal</span>
                    </button>

                    <p class="recaptcha-notice">
                        Dilindungi oleh reCAPTCHA &mdash;
                        <a href="https://policies.google.com/privacy" target="_blank">Privasi</a> &amp;
                        <a href="https://policies.google.com/terms" target="_blank">Ketentuan</a>
                    </p>
                </form>

                {{-- Info hint --}}
                <div class="info-hint">
                    <i class="fas fa-info-circle"></i>
                    <p>
                        <strong>Password default:</strong> Gunakan tanggal lahir format
                        <code>DDMMYYYY</code> — contoh: <code>29032007</code>
                    </p>
                </div>

                {{-- Footer --}}
                <div class="card-footer-block">
                    <a href="{{ route('home') }}" class="back-link">
                        <i class="fas fa-arrow-left"></i>
                        Kembali ke Beranda
                    </a>
                </div>

            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    document.getElementById('studentLoginForm').addEventListener('submit', function(e) {
        e.preventDefault();

        const btn = document.getElementById('studentLoginBtn');
        btn.disabled = true;
        btn.classList.add('loading');

        grecaptcha.ready(function() {
            grecaptcha.execute('{{ config('services.recaptcha.site_key') }}', { action: 'student_login' })
                .then(function(token) {
                    document.getElementById('recaptcha_token_student').value = token;
                    document.getElementById('studentLoginForm').submit();
                })
                .catch(function() {
                    document.getElementById('studentLoginForm').submit();
                });
        });
    });
    </script>
</body>
</html>