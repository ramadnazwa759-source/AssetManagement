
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
    kategori: `[BUG14] Kategori ${suffix}`,
    subKategori: `[BUG14] Subkategori ${suffix}`,
    lokasi: `[BUG14] Gudang ${suffix}`,
    jenis: `[BUG14] Helm Safety ${suffix}`,
    kodeJenis: '',
    kodeUnitManual: '',
    kodeUnitAktif: '',
    peminjamanUrl: '',
};

async function loginAsset(page) {
    await page.goto(`${BASE}/`, { waitUntil: 'domcontentloaded' });
    await page.fill('#email', ADMIN_EMAIL);
    await page.fill('#password', ADMIN_PASS);
    await page.click('button[type="submit"]');
    await page.waitForURL(/\/asset-management\/dashboard/);
}

async function screenshot(page, name) {
    await page.screenshot({
        path: path.join(SHOT_DIR, `${name}.png`),
        fullPage: true,
    });
}

// Menghasilkan tanggal dengan format YYYY-MM-DD.
function tanggal(offsetHari) {
    const date = new Date();
    date.setDate(date.getDate() + offsetHari);

    const tahun = date.getFullYear();
    const bulan = String(date.getMonth() + 1).padStart(2, '0');
    const hari = String(date.getDate()).padStart(2, '0');

    return `${tahun}-${bulan}-${hari}`;
}

