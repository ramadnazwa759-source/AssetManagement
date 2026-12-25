<nav class="site-navbar" id="site-navbar">

    <div class="navbar-inner">

        <a href="{{ route('dashboard') }}" class="navbar-brand">
            <span class="brand-mark">
                <svg viewBox="0 0 48 48" fill="none">
                    <path
                        d="M24 5 39 11v11c0 9.4-6.2 17.8-15 21C15.2 39.8 9 31.4 9 22V11l15-6Z"
                        fill="currentColor"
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

            <span class="navbar-brand-text">
                <strong>KALISAWAH</strong>
                <small>Asset Management</small>
            </span>
        </a>

        <div class="navbar-links" id="navbar-links">

            <a
                href="{{ route('dashboard') }}"
                class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
            >
                Overview
            </a>

            <div class="nav-dropdown" id="aset-dropdown">
                <button
                    type="button"
                    class="nav-link dropdown-trigger {{ request()->routeIs('jenis-aset.*', 'lokasi.*', 'aset.*') ? 'active' : '' }}"
                    id="aset-dropdown-trigger"
                    aria-expanded="false"
                    aria-controls="aset-dropdown-menu"
                >
                    Aset
                    <svg viewBox="0 0 24 24" fill="none">
                        <path
                            d="m7 10 5 5 5-5"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        />
                    </svg>
                </button>

                <div class="dropdown-menu" id="aset-dropdown-menu">

                    <a
                        href="{{ route('jenis-aset.index') }}"
                        class="{{ request()->routeIs('jenis-aset.*') ? 'is-current' : '' }}"
                    >
                        <span>Jenis Aset</span>
                        <small>Kelola jenis dan stok</small>
                    </a>

                    <a
                        href="{{ route('lokasi.index') }}"
                        class="{{ request()->routeIs('lokasi.*') ? 'is-current' : '' }}"
                    >
                        <span>Lokasi Aset</span>
                        <small>Kelola lokasi aset</small>
                    </a>

                    <a
                        href="{{ route('aset.index') }}"
                        class="{{ request()->routeIs('aset.*') ? 'is-current' : '' }}"
                    >
                        <span>Data Aset</span>
                        <small>Kelola unit aset</small>
                    </a>

                </div>
            </div>

            <a
                href="{{ route('peminjaman.index') }}"
                class="nav-link {{ request()->routeIs('peminjaman.*') ? 'active' : '' }}"
            >
                Peminjaman
            </a>

        </div>

        <div class="navbar-right">

            <div class="navbar-admin">
                <div class="admin-avatar">
                    {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                </div>

                <div class="admin-info">
                    <strong>{{ auth()->user()->name ?? 'Admin' }}</strong>
                    <span>Administrator</span>
                </div>

                <button
                    type="button"
                    class="logout-button"
                    id="open-logout-modal"
                    title="Logout"
                    aria-label="Konfirmasi Logout"
                    onclick="openLogoutModal()"
                >
                    <svg viewBox="0 0 24 24" fill="none">
                        <path
                            d="M10 17l5-5-5-5M15 12H3M21 3v18"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        />
                    </svg>
                </button>
            </div>

            <button
                type="button"
                class="mobile-menu-button"
                id="mobile-menu-button"
                aria-label="Buka menu"
                aria-expanded="false"
                aria-controls="navbar-links"
            >
                <span></span>
                <span></span>
                <span></span>
            </button>

        </div>

    </div>

</nav>

{{-- MODAL KONFIRMASI LOGOUT --}}
<div id="logoutModal" class="nav-logout-modal" aria-hidden="true">

    <div class="nav-logout-content" role="dialog" aria-modal="true" aria-labelledby="logoutModalTitle">

        <div class="nav-logout-header">
            <div>
                <h2 id="logoutModalTitle">Konfirmasi Logout</h2>
                <p>Akhiri sesi aktif pada sistem Kalisawah Asset Management.</p>
            </div>

            <button
                type="button"
                class="nav-logout-close"
                onclick="closeLogoutModal()"
                aria-label="Tutup"
            >
                &times;
            </button>
        </div>

        <div class="nav-logout-body">
            <p class="nav-logout-text">
                Yakin ingin keluar dari akun <strong>{{ auth()->user()->name ?? 'Admin' }}</strong>?
                Perubahan yang belum disimpan dapat hilang.
            </p>
        </div>

        <form action="{{ route('auth.logout') }}" method="POST" id="formLogoutNavbar" class="nav-logout-footer">
            @csrf

            <button
                type="button"
                class="nav-btn-batal"
                onclick="closeLogoutModal()"
            >
                Batal
            </button>

            <button
                type="submit"
                class="nav-btn-logout"
                id="tombolKonfirmasiLogout"
            >
                Ya, Logout
            </button>
        </form>

    </div>

</div>

<style>
.site-navbar {
    --forest: #245b45;
    --forest-dark: #194532;
    --sage: #e9f2eb;
    --mint: #d8eee1;
    --ink: #23352c;
    --muted: #68776d;
    --line: #e5ede6;

    position: sticky;
    top: 0;
    z-index: 900;
    width: 100%;
    margin: 0;
    padding: 0;
    background: rgba(255, 255, 255, 0.97);
    backdrop-filter: blur(10px);
    border-bottom: 1px solid var(--line);
    font-family: 'Poppins', 'Segoe UI', sans-serif;
}

.site-navbar *,
.site-navbar *::before,
.site-navbar *::after {
    box-sizing: border-box;
}

.navbar-inner {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    width: min(100% - 56px, 1380px);
    height: 54px;
    margin: 0 auto;
}

.navbar-brand {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    text-decoration: none;
    color: var(--ink);
    flex-shrink: 0;
}

.brand-mark {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 30px;
    height: 30px;
    border-radius: 9px;
    background: var(--sage);
    color: var(--forest);
}

.brand-mark svg {
    width: 18px;
    height: 18px;
}

.navbar-brand-text {
    display: flex;
    flex-direction: column;
    line-height: 1.1;
}

.navbar-brand-text strong {
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 0.4px;
    color: var(--forest-dark);
}

.navbar-brand-text small {
    font-size: 10px;
    font-weight: 500;
    color: var(--muted);
}

.navbar-links {
    display: flex;
    align-items: center;
    gap: 4px;
}

.nav-link {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    height: 34px;
    padding: 0 11px;
    border: none;
    border-radius: 9px;
    background: transparent;
    color: #34483b;
    font-family: inherit;
    font-size: 12px;
    font-weight: 600;
    text-decoration: none;
    cursor: pointer;
    transition: 0.2s ease;
}

.nav-link:hover,
.nav-link.active {
    background: var(--sage);
    color: var(--forest-dark);
}

.dropdown-trigger svg {
    width: 14px;
    height: 14px;
    transition: transform 0.2s ease;
}

.nav-dropdown {
    position: relative;
}

.nav-dropdown.is-open .dropdown-trigger svg {
    transform: rotate(180deg);
}

.dropdown-menu {
    display: none;
    position: absolute;
    top: calc(100% + 6px);
    left: 0;
    min-width: 215px;
    padding: 6px;
    border: 1px solid var(--line);
    border-radius: 12px;
    background: #fff;
    box-shadow: 0 12px 28px rgba(25, 45, 35, 0.12);
    z-index: 950;
}

.nav-dropdown.is-open .dropdown-menu {
    display: block;
}

.dropdown-menu a {
    display: flex;
    flex-direction: column;
    gap: 1px;
    padding: 8px 11px;
    border-radius: 9px;
    text-decoration: none;
    color: #34483b;
    transition: 0.2s ease;
}

.dropdown-menu a:hover,
.dropdown-menu a.is-current {
    background: var(--sage);
    color: var(--forest-dark);
}

.dropdown-menu a span {
    font-size: 12px;
    font-weight: 600;
}

.dropdown-menu a small {
    font-size: 10.5px;
    color: var(--muted);
}

.navbar-right {
    display: flex;
    align-items: center;
    gap: 6px;
    flex-shrink: 0;
}

.navbar-admin {
    display: flex;
    align-items: center;
    gap: 6px;
}

.admin-avatar {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 30px;
    height: 30px;
    border-radius: 8px;
    background: var(--forest);
    color: #fff;
    font-size: 11px;
    font-weight: 700;
}

.admin-info {
    display: flex;
    flex-direction: column;
    line-height: 1.15;
    margin-right: 2px;
}

.admin-info strong {
    font-size: 11.5px;
    font-weight: 600;
    color: #34483b;
}

.admin-info span {
    font-size: 10px;
    color: var(--muted);
}

.logout-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 30px;
    height: 30px;
    padding: 0;
    border: 1px solid #f0d8d5;
    border-radius: 8px;
    background: #fbefed;
    color: #bd6259;
    cursor: pointer;
    transition: 0.2s ease;
}

