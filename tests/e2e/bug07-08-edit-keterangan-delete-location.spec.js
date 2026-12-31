import { test, expect } from '@playwright/test';
import fs from 'node:fs';
import path from 'node:path';

const BASE = 'http://127.0.0.1:8000';
const SHOT_DIR = 'D:/PENGUJIAN/FOTO BUKTI PENGUJIAN/END2END';

fs.mkdirSync(SHOT_DIR, { recursive: true });

const ADMIN_EMAIL = 'admin123@gmail.com';
const ADMIN_PASS = 'Kalisawahaset1*';

const suffix = Date.now();

const data = {
    kategori: `[BUG0708] Kategori ${suffix}`,
    subKategori: `[BUG0708] Subkategori ${suffix}`,
    lokasi: `[BUG0708] Gudang ${suffix}`,
    idLokasi: '',
    jenis: `[BUG0708] Helm Safety ${suffix}`,
    kodeJenis: '',
    kodeUnit: '',
    keteranganLama: 'Keterangan awal pengujian BUG-07/08.',
    keteranganBaru: 'Keterangan diperbarui saat unit sedang dipinjam.',
    peminjam: `[BUG0708] Peminjam ${suffix}`,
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

function tanggal(offsetHari) {
    const date = new Date();
    date.setDate(date.getDate() + offsetHari);

    const tahun = date.getFullYear();
    const bulan = String(date.getMonth() + 1).padStart(2, '0');
    const hari = String(date.getDate()).padStart(2, '0');

    return `${tahun}-${bulan}-${hari}`;
}

test.describe.serial('BUG-07/08 - Edit Keterangan Unit Dipinjam dan Hapus Lokasi', () => {

    test('BUG-07/08: Edit keterangan saat dipinjam, lalu hapus lokasi setelah pengembalian', async ({ page }) => {

        const consoleErrors = [];

        page.on('console', (msg) => {
            if (msg.type() === 'error') {
                consoleErrors.push(msg.text());
            }
        });

        await loginAsset(page);

        // =====================================================
        // 1. MEMBUAT MASTER DATA
        // =====================================================

        // Tambah kategori.
        await page.goto(`${BASE}/kategori/tambah`, {
            waitUntil: 'domcontentloaded',
        });

        const idKategori = await page.locator('#id_kategori').inputValue();

        await page.fill('#nama_kategori', data.kategori);
        await page.fill('#deskripsi', 'Kategori pengujian BUG-07/08.');

        await page.click('button.save-button');
        await page.waitForURL(/\/kategori$/);

        await expect(page.locator('body')).toContainText(data.kategori);

        // Tambah subkategori.
        await page.goto(
            `${BASE}/kategori/${idKategori}/sub-kategori/tambah`,
            { waitUntil: 'domcontentloaded' }
        );

        await page.fill('#nama_sub_kategori', data.subKategori);
        await page.fill('#deskripsi', 'Subkategori pengujian BUG-07/08.');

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
        await page.fill('#deskripsi', 'Lokasi pengujian BUG-07/08.');

        await page.click('button.save-button');
        await page.waitForURL(/\/lokasi$/);

        await expect(page.locator('body')).toContainText(data.lokasi);

        // Ambil ID lokasi untuk verifikasi.
        const lokasiRow = page.locator('.detail-table tbody tr').filter({
            hasText: data.lokasi,
        });

        await expect(lokasiRow).toBeVisible();

        data.idLokasi = (
            await lokasiRow.locator('.kode-badge').innerText()
        ).trim();

        await screenshot(page, 'BUG-07-08_01_master-data');

        // =====================================================
        // 2. MEMBUAT JENIS ASET DENGAN 1 UNIT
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
        await page.fill('#stok', '1');
        await page.fill('#deskripsi', 'Jenis aset pengujian BUG-07/08.');

        await page.click('#formJenisAset button.save-button');
        await page.waitForURL(/\/jenis-aset$/);

        await expect(page.locator('body')).toContainText(data.jenis);

        // =====================================================
        // 3. MENGAMBIL DAN MENETAPKAN LOKASI UNIT ASET
        // =====================================================

        await page.goto(
            `${BASE}/aset?search=${encodeURIComponent(data.jenis)}`,
            { waitUntil: 'domcontentloaded' }
        );

        let unitRows = page.locator(
            'table.responsive-table tbody tr'
        ).filter({
            hasText: data.jenis,
        });

        await expect(unitRows).toHaveCount(1);

        data.kodeUnit = (
            await unitRows.first().locator('.kode-badge').innerText()
        ).trim();

        await expect(
            unitRows.first().locator('.condition-badge')
        ).toContainText('Baik');

        await expect(
            unitRows.first().locator('.status-badge')
        ).toContainText('Tersedia');

        // Buka halaman edit unit.
        await unitRows.first().locator('.edit-button').click();

        await expect(page.locator('h1')).toContainText('Update Unit Aset');

        // Tetapkan lokasi yang dibuat khusus untuk pengujian.
        await page.locator('#id_lokasi').selectOption(data.idLokasi);

        await expect(page.locator('#id_lokasi')).toHaveValue(data.idLokasi);

        await screenshot(page, 'BUG-07-08_02_tetapkan-lokasi-unit');

        // Simpan lokasi unit.
        await page.click('button.save-button');

        await page.waitForURL(/\/aset$/);

        // Verifikasi unit tetap tersedia setelah lokasi disimpan.
        await page.goto(
            `${BASE}/aset?search=${encodeURIComponent(data.jenis)}`,
            { waitUntil: 'domcontentloaded' }
        );

        unitRows = page.locator(
            'table.responsive-table tbody tr'
        ).filter({
            hasText: data.kodeUnit,
        });

        await expect(unitRows).toHaveCount(1);

        await expect(
            unitRows.first().locator('.status-badge')
        ).toContainText('Tersedia');

        await screenshot(page, 'BUG-07-08_03_unit-awal');

        // =====================================================
        // 4. MEMINJAM UNIT
        // =====================================================

        await page.goto(`${BASE}/peminjaman/create`, {
            waitUntil: 'domcontentloaded',
        });

        await page.fill('#nama_peminjam', data.peminjam);
        await page.fill('#tanggal_pinjam', tanggal(0));
        await page.fill('#tanggal_pengembalian', tanggal(1));
        await page.fill('#tujuan', 'Pengujian BUG-07/08.');
        await page.fill('#catatan', 'Peminjaman untuk pengujian edit keterangan.');

        const searchInput = page.locator('.jenis-search').first();

        await searchInput.click();
        await searchInput.fill(data.jenis);

        await page.locator('.jenis-dropdown .jenis-option').filter({
            hasText: data.jenis,
        }).click();

        await page.locator('.jumlah-input').first().fill('1');

        await screenshot(page, 'BUG-07-08_04_form-peminjaman');

        await page.click(
            'main button[type="submit"], form[action$="/peminjaman"] button[type="submit"]'
        );

        await page.waitForURL(/\/peminjaman(\/\d+)?/);

        // Jika diarahkan ke daftar peminjaman, buka detail.
        if (!/\/peminjaman\/\d+/.test(page.url())) {
            const peminjamanRow = page.locator('tr').filter({
                hasText: data.peminjam,
            }).first();

            await expect(peminjamanRow).toBeVisible();

            await peminjamanRow.locator('a[href*="/peminjaman/"]').first().click();

            await page.waitForURL(/\/peminjaman\/\d+/);
        }

        await expect(page.locator('body')).toContainText(data.peminjam);
        await expect(page.locator('body')).toContainText(data.kodeUnit);

        await screenshot(page, 'BUG-07-08_05_detail-peminjaman');

        // =====================================================
        // 5. MEMASTIKAN UNIT BERSTATUS DIPINJAM
        // =====================================================

        await page.goto(
            `${BASE}/aset?search=${encodeURIComponent(data.jenis)}`,
            { waitUntil: 'domcontentloaded' }
        );

        let unitRow = page.locator(
            'table.responsive-table tbody tr'
        ).filter({
            hasText: data.kodeUnit,
        });

        await expect(unitRow.locator('.status-badge')).toContainText('Dipinjam');
        await expect(unitRow.locator('.condition-badge')).toContainText('Baik');

        await screenshot(page, 'BUG-07-08_06_unit-dipinjam');

        // =====================================================
        // 6. EDIT KETERANGAN SAAT UNIT DIPINJAM
        // =====================================================

        await unitRow.locator('.edit-button').click();

        await expect(page.locator('h1')).toContainText('Update Unit Aset');

        // Pastikan lokasi tetap terpilih.
        await expect(page.locator('#id_lokasi')).toHaveValue(data.idLokasi);

        // Kondisi dan status harus terkunci saat Dipinjam.
        await expect(page.locator('#kondisi_aset')).toBeDisabled();
        await expect(page.locator('#status_aset')).toBeDisabled();

        await expect(page.locator('#kondisi_aset')).toHaveValue('Baik');
        await expect(page.locator('#status_aset')).toHaveValue('Dipinjam');

        // Ubah hanya keterangan.
        await page.locator('#keterangan').fill(data.keteranganBaru);

        await screenshot(page, 'BUG-07-08_07_edit-keterangan-dipinjam');

        await page.click('button.save-button');

        await page.waitForURL(/\/aset$/);

        // Verifikasi keterangan dan status setelah penyimpanan.
        await page.goto(
            `${BASE}/aset?search=${encodeURIComponent(data.jenis)}`,
            { waitUntil: 'domcontentloaded' }
        );

        unitRow = page.locator(
            'table.responsive-table tbody tr'
        ).filter({
            hasText: data.kodeUnit,
        });

        await expect(unitRow).toBeVisible();
        await expect(unitRow.locator('.status-badge')).toContainText('Dipinjam');
        await expect(unitRow.locator('.condition-badge')).toContainText('Baik');

        // Buka kembali form untuk memastikan keterangan tersimpan.
        await unitRow.locator('.edit-button').click();

        await expect(page.locator('#keterangan')).toHaveValue(data.keteranganBaru);
        await expect(page.locator('#status_aset')).toHaveValue('Dipinjam');
        await expect(page.locator('#kondisi_aset')).toHaveValue('Baik');
        await expect(page.locator('#id_lokasi')).toHaveValue(data.idLokasi);

        await screenshot(page, 'BUG-07-08_08_hasil-edit-keterangan');

        // =====================================================
        // 7. COBA HAPUS LOKASI SAAT UNIT MASIH DIPINJAM
        // =====================================================

        await page.goto(`${BASE}/lokasi`, {
            waitUntil: 'domcontentloaded',
        });

        let lokasiRowAfter = page.locator('.detail-table tbody tr').filter({
            hasText: data.lokasi,
        });

        await expect(lokasiRowAfter).toBeVisible();

        await lokasiRowAfter.locator('.delete-button').click();

        await expect(page.locator('#deleteModal')).toBeVisible();

        await page.locator('#tombolKonfirmasiHapus').click();

        await page.waitForLoadState('domcontentloaded');

        // Penghapusan harus ditolak karena unit masih Dipinjam.
        await expect(page.locator('.alert-error')).toContainText(
            'masih terdapat aset yang sedang dipinjam'
        );

        // Lokasi harus tetap ada.
        lokasiRowAfter = page.locator('.detail-table tbody tr').filter({
            hasText: data.lokasi,
        });

        await expect(lokasiRowAfter).toBeVisible();

        await screenshot(page, 'BUG-07-08_09_hapus-lokasi-ditolak');

        // =====================================================
        // 8. BUKA FORM PENGEMBALIAN
        // =====================================================

        const idPeminjaman = await getPeminjamanId(page, data.peminjam);

        await page.goto(
            `${BASE}/pengembalian/${idPeminjaman}/create`,
            { waitUntil: 'domcontentloaded' }
        );

        await expect(page.locator('h1')).toContainText('Pengembalian Aset');

        const unitCheckbox = page.locator('.unit-checkbox').first();

        await expect(unitCheckbox).toBeVisible();

        await unitCheckbox.check();

        const conditionSelect = page.locator('.condition-select').first();

        await expect(conditionSelect).toBeEnabled();

        await conditionSelect.selectOption('Baik');

        await page.locator('#tanggal_pengembalian').fill(tanggal(1));

        await page.locator('#catatan').fill(
            'Pengembalian unit untuk pengujian BUG-07/08.'
        );

        await screenshot(page, 'BUG-07-08_10_form-pengembalian');

        // =====================================================
        // 9. SIMPAN PENGEMBALIAN
        // =====================================================

        await page.locator('#formPengembalian button[type="submit"]').click();

        await page.waitForURL(/\/pengembalian\/detail\/\d+/);

        await expect(page.locator('body')).toContainText(data.kodeUnit);

        await screenshot(page, 'BUG-07-08_11_hasil-pengembalian');

        // =====================================================
        // 10. VERIFIKASI UNIT SUDAH DIKEMBALIKAN
        // =====================================================

        await page.goto(
            `${BASE}/aset?search=${encodeURIComponent(data.jenis)}`,
            { waitUntil: 'domcontentloaded' }
        );

        unitRow = page.locator(
            'table.responsive-table tbody tr'
        ).filter({
            hasText: data.kodeUnit,
        });

        await expect(unitRow).toBeVisible();

        await expect(unitRow.locator('.status-badge')).toContainText('Tersedia');
        await expect(unitRow.locator('.condition-badge')).toContainText('Baik');

        await screenshot(page, 'BUG-07-08_12_unit-setelah-pengembalian');

        // =====================================================
        // 11. HAPUS LOKASI SETELAH UNIT DIKEMBALIKAN
        // =====================================================

        await page.goto(`${BASE}/lokasi`, {
            waitUntil: 'domcontentloaded',
        });

        lokasiRowAfter = page.locator('.detail-table tbody tr').filter({
            hasText: data.lokasi,
        });

        await expect(lokasiRowAfter).toBeVisible();

        await lokasiRowAfter.locator('.delete-button').click();

        await expect(page.locator('#deleteModal')).toBeVisible();

        await page.locator('#tombolKonfirmasiHapus').click();

        await page.waitForLoadState('domcontentloaded');

        // Penghapusan lokasi harus berhasil.
        await expect(page.locator('.alert-success')).toContainText(
            'Lokasi berhasil dihapus'
        );

        await expect(
            page.locator('.detail-table tbody tr').filter({
                hasText: data.lokasi,
            })
        ).toHaveCount(0);

        await screenshot(page, 'BUG-07-08_13_lokasi-berhasil-dihapus');

        // =====================================================
        // 12. VERIFIKASI DATA UNIT TETAP ADA
        // =====================================================

        await page.goto(
            `${BASE}/aset?search=${encodeURIComponent(data.jenis)}`,
            { waitUntil: 'domcontentloaded' }
        );

        unitRow = page.locator(
            'table.responsive-table tbody tr'
        ).filter({
            hasText: data.kodeUnit,
        });

        // Data aset tidak boleh ikut terhapus.
        await expect(unitRow).toBeVisible();

        await expect(unitRow.locator('.kode-badge')).toContainText(data.kodeUnit);
        await expect(unitRow.locator('.status-badge')).toContainText('Tersedia');

        // Buka edit untuk memastikan lokasi menjadi NULL.
        await unitRow.locator('.edit-button').click();

        await expect(page.locator('body')).toContainText(
            'Lokasi sebelumnya sudah tidak tersedia'
        );

        await expect(page.locator('#id_lokasi')).toHaveValue('');

        await screenshot(page, 'BUG-07-08_14_unit-tetap-ada-lokasi-null');

        // =====================================================
        // 13. HASIL PENGUJIAN
        // =====================================================

        expect(consoleErrors).toEqual([]);
    });

});

// Mengambil ID peminjaman dari daftar transaksi berdasarkan nama peminjam.
async function getPeminjamanId(page, namaPeminjam) {
    await page.goto(`${BASE}/peminjaman`, {
        waitUntil: 'domcontentloaded',
    });

    const row = page.locator('tr').filter({
        hasText: namaPeminjam,
    }).first();

    await expect(row).toBeVisible();

    const link = row.locator('a[href*="/peminjaman/"]').first();

    const href = await link.getAttribute('href');

    const match = href.match(/\/peminjaman\/(\d+)/);

    expect(match).not.toBeNull();

    return match[1];
}
