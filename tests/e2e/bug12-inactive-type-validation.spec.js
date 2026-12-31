import { test, expect } from '@playwright/test';
import fs from 'node:fs';
import path from 'node:path';

const BASE = 'http://127.0.0.1:8000';
const SHOT_DIR = 'D:/PENGUJIAN/FOTO BUKTI PENGUJIAN/END2END';

fs.mkdirSync(SHOT_DIR, { recursive: true });

const ADMIN_EMAIL = 'admin123@gmail.com';
const ADMIN_PASS = 'Kalisawahaset1*';

const suffix = Date.now();

const state = {
    kategoriName: `[E2E BUG-12] Kategori ${suffix}`,
    subKategoriName: `[E2E BUG-12] Subkategori ${suffix}`,
    lokasiName: `[E2E BUG-12] Gudang ${suffix}`,
    jenisName: `[E2E BUG-12] Jenis ${suffix}`,
    kodeAset: '',
};

async function loginAsset(page) {
    await page.goto(`${BASE}/`, {
        waitUntil: 'domcontentloaded',
    });

    await page.fill('#email', ADMIN_EMAIL);
    await page.fill('#password', ADMIN_PASS);
    await page.click('button[type="submit"]');

    await page.waitForURL(/\/asset-management\/dashboard/);
}

async function screenshot(page, filename) {
    await page.screenshot({
        path: path.join(SHOT_DIR, filename),
        fullPage: true,
    });
}

