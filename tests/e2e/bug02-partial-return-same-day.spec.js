import { test, expect } from '@playwright/test';
import fs from 'node:fs';
import path from 'node:path';

const BASE = 'http://127.0.0.1:8000';
const SHOT_DIR = 'D:/PENGUJIAN/FOTO BUKTI PENGUJIAN/END2END';

fs.mkdirSync(SHOT_DIR, { recursive: true });

const ADMIN_EMAIL = 'admin123@gmail.com';
const ADMIN_PASS = 'Kalisawahaset1*';

// Nama unik agar tidak bentrok ketika test dijalankan berulang.
const suffix = Date.now();

const data = {
    kategori: `[BUG02] Kategori ${suffix}`,
    subKategori: `[BUG02] Subkategori ${suffix}`,
    lokasi: `[BUG02] Gudang ${suffix}`,
    jenis: `[BUG02] Helm Safety ${suffix}`,
    kodeJenis: '',
    kodeUnit1: '',
    kodeUnit2: '',
    kodeUnitKembali: '',
    kodeUnitDipinjam: '',
    idPeminjaman: '',
};

// =====================================================
// HELPER
// =====================================================

// Login menggunakan fungsi yang sama dengan BUG-14.
async function loginAsset(page) {
    await page.goto(`${BASE}/`, {
        waitUntil: 'domcontentloaded',
    });

    await page.fill('#email', ADMIN_EMAIL);
    await page.fill('#password', ADMIN_PASS);

    await page.click('button[type="submit"]');

    await page.waitForURL(
        /\/asset-management\/dashboard/,
        {
            waitUntil: 'domcontentloaded',
            timeout: 30000,
        }
    );

    await expect(page).toHaveURL(
        /\/asset-management\/dashboard/
    );
}

// Screenshot bukti pengujian.
async function screenshot(page, name) {
    await page.screenshot({
        path: path.join(SHOT_DIR, `${name}.png`),
        fullPage: true,
    });
}

// Menghasilkan tanggal lokal dengan format YYYY-MM-DD.
function tanggalHariIni() {
    const date = new Date();

    const tahun = date.getFullYear();
    const bulan = String(date.getMonth() + 1).padStart(2, '0');
    const hari = String(date.getDate()).padStart(2, '0');

    return `${tahun}-${bulan}-${hari}`;
}

// =====================================================
// BUG-02: PEMINJAMAN 2 UNIT DAN PENGEMBALIAN SEBAGIAN
// =====================================================