.logout-button:hover {
    background: #bd6259;
    border-color: #bd6259;
    color: #fff;
}

.logout-button svg {
    width: 14px;
    height: 14px;
}

.mobile-menu-button {
    display: none;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 3.5px;
    width: 30px;
    height: 30px;
    padding: 0;
    border: 1px solid var(--line);
    border-radius: 8px;
    background: #fff;
    cursor: pointer;
}

.mobile-menu-button span {
    display: block !important;
    width: 15px !important;
    height: 2px !important;
    min-height: 2px;
    flex: 0 0 2px;
    padding: 0 !important;
    margin: 0;
    border: none !important;
    border-radius: 2px;
    background-color: #34483b !important;
    opacity: 1 !important;
    visibility: visible !important;
}

/* Modal Konfirmasi Logout */
.nav-logout-modal {
    display: none;
    position: fixed;
    inset: 0;
    z-index: 9999;
    align-items: center;
    justify-content: center;
    padding: 16px;
    background: rgba(25, 45, 35, 0.48);
    backdrop-filter: blur(3px);
    font-family: 'Poppins', 'Segoe UI', sans-serif;
}

.nav-logout-content {
    width: 100%;
    max-width: 410px;
    overflow: hidden;
    border: 1px solid #e5ede6;
    border-radius: 17px;
    background: #fff;
    color: #23352c;
    box-shadow: 0 16px 38px rgba(25, 45, 35, 0.18);
}

