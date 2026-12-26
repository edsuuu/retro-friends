import { readdirSync, readFileSync } from 'node:fs';
import { AxeBuilder } from '@axe-core/playwright';
import { expect, test, type Page } from '@playwright/test';

const folder = new URL('../../page/', import.meta.url);

const models = [
    'couple-classico', 'couple-editorial', 'couple-polaroid',
    'friendship-classico', 'friendship-mural', 'friendship-fita',
    'birthday-classico', 'birthday-confete', 'birthday-convite',
    'retrospective-classico', 'retrospective-relatorio', 'retrospective-capsula',
];

const scrollThrough = async (page: Page): Promise<void> => {
    await page.evaluate(async () => {
        await document.fonts.ready;

        for (let top = 0; top < document.documentElement.scrollHeight; top += window.innerHeight / 2) {
            window.scrollTo(0, top);
            await new Promise((resolve) => setTimeout(resolve, 80));
        }
    });
    await page.waitForLoadState('networkidle');
    await page.waitForTimeout(900);
};

const sideScroll = (page: Page): Promise<number> =>
    page.evaluate(() => document.documentElement.scrollWidth - document.documentElement.clientWidth);

// Só o que anda com o relógio: animação ligada à rolagem fica "running" mesmo parada.
const moving = (page: Page): Promise<number> =>
    page.evaluate(() =>
        document.getAnimations().filter((animation) =>
            animation.timeline instanceof DocumentTimeline
            && animation.playState === 'running'
            && Number(animation.effect?.getComputedTiming().duration) > 1).length,
    );

for (const [width, height] of [[320, 568], [375, 667], [768, 1024], [1024, 768], [1440, 900]]) {
    test.describe(`${width}`, () => {
        test.use({ viewport: { width, height } });

        test('carrega, não rola de lado e tem todas as imagens', async ({ page, browserName }) => {
            const errors: string[] = [];
            const requests: string[] = [];
            page.on('pageerror', (error) => errors.push(error.message));
            page.on('console', (message) => message.type() === 'error' && errors.push(message.text()));
            page.on('response', (response) => {
                if (! response.url().startsWith('http://127.0.0.1:8100/retro-friends/') || response.status() !== 200) {
                    requests.push(`${response.status()} ${response.url()}`);
                }
            });

            await page.goto('./', { waitUntil: 'networkidle' });
            await page.waitForTimeout(900);
            expect(await sideScroll(page)).toBeLessThanOrEqual(0);
            await page.screenshot({ path: `shots/page/${browserName}-${width}-dobra.jpg`, quality: 85 });

            const visible = await page.locator('.stage figure:visible img').evaluate((image) => window.innerHeight - image.getBoundingClientRect().top);
            expect.soft(visible, 'altura visível da imagem do modelo').toBeGreaterThanOrEqual(width === 320 ? 130 : 250);

            await scrollThrough(page);
            expect(await sideScroll(page)).toBeLessThanOrEqual(0);

            const broken = await page.locator('img:visible').evaluateAll((images) =>
                (images as HTMLImageElement[]).filter((image) => image.naturalWidth === 0).map((image) => image.src));
            expect(broken).toEqual([]);

            await page.evaluate(() => window.scrollTo(0, 0));
            await page.screenshot({ path: `shots/page/${browserName}-${width}.jpg`, quality: 85, fullPage: true });

            const small = await page.evaluate(() => ({
                texts: [...document.querySelectorAll('body *')]
                    .filter((element) => element.checkVisibility() && [...element.childNodes].some((node) => node.nodeType === Node.TEXT_NODE && node.textContent?.trim()))
                    .filter((element) => parseFloat(getComputedStyle(element).fontSize) < 14)
                    .map((element) => element.textContent),
                targets: [...document.querySelectorAll('a[href], .word, .chip')]
                    .filter((element) => element.checkVisibility() && getComputedStyle(element).display !== 'inline' && ! element.matches('.skip'))
                    .map((element) => ({ text: element.textContent?.trim(), box: element.getBoundingClientRect() }))
                    .filter(({ box }) => box.width < 43.5 || box.height < 43.5)
                    .map(({ text, box }) => `${text} ${Math.round(box.width)}x${Math.round(box.height)}`),
            }));
            expect(small).toEqual({ texts: [], targets: [] });

            // Primeiro quadro da batida, parado: a palavra entra 1,4 vez maior.
            await page.addStyleTag({ content: '.scene h3 { transform: scale(1.4) rotate(-3deg) !important; }' });
            expect(await sideScroll(page), 'rolagem lateral durante a batida').toBeLessThanOrEqual(0);
            expect(errors).toEqual([]);
            expect(requests).toEqual([]);
        });
    });
}

