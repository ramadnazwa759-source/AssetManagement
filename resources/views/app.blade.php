
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#ffffff">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Dashboard') | Kalisawah Asset Management</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --bg: #f0f3f8;
            --surface: #ffffff;
            --border: #e6e9ee;
            --text: #1f2937;
            --muted: #6b7280;
            --primary: #2a5d93;
            --hover: #f0f2f5;
        }

        *,
        *::before,
        *::after {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background: var(--bg);
            color: var(--text);
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, Arial, sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        /* =====================================================
           NAVBAR
        ===================================================== */

        .topbar {
            position: sticky;
            top: 0;
            z-index: 50;
            background: var(--surface);
            border-bottom: 1px solid var(--border);
        }

        .topbar-inner {
            display: flex;
            align-items: center;
            gap: 28px;
            max-width: 1180px;
            height: 60px;
            margin: 0 auto;
            padding: 0 24px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-shrink: 0;
            color: var(--text);
            font-size: 15px;
            font-weight: 650;
            text-decoration: none;
        }

        .brand-mark {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 30px;
            height: 30px;
            border-radius: 8px;
            background: var(--primary);
        }

        .brand-mark svg {
            width: 18px;
            height: 18px;
        }

        .nav {
            display: flex;
            align-items: center;
            gap: 2px;
            flex: 1;
            min-width: 0;
        }

        .nav a {
            display: inline-flex;
            align-items: center;
            height: 34px;
            padding: 0 12px;
            border-radius: 8px;
            color: var(--muted);
            font-size: 14px;
            font-weight: 500;
            text-decoration: none;
            white-space: nowrap;
            transition: background .15s ease, color .15s ease;
        }

        .nav a:hover {
            background: var(--hover);
            color: var(--text);
        }

        .nav a.is-active {
            background: var(--hover);
            color: var(--text);
            font-weight: 600;
        }

        .logout-form {
            display: flex;
            align-items: center;
            flex-shrink: 0;
            margin: 0;
        }

        .logout-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            height: 36px;
            padding: 0 14px;
            border: 1px solid var(--border);
            border-radius: 8px;
            background: var(--surface);
            color: var(--text);
            font-family: inherit;
            font-size: 13px;
            font-weight: 600;
            line-height: 1;
            cursor: pointer;
            transition: background .15s ease, border-color .15s ease, color .15s ease;
        }

        .logout-button:hover {
            background: #fff1f0;
            border-color: #f5c6c2;
            color: #c0392b;
        }

        .logout-button svg {
            display: block;
            width: 16px;
            height: 16px;
            color: var(--muted);
            transition: color .15s ease;
        }

        .logout-button:hover svg {
            color: #c0392b;
        }

        .nav a:focus-visible,
        .logout-button:focus-visible,
        .brand:focus-visible,
        .menu-toggle:focus-visible {
            outline: 2px solid var(--primary);
            outline-offset: 2px;
        }

        /* =====================================================
           HAMBURGER MENU
        ===================================================== */

        .menu-toggle {
            display: none;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            gap: 5px;
            width: 38px;
            height: 38px;
            padding: 8px;
            border: 1px solid var(--border);
            border-radius: 9px;
            background: #fff;
            cursor: pointer;
            transition: background .2s ease;
        }

        .menu-toggle:hover {
            background: var(--hover);
        }

        .menu-toggle span {
            display: block;
            width: 18px;
            height: 2px;
            border-radius: 5px;
            background: var(--text);
            transition: transform .2s ease, opacity .2s ease;
        }

        .menu-toggle.is-active span:nth-child(1) {
            transform: translateY(7px) rotate(45deg);
        }

        .menu-toggle.is-active span:nth-child(2) {
            opacity: 0;
        }

        .menu-toggle.is-active span:nth-child(3) {
            transform: translateY(-7px) rotate(-45deg);
        }

        /* =====================================================
           KONTEN
        ===================================================== */

        .page {
            max-width: 1180px;
            margin: 0 auto;
            padding: 32px 24px 48px;
        }

        /* =====================================================
           MODAL KONFIRMASI LOGOUT
        ===================================================== */

        .logout-modal {
            position: fixed;
            inset: 0;
            z-index: 1000;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: rgba(15, 23, 42, .48);
            backdrop-filter: blur(4px);
            -webkit-backdrop-filter: blur(4px);
            opacity: 0;
            visibility: hidden;
            transition: opacity .2s ease, visibility .2s ease;
        }

        .logout-modal.is-open {
            opacity: 1;
            visibility: visible;
        }

        .logout-dialog {
            width: 100%;
            max-width: 390px;
            padding: 30px;
            border: 1px solid rgba(255, 255, 255, .7);
            border-radius: 18px;
            background: #fff;
            text-align: center;
            box-shadow: 0 20px 60px rgba(15, 23, 42, .18);
            transform: translateY(12px) scale(.97);
            transition: transform .2s ease;
        }

        .logout-modal.is-open .logout-dialog {
            transform: translateY(0) scale(1);
        }

        .logout-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 62px;
            height: 62px;
            margin: 0 auto 18px;
            border-radius: 50%;
            background: #fff1f0;
            color: #d94841;
        }

        .logout-icon svg {
            width: 29px;
            height: 29px;
        }

        .logout-dialog h2 {
            margin: 0 0 9px;
            color: #1f2937;
            font-size: 19px;
            font-weight: 700;
            letter-spacing: -.3px;
        }

        .logout-dialog p {
            margin: 0 auto;
            max-width: 290px;
            color: #6b7280;
            font-size: 13.5px;
            line-height: 1.65;
        }

        .logout-actions {
            display: flex;
            gap: 10px;
            margin-top: 26px;
        }

        .logout-cancel,
        .logout-confirm {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex: 1;
            min-height: 42px;
            padding: 0 14px;
            border-radius: 9px;
            font-family: inherit;
            font-size: 13px;
            font-weight: 650;
            cursor: pointer;
            transition: background .15s ease, transform .15s ease;
        }

        .logout-cancel {
            border: 1px solid #e5e7eb;
            background: #fff;
            color: #4b5563;
        }

        .logout-cancel:hover {
            background: #f3f4f6;
        }

        .logout-confirm {
            border: 1px solid #c0392b;
            background: #c0392b;
            color: #fff;
        }

        .logout-confirm:hover {
            background: #a93226;
            border-color: #a93226;
        }

        .logout-cancel:active,
        .logout-confirm:active {
            transform: scale(.97);
        }

        .logout-cancel:focus-visible,
        .logout-confirm:focus-visible {
            outline: 2px solid var(--primary);
            outline-offset: 3px;
        }

        /* =====================================================
           RESPONSIVE
        ===================================================== */

        @media (max-width: 760px) {

            .topbar-inner {
                position: relative;
                flex-wrap: wrap;
                justify-content: space-between;
                gap: 0;
                height: auto;
                padding: 0 16px;
            }

            .brand {
                height: 60px;
            }

            .menu-toggle {
                display: flex;
                margin-left: auto;
            }

            .nav {
                display: none;
                order: 3;
                flex: 1 1 100%;
                flex-direction: column;
                align-items: stretch;
                gap: 4px;
                width: 100%;
                padding: 10px 0 14px;
                border-top: 1px solid var(--border);
                overflow: visible;
            }

            .nav.is-open {
                display: flex;
                animation: menuAppear .2s ease;
            }

            .nav a {
                width: 100%;
                height: 42px;
                padding: 0 13px;
                border-radius: 8px;
            }

            .logout-form {
                width: 100%;
                margin: 5px 0 0;
                padding-top: 10px;
                border-top: 1px solid var(--border);
            }

            .logout-button {
                justify-content: center;
                width: 100%;
                height: 42px;
                border-color: #f1d1ce;
                background: #fff8f7;
                color: #c0392b;
            }

            .logout-button svg {
                color: #c0392b;
            }

            .page {
                padding: 24px 16px 40px;
            }

            .logout-dialog {
                padding: 26px 22px;
            }
        }

        @keyframes menuAppear {
            from {
                opacity: 0;
                transform: translateY(-6px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                transition: none !important;
                animation: none !important;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    @php
        $logoutRoute = Route::has('auth.logout')
            ? route('auth.logout')
            : (Route::has('logout') ? route('logout') : url('/logout'));

        $dashboardUrl = Route::has('dashboard') ? route('dashboard') : url('/');
    @endphp

    <!-- =====================================================
         NAVBAR
    ====================================================== -->

    <header class="topbar">
        <div class="topbar-inner">

            <a href="{{ $dashboardUrl }}" class="brand">
                <span class="brand-mark" aria-hidden="true">
                    <svg viewBox="0 0 48 48" fill="none">
                        <path
                            d="M24 5 39 11v11c0 9.4-6.2 17.8-15 21C15.2 39.8 9 31.4 9 22V11l15-6Z"
                            fill="rgba(255,255,255,.22)"
                        />
                        <path
                            d="m16 24 5.2 5.2L32.5 18"
                            stroke="#fff"
                            stroke-width="3.4"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        />
                    </svg>
                </span>
                Kalisawah
            </a>

            <!-- TOMBOL HAMBURGER -->
            <button type="button"
                    class="menu-toggle"
                    id="menuToggle"
                    aria-label="Buka menu"
                    aria-expanded="false"
                    aria-controls="mainNav">

                <span></span>
                <span></span>
                <span></span>
            </button>

            <!-- MENU NAVIGASI -->
            <nav class="nav" id="mainNav" aria-label="Menu utama">

                <a href="{{ $dashboardUrl }}"
                   class="{{ request()->is('/') || request()->routeIs('dashboard') ? 'is-active' : '' }}">
                    Dashboard
                </a>

                <a href="{{ route('aset.index') }}"
                   class="{{ request()->routeIs('aset.*') ? 'is-active' : '' }}">
                    Data Aset
                </a>

                <a href="{{ route('kategori.index') }}"
                   class="{{ request()->routeIs('kategori.*') ? 'is-active' : '' }}">
                    Kategori
                </a>

                <a href="{{ route('jenis-aset.index') }}"
                   class="{{ request()->routeIs('jenis-aset.*') ? 'is-active' : '' }}">
                    Jenis Aset
                </a>

                <a href="{{ route('lokasi.index') }}"
                   class="{{ request()->routeIs('lokasi.*') ? 'is-active' : '' }}">
                    Lokasi
                </a>

                <!-- FORM LOGOUT -->
                <form id="logoutForm"
                      class="logout-form"
                      action="{{ $logoutRoute }}"
                      method="POST">
                    @csrf

                    <button type="button" class="logout-button" id="logoutButton">
                        <svg viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="1.8"
                             stroke-linecap="round" stroke-linejoin="round"
                             aria-hidden="true">
                            <path d="M9 4H6a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h3"/>
                            <path d="M16 8l4 4-4 4M20 12H9"/>
                        </svg>
                        Keluar
                    </button>
                </form>

            </nav>

        </div>
    </header>

    <!-- =====================================================
         KONTEN HALAMAN
    ====================================================== -->

    <main class="page">
        @yield('content')
    </main>

    <!-- =====================================================
         MODAL KONFIRMASI LOGOUT
    ====================================================== -->

    <div class="logout-modal"
         id="logoutModal"
         aria-hidden="true">

        <div class="logout-dialog"
             role="dialog"
             aria-modal="true"
             aria-labelledby="logoutTitle"
             aria-describedby="logoutDescription">

            <div class="logout-icon">
                <svg viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="1.8"
                     stroke-linecap="round" stroke-linejoin="round"
                     aria-hidden="true">
                    <path d="M10 17l5-5-5-5"/>
                    <path d="M15 12H3"/>
                    <path d="M12 3h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6"/>
                </svg>
            </div>

            <h2 id="logoutTitle">Konfirmasi Logout</h2>

            <p id="logoutDescription">
                Apakah Anda yakin ingin keluar dari sistem?
                Anda perlu login kembali untuk mengakses halaman admin.
            </p>

            <div class="logout-actions">
                <button type="button"
                        class="logout-cancel"
                        id="cancelLogout">
                    Batal
                </button>

                <button type="button"
                        class="logout-confirm"
                        id="confirmLogout">
                    Ya, Keluar
                </button>
            </div>

        </div>
    </div>

    @stack('scripts')

    <!-- =====================================================
         JAVASCRIPT
    ====================================================== -->

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            /* ================================================
               HAMBURGER MENU
            ================================================ */

            const menuToggle = document.getElementById('menuToggle');
            const mainNav = document.getElementById('mainNav');

            function closeMenu() {
                if (!menuToggle || !mainNav) return;

                mainNav.classList.remove('is-open');
                menuToggle.classList.remove('is-active');
                menuToggle.setAttribute('aria-expanded', 'false');
                menuToggle.setAttribute('aria-label', 'Buka menu');
            }

            if (menuToggle && mainNav) {

                menuToggle.addEventListener('click', function () {
                    const isOpen = mainNav.classList.toggle('is-open');

                    menuToggle.classList.toggle('is-active', isOpen);
                    menuToggle.setAttribute('aria-expanded', isOpen);
                    menuToggle.setAttribute(
                        'aria-label',
                        isOpen ? 'Tutup menu' : 'Buka menu'
                    );
                });

                // Tutup menu setelah memilih navigasi
                mainNav.querySelectorAll('a').forEach(function (link) {
                    link.addEventListener('click', closeMenu);
                });

                // Tutup menu jika layar kembali ke ukuran desktop
                window.addEventListener('resize', function () {
                    if (window.innerWidth > 760) {
                        closeMenu();
                    }
                });
            }

            /* ================================================
               MODAL KONFIRMASI LOGOUT
            ================================================ */

            const logoutButton = document.getElementById('logoutButton');
            const logoutModal = document.getElementById('logoutModal');
            const cancelLogout = document.getElementById('cancelLogout');
            const confirmLogout = document.getElementById('confirmLogout');
            const logoutForm = document.getElementById('logoutForm');

            if (!logoutButton || !logoutModal || !cancelLogout ||
                !confirmLogout || !logoutForm) {
                return;
            }

            function openLogoutModal() {
                closeMenu();

                logoutModal.classList.add('is-open');
                logoutModal.setAttribute('aria-hidden', 'false');
                document.body.style.overflow = 'hidden';

                cancelLogout.focus();
            }

            function closeLogoutModal() {
                logoutModal.classList.remove('is-open');
                logoutModal.setAttribute('aria-hidden', 'true');
                document.body.style.overflow = '';

                logoutButton.focus();
            }

            // Buka konfirmasi logout
            logoutButton.addEventListener('click', openLogoutModal);

            // Batal logout
            cancelLogout.addEventListener('click', closeLogoutModal);

            // Klik area luar modal untuk menutup
            logoutModal.addEventListener('click', function (event) {
                if (event.target === logoutModal) {
                    closeLogoutModal();
                }
            });

            // Konfirmasi dan kirim form logout
            confirmLogout.addEventListener('click', function () {
                confirmLogout.disabled = true;
                confirmLogout.textContent = 'Memproses...';
                logoutForm.submit();
            });

            // Tutup modal menggunakan tombol Escape
            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape' &&
                    logoutModal.classList.contains('is-open')) {
                    closeLogoutModal();
                }
            });

        });
    </script>

</body>
</html>
