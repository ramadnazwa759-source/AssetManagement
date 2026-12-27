import http from 'k6/http';
import { check, group, sleep } from 'k6';
import { Counter } from 'k6/metrics';

// ============================================================================
// KONFIGURASI SKENARIO PENGUJIAN (Grafana k6)
// Project : SORIRAM - Modul Asset Management (D:\AssetManagement)
// Mode    :
//   - public (default): hanya menguji halaman publik GET /
//   - auth            : login admin 1x per VU, lalu menguji endpoint GET
//                       terproteksi yang sudah diverifikasi pada
//                       routes-performance.txt & routes/web.php
// ============================================================================

const SCENARIO_PROFILES = {
    sanity: { vus: 1, duration: '30s', label: 'Sanity Test (1 VU / 30s)' },
    baseline: { vus: 10, duration: '30s', label: 'Baseline Test (10 VU / 30s)' },
    load: { vus: 30, duration: '1m', label: 'Load Test (30 VU / 1m)' },
    peak: { vus: 50, duration: '2m', label: 'Peak Test (50 VU / 2m)' },
};

const SCENARIO_KEY = (__ENV.K6_SCENARIO || 'sanity').toLowerCase();
const MODE = (__ENV.K6_MODE || 'public').toLowerCase();
const RAW_BASE_URL = (__ENV.K6_BASE_URL || '').trim();
const BASE_URL = RAW_BASE_URL.replace(/\/+$/, '');
const THINK_TIME = Number(__ENV.K6_THINK_TIME || 1);
const INCLUDE_DASHBOARD = (__ENV.K6_INCLUDE_DASHBOARD || 'true').toLowerCase() !== 'false';
const RESULTS_DIR = (__ENV.K6_RESULTS_DIR || 'tests/performance/results').replace(/[\\/]+$/, '');

const ACTIVE_PROFILE = SCENARIO_PROFILES[SCENARIO_KEY] || SCENARIO_PROFILES.sanity;

// Counter khusus untuk memantau kegagalan login (tidak memakai POST lain).
const loginFailures = new Counter('login_failures');

// Flag state per Virtual User agar login hanya dilakukan 1x per VU.
let vuLoggedIn = false;

export const options = {
    noCookiesReset: true,
    scenarios: {
        asset_management_perf: {
            executor: 'constant-vus',
            vus: ACTIVE_PROFILE.vus,
            duration: ACTIVE_PROFILE.duration,
            gracefulStop: '10s',
        },
    },
    summaryTrendStats: ['avg', 'min', 'med', 'max', 'p(90)', 'p(95)'],
    // Threshold sengaja TIDAK diisi karena nilai KNF-SEC-016, KNF-SEC-017,
    // dan Test Plan belum tersedia di workspace (tidak boleh mengarang angka).
    // Tambahkan thresholds resmi di sini setelah dokumen acuan lengkap.
    thresholds: {},
    tags: {
        project: 'SORIRAM-AssetManagement',
        mode: MODE,
        scenario: SCENARIO_KEY,
    },
};

function validateRuntimeConfig() {
    if (!SCENARIO_PROFILES[SCENARIO_KEY]) {
        throw new Error(
            `K6_SCENARIO "${SCENARIO_KEY}" tidak valid. Gunakan: sanity, baseline, load, atau peak.`
        );
    }

    if (MODE !== 'public' && MODE !== 'auth') {
        throw new Error(
            `K6_MODE "${MODE}" tidak valid. Gunakan: public atau auth.`
        );
    }

    if (!BASE_URL) {
        throw new Error(
            'K6_BASE_URL wajib diisi saat menjalankan pengujian (contoh: -e K6_BASE_URL=http://alamat-aplikasi-lokal).'
        );
    }

    if (!/^https?:\/\//i.test(BASE_URL)) {
        throw new Error(
            `K6_BASE_URL "${BASE_URL}" harus diawali http:// atau https://`
        );
    }

    if (MODE === 'auth') {
        if (!__ENV.K6_ADMIN_EMAIL || !__ENV.K6_ADMIN_PASSWORD) {
            throw new Error(
                'Mode auth memerlukan K6_ADMIN_EMAIL dan K6_ADMIN_PASSWORD melalui environment variable (jangan di-hardcode).'
            );
        }
    }
}

export function setup() {
    validateRuntimeConfig();

    return {
        startedAt: new Date().toISOString(),
        baseUrl: BASE_URL,
        mode: MODE,
        scenario: SCENARIO_KEY,
        vus: ACTIVE_PROFILE.vus,
        duration: ACTIVE_PROFILE.duration,
        label: ACTIVE_PROFILE.label,
    };
}

