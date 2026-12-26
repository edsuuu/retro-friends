import { defineConfig } from '@playwright/test';

// Roda no GitHub Actions (.github/workflows/screens.yml). Rolagem lateral, erro de console, contraste,
// alvo de toque e letra miúda reprovam; a lista do que falhou fica em shots/relatorio.json.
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
        // Troca os arquivos das fotos semeadas, então espera as fotos de todas as telas.
        {
            name: 'pagina-fotos',
            testMatch: 'page-shots.spec.ts',
            grep: /ilustrações/,
            use: { browserName: 'chromium' as const },
            dependencies: ['chromium', 'firefox', 'webkit'],
        },
        {
            name: 'pagina',
            testMatch: 'page-shots.spec.ts',
            grepInvert: /ilustrações/,
            use: { browserName: 'chromium' as const },
            dependencies: ['pagina-fotos'],
        },
    ],
});
