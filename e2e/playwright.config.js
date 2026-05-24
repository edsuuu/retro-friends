import { defineConfig, devices } from '@playwright/test';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const __dirname = path.dirname(fileURLToPath(import.meta.url));
const projectRoot = path.resolve(__dirname, '..');

const port = Number(process.env.E2E_PORT ?? 8001);
const baseURL = `http://127.0.0.1:${port}`;
const slowMo = Number(process.env.E2E_SLOWMO ?? 0);

export default defineConfig({
    testDir: './specs',
    timeout: 60_000,
    expect: { timeout: 10_000 },
    fullyParallel: false,
    workers: 1,
    retries: 0,
    reporter: [['list'], ['html', { open: 'never', outputFolder: 'playwright-report' }]],

    use: {
        baseURL,
        // grava sempre — assim dá pra revisar passo-a-passo no UI/report depois
        trace: {
            mode: 'on',
            screenshots: true,
            snapshots: true,
            sources: true,
        },
        screenshot: { mode: 'on', fullPage: true },
        video: 'on',
        launchOptions: slowMo > 0 ? { slowMo } : undefined,
        actionTimeout: 15_000,
        navigationTimeout: 30_000,
    },

    projects: [
        {
            name: 'chromium',
            use: { ...devices['Desktop Chrome'] },
        },
    ],

    /*
     * Sobe o servidor Laravel normal (sem env override): usa o .env de dev e o
     * banco de dev. Os testes interagem só pela URL — nada de seed, migrate ou
     * tinker. Roda em :8001 para não conflitar com `composer dev` na 8000.
     */
    webServer: {
        command: `php artisan serve --host=127.0.0.1 --port=${port}`,
        cwd: projectRoot,
        url: baseURL,
        timeout: 120_000,
        reuseExistingServer: !process.env.CI,
        stdout: 'pipe',
        stderr: 'pipe',
    },
});
