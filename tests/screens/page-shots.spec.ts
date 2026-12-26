import { readdirSync, readFileSync, statSync } from 'node:fs';
import { join } from 'node:path';
import { fileURLToPath } from 'node:url';
import { expect, test, type Locator, type Page } from '@playwright/test';
import { seed, session, type Account } from './seed';

// Imagens da página do projeto (page/media). Só o recorte da janela, no tema claro, em shots/pagina.
const root = fileURLToPath(new URL('../../', import.meta.url));
const images = join(root, 'public/images');
const sites = join(root, 'storage/app/private/couple-sites');

const drawings: Record<string, string[]> = {
    couple: ['album/praia', 'placeholders/casal-cafe', 'placeholders/casal-casa', 'placeholders/casal-estrelas'],
    friendship: ['album/estrada', 'placeholders/amizade-fogueira', 'placeholders/amizade-pizza', 'placeholders/amizade-show'],
    birthday: ['album/bolo', 'placeholders/aniversario-baloes', 'placeholders/aniversario-presentes', 'placeholders/aniversario-vitrola'],
    retrospective: ['placeholders/retrospectiva-caixa', 'placeholders/retrospectiva-calendario', 'placeholders/retrospectiva-montanha', 'placeholders/retrospectiva-trem'],
};

// Ordem em que o ScreensSeeder cria as páginas.
const seeded = ['couple', 'friendship', 'retrospective', 'birthday', 'couple', 'friendship'];

const templates: Record<string, string[]> = {
    couple: ['classico', 'editorial', 'polaroid'],
    friendship: ['classico', 'mural', 'fita'],
    birthday: ['classico', 'confete', 'convite'],
    retrospective: ['classico', 'relatorio', 'capsula'],
};

const sizes = [
    { width: 1440, height: 900 },
    { width: 390, height: 844 },
];

const settle = async (page: Page): Promise<void> => {
    await page.waitForLoadState('networkidle', { timeout: 15_000 }).catch(() => undefined);
    await page.evaluate(async () => {
        await document.fonts.ready;

        for (let top = 0; top < document.documentElement.scrollHeight; top += window.innerHeight) {
            window.scrollTo(0, top);
            await new Promise((resolve) => setTimeout(resolve, 60));
        }

        window.scrollTo(0, 0);
    });
    await page.waitForLoadState('networkidle', { timeout: 15_000 }).catch(() => undefined);
};

const shoot = async (page: Page, name: string, width: number): Promise<void> => {
    await page.screenshot({ path: `shots/pagina/${name}-${width}.jpg`, quality: 90, animations: 'disabled' });
};

// As fotos semeadas são degradês com rótulo. Aqui viram as ilustrações do produto, gravadas por cima dos mesmos arquivos.
test.describe('ilustrações', () => {
    test.use({ viewport: { width: 1280, height: 960 } });

    test('troca as fotos semeadas', async ({ page }) => {
        const folders = readdirSync(sites).sort((first, second) => Number(first) - Number(second)).slice(0, seeded.length);
        expect(folders).toHaveLength(seeded.length);

        for (const [position, folder] of folders.entries()) {
            const photos = readdirSync(join(sites, folder))
                .map((file) => join(sites, folder, file))
                .sort((first, second) => statSync(first).mtimeMs - statSync(second).mtimeMs);
            const names = drawings[seeded[position]];

            for (const [index, photo] of photos.entries()) {
                const svg = readFileSync(join(images, `${names[index % names.length]}.svg`)).toString('base64');
                await page.setContent(`<style>body { margin: 0 } img { display: block; width: 1280px; height: 960px; object-fit: cover }</style><img src="data:image/svg+xml;base64,${svg}">`);
                await page.locator('img').evaluate((image: HTMLImageElement) => image.decode());
                await page.screenshot({ path: photo, type: 'jpeg', quality: 88 });
            }
        }
    });
});

for (const viewport of sizes) {
    const { width, height } = viewport;

    test.describe(`${width}`, () => {
        test.use({ viewport, deviceScaleFactor: 2, colorScheme: 'light' });

        for (const [type, names] of Object.entries(templates)) {
            for (const name of names) {
                test(`modelo ${type} ${name}`, async ({ page }) => {
                    await page.goto(`/modelos/${type}/${name}`);
                    await settle(page);

                    // Começa abaixo da faixa "Exemplo do modelo": a imagem mostra a página, não o menu da vitrine.
                    const bar = await page.locator('main > div').first().boundingBox();
                    await page.screenshot({
                        path: `shots/pagina/modelo-${type}-${name}-${width}.jpg`,
                        quality: 90,
                        fullPage: true,
                        animations: 'disabled',
                        clip: { x: 0, y: Math.round((bar?.y ?? 0) + (bar?.height ?? 0)), width, height },
                    });
                });
            }
        }
    });

    for (const { name, account, path, prepare } of [
        { name: 'editor-capa', account: 'cliente', path: seed.screens['editor-capa'] },
        {
            name: 'editor-momentos',
            account: 'cliente',
            path: seed.screens['editor-momentos'],
            prepare: async (page: Page): Promise<void> => {
                if (width < 1024) {
                    await page.getByRole('button', { name: 'Ver página' }).click();
                }

                const chapter: Locator = page.locator('.editor-page').getByRole('button', { name: 'Remover capítulo' }).last();
                await chapter.evaluate((element) => element.scrollIntoView({ block: 'center' }));
                await page.waitForLoadState('networkidle');
                await page.waitForTimeout(600);
            },
        },
        { name: 'checkout', account: 'cliente', path: seed.screens.checkout },
        { name: 'compartilhar', account: 'cliente', path: seed.screens.compartilhar },
        { name: 'painel', account: 'cliente', path: '/painel' },
        { name: 'avisos', account: 'administrador', path: '/admin/payment-webhook-logs' },
        {
            name: 'aviso',
            account: 'administrador',
            path: '/admin/payment-webhook-logs',
            prepare: async (page: Page): Promise<void> => {
                await page.getByRole('row').getByRole('button', { name: 'Ver payload' }).first().click();
                await expect(page.locator('.fi-modal-window:visible').getByText('evento_de_exemplo').first()).toBeVisible();
                await page.waitForTimeout(600);
            },
        },
        { name: 'admin-conteudo', account: 'administrador', path: '/admin/conteudo-do-site' },
        { name: 'design-system', path: '/design-system' },
    ] as { name: string; account?: Account; path: string; prepare?: (page: Page) => Promise<void> }[]) {
        test.describe(`${width} ${account ?? 'visitante'}`, () => {
            test.use({ viewport, deviceScaleFactor: 2, colorScheme: 'light', storageState: account ? session(account) : undefined });

            test(name, async ({ page }) => {
                await page.addInitScript(() => localStorage.setItem('theme', 'light'));
                await page.goto(path);
                await expect(page).not.toHaveURL(/\/(entrar|usuario\/confirmar-senha)$/);
                await settle(page);
                await prepare?.(page);
                await shoot(page, name, width);
            });
        });
    }
}
