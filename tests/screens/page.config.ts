import { defineConfig } from '@playwright/test';

// Página do projeto (page/), servida no mesmo subcaminho do GitHub Pages. Roda em .github/workflows/page.yml.
export default defineConfig({
    testDir: '.',
    testMatch: 'page.spec.ts',
    fullyParallel: true,
    workers: 4,
    reporter: 'line',
    use: {
        baseURL: 'http://127.0.0.1:8100/retro-friends/',
        locale: 'pt-BR',
        timezoneId: 'America/Sao_Paulo',
        viewport: { width: 1440, height: 900 },
    },
    webServer: {
        command: 'rm -rf shots/.site && mkdir -p shots/.site && ln -s ../../../../page shots/.site/retro-friends && python3 -m http.server 8100 --bind 127.0.0.1 --directory shots/.site',
        url: 'http://127.0.0.1:8100/retro-friends/',
        stderr: 'ignore',
    },
    projects: (['chromium', 'firefox', 'webkit'] as const).map((browserName) => ({ name: browserName, use: { browserName } })),
});