test.describe.serial(
    'SORIRAM - BUG-12 Validasi Status Unit pada Jenis Nonaktif',
    () => {

        test('BUG-12: Sistem menolak status Tersedia ketika Jenis Aset Nonaktif', async ({ page }) => {
            const consoleErrors = [];

            page.on('console', (msg) => {
                if (msg.type() === 'error') {
                    consoleErrors.push(msg.text());
                }
            });

            await loginAsset(page);

            // ==========================================
            // 1. Membuat Kategori Aset
            // ==========================================

            await page.goto(`${BASE}/kategori/tambah`, {
                waitUntil: 'domcontentloaded',
            });

            const idKategori = await page.locator('#id_kategori').inputValue();

            await page.fill('#nama_kategori', state.kategoriName);
            await page.fill('#deskripsi', 'Kategori pengujian BUG-12.');

            await page.click('button.save-button');
            await page.waitForURL(/\/kategori$/);

            await expect(page.locator('body'))
                .toContainText(state.kategoriName);

            // ==========================================
            // 2. Membuat Subkategori
            // ==========================================

            await page.goto(
                `${BASE}/kategori/${idKategori}/sub-kategori/tambah`,
                { waitUntil: 'domcontentloaded' }
            );

            await page.fill('#nama_sub_kategori', state.subKategoriName);
            await page.fill('#deskripsi', 'Subkategori pengujian BUG-12.');

            await page.click('button.save-button');

            await page.waitForURL(
                new RegExp(`/kategori/${idKategori}/sub-kategori`)
            );

            await expect(page.locator('body'))
                .toContainText(state.subKategoriName);

            // ==========================================
            // 3. Membuat Lokasi Aset
            // ==========================================

            await page.goto(`${BASE}/lokasi/tambah`, {
                waitUntil: 'domcontentloaded',
            });

            await page.fill('#nama_lokasi', state.lokasiName);
            await page.fill('#deskripsi', 'Lokasi pengujian BUG-12.');

            await page.click('button.save-button');
            await page.waitForURL(/\/lokasi$/);

            await expect(page.locator('body'))
                .toContainText(state.lokasiName);

            // ==========================================
            // 4. Membuat Jenis Aset dengan 1 Unit
            // ==========================================

            await page.goto(`${BASE}/jenis-aset/tambah`, {
                waitUntil: 'domcontentloaded',
            });

            const idJenis = await page.locator('#id_jenis').inputValue();

            expect(idJenis).toMatch(/^JA-\d+$/);

            await page.locator('#id_sub_kategori_aset')
                .selectOption({ label: state.subKategoriName });

            await page.fill('#nama_jenis', state.jenisName);
            await page.fill('#stok', '1');
            await page.fill('#deskripsi', 'Jenis aset pengujian BUG-12.');

            await page.click('#formJenisAset button.save-button');

            await page.waitForURL(/\/jenis-aset$/);

            await expect(page.locator('body'))
                .toContainText(state.jenisName);

            // ==========================================
            // 5. Membuka Data Unit Aset
            // ==========================================

            await page.goto(
                `${BASE}/aset?search=${encodeURIComponent(state.jenisName)}`,
                { waitUntil: 'domcontentloaded' }
            );

            const asetRow = page.locator(
                'table.responsive-table tbody tr',
                { hasText: state.jenisName }
            ).first();

            await expect(asetRow).toBeVisible();

            state.kodeAset = (
                await asetRow.locator('.kode-badge').innerText()
            ).trim();

            // Pastikan unit awalnya tersedia dan kondisinya Baik.
            await expect(asetRow.locator('.status-badge'))
                .toContainText('Tersedia');

            await expect(asetRow.locator('.condition-badge'))
                .toContainText('Baik');

            await screenshot(
                page,
                'BUG-12_unit-awal-tersedia.png'
            );

            // ==========================================
            // 6. Menonaktifkan Unit secara Manual
            // ==========================================

            await asetRow.locator('a.edit-button').click();

            await expect(page.locator('#status_aset'))
                .toHaveValue('Tersedia');

            await page.locator('#status_aset')
                .selectOption('Nonaktif');

            await page.locator('button.save-button').click();

            await page.waitForURL(/\/aset$/);

            // Pastikan unit sudah Nonaktif.
            await page.goto(
                `${BASE}/aset?search=${encodeURIComponent(state.jenisName)}`,
                { waitUntil: 'domcontentloaded' }
            );

            const asetRowOff = page.locator(
                'table.responsive-table tbody tr',
                { hasText: state.jenisName }
            ).first();

            await expect(asetRowOff.locator('.status-badge'))
                .toContainText('Nonaktif');

            await screenshot(
                page,
                'BUG-12_unit-dinonaktifkan-manual.png'
            );

            // ==========================================
            // 7. Menonaktifkan Jenis Aset
            // ==========================================

            await page.goto(`${BASE}/jenis-aset`, {
                waitUntil: 'domcontentloaded',
            });

            const jenisRow = page.locator('tr', {
                hasText: state.jenisName,
            });

            await expect(jenisRow).toBeVisible();

            await jenisRow.locator('button.status-button.deactivate').click();

            await page.waitForLoadState('domcontentloaded');

            const jenisRowOff = page.locator('tr', {
                hasText: state.jenisName,
            });

            await expect(jenisRowOff).toContainText(/Nonaktif/i);

            await screenshot(
                page,
                'BUG-12_jenis-aset-nonaktif.png'
            );

            // ==========================================
            // 8. Membuka Kembali Form Edit Unit Aset
            // ==========================================

            await page.goto(
                `${BASE}/aset/${encodeURIComponent(state.kodeAset)}/ubah`,
                { waitUntil: 'domcontentloaded' }
            );

            await expect(page.locator('h1'))
                .toContainText('Update Unit Aset');

            // Status harus tetap Nonaktif.
            await expect(page.locator('#status_aset'))
                .toHaveValue('Nonaktif');

            // ==========================================
            // 9. Mencoba Mengubah Status menjadi Tersedia
            //    ketika Jenis Aset Nonaktif
            // ==========================================

            await page.locator('#status_aset')
                .selectOption('Tersedia');

            await page.locator('button.save-button').click();

            // Sistem harus menolak perubahan dan menampilkan pesan validasi.
            await expect(page.locator('body'))
                .toContainText('Aktifkan Jenis Aset terlebih dahulu.');

            // Pastikan tetap berada di form edit.
            await expect(page.locator('#status_aset'))
                .toBeVisible();

            await screenshot(
                page,
                'BUG-12_validasi-status-tersedia-ditolak.png'
            );

            // ==========================================
            // 10. Membuka Kembali Form Edit
            // ==========================================

            await page.goto(
                `${BASE}/aset/${encodeURIComponent(state.kodeAset)}/ubah
                `,
                { waitUntil: 'domcontentloaded' }
            );

            await expect(page.locator('h1'))
                .toContainText('Update Unit Aset');

            // Status tidak boleh berubah menjadi Tersedia.
            await expect(page.locator('#status_aset'))
                .toHaveValue('Nonaktif');

            await screenshot(
                page,
                'BUG-12_status-unit-tetap-nonaktif.png'
            );

            // ==========================================
            // 11. Verifikasi Akhir pada Daftar Aset
            // ==========================================

            await page.goto(
                `${BASE}/aset?search=${encodeURIComponent(state.jenisName)}`,
                { waitUntil: 'domcontentloaded' }
            );

            const asetRowAfter = page.locator(
                'table.responsive-table tbody tr',
                { hasText: state.jenisName }
            ).first();

            await expect(asetRowAfter).toBeVisible();

            await expect(asetRowAfter.locator('.kode-badge'))
                .toContainText(state.kodeAset);

            await expect(asetRowAfter.locator('.status-badge'))
                .toContainText('Nonaktif');

            await expect(asetRowAfter.locator('.condition-badge'))
                .toContainText('Baik');

            // Pastikan tidak ada error JavaScript.
            expect(consoleErrors).toEqual([]);
        });

    }
);
