import { test, expect } from '@playwright/test';
import fs from 'node:fs';
import path from 'node:path';

const BASE = 'http://127.0.0.1:8001';
const SHOT_DIR = 'D:/PENGUJIAN/FOTO BUKTI PENGUJIAN/END2END';
fs.mkdirSync(SHOT_DIR, { recursive: true });

// Minimal valid 1x1 PNG buffer for image upload test
const TINY_PNG = Buffer.from(
    'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==',
    'base64'
);

test.describe.serial('SORIRAM - Website Wisata Kalisawah E2E', () => {
    test('E2E-01: Landing page pengunjung, navigasi Panduan Booking & URL 404', async ({ page }) => {
        const consoleErrors = [];
        page.on('console', (msg) => {
            if (msg.type() === 'error') consoleErrors.push(msg.text());
        });

        const homeRes = await page.goto(`${BASE}/`, { waitUntil: 'domcontentloaded' });
        expect(homeRes?.status()).toBe(200);

        await expect(page.locator('#hero')).toBeVisible();
        await expect(page.locator('body')).toContainText(/Kalisawah/i);
        await expect(page.locator('a[href*="panduan-booking"]').first()).toBeVisible();

        // Capture Landing Page evidence
        await page.waitForTimeout(1000);
        await page.screenshot({
            path: path.join(SHOT_DIR, 'E2E-01_landing-page-kalisawah.png'),
            fullPage: false,
        });

        // Navigate to Panduan Booking
        await page.locator('a[href*="panduan-booking"]').first().click();
        await page.waitForURL(/\/panduan-booking/);
        await expect(page.locator('h1')).toContainText(/Panduan\s+Booking/i);
        await expect(page.locator('body')).toContainText(/1\.\s*Pilih Paket Adventure/i);

        await page.screenshot({
            path: path.join(SHOT_DIR, 'E2E-01_panduan-booking.png'),
            fullPage: false,
        });

        // Invalid Panduan URL must return 404
        const invalidRes = await page.goto(`${BASE}/panduan-booking-tidak-valid`, {
            waitUntil: 'domcontentloaded',
        });
        expect(invalidRes?.status()).toBe(404);

        test.info().annotations.push({
            type: 'console_errors',
            description: JSON.stringify(consoleErrors),
        });
    });

    test('E2E-02: Eksplorasi kategori paket, halaman kabar & kirim ulasan pengunjung', async ({ page }) => {
        const consoleErrors = [];
        page.on('console', (msg) => {
            if (msg.type() === 'error') consoleErrors.push(msg.text());
        });

        // Kategori paket Kemah
        const katRes = await page.goto(`${BASE}/kategori/kemah`, { waitUntil: 'domcontentloaded' });
        expect(katRes?.status()).toBe(200);
        await expect(page.locator('body')).toContainText(/Kemah/i);

        // Halaman daftar kabar
        const kabarRes = await page.goto(`${BASE}/kabar`, { waitUntil: 'domcontentloaded' });
        expect(kabarRes?.status()).toBe(200);

        // Halaman detail kabar tidak ditemukan -> 404
        const kabar404 = await page.goto(`${BASE}/kabar/999999`, { waitUntil: 'domcontentloaded' });
        expect(kabar404?.status()).toBe(404);

        // Form tambah ulasan (/testimoni)
        const testRes = await page.goto(`${BASE}/testimoni`, { waitUntil: 'domcontentloaded' });
        expect(testRes?.status()).toBe(200);
        await expect(page.locator('h1')).toContainText(/Tulis\s+Review/i);

        await page.fill('#nama', '[E2E] Pengunjung Uji');
        await page.fill('#instansi', 'Poliwangi [E2E]');
        await page.fill('#ulasan', 'Pengalaman rafting dan outbound sangat seru [E2E].');

        // Intercept response to verify 2xx save
        const [storeRes] = await Promise.all([
            page.waitForResponse((res) => res.url().includes('/testimoni') && res.request().method() === 'POST'),
            page.click('#review-form button[type="submit"]'),
        ]);
        expect(storeRes.status()).toBeLessThan(300);

        await expect(page.locator('#success-modal')).toBeVisible();
        await page.waitForTimeout(500);
        await page.screenshot({
            path: path.join(SHOT_DIR, 'E2E-02_ulasan-berhasil.png'),
            fullPage: false,
        });

        // Verify saved review appears on home page
        await page.goto(`${BASE}/`, { waitUntil: 'domcontentloaded', timeout: 90_000 });
        await expect(page.locator('body')).toContainText('[E2E] Pengunjung Uji');

        test.info().annotations.push({
            type: 'console_errors',
            description: JSON.stringify(consoleErrors),
        });
    });

    test('E2E-03: Auth Admin website, CRUD Kabar, akses modul admin & logout', async ({ page }) => {
        const adminEmail = process.env.KALISAWAH_ADMIN_EMAIL || '';
        const adminPassword = process.env.KALISAWAH_ADMIN_PASSWORD || '';
        expect(adminEmail, 'KALISAWAH_ADMIN_EMAIL harus diset').toBeTruthy();
        expect(adminPassword, 'KALISAWAH_ADMIN_PASSWORD harus diset').toBeTruthy();

        const consoleErrors = [];
        page.on('console', (msg) => {
            if (msg.type() === 'error') consoleErrors.push(msg.text());
        });

        // 1. Access protected dashboard without login -> redirect to /admin/login
        await page.goto(`${BASE}/admin/dashboard`, { waitUntil: 'domcontentloaded' });
        await expect(page).toHaveURL(/\/admin\/login/);

        // 2. Wrong password rejected
        await page.fill('input[name="email"]', adminEmail);
        await page.fill('input[name="password"]', 'PasswordSalah123!');
        await page.click('button[type="submit"]');
        await expect(page).toHaveURL(/\/admin\/login/);
        await expect(page.locator('body')).toContainText(/salah/i);

        // 3. Valid login
        await page.fill('input[name="email"]', adminEmail);
        await page.fill('input[name="password"]', adminPassword);
        await page.click('button[type="submit"]');
        await page.waitForURL(/\/admin\/dashboard/);
        await expect(page.locator('body')).toContainText(/Dashboard Admin/i);

        await page.screenshot({
            path: path.join(SHOT_DIR, 'E2E-03_admin-kalisawah-dashboard.png'),
            fullPage: false,
        });

        // 4. Verify key admin modules return HTTP 200
        for (const p of [
            '/admin/landing-settings',
            '/admin/kategori-paket',
            '/admin/paket-wisata',
            '/admin/kategori-fasilitas',
            '/admin/fasilitas',
            '/admin/client-logos',
            '/admin/kabar',
        ]) {
            const res = await page.goto(`${BASE}${p}`, { waitUntil: 'domcontentloaded' });
            expect(res?.status(), `Route ${p}`).toBe(200);
        }

        // 5. Create Kabar [E2E] on /admin/kabar
        await page.click('button[data-bs-target="#modalTambah"]');
        await expect(page.locator('#modalTambah')).toBeVisible();
        await page.fill('#modalTambah input[name="judul"]', '[E2E] Kabar Uji Kalisawah');
        await page.fill('#modalTambah input[name="tanggal"]', '2026-12-26');
        await page.fill('#modalTambah textarea[name="isi_kabar"]', 'Konten kabar pengujian otomatis E2E Playwright.');
        await page.setInputFiles('#modalTambah input[name="foto"]', {
            name: 'e2e-kabar.png',
            mimeType: 'image/png',
            buffer: TINY_PNG,
        });
        await page.click('#modalTambah button[type="submit"]');
        await page.waitForLoadState('domcontentloaded');
        await expect(page.locator('body')).toContainText('[E2E] Kabar Uji Kalisawah');

        await page.screenshot({
            path: path.join(SHOT_DIR, 'E2E-03_admin-kabar-created.png'),
            fullPage: false,
        });

        // 6. Verify visible on public /kabar
        await page.goto(`${BASE}/kabar`, { waitUntil: 'domcontentloaded' });
        await expect(page.locator('body')).toContainText('[E2E] Kabar Uji Kalisawah');

        // 7. Delete Kabar [E2E] back in /admin/kabar
        await page.goto(`${BASE}/admin/kabar`, { waitUntil: 'domcontentloaded' });
        const row = page.locator('tr', { hasText: '[E2E] Kabar Uji Kalisawah' });
        await expect(row).toBeVisible();
        await row.locator('button.btn-danger').click();
        // Handle SweetAlert2 confirmation if loaded, otherwise submit hidden form directly
        const swalConfirm = page.locator('.swal2-confirm');
        if (await swalConfirm.isVisible({ timeout: 3000 }).catch(() => false)) {
            await swalConfirm.click();
            await page.waitForLoadState('domcontentloaded');
        } else {
            await page.evaluate(() => {
                const f = document.querySelector('form[id^="delete-form-"]');
                if (f) f.submit();
            });
            await page.waitForLoadState('domcontentloaded');
        }

        // 8. Logout and confirm dashboard redirects to login
        await page.goto(`${BASE}/admin/dashboard`, { waitUntil: 'domcontentloaded' });
        await page.evaluate(() => {
            const logoutForm = document.querySelector('form[action*="/admin/logout"]');
            if (logoutForm) logoutForm.submit();
        });
        await page.waitForURL(/\/admin\/login/);
        await page.goto(`${BASE}/admin/dashboard`, { waitUntil: 'domcontentloaded' });
        await expect(page).toHaveURL(/\/admin\/login/);

        test.info().annotations.push({
            type: 'console_errors',
            description: JSON.stringify(consoleErrors),
        });
    });
});