for (const [width, height] of [[375, 667], [1440, 900]]) {
    test(`cenas em ${width}`, async ({ page, browserName }) => {
        await page.setViewportSize({ width, height });
        await page.goto('./', { waitUntil: 'networkidle' });

        for (const id of ['rascunho', 'pendente', 'ativo', 'expirado']) {
            await page.locator(`#${id}`).evaluate((element) => window.scrollTo(0, element.getBoundingClientRect().top + window.scrollY - 200));
            await page.locator(`#${id}`).evaluate((element) => element.scrollIntoView());
            await page.waitForTimeout(900);
            await expect(page.locator(`#${id} h3`)).toHaveCSS('opacity', '1');
            await expect(page.locator(`#${id}`), 'riscado antes da hora').not.toHaveClass(/past/);
            await page.screenshot({ path: `shots/page/${browserName}-${width}-${id}.jpg`, quality: 85 });
        }

        await expect(page.locator('.scene.past')).toHaveCount(3);
    });
}

for (const [width, height] of [[375, 667], [1440, 900]]) {
    test(`cada modelo mostra uma figura só, a dele, em ${width}`, async ({ page, browserName }) => {
        await page.setViewportSize({ width, height });
        await page.goto('./', { waitUntil: 'networkidle' });

        for (const model of models) {
            await page.locator('.word', { has: page.locator(`#${model.split('-')[0]}`) }).click();
            await page.locator('.chip', { has: page.locator(`#${model}`) }).click();

            const figure = page.locator('.stage figure:visible');
            await expect(figure).toHaveCount(1);
            await expect(figure).toHaveAttribute('data-shot', model);
            await expect.poll(() => figure.locator('img').evaluate((image: HTMLImageElement) => image.complete && image.naturalWidth > 0)).toBe(true);
            await page.waitForTimeout(500);
            await figure.screenshot({ path: `shots/page/${browserName}-${width}-modelo-${model}.jpg`, quality: 80 });
        }
    });
}

test('o plano escolhido muda a data de saída', async ({ page }) => {
    await page.goto('./');

    const after = (days: number): Promise<string> =>
        page.evaluate((count) => {
            const date = new Date();
            date.setDate(date.getDate() + count);

            return date.toLocaleDateString('pt-BR');
        }, days);
    const stamp = page.locator('.date-stamp');

    await expect(stamp).toContainText(await after(365));
    await page.locator('.until .chip', { hasText: 'Completo' }).click();
    await expect(stamp).toContainText(await after(1095));
    await page.locator('.until .chip', { hasText: 'Premium' }).click();
    await expect(stamp).toContainText('não tem data para sair');
});

for (const [width, height] of [[375, 667], [1440, 900]]) {
    test(`Tab alcança tudo em ${width}`, async ({ page, browserName }) => {
        await page.setViewportSize({ width, height });
        await page.goto('./', { waitUntil: 'networkidle' });
        await page.waitForTimeout(900);

        const expected = await page.evaluate(() => {
            const keys = new Set<string>();

            for (const element of document.querySelectorAll<HTMLElement>('a[href], input, [tabindex="0"]')) {
                if (element.checkVisibility()) {
                    const key = element instanceof HTMLInputElement ? `radio ${element.name}` : `${keys.size} ${element.textContent?.trim().slice(0, 40)}`;
                    element.dataset.key = key;
                    keys.add(key);
                }
            }

            return [...keys];
        });
        // O Safari só para em link com Option+Tab, a não ser que a pessoa mude o ajuste dele.
        const key = browserName === 'webkit' ? 'Alt+Tab' : 'Tab';
        const reached = new Set<string>();
        const problems: string[] = [];

        for (let press = 0; press < expected.length + 5; press++) {
            await page.keyboard.press(key);
            const focus = await page.evaluate(async () => {
                await new Promise((resolve) => requestAnimationFrame(() => requestAnimationFrame(resolve)));
                const element = document.activeElement as HTMLElement | null;

                if (! element?.dataset.key) {
                    return null;
                }

                const shown = element.closest<HTMLElement>('label') ?? element;
                const style = getComputedStyle(shown);
                const box = shown.getClientRects()[0];
                const front = document.elementFromPoint(
                    (Math.max(box.left, 0) + Math.min(box.right, window.innerWidth)) / 2,
                    (Math.max(box.top, 0) + Math.min(box.bottom, window.innerHeight)) / 2,
                );

                return {
                    key: element.dataset.key,
                    marked: style.outlineStyle !== 'none' && parseFloat(style.outlineWidth) >= 2,
                    covered: ! front || ! (shown.contains(front) || front.contains(shown)),
                };
            });

            if (! focus) {
                continue;
            }

            reached.add(focus.key);

            if (! focus.marked || focus.covered) {
                problems.push(`${focus.key}: ${focus.marked ? 'coberto' : 'sem contorno'}`);
            }
        }

        expect(expected.filter((name) => ! reached.has(name)), 'o Tab não alcança').toEqual([]);
        expect(problems).toEqual([]);
    });
}

