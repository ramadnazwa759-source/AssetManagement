import { test, expect } from '@playwright/test';
import fs from 'node:fs';
import path from 'node:path';

const BASE = 'http://127.0.0.1:8000';
const SHOT_DIR = 'D:/PENGUJIAN/FOTO BUKTI PENGUJIAN/END2END';
fs.mkdirSync(SHOT_DIR, { recursive: true });

const ADMIN_EMAIL = 'admin123@gmail.com';
const ADMIN_PASS = 'Kalisawahaset1*';

async function loginAsset(page) {
    await page.goto(`${BASE}/`, { waitUntil: 'domcontentloaded' });
    await page.fill('#email', ADMIN_EMAIL);
    await page.fill('#password', ADMIN_PASS);
    await page.click('button[type="submit"]');
    await page.waitForURL(/\/asset-management\/dashboard/);
}

test.describe.serial('SORIRAM - Asset Management E2E', () => {
    const state = {
        kategoriUrl: '',
        idKategori: '',
        subKategoriName: '[E2E] Sub Uji',
        kategoriName: '[E2E] Kategori Uji',
        lokasiName: '[E2E] Gudang Uji',
        jenisName: '[E2E] Headlamp Uji',
        kodePeminjamanPertama: '',
        peminjamanPertamaUrl: '',
        peminjamanBatalUrl: '',
        kodeUnitPertama: '',
    };

    test('E2E-04: Proteksi sesi, validasi login gagal, login valid & dashboard', async ({ page }) => {
        const consoleErrors = [];
        page.on('console', (msg) => {
            if (msg.type() === 'error') consoleErrors.push(msg.text());
        });

        // 1. Access dashboard without login -> redirected to login
        await page.goto(`${BASE}/asset-management/dashboard`, { waitUntil: 'domcontentloaded' });
        await expect(page).toHaveURL(`${BASE}/`);
        await expect(page.locator('h1')).toContainText(/Login Admin/i);

        // 2. Wrong password rejected
        await page.fill('#email', ADMIN_EMAIL);
        await page.fill('#password', 'SalahPassword1!');
        await page.click('button[type="submit"]');
        await expect(page).toHaveURL(`${BASE}/`);
        await expect(page.locator('.login-error')).toBeVisible();

        // 3. Valid login
        await loginAsset(page);
        await expect(page.locator('body')).toContainText(/Total Aset/i);
        await expect(page.locator('body')).toContainText(/Tersedia/i);
        await expect(page.locator('body')).toContainText(/Dipinjam/i);
        await expect(page.locator('body')).toContainText(/Perlu Perbaikan/i);

        await page.screenshot({
            path: path.join(SHOT_DIR, 'E2E-04_login-dan-dashboard-asset.png'),
            fullPage: false,
        });

        expect(consoleErrors).toEqual([]);
    });

    test('E2E-05: Master data kategori, subkategori, lokasi & pencarian', async ({ page }) => {
        const consoleErrors = [];
        page.on('console', (msg) => {
            if (msg.type() === 'error') consoleErrors.push(msg.text());
        });

        await loginAsset(page);

        // 1. Tambah Kategori Aset
        await page.goto(`${BASE}/kategori/tambah`, { waitUntil: 'domcontentloaded' });
        state.idKategori = await page.locator('#id_kategori').inputValue();
        await page.fill('#nama_kategori', state.kategoriName);
        await page.fill('#deskripsi', 'Kategori pengujian otomatis E2E.');
        await page.click('button.save-button');
        await page.waitForURL(/\/kategori$/);
        await expect(page.locator('body')).toContainText(state.kategoriName);

        // 2. Tambah Sub Kategori Aset di bawah kategori baru
        await page.goto(`${BASE}/kategori/${state.idKategori}/sub-kategori/tambah`, {
            waitUntil: 'domcontentloaded',
        });
        await page.fill('#nama_sub_kategori', state.subKategoriName);
        await page.fill('#deskripsi', 'Sub kategori pengujian otomatis E2E.');
        await page.click('button.save-button');
        await page.waitForURL(new RegExp(`/kategori/${state.idKategori}/sub-kategori`));
        await expect(page.locator('body')).toContainText(state.subKategoriName);

        // 3. Tambah Lokasi Aset
        await page.goto(`${BASE}/lokasi/tambah`, { waitUntil: 'domcontentloaded' });
        await page.fill('#nama_lokasi', state.lokasiName);
        await page.fill('#deskripsi', 'Lokasi gudang pengujian E2E.');
        await page.click('button.save-button');
        await page.waitForURL(/\/lokasi$/);
        await expect(page.locator('body')).toContainText(state.lokasiName);

        // 4. Uji pencarian Lokasi Aset
        await page.fill('input[name="search"]', 'Gudang Uji');
        await page.click('.search-button');
        await page.waitForLoadState('domcontentloaded');
        await expect(page.locator('body')).toContainText(state.lokasiName);

        await page.screenshot({
            path: path.join(SHOT_DIR, 'E2E-05_master-data-lokasi.png'),
            fullPage: false,
        });

        expect(consoleErrors).toEqual([]);
    });

    test('E2E-06: Jenis aset, auto-generate unit aset & tambah stok', async ({ page }) => {
        const consoleErrors = [];
        page.on('console', (msg) => {
            if (msg.type() === 'error') consoleErrors.push(msg.text());
        });

        await loginAsset(page);

        // 1. Tambah Jenis Aset baru dengan stok awal 2
        await page.goto(`${BASE}/jenis-aset/tambah`, { waitUntil: 'domcontentloaded' });
        const idJenis = await page.locator('#id_jenis').inputValue();
        expect(idJenis).toMatch(/^JA-\d+$/);

        await page.locator('#id_sub_kategori_aset').selectOption({ label: state.subKategoriName });
        await page.fill('#nama_jenis', state.jenisName);
        await page.fill('#stok', '2');
        await page.fill('#deskripsi', 'Jenis aset pengujian E2E.');
        await page.click('#formJenisAset button.save-button');
        await page.waitForURL(/\/jenis-aset$/);
        await expect(page.locator('body')).toContainText(state.jenisName);

        // 2. Tambah stok +2 melalui modal
        const jenisRow = page.locator('tr', { hasText: state.jenisName });
        await expect(jenisRow).toContainText('2');
        await jenisRow.locator('button.stock-button').click();
        await expect(page.locator('#modalStok')).toBeVisible();
        await page.fill('#tambah_stok', '2');
        await page.click('#tombolTambahStok');
        await page.waitForLoadState('domcontentloaded');

        const jenisRowAfter = page.locator('tr', { hasText: state.jenisName });
        await expect(jenisRowAfter).toContainText('4');

        await page.screenshot({
            path: path.join(SHOT_DIR, 'E2E-06_jenis-aset-stok.png'),
            fullPage: false,
        });

        // 3. Verify 4 unit aset generated in /aset
        await page.goto(`${BASE}/aset?search=${encodeURIComponent(state.jenisName)}`, {
            waitUntil: 'domcontentloaded',
        });
        const unitRows = page.locator('table.responsive-table tbody tr', {
            hasText: state.jenisName,
        });
        await expect(unitRows).toHaveCount(4);
        state.kodeUnitPertama = (await unitRows.first().locator('.kode-badge').innerText()).trim();

        expect(consoleErrors).toEqual([]);
    });

    test('E2E-07: Peminjaman valid & pengembalian sebagian lalu penuh', async ({ page }) => {
        const consoleErrors = [];
        page.on('console', (msg) => {
            if (msg.type() === 'error') consoleErrors.push(msg.text());
        });

        await loginAsset(page);

        // 1. Create peminjaman 2 unit [E2E] Headlamp Uji
        await page.goto(`${BASE}/peminjaman/create`, { waitUntil: 'domcontentloaded' });
        await page.fill('#nama_peminjam', '[E2E] Peminjam Satu');
        await page.fill('#tanggal_pinjam', '2026-12-26');
        await page.fill('#tanggal_pengembalian', '2026-12-28');
        await page.fill('#tujuan', 'Pengujian peminjaman dan pengembalian E2E.');

        // Select Jenis Aset from custom searchable dropdown
        const searchInput = page.locator('.jenis-search').first();
        await searchInput.click();
        await searchInput.fill('Headlamp Uji');
        await page.locator('.jenis-dropdown .jenis-option, .jenis-dropdown [role="option"], .jenis-dropdown button, .jenis-dropdown div', {
            hasText: state.jenisName,
        }).first().click();

        await page.fill('.jumlah-input', '2');
        await page.click('main button[type="submit"], form[action$="/peminjaman"] button[type="submit"]');
        await page.waitForURL(/\/peminjaman(\/\d+)?/);

        // Ensure we are on detail page (or navigate from index)
        if (!/\/peminjaman\/\d+/.test(page.url())) {
            const row = page.locator('tr', { hasText: '[E2E] Peminjam Satu' }).first();
            await expect(row).toBeVisible();
            await row.locator('a[href*="/peminjaman/"]').first().click();
            await page.waitForURL(/\/peminjaman\/\d+/);
        }
        state.peminjamanPertamaUrl = page.url();
        const pjmId = state.peminjamanPertamaUrl.match(/\/peminjaman\/(\d+)/)[1];
        await expect(page.locator('body')).toContainText(/Dipinjam/i);
        await expect(page.locator('body')).toContainText('2 unit');

        // 2. Pengembalian Sebagian (1 unit Baik)
        await page.goto(`${BASE}/pengembalian/${pjmId}/create`, { waitUntil: 'domcontentloaded' });
        const cb1 = page.locator('.unit-checkbox').first();
        await cb1.check();
        await page.locator('#kondisi-0').selectOption('Baik');
        await page.fill('#catatan', 'Pengembalian sebagian E2E.');
        await page.click('button.btn-submit');
        await page.waitForLoadState('domcontentloaded');

        // Go to peminjaman detail to verify status Sebagian Dikembalikan
        await page.goto(state.peminjamanPertamaUrl, { waitUntil: 'domcontentloaded' });
        await expect(page.locator('body')).toContainText(/Sebagian Dikembalikan/i);

        await page.screenshot({
            path: path.join(SHOT_DIR, 'E2E-07_pengembalian-sebagian.png'),
            fullPage: false,
        });

        // 3. Pengembalian Sisa (1 unit Baik) -> Dikembalikan
        await page.goto(`${BASE}/pengembalian/${pjmId}/create`, { waitUntil: 'domcontentloaded' });
        await page.locator('.unit-checkbox').first().check();
        await page.locator('#kondisi-0').selectOption('Baik');
        await page.fill('#catatan', 'Pengembalian lunas E2E.');
        await page.click('button.btn-submit');
        await page.waitForLoadState('domcontentloaded');

        await page.goto(state.peminjamanPertamaUrl, { waitUntil: 'domcontentloaded' });
        await expect(page.locator('body')).toContainText(/Dikembalikan/i);
        await expect(page.locator('body')).not.toContainText(/Sebagian Dikembalikan/i);

        expect(consoleErrors).toEqual([]);
    });

    test('E2E-08: Pembatalan peminjaman, riwayat unit, nonaktifkan jenis aset & logout', async ({ page }) => {
        const consoleErrors = [];
        page.on('console', (msg) => {
            if (msg.type() === 'error') consoleErrors.push(msg.text());
        });

        await loginAsset(page);

        // 1. Create another peminjaman (1 unit) to cancel
        await page.goto(`${BASE}/peminjaman/create`, { waitUntil: 'domcontentloaded' });
        await page.fill('#nama_peminjam', '[E2E] Peminjam Batal');
        await page.fill('#tanggal_pinjam', '2026-12-26');
        await page.fill('#tanggal_pengembalian', '2026-12-27');
        await page.fill('#tujuan', 'Uji pembatalan peminjaman E2E.');

        const searchInput = page.locator('.jenis-search').first();
        await searchInput.click();
        await searchInput.fill('Headlamp Uji');
        await page.locator('.jenis-dropdown .jenis-option, .jenis-dropdown [role="option"], .jenis-dropdown button, .jenis-dropdown div', {
            hasText: state.jenisName,
        }).first().click();
        await page.fill('.jumlah-input', '1');
        await page.click('main button[type="submit"], form[action$="/peminjaman"] button[type="submit"]');
        await page.waitForURL(/\/peminjaman(\/\d+)?/);

        if (!/\/peminjaman\/\d+/.test(page.url())) {
            const row = page.locator('tr', { hasText: '[E2E] Peminjam Batal' }).first();
            await row.locator('a[href*="/peminjaman/"]').first().click();
            await page.waitForURL(/\/peminjaman\/\d+/);
        }
        state.peminjamanBatalUrl = page.url();

        // Open cancel modal & submit with reason
        await page.click('button.btn-cancel');
        await expect(page.locator('#cancelModal')).toBeVisible();
        await page.fill('#cancelModal textarea[name="catatan"]', 'Jadwal kegiatan dibatalkan [E2E].');
        await page.click('#cancelModal button.btn-confirm');
        await page.waitForLoadState('domcontentloaded');
        await expect(page.locator('body')).toContainText(/Dibatalkan/i);

        await page.screenshot({
            path: path.join(SHOT_DIR, 'E2E-08_pembatalan-peminjaman.png'),
            fullPage: false,
        });

        // 2. Check asset unit detail history
        await page.goto(`${BASE}/aset/${encodeURIComponent(state.kodeUnitPertama)}`, {
            waitUntil: 'domcontentloaded',
        });
        await expect(page.locator('body')).toContainText(state.kodeUnitPertama);

        // 3. Deactivate [E2E] Headlamp Uji and ensure add-stock button is disabled
        await page.goto(`${BASE}/jenis-aset`, { waitUntil: 'domcontentloaded' });
        const jenisRow = page.locator('tr', { hasText: state.jenisName });
        await jenisRow.locator('button.status-button.deactivate').click();
        await page.waitForLoadState('domcontentloaded');
        const jenisRowOff = page.locator('tr', { hasText: state.jenisName });
        await expect(jenisRowOff).toContainText(/Nonaktif/i);
        await expect(jenisRowOff.locator('button.stock-button')).toBeDisabled();

        // 4. Logout via navbar modal
        await page.click('#open-logout-modal');
        await expect(page.locator('#logoutModal')).toBeVisible();
        await page.click('#tombolKonfirmasiLogout');
        await page.waitForURL(`${BASE}/`);

        // Confirm dashboard is locked after logout
        await page.goto(`${BASE}/asset-management/dashboard`, { waitUntil: 'domcontentloaded' });
        await expect(page).toHaveURL(`${BASE}/`);

        expect(consoleErrors).toEqual([]);
    });
});