function extractCsrfToken(html) {
    if (!html) {
        return null;
    }

    // Pola 1: name="_token" sebelum value="..."
    let match = html.match(/name=["']_token["'][^>]*value=["']([^"']+)["']/i);
    if (match && match[1]) {
        return match[1];
    }

    // Pola 2: value="..." sebelum name="_token"
    match = html.match(/value=["']([^"']+)["'][^>]*name=["']_token["']/i);
    if (match && match[1]) {
        return match[1];
    }

    // Pola 3: meta csrf-token (jika ada)
    match = html.match(/<meta[^>]*name=["']csrf-token["'][^>]*content=["']([^"']+)["']/i);
    if (match && match[1]) {
        return match[1];
    }

    return null;
}

function ensureAdminSession(baseUrl) {
    if (vuLoggedIn) {
        return true;
    }

    const jar = http.cookieJar();
    jar.clear(baseUrl);

    const loginPageRes = http.get(`${baseUrl}/`, {
        redirects: 0,
        responseCallback: http.expectedStatuses(200),
        tags: { endpoint: 'GET / (login-page)' },
    });

    const pageOk = check(loginPageRes, {
        'login page status 200': (r) => r.status === 200,
    });

    const csrfToken = extractCsrfToken(loginPageRes.body);
    const tokenOk = check(loginPageRes, {
        'csrf token ditemukan': () => Boolean(csrfToken),
    });

    if (!pageOk || !tokenOk) {
        loginFailures.add(1);
        return false;
    }

    // Satu-satunya request POST yang diizinkan: autentikasi admin 1x per VU.
    const loginRes = http.post(
        `${baseUrl}/login`,
        {
            _token: csrfToken,
            email: __ENV.K6_ADMIN_EMAIL,
            password: __ENV.K6_ADMIN_PASSWORD,
        },
        {
            redirects: 0,
            responseCallback: http.expectedStatuses(302),
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
                Referer: `${baseUrl}/`,
            },
            tags: { endpoint: 'POST /login' },
        }
    );

    const locationHeader = String(
        loginRes.headers['Location'] || loginRes.headers['location'] || ''
    );

    const loginOk = check(loginRes, {
        'login redirect 302': (r) => r.status === 302,
        'login menuju dashboard': () =>
            locationHeader.includes('/asset-management/dashboard'),
    });

    if (!loginOk) {
        loginFailures.add(1);
        return false;
    }

    // Verifikasi session bertahan lintas request HTTP (gagal jika SESSION_DRIVER=array).
    // Mengikuti K6_INCLUDE_DASHBOARD agar tidak memaksa hit /asset-management/dashboard saat dinonaktifkan.
    const probePath = INCLUDE_DASHBOARD ? '/asset-management/dashboard' : '/aset';
    const sessionProbe = http.get(`${baseUrl}${probePath}`, {
        redirects: 0,
        responseCallback: http.expectedStatuses(200),
        tags: { endpoint: `GET ${probePath} (session-check)` },
    });

    const sessionOk = check(sessionProbe, {
        'session bertahan setelah login (status 200)': (r) => r.status === 200,
        'session probe bukan halaman login': (r) =>
            !(r.body && r.body.includes('name="password"') && r.body.includes('Login Admin')),
    });

    if (!sessionOk) {
        loginFailures.add(1);
        return false;
    }

    vuLoggedIn = true;
    return true;
}

function getProtected(baseUrl, path, label) {
    const res = http.get(`${baseUrl}${path}`, {
        redirects: 0,
        // Pastikan redirect 302 tak terduga ke halaman login ikut tercatat di http_req_failed.
        responseCallback: http.expectedStatuses(200),
        tags: { endpoint: label },
    });

    check(res, {
        [`${label} - status 200`]: (r) => r.status === 200,
        [`${label} - bukan halaman login`]: (r) =>
            !(r.body && r.body.includes('name="password"') && r.body.includes('Login Admin')),
    });

    return res;
}

function runPublicScenario(baseUrl) {
    group('Public - Halaman Login', () => {
        const res = http.get(`${baseUrl}/`, {
            redirects: 0,
            responseCallback: http.expectedStatuses(200),
            tags: { endpoint: 'GET /' },
        });

        check(res, {
            'GET / - status 200': (r) => r.status === 200,
            'GET / - konten halaman login tampil': (r) =>
                Boolean(r.body && (r.body.includes('Login Admin') || r.body.includes('name="email"'))),
        });
    });

    if (THINK_TIME > 0) {
        sleep(THINK_TIME);
    }
}

function runAuthenticatedScenario(baseUrl) {
    if (!ensureAdminSession(baseUrl)) {
        sleep(THINK_TIME > 0 ? THINK_TIME : 1);
        return;
    }

    // 1. Dashboard (opsional dapat dimatikan dengan K6_INCLUDE_DASHBOARD=false
    //    bila tabel detail_unit_peminjaman belum tersedia pada target DB)
    if (INCLUDE_DASHBOARD) {
        group('Dashboard Asset Management', () => {
            getProtected(baseUrl, '/asset-management/dashboard', 'GET /asset-management/dashboard');
        });
    }

    // 2. Data Aset (daftar, filter status valid, dan pencarian opsional)
    group('Data Aset', () => {
        getProtected(baseUrl, '/aset', 'GET /aset');
        getProtected(baseUrl, '/aset?status_aset=Tersedia', 'GET /aset?status_aset=Tersedia');

        if (__ENV.K6_SEARCH_ASET) {
            const q = encodeURIComponent(__ENV.K6_SEARCH_ASET);
            getProtected(baseUrl, `/aset?search=${q}`, 'GET /aset?search=...');
        }

        if (__ENV.K6_ASET_KODE) {
            const kode = encodeURIComponent(__ENV.K6_ASET_KODE);
            getProtected(baseUrl, `/aset/${kode}`, 'GET /aset/{kode_aset}');
        }
    });

    // 3. Kategori & Sub Kategori
    group('Kategori dan Sub Kategori', () => {
        getProtected(baseUrl, '/kategori', 'GET /kategori');

        if (__ENV.K6_SEARCH_KATEGORI) {
            const q = encodeURIComponent(__ENV.K6_SEARCH_KATEGORI);
            getProtected(baseUrl, `/kategori?search=${q}`, 'GET /kategori?search=...');
        }

        if (__ENV.K6_KATEGORI_ID) {
            const katId = encodeURIComponent(__ENV.K6_KATEGORI_ID);
            getProtected(
                baseUrl,
                `/kategori/${katId}/sub-kategori`,
                'GET /kategori/{id_kategori}/sub-kategori'
            );
        }
    });

    // 4. Lokasi Aset (GET /lokasi/{id} dikecualikan karena view lokasi.show belum tersedia)
    group('Lokasi Aset', () => {
        getProtected(baseUrl, '/lokasi', 'GET /lokasi');

        if (__ENV.K6_SEARCH_LOKASI) {
            const q = encodeURIComponent(__ENV.K6_SEARCH_LOKASI);
            getProtected(baseUrl, `/lokasi?search=${q}`, 'GET /lokasi?search=...');
        }
    });

    // 5. Jenis Aset
    group('Jenis Aset', () => {
        getProtected(baseUrl, '/jenis-aset', 'GET /jenis-aset');

        if (__ENV.K6_SEARCH_JENIS) {
            const q = encodeURIComponent(__ENV.K6_SEARCH_JENIS);
            getProtected(baseUrl, `/jenis-aset?search=${q}`, 'GET /jenis-aset?search=...');
        }
    });

    // 6. Peminjaman (daftar, filter status valid, pencarian & detail opsional)
    group('Peminjaman Aset', () => {
        getProtected(baseUrl, '/peminjaman', 'GET /peminjaman');
        getProtected(
            baseUrl,
            '/peminjaman?status_peminjaman=Dipinjam',
            'GET /peminjaman?status_peminjaman=Dipinjam'
        );

        if (__ENV.K6_SEARCH_PEMINJAMAN) {
            const q = encodeURIComponent(__ENV.K6_SEARCH_PEMINJAMAN);
            getProtected(baseUrl, `/peminjaman?search=${q}`, 'GET /peminjaman?search=...');
        }

        if (__ENV.K6_PEMINJAMAN_ID) {
            const pjmId = encodeURIComponent(__ENV.K6_PEMINJAMAN_ID);
            getProtected(baseUrl, `/peminjaman/${pjmId}`, 'GET /peminjaman/{id}');
        }
    });

    // 7. Pengembalian (detail opsional; GET /pengembalian/{id}/create dikecualikan
    //    karena route cache routes-v7.php saat ini stale sebagai GET /{id}/create)
    if (__ENV.K6_PENGEMBALIAN_ID) {
        group('Pengembalian Aset', () => {
            const pgmId = encodeURIComponent(__ENV.K6_PENGEMBALIAN_ID);
            getProtected(baseUrl, `/pengembalian/detail/${pgmId}`, 'GET /pengembalian/detail/{id}');
        });
    }

    // Catatan:
    // - Endpoint Laporan dan Riwayat Aset khusus belum tersedia di routes/web.php.
    // - Seluruh endpoint POST/PUT/PATCH/DELETE mutating tidak diuji dalam skrip ini.

    if (THINK_TIME > 0) {
        sleep(THINK_TIME);
    }
}

export default function (data) {
    if (data.mode === 'auth') {
        runAuthenticatedScenario(data.baseUrl);
    } else {
        runPublicScenario(data.baseUrl);
    }
}

function num(value, digits = 2) {
    if (typeof value !== 'number' || Number.isNaN(value)) {
        return 0;
    }
    return Number(value.toFixed(digits));
}

export function handleSummary(data) {
    const reqsMetric = data.metrics.http_reqs ? data.metrics.http_reqs.values : {};
    const durMetric = data.metrics.http_req_duration ? data.metrics.http_req_duration.values : {};
    const failMetric = data.metrics.http_req_failed ? data.metrics.http_req_failed.values : {};
    const checksMetric = data.metrics.checks ? data.metrics.checks.values : {};
    const loginFailMetric = data.metrics.login_failures ? data.metrics.login_failures.values : {};

    const totalRequests = reqsMetric.count || 0;
    const reqPerSec = num(reqsMetric.rate || 0, 2);
    const avgMs = num(durMetric.avg || 0, 2);
    const minMs = num(durMetric.min || 0, 2);
    const medMs = num(durMetric.med || 0, 2);
    const maxMs = num(durMetric.max || 0, 2);
    const p90Ms = num(durMetric['p(90)'] || 0, 2);
    const p95Ms = num(durMetric['p(95)'] || 0, 2);
    const errorRatePct = num((failMetric.rate || 0) * 100, 2);
    const checksPasses = checksMetric.passes || 0;
    const checksFails = checksMetric.fails || 0;
    const checksRatePct = num((checksMetric.rate || 0) * 100, 2);
    const loginFailCount = loginFailMetric.count || 0;

    const summaryRecord = {
        timestamp: new Date().toISOString(),
        scenario: SCENARIO_KEY,
        label: ACTIVE_PROFILE.label,
        mode: MODE,
        base_url: BASE_URL || null,
        vus: ACTIVE_PROFILE.vus,
        duration: ACTIVE_PROFILE.duration,
        total_requests: totalRequests,
        req_per_sec: reqPerSec,
        response_time_ms: {
            avg: avgMs,
            min: minMs,
            med: medMs,
            max: maxMs,
            p90: p90Ms,
            p95: p95Ms,
        },
        error_rate_pct: errorRatePct,
        checks: {
            passes: checksPasses,
            fails: checksFails,
            pass_rate_pct: checksRatePct,
        },
        login_failures: loginFailCount,
        load_avg_1m: 'N/A (Windows)',
        status: 'EVALUASI_MANUAL (menunggu threshold resmi KNF-SEC-016/017 & Test Plan)',
    };

    const csvHeader = [
        'scenario',
        'mode',
        'vus',
        'duration',
        'total_req',
        'avg_ms',
        'min_ms',
        'max_ms',
        'p90_ms',
        'p95_ms',
        'error_rate_pct',
        'req_per_sec',
        'checks_passes',
        'checks_fails',
        'checks_rate_pct',
        'login_failures',
        'load_avg_1m',
    ].join(',');

    const csvRow = [
        SCENARIO_KEY,
        MODE,
        ACTIVE_PROFILE.vus,
        ACTIVE_PROFILE.duration,
        totalRequests,
        avgMs,
        minMs,
        maxMs,
        p90Ms,
        p95Ms,
        errorRatePct,
        reqPerSec,
        checksPasses,
        checksFails,
        checksRatePct,
        loginFailCount,
        '"N/A (Windows)"',
    ].join(',');

    const lines = [
        '============================================================',
        `RINGKASAN PERFORMANCE TESTING (k6) - ${ACTIVE_PROFILE.label}`,
        '============================================================',
        `Mode              : ${MODE}`,
        `Target URL        : ${BASE_URL || '(belum diisi)'}`,
        `VU / Durasi       : ${ACTIVE_PROFILE.vus} VU / ${ACTIVE_PROFILE.duration}`,
        `Total Requests    : ${totalRequests}`,
        `Requests / sec    : ${reqPerSec} req/s`,
        `Avg Response Time : ${avgMs} ms`,
        `Min / Med / Max   : ${minMs} ms / ${medMs} ms / ${maxMs} ms`,
        `P90 / P95         : ${p90Ms} ms / ${p95Ms} ms`,
        `Error Rate        : ${errorRatePct} %`,
        `Checks Passed     : ${checksPasses} pass / ${checksFails} fail (${checksRatePct}%)`,
        `Login Failures    : ${loginFailCount}`,
        `Load Avg (1m)     : N/A (Windows)`,
        `Status            : EVALUASI MANUAL (threshold KNF/Test Plan belum tersedia)`,
        '============================================================',
        '',
    ];

    const prefix = `${RESULTS_DIR}/${SCENARIO_KEY}-${MODE}`;

    return {
        stdout: lines.join('\n'),
        [`${prefix}-summary.json`]: JSON.stringify(summaryRecord, null, 2),
        [`${prefix}-raw.json`]: JSON.stringify(data, null, 2),
        [`${prefix}-summary.csv`]: `${csvHeader}\n${csvRow}\n`,
    };
}