test.describe.serial('BUG-02 - Peminjaman dan Pengembalian Sebagian', () => {

    test('BUG-02: Pinjam dua unit dan kembalikan satu unit pada hari yang sama', async ({ page }) => {

        const consoleErrors = [];

        page.on('console', (msg) => {
            if (msg.type() === 'error') {
                consoleErrors.push(msg.text());
            }
        });

        const hariIni = tanggalHariIni();

        await loginAsset(page);

        // =====================================================
        // 1. MEMBUAT MASTER DATA PENGUJIAN
        // =====================================================

        // Tambah kategori.
        await page.goto(`${BASE}/kategori/tambah`, {
            waitUntil: 'domcontentloaded',
        });

        const idKategori = await page.locator('#id_kategori').inputValue();

        await page.fill('#nama_kategori', data.kategori);
        await page.fill('#deskripsi', 'Kategori khusus pengujian BUG-02.');

        await page.click('button.save-button');
        await page.waitForURL(/\/kategori$/);

        await expect(page.locator('body')).toContainText(data.kategori);

        // Tambah subkategori.
        await page.goto(
            `${BASE}/kategori/${idKategori}/sub-kategori/tambah`,
            { waitUntil: 'domcontentloaded' }
        );

        await page.fill('#nama_sub_kategori', data.subKategori);
        await page.fill('#deskripsi', 'Subkategori khusus pengujian BUG-02.');

        await page.click('button.save-button');

        await page.waitForURL(
            new RegExp(`/kategori/${idKategori}/sub-kategori`)
        );

        await expect(page.locator('body')).toContainText(data.subKategori);

        // Tambah lokasi.
        await page.goto(`${BASE}/lokasi/tambah`, {
            waitUntil: 'domcontentloaded',
        });

        await page.fill('#nama_lokasi', data.lokasi);
        await page.fill('#deskripsi', 'Lokasi khusus pengujian BUG-02.');

        await page.click('button.save-button');
        await page.waitForURL(/\/lokasi$/);

        await expect(page.locator('body')).toContainText(data.lokasi);

        await screenshot(page, 'BUG-02_01_master-data');

        // =====================================================
        // 2. MEMBUAT JENIS ASET DENGAN 2 UNIT
        // =====================================================

        await page.goto(`${BASE}/jenis-aset/tambah`, {
            waitUntil: 'domcontentloaded',
        });

        data.kodeJenis = await page.locator('#id_jenis').inputValue();

        await expect(page.locator('#id_jenis')).toHaveValue(/^JA-\d+$/);

        await page.locator('#id_sub_kategori_aset').selectOption({
            label: data.subKategori,
        });

        await page.fill('#nama_jenis', data.jenis);
        await page.fill('#stok', '2');
        await page.fill('#deskripsi', 'Jenis aset untuk pengujian BUG-02.');

        await page.click('#formJenisAset button.save-button');
        await page.waitForURL(/\/jenis-aset$/);

        await expect(page.locator('body')).toContainText(data.jenis);

        // Pastikan stok awal berjumlah 2.
        const jenisRow = page.locator('tr', {
            hasText: data.jenis,
        });

        await expect(jenisRow).toContainText('2');
        await expect(jenisRow).toContainText('Aktif');

        // =====================================================
        // 3. MEMASTIKAN DUA UNIT TERSEDIA
        // =====================================================

        await page.goto(
            `${BASE}/aset?search=${encodeURIComponent(data.jenis)}`,
            { waitUntil: 'domcontentloaded' }
        );

        const unitRows = page.locator(
            'table.responsive-table tbody tr',
            { hasText: data.jenis }
        );

        await expect(unitRows).toHaveCount(2);

        data.kodeUnit1 = (
            await unitRows.nth(0).locator('.kode-badge').innerText()
        ).trim();

        data.kodeUnit2 = (
            await unitRows.nth(1).locator('.kode-badge').innerText()
        ).trim();

        expect(data.kodeUnit1).not.toBe(data.kodeUnit2);

        // Kedua unit harus dalam kondisi Baik.
        await expect(
            unitRows.nth(0).locator('.condition-badge')
        ).toContainText('Baik');

        await expect(
            unitRows.nth(1).locator('.condition-badge')
        ).toContainText('Baik');

        // Kedua unit harus berstatus Tersedia.
        await expect(
            unitRows.nth(0).locator('.status-badge')
        ).toContainText('Tersedia');

        await expect(
            unitRows.nth(1).locator('.status-badge')
        ).toContainText('Tersedia');

        await screenshot(page, 'BUG-02_02_dua-unit-tersedia');

        // =====================================================
        // 4. MEMBUAT PEMINJAMAN DUA UNIT
        // =====================================================

        await page.goto(`${BASE}/peminjaman/create`, {
            waitUntil: 'domcontentloaded',
        });

        await page.fill('#nama_peminjam', '[BUG02] Peminjam Uji');
        await page.fill('#tanggal_pinjam', hariIni);
        await page.fill('#tanggal_pengembalian', hariIni);
        await page.fill('#tujuan', 'Pengujian peminjaman dan pengembalian sebagian.');
        await page.fill('#catatan', 'Peminjaman untuk pengujian BUG-02.');

        // Pilih jenis aset.
        const searchInput = page.locator('.jenis-search').first();

        await searchInput.click();
        await searchInput.fill(data.jenis);

        await page.locator('.jenis-dropdown .jenis-option').filter({
            hasText: data.jenis,
        }).click();

        // Pinjam dua unit.
        await page.locator('.jumlah-input').first().fill('2');

        await screenshot(page, 'BUG-02_03_form-peminjaman');

        await page.click(
            'main button[type="submit"], form[action$="/peminjaman"] button[type="submit"]'
        );

        await page.waitForURL(/\/peminjaman(\/\d+)?/);

        // Jika diarahkan ke halaman daftar, buka detail peminjaman.
        if (!/\/peminjaman\/\d+/.test(page.url())) {
            const peminjamanRow = page.locator('tr', {
                hasText: '[BUG02] Peminjam Uji',
            }).first();

            await expect(peminjamanRow).toBeVisible();

            await peminjamanRow.locator('a[href*="/peminjaman/"]').first().click();

            await page.waitForURL(/\/peminjaman\/\d+/);
        }

        data.idPeminjaman = page.url().split('/').pop();

        // =====================================================
        // 5. VERIFIKASI DUA UNIT BERHASIL DIPINJAM
        // =====================================================

        await expect(page.locator('body')).toContainText('[BUG02] Peminjam Uji');
        await expect(page.locator('body')).toContainText(data.jenis);

        await expect(
            page.locator('.detail-table .kode-badge')
        ).toHaveCount(2);

        await expect(
            page.locator('.detail-table')
        ).toContainText(data.kodeUnit1);

        await expect(
            page.locator('.detail-table')
        ).toContainText(data.kodeUnit2);

        await screenshot(page, 'BUG-02_04_detail-dua-unit-dipinjam');

        // Pastikan kedua unit berubah menjadi Dipinjam.
        await page.goto(
            `${BASE}/aset?search=${encodeURIComponent(data.jenis)}`,
            { waitUntil: 'domcontentloaded' }
        );

        const unit1AfterLoan = page.locator(
            'table.responsive-table tbody tr'
        ).filter({
            hasText: data.kodeUnit1,
        });

        const unit2AfterLoan = page.locator(
            'table.responsive-table tbody tr'
        ).filter({
            hasText: data.kodeUnit2,
        });

        await expect(unit1AfterLoan).toHaveCount(1);
        await expect(unit2AfterLoan).toHaveCount(1);

        await expect(
            unit1AfterLoan.locator('.status-badge')
        ).toHaveText(/Dipinjam/);

        await expect(
            unit2AfterLoan.locator('.status-badge')
        ).toHaveText(/Dipinjam/);

        await screenshot(page, 'BUG-02_05_dua-unit-dipinjam');

        // =====================================================
        // 6. MEMBUKA FORM PENGEMBALIAN
        // =====================================================

        await page.goto(
            `${BASE}/pengembalian/${data.idPeminjaman}/create`,
            { waitUntil: 'domcontentloaded' }
        );

        await expect(page.locator('#formPengembalian')).toBeVisible();

        // Pilih satu unit yang akan dikembalikan.
        const unitCheckbox = page.locator('.unit-checkbox').first();

        await expect(unitCheckbox).toBeVisible();

        const targetKondisi = await unitCheckbox.getAttribute('data-target');

        expect(targetKondisi).toBeTruthy();

        // Simpan kode unit yang dipilih.
        const barisUnit = unitCheckbox.locator('xpath=ancestor::tr');

        data.kodeUnitKembali = (
            await barisUnit.locator('td').nth(2).innerText()
        ).trim();

        // Tentukan unit yang tetap dipinjam.
        data.kodeUnitDipinjam =
            data.kodeUnitKembali === data.kodeUnit1
                ? data.kodeUnit2
                : data.kodeUnit1;

        // Centang satu unit dan pilih kondisi Baik.
        await unitCheckbox.check();

        await page.locator(`#${targetKondisi}`).selectOption('Baik');

        await page.fill('#tanggal_pengembalian', hariIni);
        await page.fill(
            '#catatan',
            'Pengembalian satu unit untuk pengujian BUG-02.'
        );

        await screenshot(page, 'BUG-02_06_form-pengembalian-satu-unit');

        // =====================================================
        // 7. MENYIMPAN PENGEMBALIAN SATU UNIT
        // =====================================================

        await page.locator('#formPengembalian button.btn-submit').click();

        await page.waitForURL(/\/pengembalian\/detail\/[^/]+$/);

        await screenshot(page, 'BUG-02_07_detail-pengembalian');

        // =====================================================
        // 8. VERIFIKASI STATUS TRANSAKSI
        // =====================================================

        // Transaksi harus berstatus Sebagian Dikembalikan.
        await expect(page.locator('body')).toContainText(
            'Sebagian Dikembalikan'
        );

        await screenshot(page, 'BUG-02_08_status-sebagian-dikembalikan');

        // =====================================================
        // 9. VERIFIKASI UNIT YANG SUDAH DIKEMBALIKAN
        // =====================================================

        await page.goto(
            `${BASE}/aset?search=${encodeURIComponent(data.jenis)}`,
            { waitUntil: 'domcontentloaded' }
        );

        const unitKembaliRow = page.locator(
            'table.responsive-table tbody tr'
        ).filter({
            hasText: data.kodeUnitKembali,
        });

        await expect(unitKembaliRow).toBeVisible();

        // Unit yang dikembalikan dalam kondisi Baik harus Tersedia.
        await expect(
            unitKembaliRow.locator('.condition-badge')
        ).toContainText('Baik');

        await expect(
            unitKembaliRow.locator('.status-badge')
        ).toContainText('Tersedia');

        await screenshot(page, 'BUG-02_09_unit-satu-tersedia');

        // =====================================================
        // 10. VERIFIKASI UNIT YANG BELUM DIKEMBALIKAN
        // =====================================================

        const unitMasihDipinjamRow = page.locator(
            'table.responsive-table tbody tr'
        ).filter({
            hasText: data.kodeUnitDipinjam,
        });

        await expect(unitMasihDipinjamRow).toBeVisible();

        // Unit kedua harus tetap berstatus Dipinjam.
        await expect(
            unitMasihDipinjamRow.locator('.status-badge')
        ).toContainText('Dipinjam');

        await expect(
            unitMasihDipinjamRow.locator('.condition-badge')
        ).toContainText('Baik');

        await screenshot(page, 'BUG-02_10_satu-unit-masih-dipinjam');

        // =====================================================
        // 11. VERIFIKASI AKHIR
        // =====================================================

        // Pastikan hanya satu unit tersedia.
        await expect(
            page.locator('table.responsive-table tbody tr')
                .filter({ hasText: data.kodeUnitKembali })
                .locator('.status-badge')
        ).toContainText('Tersedia');

        // Pastikan hanya satu unit masih dipinjam.
        await expect(
            page.locator('table.responsive-table tbody tr')
                .filter({ hasText: data.kodeUnitDipinjam })
                .locator('.status-badge')
        ).toContainText('Dipinjam');

        // Pastikan tidak ada error JavaScript di browser.
        expect(consoleErrors).toEqual([]);
    });
});
