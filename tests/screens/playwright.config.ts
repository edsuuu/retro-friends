import { defineConfig } from '@playwright/test';

// Roda no GitHub Actions (.github/workflows/screens.yml). O relatório guarda, em cada teste, as
// anotações de rolagem lateral, console, contraste e alvo de toque.
export default defineConfig({
    testDir: '.',
    fullyParallel: true,
    workers: 4,
    timeout: 90_000,
    reporter: [['line'], ['json', { outputFile: 'shots/relatorio.json' }]],
    use: {
        baseURL: process.env.APP_URL ?? 'http://127.0.0.1:8000',
        locale: 'pt-BR',
        timezoneId: 'America/Sao_Paulo',
    },
    projects: [
        { name: 'entrada', testMatch: 'login.setup.ts' },
        ...(['chromium', 'firefox', 'webkit'] as const).map((browserName) => ({
            name: browserName,
            testMatch: 'screens.spec.ts',
            use: { browserName },
            dependencies: ['entrada'],
        })),
    ],
});