.nav-logout-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 12px;
    padding: 16px 20px;
    border-bottom: 1px solid #edf1ed;
    background: #fbfdfb;
}

.nav-logout-header h2 {
    margin: 0;
    font-size: 15px;
    font-weight: 700;
    color: #34483b;
}

.nav-logout-header p {
    margin: 3px 0 0;
    font-size: 11px;
    color: #829087;
}

.nav-logout-close {
    border: none;
    background: transparent;
    color: #829087;
    font-size: 22px;
    line-height: 1;
    cursor: pointer;
}

.nav-logout-close:hover {
    color: #34483b;
}

.nav-logout-body {
    padding: 18px 20px;
}

.nav-logout-text {
    margin: 0;
    font-size: 12px;
    line-height: 1.65;
    color: #526458;
}

.nav-logout-footer {
    display: flex;
    justify-content: flex-end;
    gap: 8px;
    padding: 14px 20px;
    border-top: 1px solid #edf1ed;
    background: #fbfdfb;
}

.nav-btn-batal,
.nav-btn-logout {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    height: 36px;
    padding: 0 15px;
    border: none;
    border-radius: 10px;
    font-family: inherit;
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
    transition: 0.2s ease;
}

.nav-btn-batal {
    border: 1px solid #dce9df;
    background: #fff;
    color: #526458;
}

