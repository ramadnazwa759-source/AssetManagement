<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#245b45">

    <title>Login Admin | Kalisawah Adventure Banyuwangi</title>


@vite(['resources/css/app.css', 'resources/js/app.js'])
s
<style>
    .login-error {
        margin-bottom: 18px;
        color: #dc2626 !important;
        font-family: Arial, Helvetica, sans-serif !important;
        font-size: 15px !important;
        font-weight: 600 !important;
        line-height: 1.5;
    }
</style>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --forest: #245b45;
            --forest-dark: #194532;
            --forest-mid: #28674a;
            --sage: #e9f2eb;
            --mint: #d8eee1;
            --bg: #f4f7f5;
            --surface: #ffffff;
            --border: #dce8df;
            --text: #23352c;
            --muted: #68776d;
            --soft-muted: #829087;
            --danger: #bd6259;
            --danger-bg: #fbefed;
            --danger-border: #f0d8d5;
            --focus-ring: rgba(56, 128, 88, 0.14);
        }


        *,
        *::before,
        *::after {
            box-sizing: border-box;
        }

        body.login-page {
            margin: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
            background:
                radial-gradient(circle at 12% 10%, rgba(36, 91, 69, 0.08), transparent 36%),
                radial-gradient(circle at 88% 90%, rgba(60, 128, 92, 0.08), transparent 40%),
                var(--bg);
            color: var(--text);
            font-family: 'Poppins', system-ui, -apple-system, "Segoe UI", Roboto, Arial, sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        /* ---------- Shell Utama ---------- */

        .login-shell {
            width: 100%;
            max-width: 860px;
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(0, 1.05fr);
            overflow: hidden;
            border: 1px solid var(--border);
            border-radius: 22px;
            background: var(--surface);
            box-shadow: 0 14px 36px rgba(25, 69, 50, 0.09);
        }

        /* ---------- Panel Informasi Kiri ---------- */

        .login-info {
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 24px;
            padding: 34px 30px;
            overflow: hidden;
            background:
                radial-gradient(circle at 90% 15%, rgba(255, 255, 255, 0.16), transparent 32%),
                linear-gradient(145deg, #194c37 0%, #245b45 58%, #357554 100%);
            color: #fff;
        }

        .login-info::after {
            content: '';
            position: absolute;
            width: 170px;
            height: 320px;
            top: -70px;
            right: -45px;
            background: rgba(255, 255, 255, 0.04);
            transform: rotate(28deg);
            pointer-events: none;
        }

        .info-top {
            position: relative;
            z-index: 1;
        }

        .info-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 12px;
            margin-bottom: 18px;
            border: 1px solid rgba(255, 255, 255, 0.22);
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.12);
            color: #e4f4e8;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.4px;
            text-transform: uppercase;
        }

        .info-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #a9e8b9;
        }

        .info-mark {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 48px;
            height: 48px;
            margin-bottom: 16px;
            border: 1px solid rgba(255, 255, 255, 0.25);
            border-radius: 14px;
            background: rgba(255, 255, 255, 0.14);
            color: #fff;
        }

        .info-mark svg {
            width: 28px;
            height: 28px;
        }

        .login-info h2 {
            margin: 0;
            font-size: 21px;
            font-weight: 700;
            line-height: 1.3;
            letter-spacing: -0.02em;
            color: #fff;
        }

        .login-info h2 span {
            display: block;
            margin-top: 3px;
            font-size: 14px;
            font-weight: 500;
            color: #c8ead1;
            letter-spacing: 0;
        }

        .info-desc {
            margin: 14px 0 0;
            font-size: 12.5px;
            line-height: 1.7;
            color: #e2f1e6;
        }

        .info-features {
            position: relative;
            z-index: 1;
            display: flex;
            flex-direction: column;
            gap: 10px;
            margin: 22px 0 0;
            padding: 0;
            list-style: none;
        }

        .info-features li {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 10px 12px;
            border: 1px solid rgba(255, 255, 255, 0.14);
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.08);
            font-size: 11.5px;
            line-height: 1.5;
            color: #eff9f1;
        }

        .info-check {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            width: 18px;
            height: 18px;
            margin-top: 1px;
            border-radius: 6px;
            background: #a9e8b9;
            color: var(--forest-dark);
            font-size: 11px;
            font-weight: 700;
        }

        .info-footer {
            position: relative;
            z-index: 1;
            padding-top: 14px;
            border-top: 1px solid rgba(255, 255, 255, 0.16);
            font-size: 11px;
            color: #c6e6ce;
        }

        /* ---------- Kartu Form Login ---------- */

        .login-card {
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 36px 34px;
            background: var(--surface);
        }

        .brand {
            margin-bottom: 24px;
        }

        .brand-eyebrow {
            display: inline-block;
            margin-bottom: 6px;
            color: var(--forest);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.6px;
            text-transform: uppercase;
        }

        .brand h1 {
            margin: 0;
            font-size: 22px;
            font-weight: 700;
            letter-spacing: -0.02em;
            color: var(--text);
        }

        .brand p {
            margin: 6px 0 0;
            font-size: 12.5px;
            line-height: 1.6;
            color: var(--muted);
        }

        /* ---------- Pesan Error ---------- */

        .login-error {
            display: flex;
            align-items: flex-start;
            gap: 9px;
            margin-bottom: 18px;
            padding: 11px 14px;
            border: 1px solid var(--danger-border);
            border-radius: 11px;
            background: var(--danger-bg);
            color: var(--danger);
            font-size: 12px;
            line-height: 1.5;
        }

        /* ---------- Form ---------- */

        .login-form {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .field {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .field label {
            font-size: 12px;
            font-weight: 600;
            color: #34483b;
        }

        .input-wrap {
            position: relative;
            display: flex;
            align-items: center;
            height: 44px;
            border: 1px solid var(--border);
            border-radius: 11px;
            background: #fbfdfb;
            transition: border-color 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
        }

        .input-wrap:hover {
            border-color: #c2d6c7;
        }

        .input-wrap:focus-within {
            border-color: #6aa583;
            background: var(--surface);
            box-shadow: 0 0 0 4px var(--focus-ring);
        }

        .input-wrap input {
            flex: 1;
            width: 100%;
            min-width: 0;
            height: 100%;
            padding: 0 14px;
            border: none;
            outline: none;
            background: transparent;
            color: var(--text);
            font-family: inherit;
            font-size: 12.5px;
        }

        .input-wrap input::placeholder {
            color: #9aa79f;
        }

        /* ---------- Show / Hide Password ---------- */

        .password-toggle {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            width: 42px;
            height: 100%;
            padding: 0;
            border: none;
            border-radius: 0 11px 11px 0;
            background: transparent;
            color: var(--soft-muted);
            cursor: pointer;
            transition: color 0.15s ease;
        }

        .password-toggle:hover {
            color: var(--forest);
        }

        .password-toggle:focus-visible {
            outline: 2px solid var(--forest);
            outline-offset: -2px;
        }

        .password-toggle svg {
            width: 19px;
            height: 19px;
        }

        .eye-off-icon {
            display: none;
        }

        .password-toggle.is-visible .eye-icon {
            display: none;
        }

        .password-toggle.is-visible .eye-off-icon {
            display: block;
        }

        /* ---------- Ingat Saya ---------- */

        .remember-me {
            display: flex;
            align-items: center;
            align-self: flex-start;
            gap: 8px;
            font-size: 12px;
            line-height: 1.5;
            color: var(--muted);
            cursor: pointer;
            user-select: none;
        }

        .remember-me input[type="checkbox"] {
            all: revert;
            flex-shrink: 0;
            width: 15px;
            height: 15px;
            margin: 0;
            accent-color: #245b45;
            cursor: pointer;
        }

        .remember-me span {
            display: inline;
        }

        /* ---------- Tombol ---------- */

        .login-button {
            width: 100%;
            height: 44px;
            margin-top: 4px;
            border: none;
            border-radius: 11px;
            background: var(--forest);
            color: #fff;
            font-family: inherit;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s ease, transform 0.2s ease, box-shadow 0.2s ease;
        }

        .login-button:hover {
            background: var(--forest-dark);
            transform: translateY(-1px);
            box-shadow: 0 8px 18px rgba(36, 91, 69, 0.22);
        }

        .login-button:active {
            transform: translateY(0);
        }

        .login-button:focus-visible {
            outline: 3px solid var(--focus-ring);
            outline-offset: 2px;
        }

        /* ---------- Footer ---------- */

        .copyright {
            margin: 18px 0 0;
            font-size: 11.5px;
            color: var(--soft-muted);
            text-align: center;
        }

        /* ---------- Layar Tablet & HP ---------- */

        @media (max-width: 780px) {
            .login-shell {
                max-width: 440px;
                grid-template-columns: 1fr;
                border-radius: 18px;
            }

            .login-info {
                padding: 24px 22px;
                gap: 16px;
            }

            .info-badge {
                margin-bottom: 12px;
            }

            .info-mark {
                width: 42px;
                height: 42px;
                margin-bottom: 12px;
                border-radius: 12px;
            }

            .login-info h2 {
                font-size: 19px;
            }

            .info-features {
                margin-top: 14px;
                gap: 8px;
            }

            .info-features li {
                padding: 8px 10px;
                font-size: 11px;
            }

            .login-card {
                padding: 26px 22px;
            }
        }

        @media (max-width: 480px) {
            body.login-page {
                padding: 14px 12px;
            }

            .login-info {
                padding: 20px 18px;
            }

            .login-card {
                padding: 22px 18px;
            }

            .brand h1 {
                font-size: 20px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .login-shell *,
            .login-shell *::before,
            .login-shell *::after {
                transition: none !important;
            }
        }
    </style>
</head>

<body class="login-page">

    <div class="login-shell">

        {{-- PANEL INFORMASI SISTEM --}}
        <aside class="login-info" aria-label="Tentang Sistem">
            <div class="info-top">
                <div class="info-badge">
                    <span class="info-dot" aria-hidden="true"></span>
                    SISTEM PENGELOLAAN ASET
                </div>

                <span class="info-mark" aria-hidden="true">
                    <svg viewBox="0 0 48 48" fill="none">
                        <path
                            d="M24 5 39 11v11c0 9.4-6.2 17.8-15 21C15.2 39.8 9 31.4 9 22V11l15-6Z"
                            fill="rgba(255,255,255,.22)"
                        />
                        <path
                            d="m16 24 5.2 5.2L32.5 18"
                            stroke="#fff"
                            stroke-width="3.2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        />
                    </svg>
                </span>

                <h2>
                    Kalisawah Adventure
                    <span>Banyuwangi • Asset Management</span>
                </h2>

                <p class="info-desc">
                    Website ini digunakan untuk mendata, memantau, dan mengelola seluruh aset operasional serta perlengkapan di kawasan <strong>Kalisawah Adventure Banyuwangi</strong> secara terstruktur.
                </p>

                <ul class="info-features">
                    <li>
                        <span class="info-check" aria-hidden="true">✓</span>
                        <span>Mengelola master data kategori, subkategori, jenis, dan lokasi penyimpanan aset.</span>
                    </li>
                    <li>
                        <span class="info-check" aria-hidden="true">✓</span>
                        <span>Memantau status ketersediaan, kondisi perbaikan, dan riwayat peminjaman aset.</span>
                    </li>
                    <li>
                        <span class="info-check" aria-hidden="true">✓</span>
                        <span>Membantu pencatatan pergerakan aset agar lebih tertib, akurat, dan mudah ditelusuri.</span>
                    </li>
                </ul>
            </div>

            <div class="info-footer">
                Akses khusus pengelola &amp; administrator internal.
            </div>
        </aside>

        {{-- KARTU FORM LOGIN --}}
        <main class="login-card">

            <div class="brand">
                <span class="brand-eyebrow">KALISAWAH ADVENTURE</span>
                <h1>Login Admin</h1>
                <p>Masuk untuk mengelola aset Kalisawah Adventure Banyuwangi.</p>
            </div>

            {{-- PESAN ERROR --}}
            @if (session('error') || $errors->any())
                <div class="login-error" role="alert">
                    <span>!</span>
                    <div>Email atau password salah. Silakan periksa kembali.</div>
                </div>
            @endif

            {{-- FORM LOGIN --}}
            <form
                class="login-form"
                action="{{ route('auth.authenticate') }}"
                method="POST"
            >
                @csrf

                {{-- EMAIL --}}
                <div class="field">
                    <label for="email">Email</label>

                    <div class="input-wrap">
                        <input
                            id="email"
                            name="email"
                            type="email"
                            placeholder="nama@email.com"
                            autocomplete="email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                        >
                    </div>
                </div>

                {{-- PASSWORD --}}
                <div class="field">
                    <label for="password">Password</label>

                    <div class="input-wrap">
                        <input
                            id="password"
                            name="password"
                            type="password"
                            placeholder="Masukkan password"
                            autocomplete="current-password"
                            required
                        >

                        <button
                            type="button"
                            class="password-toggle"
                            id="password-toggle"
                            aria-label="Tampilkan password"
                            aria-pressed="false"
                        >
                            <svg class="eye-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <path
                                    d="M2.5 12s3.5-5.5 9.5-5.5 9.5 5.5 9.5 5.5-3.5 5.5-9.5 5.5S2.5 12 2.5 12Z"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                    stroke-linejoin="round"
                                />
                                <circle cx="12" cy="12" r="2.5" stroke="currentColor" stroke-width="1.8" />
                            </svg>

                            <svg class="eye-off-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <path
                                    d="m3 3 18 18M10.6 6.7A9.9 9.9 0 0 1 12 6.5c6 0 9.5 5.5 9.5 5.5a16.7 16.7 0 0 1-3.1 3.7M6.5 6.8C4 8.4 2.5 12 2.5 12S6 17.5 12 17.5c.8 0 1.6-.1 2.3-.3M9.9 9.9a3 3 0 0 0 4.2 4.2"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                />
                            </svg>
                        </button>
                    </div>
                </div>

                {{-- INGAT SAYA --}}
                <label class="remember-me">
                    <input type="checkbox" name="remember" value="1">
                    <span>Ingat saya di perangkat ini</span>
                </label>

                {{-- TOMBOL LOGIN --}}
                <button type="submit" class="login-button">Masuk</button>
            </form>

        </main>

    </div>

    <p class="copyright">
        © {{ date('Y') }} Kalisawah Adventure Banyuwangi • Asset Management
    </p>

    {{-- SCRIPT SHOW / HIDE PASSWORD --}}
    <script>
        const passwordInput = document.getElementById('password');
        const passwordToggle = document.getElementById('password-toggle');

        if (passwordInput && passwordToggle) {
            passwordToggle.addEventListener('click', () => {
                const isVisible = passwordInput.type === 'text';

                passwordInput.type = isVisible ? 'password' : 'text';

                passwordToggle.setAttribute(
                    'aria-label',
                    isVisible ? 'Tampilkan password' : 'Sembunyikan password'
                );
                passwordToggle.setAttribute('aria-pressed', String(!isVisible));
                passwordToggle.classList.toggle('is-visible', !isVisible);
            });
        }
    </script>

</body>
</html>