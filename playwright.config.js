import { defineConfig } from '@playwright/test';

export default defineConfig({
    testDir: './tests/e2e',
    timeout: 120_000,
    expect: {
        timeout: 15_000,
    },
    fullyParallel: false,
    workers: 1,
    retries: 0,
    reporter: [
        ['list'],
        ['html', { outputFolder: 'playwright-report', open: 'never' }],
    ],
    use: {
        channel: 'chrome',
        headless: true,
        viewport: { width: 1366, height: 768 },
        screenshot: 'off',
        video: 'off',
        trace: 'off',
        ignoreHTTPSErrors: true,
    },
});