test.describe('sem JavaScript', () => {
    test.use({ javaScriptEnabled: false });

    test('todo o conteúdo aparece', async ({ page, browserName }) => {
        await page.goto('./', { waitUntil: 'networkidle' });
        await page.waitForTimeout(900);

        for (const text of ['Do rascunho ao ar', 'Pendente pagamento', 'A página é o formulário', 'Painel de quem administra', 'Fotografado no Actions', 'Limites conhecidos', 'Rodar']) {
            await expect(page.getByRole('heading', { name: text, exact: true })).toBeVisible();
        }

        await expect(page.getByRole('row')).toHaveCount(4);
        await expect(page.locator('.until')).toBeHidden();
        await expect(page.locator('.stage figure:visible')).toHaveCount(1);
        await page.locator('#birthday').check({ force: true });
        await expect(page.locator('.stage figure:visible')).toHaveAttribute('data-shot', 'birthday-classico');
        await expect(page.locator('.models:visible')).toHaveCSS('opacity', '1');
        await page.waitForTimeout(600);

        for (const element of await page.locator('h3, .mosaic li, .stamp').all()) {
            await expect(element).toHaveCSS('opacity', '1');
        }

        await page.screenshot({ path: `shots/page/${browserName}-sem-js.jpg`, quality: 70, fullPage: true });
    });
});

test.describe('movimento reduzido', () => {
    test.use({ contextOptions: { reducedMotion: 'reduce' } });

    test('nada anda', async ({ page }) => {
        await page.goto('./');
        expect(await moving(page)).toBe(0);
        await scrollThrough(page);
        await page.locator('.until .chip', { hasText: 'Completo' }).click();
        expect(await moving(page)).toBe(0);
        await expect(page.locator('#expirado h3')).toHaveCSS('opacity', '1');
    });
});

test('parada, a página não anima', async ({ page }) => {
    await page.goto('./');
    await scrollThrough(page);
    await page.waitForTimeout(5000);
    expect(await moving(page)).toBe(0);
});

for (const width of [375, 1440]) {
    test(`axe em ${width}`, async ({ page }) => {
        await page.setViewportSize({ width, height: 900 });
        await page.goto('./', { waitUntil: 'networkidle' });
        await scrollThrough(page);

        const { violations } = await new AxeBuilder({ page }).analyze();
        expect(violations.map(({ id, nodes }) => `${id}: ${nodes.map((node) => node.target.join(' ')).join(', ')}`)).toEqual([]);
    });
}

test('arquivos: links, licenças e nada de fora', async () => {
    const html = readFileSync(new URL('index.html', folder), 'utf8');
    const css = readFileSync(new URL('style.css', folder), 'utf8');
    const script = readFileSync(new URL('page.js', folder), 'utf8');
    const ids = new Set([...html.matchAll(/\sid="([^"]+)"/g)].map(([, id]) => id));

    for (const [, link] of html.matchAll(/(?:href|src|srcset)="([^"]+)"/g)) {
        if (link.startsWith('#')) {
            expect(ids, link).toContain(link.slice(1));
        } else if (! link.startsWith('https://github.com/edsuuu/retro-friends')) {
            expect(() => readFileSync(new URL(link, folder)), link).not.toThrow();
            expect(link).not.toMatch(/^(\/|https?:)/);
        }
    }

    expect(html).not.toMatch(/(src|srcset)="(https?:)?\/\//);
    expect(css).not.toMatch(/url\(['"]?(https?:)?\/\/|@import/);
    expect(html + css + script).not.toMatch(/\/Users\/|unkvoid|[\w.]+@[\w-]+\.\w+/);
    expect(readdirSync(new URL('fonts/', folder)).filter((name) => name.startsWith('OFL-'))).toHaveLength(3);
});