test.describe.serial('BUG-14 - Aktivasi Jenis Aset dan Peminjaman Unit', () => {

    test('BUG-14: Unit yang dinonaktifkan manual tidak aktif kembali dan unit lain tetap dapat dipinjam', async ({ page }) => {

        const consoleErrors = [];

        page.on('console', (msg) => {
            if (msg.type() === 'error') {
                consoleErrors.push(msg.text());
            }
        });

        await loginAsset(page);

        // =====================================================
        // 1. MEMBUAT MASTER DATA PENGUJIAN
        // =====================================================

        // Tambah kategori
        await page.goto(`${BASE}/kategori/tambah`, {
            waitUntil: 'domcontentloaded',
        });

        const idKategori = await page.locator('#id_kategori').inputValue();

        await page.fill('#nama_kategori', data.kategori);
        await page.fill('#deskripsi', 'Kategori khusus pengujian BUG-14.');

        await page.click('button.save-button');
        await page.waitForURL(/\/kategori$/);

        await expect(page.locator('body')).toContainText(data.kategori);

        // Tambah subkategori
        await page.goto(
            `${BASE}/kategori/${idKategori}/sub-kategori/tambah`,
            { waitUntil: 'domcontentloaded' }
        );

        await page.fill('#nama_sub_kategori', data.subKategori);
        await page.fill('#deskripsi', 'Subkategori khusus pengujian BUG-14.');

        await page.click('button.save-button');

        await page.waitForURL(
            new RegExp(`/kategori/${idKategori}/sub-kategori`)
        );

        await expect(page.locator('body')).toContainText(data.subKategori);

        // Tambah lokasi
        await page.goto(`${BASE}/lokasi/tambah`, {
            waitUntil: 'domcontentloaded',
        });

        await page.fill('#nama_lokasi', data.lokasi);
        await page.fill('#deskripsi', 'Lokasi khusus pengujian BUG-14.');

        await page.click('button.save-button');
        await page.waitForURL(/\/lokasi$/);

        await expect(page.locator('body')).toContainText(data.lokasi);

        await screenshot(page, 'BUG-14_01_master-data');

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
        await page.fill('#deskripsi', 'Jenis aset untuk pengujian BUG-14.');

        await page.click('#formJenisAset button.save-button');
        await page.waitForURL(/\/jenis-aset$/);

        await expect(page.locator('body')).toContainText(data.jenis);

        // Pastikan jenis aset memiliki stok awal 2.
        let jenisRow = page.locator('tr', {
            hasText: data.jenis,
        });

        await expect(jenisRow).toContainText('2');
        await expect(jenisRow).toContainText('Aktif');

        // Ambil dua unit yang dihasilkan.
        await page.goto(
            `${BASE}/aset?search=${encodeURIComponent(data.jenis)}`,
            { waitUntil: 'domcontentloaded' }
        );

        const unitRows = page.locator(
            'table.responsive-table tbody tr',
            { hasText: data.jenis }
        );

        await expect(unitRows).toHaveCount(2);

        data.kodeUnitManual = (
            await unitRows.nth(0).locator('.kode-badge').innerText()
        ).trim();

        data.kodeUnitAktif = (
            await unitRows.nth(1).locator('.kode-badge').innerText()
        ).trim();

        expect(data.kodeUnitManual).not.toBe(data.kodeUnitAktif);

        // Pastikan kedua unit awalnya Baik dan Tersedia.
        await expect(unitRows.nth(0).locator('.condition-badge')).toContainText('Baik');
        await expect(unitRows.nth(1).locator('.condition-badge')).toContainText('Baik');

        await expect(unitRows.nth(0).locator('.status-badge')).toContainText('Tersedia');
        await expect(unitRows.nth(1).locator('.status-badge')).toContainText('Tersedia');

        await screenshot(page, 'BUG-14_02_dua-unit-awal');

        // =====================================================
        // 3. NONAKTIFKAN SATU UNIT SECARA MANUAL
        // =====================================================

        const unitManualRow = page.locator(
            'table.responsive-table tbody tr'
        ).filter({
            hasText: data.kodeUnitManual,
        });

        await expect(unitManualRow).toBeVisible();

        await unitManualRow.locator('.edit-button').click();

        await expect(page.locator('h1')).toContainText('Update Unit Aset');

        // Pastikan kondisi unit tetap Baik.
        await expect(page.locator('#kondisi_aset')).toHaveValue('Baik');

        // Nonaktifkan unit secara manual.
        await page.locator('#status_aset').selectOption('Nonaktif');

        await page.click('button.save-button');
        await page.waitForURL(/\/aset$/);

        // Verifikasi unit pertama menjadi Nonaktif.
        await page.goto(
            `${BASE}/aset?search=${encodeURIComponent(data.jenis)}`,
            { waitUntil: 'domcontentloaded' }
        );

        const unitManualAfter = page.locator(
            'table.responsive-table tbody tr'
        ).filter({
            hasText: data.kodeUnitManual,
        });

        await expect(unitManualAfter.locator('.status-badge')).toContainText('Nonaktif');
        await expect(unitManualAfter.locator('.condition-badge')).toContainText('Baik');

        // Unit kedua harus tetap tersedia.
        const unitAktifBefore = page.locator(
            'table.responsive-table tbody tr'
        ).filter({
            hasText: data.kodeUnitAktif,
        });

        await expect(unitAktifBefore.locator('.status-badge')).toContainText('Tersedia');

        await screenshot(page, 'BUG-14_03_unit-dinonaktifkan-manual');

        // =====================================================
        // 4. NONAKTIFKAN JENIS ASET
        // =====================================================

        await page.goto(`${BASE}/jenis-aset`, {
            waitUntil: 'domcontentloaded',
        });

        jenisRow = page.locator('tr', {
            hasText: data.jenis,
        });

        await expect(jenisRow).toContainText('Aktif');

        await jenisRow.locator('button.status-button.deactivate').click();

        await page.waitForLoadState('domcontentloaded');

        jenisRow = page.locator('tr', {
            hasText: data.jenis,
        });

        await expect(jenisRow).toContainText('Nonaktif');

        await screenshot(page, 'BUG-14_04_jenis-dinonaktifkan');

        // =====================================================
        // 5. AKTIFKAN KEMBALI JENIS ASET
        // =====================================================

        await jenisRow.locator('button.status-button.activate').click();

        await page.waitForLoadState('domcontentloaded');

        jenisRow = page.locator('tr', {
            hasText: data.jenis,
        });

        await expect(jenisRow).toContainText('Aktif');

        // =====================================================
        // 6. VERIFIKASI STATUS KEDUA UNIT SETELAH AKTIVASI
        // =====================================================

        await page.goto(
            `${BASE}/aset?search=${encodeURIComponent(data.jenis)}`,
            { waitUntil: 'domcontentloaded' }
        );

        const unitManualAfterActivation = page.locator(
            'table.responsive-table tbody tr'
        ).filter({
            hasText: data.kodeUnitManual,
        });

        const unitAktifAfterActivation = page.locator(
            'table.responsive-table tbody tr'
        ).filter({
            hasText: data.kodeUnitAktif,
        });

        // Unit yang dinonaktifkan manual harus tetap Nonaktif.
        await expect(
            unitManualAfterActivation.locator('.status-badge')
        ).toContainText('Nonaktif');

        // Unit yang mengikuti status jenis harus kembali Tersedia.
        await expect(
            unitAktifAfterActivation.locator('.status-badge')
        ).toContainText('Tersedia');

        // Kondisi keduanya tetap Baik.
        await expect(
            unitManualAfterActivation.locator('.condition-badge')
        ).toContainText('Baik');

        await expect(
            unitAktifAfterActivation.locator('.condition-badge')
        ).toContainText('Baik');

        await screenshot(page, 'BUG-14_05_hasil-aktivasi-jenis');

        // =====================================================
        // 7. PINJAM SATU UNIT YANG MASIH TERSEDIA
        // =====================================================

        await page.goto(`${BASE}/peminjaman/create`, {
            waitUntil: 'domcontentloaded',
        });

        await page.fill('#nama_peminjam', '[BUG14] Peminjam Uji');
        await page.fill('#tanggal_pinjam', tanggal(1));
        await page.fill('#tanggal_pengembalian', tanggal(2));
        await page.fill('#tujuan', 'Pengujian peminjaman setelah aktivasi jenis aset.');
        await page.fill('#catatan', 'Peminjaman untuk pengujian BUG-14.');

        // Pilih jenis aset melalui dropdown pencarian.
        const searchInput = page.locator('.jenis-search').first();

        await searchInput.click();
        await searchInput.fill(data.jenis);

        await page.locator('.jenis-dropdown .jenis-option').filter({
            hasText: data.jenis,
        }).click();

        // Jumlah peminjaman hanya 1 unit.
        await page.locator('.jumlah-input').first().fill('1');

        await screenshot(page, 'BUG-14_06_form-peminjaman');

        await page.click(
            'main button[type="submit"], form[action$="/peminjaman"] button[type="submit"]'
        );

        await page.waitForURL(/\/peminjaman(\/\d+)?/);

        // Jika diarahkan ke halaman daftar, buka detail peminjaman.
        if (!/\/peminjaman\/\d+/.test(page.url())) {
            const peminjamanRow = page.locator('tr', {
                hasText: '[BUG14] Peminjam Uji',
            }).first();

            await expect(peminjamanRow).toBeVisible();

            await peminjamanRow.locator('a[href*="/peminjaman/"]').first().click();

            await page.waitForURL(/\/peminjaman\/\d+/);
        }

        data.peminjamanUrl = page.url();

        // =====================================================
        // 8. VERIFIKASI DETAIL PEMINJAMAN
        // =====================================================

        await expect(page.locator('body')).toContainText('[BUG14] Peminjam Uji');
        await expect(page.locator('body')).toContainText(data.jenis);
        await expect(page.locator('body')).toContainText(data.kodeUnitAktif);

        // Unit yang dipinjam harus unit yang kembali Tersedia,
        // bukan unit yang dinonaktifkan secara manual.
        await expect(
            page.locator('.detail-table .kode-badge')
        ).toHaveCount(1);

        await expect(
            page.locator('.detail-table .kode-badge')
        ).toContainText(data.kodeUnitAktif);

        await expect(
            page.locator('.detail-table .kode-badge')
        ).not.toContainText(data.kodeUnitManual);

        await screenshot(page, 'BUG-14_07_detail-peminjaman');

        // =====================================================
        // 9. VERIFIKASI STATUS UNIT SETELAH DIPINJAM
        // =====================================================

        await page.goto(
            `${BASE}/aset?search=${encodeURIComponent(data.jenis)}`,
            { waitUntil: 'domcontentloaded' }
        );

        const unitManualFinal = page.locator(
            'table.responsive-table tbody tr'
        ).filter({
            hasText: data.kodeUnitManual,
        });

        const unitDipinjamFinal = page.locator(
            'table.responsive-table tbody tr'
        ).filter({
            hasText: data.kodeUnitAktif,
        });

        await expect(
            unitManualFinal.locator('.status-badge')
        ).toContainText('Nonaktif');

        await expect(
            unitDipinjamFinal.locator('.status-badge')
        ).toContainText('Dipinjam');

        await screenshot(page, 'BUG-14_08_status-akhir-unit');

        // =====================================================
        // 10. HASIL PENGUJIAN
        // =====================================================

        expect(consoleErrors).toEqual([]);
    });
});
