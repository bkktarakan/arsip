<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - KARDUS | BKK Tarakan</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-kardus-icon.png') }}?v=2">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root {
            --brand-navy: #1a2e66;
            --brand-navy-mid: #284596;
            --brand-green: #1ec967;
            --brand-green-hover: #16b359;
            --brand-green-light: #4ade80;
            --brand-green-tint: #e9fbf0;
            --brand-green-border: #b7f0cd;
            --canvas: #f7f9fc;
            --border: #e6ecf5;
            --text-primary: #1a2e66;
            --text-secondary: #52607a;
            --text-muted: #7c8aa5;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background-color: var(--canvas);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
            color: var(--text-primary);
            margin: 0;
            position: relative;
            overflow-x: hidden;
        }

        /* Subtle soft mint decorative shapes inspired by reference */
        body::before,
        body::after {
            content: '';
            position: fixed;
            pointer-events: none;
            z-index: 0;
            border-radius: 36px;
        }

        body::before {
            width: 240px;
            height: 240px;
            top: -70px;
            left: -70px;
            background: linear-gradient(135deg, rgba(30, 201, 103, 0.22), rgba(74, 222, 128, 0.08));
            transform: rotate(18deg);
        }

        body::after {
            width: 260px;
            height: 260px;
            bottom: -80px;
            right: -70px;
            background: linear-gradient(135deg, rgba(74, 222, 128, 0.24), rgba(30, 201, 103, 0.08));
            transform: rotate(-22deg);
        }

        .login-container {
            width: 100%;
            max-width: 424px;
            position: relative;
            z-index: 2;
        }

        .login-card {
            background: #ffffff;
            border: 1px solid var(--border);
            border-radius: 18px;
            padding: 38px 34px 30px;
            box-shadow: 0 18px 45px -16px rgba(26, 46, 102, 0.12), 0 2px 6px rgba(26, 46, 102, 0.03);
            position: relative;
            overflow: hidden;
        }

        @media (max-width: 480px) {
            body {
                padding: 16px 12px;
            }
            .login-card {
                padding: 26px 20px 22px;
                border-radius: 16px;
            }
            body::before,
            body::after {
                width: 160px;
                height: 160px;
            }
        }

        /* Fresh vibrant green bottom accent stripe like reference cards */
        .login-card::after {
            content: '';
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            height: 4px;
            background: linear-gradient(90deg, #1ec967 0%, #4ade80 100%);
        }

        .brand-header {
            text-align: center;
            margin-bottom: 26px;
        }

        .brand-mark {
            width: 52px;
            height: 52px;
            border-radius: 15px;
            background: linear-gradient(135deg, var(--brand-navy) 0%, var(--brand-navy-mid) 100%);
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
            margin-bottom: 14px;
            box-shadow: 0 10px 22px -8px rgba(26, 46, 102, 0.45);
        }

        .brand-title {
            font-size: 1.28rem;
            font-weight: 800;
            letter-spacing: -0.02em;
            color: var(--brand-navy);
            margin: 0 0 4px;
        }

        .brand-subtitle {
            font-size: 0.78rem;
            font-weight: 500;
            color: var(--text-muted);
            letter-spacing: 0.01em;
            margin: 0;
        }

        .field-label {
            display: block;
            font-size: 0.78rem;
            font-weight: 600;
            color: var(--text-secondary);
            margin-bottom: 6px;
        }

        .input-wrap {
            position: relative;
        }

        .input-wrap .lead-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            font-size: 1rem;
            pointer-events: none;
            transition: color 0.18s ease;
        }

        .input-clean {
            width: 100%;
            height: 46px;
            padding: 10px 14px 10px 42px;
            font-size: 0.9rem;
            color: var(--brand-navy);
            background-color: #ffffff;
            border: 1px solid #d9e2ef;
            border-radius: 11px;
            transition: border-color 0.18s ease, box-shadow 0.18s ease;
            outline: none;
        }

        .input-clean::placeholder {
            color: #9ba8bf;
        }

        .input-clean:focus {
            border-color: var(--brand-green);
            box-shadow: 0 0 0 3.5px rgba(30, 201, 103, 0.16);
        }

        .input-wrap:focus-within .lead-icon {
            color: var(--brand-green);
        }

        .input-clean.is-invalid {
            border-color: #ef4444;
        }

        .input-clean.has-toggle {
            padding-right: 42px;
        }

        .toggle-pw-btn {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: var(--text-muted);
            padding: 6px;
            font-size: 1rem;
            cursor: pointer;
            line-height: 1;
            transition: color 0.18s ease;
        }

        .toggle-pw-btn:hover {
            color: var(--brand-navy);
        }

        .form-check-input {
            border-color: #cbd5e1;
            cursor: pointer;
        }

        .form-check-input:checked {
            background-color: var(--brand-green);
            border-color: var(--brand-green);
        }

        .form-check-input:focus {
            box-shadow: 0 0 0 3px rgba(30, 201, 103, 0.18);
            border-color: var(--brand-green);
        }

        .btn-navy-submit {
            width: 100%;
            height: 46px;
            background: linear-gradient(135deg, #1ec967 0%, #27d974 100%);
            color: #ffffff;
            border: none;
            border-radius: 11px;
            font-size: 0.92rem;
            font-weight: 700;
            letter-spacing: 0.01em;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            cursor: pointer;
            transition: background 0.18s ease, transform 0.15s ease, box-shadow 0.18s ease;
            box-shadow: 0 10px 22px -8px rgba(30, 201, 103, 0.55);
        }

        .btn-navy-submit:hover {
            background: linear-gradient(135deg, #16b359 0%, #1ec967 100%);
            color: #ffffff;
            transform: translateY(-1px);
            box-shadow: 0 14px 26px -8px rgba(30, 201, 103, 0.62);
        }

        .btn-navy-submit:active {
            transform: translateY(0);
        }

        .alert-clean {
            border-radius: 11px;
            padding: 10px 14px;
            font-size: 0.82rem;
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin-bottom: 18px;
        }

        .alert-clean-success {
            background: var(--brand-green-tint);
            border: 1px solid var(--brand-green-border);
            border-left: 3px solid var(--brand-green);
            color: #117a3f;
        }

        .alert-clean-danger {
            background: #fef2f2;
            border: 1px solid #fecaca;
            border-left: 3px solid #ef4444;
            color: #991b1b;
        }

        .demo-section {
            margin-top: 24px;
            padding-top: 18px;
            border-top: 1px solid #edf1f7;
        }

        .demo-label {
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--text-muted);
            margin-bottom: 10px;
            display: block;
        }

        .demo-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 8px;
        }

        .role-pill {
            background: #ffffff;
            border: 1px solid var(--border);
            border-radius: 9px;
            padding: 7px 10px;
            font-size: 0.76rem;
            font-weight: 600;
            color: var(--brand-navy);
            cursor: pointer;
            transition: all 0.15s ease;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            text-align: left;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .role-pill i {
            color: var(--brand-green);
            font-size: 0.84rem;
            flex-shrink: 0;
        }

        .role-pill:hover {
            background: var(--brand-green);
            border-color: var(--brand-green);
            color: #ffffff;
            box-shadow: 0 6px 14px -6px rgba(30, 201, 103, 0.55);
        }

        .role-pill:hover i {
            color: #ffffff;
        }

        .demo-note {
            font-size: 0.72rem;
            color: var(--text-muted);
            margin-top: 10px;
            text-align: center;
        }

        .demo-note code {
            color: var(--brand-navy);
            background: var(--brand-green-tint);
            padding: 2px 7px;
            border-radius: 5px;
            font-weight: 600;
        }

        .login-footer {
            text-align: center;
            margin-top: 20px;
            font-size: 0.74rem;
            color: var(--text-muted);
        }

        @media (max-width: 480px) {
            .login-card {
                padding: 30px 22px 26px;
            }
            .demo-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

    <div class="login-container">
        <div class="login-card">
            <div class="brand-header">
                <img src="{{ asset('images/logo-kardus.png') }}?v=2" alt="KARDUS - Kelola Arsip, Dokumen, dan Urusan Surat" style="width: 100%; max-width: 280px; height: auto; margin-bottom: 10px;">
                <p class="brand-subtitle">Balai Kekarantinaan Kesehatan Kelas I Tarakan</p>
            </div>

            @if(session('success'))
                <div class="alert-clean alert-clean-success">
                    <i class="bi bi-check-circle-fill flex-shrink-0 mt-1"></i>
                    <div>{{ session('success') }}</div>
                </div>
            @endif

            @if($errors->any())
                <div class="alert-clean alert-clean-danger">
                    <i class="bi bi-exclamation-circle-fill flex-shrink-0 mt-1"></i>
                    <div>
                        @foreach ($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="usernameInput" class="field-label">Username atau Email</label>
                    <div class="input-wrap">
                        <i class="bi bi-person lead-icon"></i>
                        <input type="text"
                               name="username"
                               id="usernameInput"
                               class="input-clean @error('username') is-invalid @enderror"
                               placeholder="Masukkan username atau email"
                               value="{{ old('username') }}"
                               required
                               autofocus>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="passwordInput" class="field-label">Password</label>
                    <div class="input-wrap">
                        <i class="bi bi-lock lead-icon"></i>
                        <input type="password"
                               name="password"
                               id="passwordInput"
                               class="input-clean has-toggle @error('password') is-invalid @enderror"
                               placeholder="Masukkan password"
                               required>
                        <button type="button" class="toggle-pw-btn" id="togglePasswordBtn" title="Tampilkan / Sembunyikan Password">
                            <i class="bi bi-eye" id="toggleIcon"></i>
                        </button>
                    </div>
                </div>

                <div class="d-flex align-items-center justify-content-between mb-4">
                    <div class="form-check mb-0">
                        <input class="form-check-input" type="checkbox" name="remember" id="rememberCheck" {{ old('remember') ? 'checked' : '' }}>
                        <label class="form-check-label small user-select-none" for="rememberCheck" style="color: var(--text-secondary); font-size: 0.8rem;">
                            Ingat saya di perangkat ini
                        </label>
                    </div>
                </div>

                <button type="submit" class="btn-navy-submit">
                    <span>Masuk</span>
                    <i class="bi bi-arrow-right"></i>
                </button>
            </form>

            @if(app()->isLocal())
            <div class="demo-section">
                <span class="demo-label">Akses Cepat Demo (Mode Lokal)</span>
                <div class="demo-grid">
                    <button type="button" class="role-pill" onclick="fillCredentials('admin', 'password')">
                        <i class="bi bi-shield-lock-fill"></i>
                        <span>Administrator</span>
                    </button>
                    <button type="button" class="role-pill" onclick="fillCredentials('petugas', 'password')">
                        <i class="bi bi-archive-fill"></i>
                        <span>Petugas Arsip</span>
                    </button>
                    <button type="button" class="role-pill" onclick="fillCredentials('pegawai', 'password')">
                        <i class="bi bi-person-fill"></i>
                        <span>dr. Aryanti</span>
                    </button>
                    <button type="button" class="role-pill" onclick="fillCredentials('adhy', 'password')">
                        <i class="bi bi-person-fill"></i>
                        <span>Adhy Prasetyo</span>
                    </button>
                </div>
                <div class="demo-note">Password default: <code>password</code></div>
            </div>
            @endif
        </div>

        <div class="login-footer">
            &copy; {{ date('Y') }} KARDUS &bull; BKK Kelas I Tarakan
        </div>
    </div>

    <script>
        const toggleBtn = document.getElementById('togglePasswordBtn');
        const passwordInput = document.getElementById('passwordInput');
        const toggleIcon = document.getElementById('toggleIcon');

        if (toggleBtn && passwordInput && toggleIcon) {
            toggleBtn.addEventListener('click', function () {
                const isPassword = passwordInput.getAttribute('type') === 'password';
                passwordInput.setAttribute('type', isPassword ? 'text' : 'password');
                toggleIcon.classList.toggle('bi-eye', !isPassword);
                toggleIcon.classList.toggle('bi-eye-slash', isPassword);
            });
        }

        function fillCredentials(username, password) {
            const uInput = document.getElementById('usernameInput');
            const pInput = document.getElementById('passwordInput');
            if (uInput && pInput) {
                uInput.value = username;
                pInput.value = password;
                uInput.focus();
            }
        }
    </script>
</body>
</html>