.nav-btn-batal:hover {
    background: #e9f2eb;
    color: #245b45;
}

.nav-btn-logout {
    background: #bd6259;
    color: #fff;
}

.nav-btn-logout:hover {
    background: #9f4b43;
}

.nav-btn-logout:disabled {
    opacity: 0.65;
    cursor: wait;
}

@media (max-width: 900px) {
    .navbar-inner {
        width: calc(100% - 24px);
        height: 48px;
        gap: 6px;
    }

    .brand-mark {
        width: 28px;
        height: 28px;
        border-radius: 8px;
    }

    .brand-mark svg {
        width: 16px;
        height: 16px;
    }

    .navbar-brand-text strong {
        font-size: 11px;
    }

    .navbar-brand-text small,
    .admin-info {
        display: none;
    }

    .navbar-right {
        gap: 5px;
    }

    .admin-avatar,
    .logout-button,
    .mobile-menu-button {
        width: 28px;
        height: 28px;
        border-radius: 8px;
    }

    .mobile-menu-button {
        display: inline-flex;
    }

    .navbar-links {
        display: none;
        position: absolute;
        top: 100%;
        left: 0;
        right: 0;
        flex-direction: column;
        align-items: stretch;
        gap: 4px;
        padding: 10px 12px 14px;
        background: #fff;
        border-bottom: 1px solid var(--line);
        box-shadow: 0 12px 24px rgba(25, 45, 35, 0.08);
    }

    .navbar-links.is-open {
        display: flex;
    }

    .nav-link {
        justify-content: space-between;
        width: 100%;
        height: 36px;
    }

    .dropdown-menu {
        position: static;
        box-shadow: none;
        border: 1px solid #edf1ed;
        background: #fbfdfb;
        margin-top: 4px;
    }
}
</style>

<script>
(function () {
    const dropdown = document.getElementById('aset-dropdown');
    const trigger = document.getElementById('aset-dropdown-trigger');
    const mobileBtn = document.getElementById('mobile-menu-button');
    const navLinks = document.getElementById('navbar-links');
    const logoutModal = document.getElementById('logoutModal');
    const logoutForm = document.getElementById('formLogoutNavbar');
    const logoutConfirmBtn = document.getElementById('tombolKonfirmasiLogout');

    if (trigger && dropdown) {
        trigger.addEventListener('click', function (e) {
            e.stopPropagation();
            const isOpen = dropdown.classList.toggle('is-open');
            trigger.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });
    }

    if (mobileBtn && navLinks) {
        mobileBtn.addEventListener('click', function () {
            const isOpen = navLinks.classList.toggle('is-open');
            mobileBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });
    }

    document.addEventListener('click', function (e) {
        if (dropdown && !dropdown.contains(e.target)) {
            dropdown.classList.remove('is-open');
            if (trigger) trigger.setAttribute('aria-expanded', 'false');
        }
        if (e.target === logoutModal) {
            closeLogoutModal();
        }
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            if (dropdown) {
                dropdown.classList.remove('is-open');
                if (trigger) trigger.setAttribute('aria-expanded', 'false');
            }
            closeLogoutModal();
        }
    });

    window.openLogoutModal = function () {
        if (!logoutModal) return;
        if (logoutConfirmBtn) {
            logoutConfirmBtn.disabled = false;
            logoutConfirmBtn.textContent = 'Ya, Logout';
        }
        logoutModal.style.display = 'flex';
        logoutModal.setAttribute('aria-hidden', 'false');
    };

    window.closeLogoutModal = function () {
        if (!logoutModal) return;
        logoutModal.style.display = 'none';
        logoutModal.setAttribute('aria-hidden', 'true');
    };

    if (logoutForm) {
        logoutForm.addEventListener('submit', function () {
            if (logoutConfirmBtn) {
                logoutConfirmBtn.disabled = true;
                logoutConfirmBtn.textContent = 'Memproses...';
            }
        });
    }
})();
</script>