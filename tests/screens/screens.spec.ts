import { AxeBuilder } from '@axe-core/playwright';
import { expect, test, type Page } from '@playwright/test';
import { execFileSync } from 'node:child_process';
import { seed, session, type Account } from './seed';

type Screen = { name: string; path: string; account?: Account; darkEverywhere?: boolean; status?: number };

const templates: Record<string, string[]> = {
    couple: ['classico', 'editorial', 'polaroid'],
    friendship: ['classico', 'mural', 'fita'],
    birthday: ['classico', 'confete', 'convite'],
    retrospective: ['classico', 'relatorio', 'capsula'],
};

const sizes = [
    { width: 320, height: 568 },
    { width: 375, height: 667 },
    { width: 768, height: 1024 },
    { width: 1024, height: 768 },
    { width: 1440, height: 900 },
    { width: 1920, height: 1080 },
];

const darkWidths = [375, 1440];

const screens: Screen[] = [
    { name: 'landing', path: '/' },
    { name: 'design-system', path: '/design-system', darkEverywhere: true },
    { name: 'entrar', path: '/entrar', darkEverywhere: true },
    { name: 'cadastro', path: '/cadastro', darkEverywhere: true },
    { name: 'esqueci-minha-senha', path: '/esqueci-minha-senha' },
    { name: 'conta-bloqueada', path: '/conta-bloqueada' },
    { name: 'codigo-dois-fatores', path: '/autenticacao-dois-fatores', account: 'dois-fatores', darkEverywhere: true },
    { name: 'erro-404', path: '/endereco-que-nao-existe', status: 404 },
    { name: 'modelos', path: '/modelos' },
    ...Object.entries(templates).flatMap(([type, names]) =>
        names.map((name): Screen => ({ name: `modelo-${type}-${name}`, path: `/modelos/${type}/${name}` })),
    ),
    { name: 'admin-conteudo', path: '/admin/conteudo-do-site', account: 'administrador' },
    { name: 'painel', path: '/painel', account: 'cliente' },
    { name: 'criar', path: '/paginas/criar', account: 'cliente' },
    { name: 'pagamentos', path: '/pagamentos', account: 'cliente' },
    { name: 'ajuda', path: '/ajuda', account: 'cliente' },
    { name: 'perfil', path: '/configuracoes/perfil', account: 'cliente' },
    { name: 'seguranca', path: '/configuracoes/seguranca', account: 'cliente' },
    { name: 'aparencia', path: '/configuracoes/aparencia', account: 'cliente' },
    ...Object.entries(seed.screens).map(([name, path]): Screen => ({
        name,
        path,
        account: name.startsWith('publica-') ? undefined : 'cliente',
    })),
];

// "soft": uma tela com três defeitos mostra os três na mesma execução.
const expectNone = (type: string, found: string[]): void => expect.soft(found, type).toEqual([]);

// Passa pela página inteira para carregar imagem preguiçosa e disparar o que depende da rolagem.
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

const sideScroll = (page: Page): Promise<string[]> =>
    page.evaluate(() => {
        const limit = document.documentElement.clientWidth;

        if (document.documentElement.scrollWidth <= limit) {
            return [];
        }

        const wide = [...document.body.querySelectorAll('*')]
            .filter((element) => element.getBoundingClientRect().right > limit + 1)
            .slice(0, 5)
            .map((element) => `${element.tagName.toLowerCase()}.${element.getAttribute('class') ?? ''}`);

        return [`${document.documentElement.scrollWidth} px em ${limit} px`, ...wide];
    });

// O target-size do axe cobra 24 px; a regra do projeto é 44 px, fora link no meio de um texto.
const smallTargets = (page: Page): Promise<string[]> =>
    page.evaluate(() =>
        [...document.querySelectorAll('a[href], button, input, select, textarea, summary, [role="button"]')]
            .filter((element) => element.checkVisibility({ opacityProperty: true, visibilityProperty: true }))
            // Miniatura de modelo: não recebe toque nem foco.
            .filter((element) => ! element.closest('[inert]'))
            .filter((element) => getComputedStyle(element).display !== 'inline')
            // Rádio e caixa dentro do cartão: quem recebe o toque é o cartão inteiro.
            .map((element) => ({ element, box: (element.closest('.choice, .type-card') ?? element).getBoundingClientRect() }))
            // 1x1 é o link que só aparece no foco.
            .filter(({ box }) => box.width > 1 && (box.width < 43.5 || box.height < 43.5))
            .map(({ element, box }) => {
                const label = element.getAttribute('aria-label') ?? element.getAttribute('title') ?? element.id;

                return `${Math.round(box.width)}x${Math.round(box.height)} ${label || element.textContent?.trim().replace(/\s+/g, ' ')}`;
            }),
    );

const smallTexts = (page: Page, scope = 'body'): Promise<string[]> =>
    page.evaluate((selector) => {
        const found = new Map<string, number>();

        for (const element of document.querySelectorAll(`${selector} *`)) {
            const hasText = [...element.childNodes].some((node) => node.nodeType === Node.TEXT_NODE && node.textContent?.trim());
            const size = parseFloat(getComputedStyle(element).fontSize);

            if (hasText && size < 14 && element.checkVisibility()) {
                found.set(`${size} px`, (found.get(`${size} px`) ?? 0) + 1);
            }
        }

        return [...found].map(([size, count]) => `${size}: ${count} textos`);
    }, scope);

// Animação que ainda anda. O tokens.css corta tudo para 0,01 ms com movimento reduzido.
const moving = (page: Page): Promise<string[]> =>
    page.evaluate(() =>
        document
            .getAnimations()
            .filter((animation) => animation.playState === 'running' && Number(animation.effect?.getComputedTiming().duration) > 1)
            .map((animation) => {
                const target = (animation.effect as KeyframeEffect).target;

                return `${target?.tagName.toLowerCase()}.${target?.getAttribute('class') ?? ''}`;
            }),
    );

// Percorre a tela só com Tab e devolve o que ele não alcançou, o que não mostrou o foco e o que ficou coberto.
const tabThrough = async (page: Page): Promise<{ unreached: string[]; unmarked: string[]; covered: string[] }> => {
    const controls = await page.evaluate(() => {
        const keys = new Map<Element, string>();
        const labels: Record<string, string> = {};
        const selector = 'a[href], button, input, select, textarea, summary, [contenteditable="plaintext-only"], [tabindex]';

        for (const element of document.querySelectorAll<HTMLElement>(selector)) {
            if (element.tabIndex < 0 || element.matches(':disabled, [type="hidden"]') || element.closest('[inert]') || ! element.checkVisibility({ visibilityProperty: true })) {
                continue;
            }

            // Num grupo de rádio o Tab para uma vez só; dentro dele andam as setas.
            const key = element.matches('[type="radio"]') ? `radio ${element.getAttribute('name')}` : `${keys.size}`;
            const label = element.getAttribute('aria-label') || element.textContent?.trim().replace(/\s+/g, ' ') || element.id;

            keys.set(element, key);
            labels[key] = `${element.tagName.toLowerCase()} ${label}`.slice(0, 80);
        }

        Object.assign(window, { tabKeys: keys });

        return labels;
    });

    const reached = new Set<string>();
    const unmarked: string[] = [];
    const covered: string[] = [];
    let previous = '';

    // O laço acaba quando o foco dá a volta. O limite é só uma trava: o campo de data tem até quatro paradas (dia, mês,
    // ano e calendário) e o Tab ainda para em ferramenta que só aparece no foco.
    for (let press = 0; press < Object.keys(controls).length * 3 + 20; press++) {
        await page.keyboard.press('Tab');

        const focus = await page.evaluate(async () => {
            // Dois quadros: a rolagem até o foco e a primeira pintura dele.
            await new Promise((resolve) => requestAnimationFrame(() => requestAnimationFrame(resolve)));

            const element = document.activeElement;

            if (! element || element === document.body) {
                return null;
            }

            // Quem mostra o foco do campo escondido é o cartão em volta.
            const shown = element.closest('.type-card, .field-drop') ?? element;
            const style = getComputedStyle(shown);
            const box = shown.getClientRects()[0] ?? shown.getBoundingClientRect();
            const top = Math.max(box.top, 0);
            const bottom = Math.min(box.bottom, window.innerHeight);
            const front = document.elementFromPoint((Math.max(box.left, 0) + Math.min(box.right, window.innerWidth)) / 2, (top + bottom) / 2);

            return {
                key: (window as unknown as { tabKeys: Map<Element, string> }).tabKeys.get(element) ?? '',
                name: `${element.tagName.toLowerCase()} ${element.getAttribute('aria-label') || element.textContent?.trim().replace(/\s+/g, ' ') || element.id}`.slice(0, 80),
                marked: style.outlineStyle !== 'none' && parseFloat(style.outlineWidth) >= 2 && ! /^transparent$|^rgba\(.+, 0\)$/.test(style.outlineColor),
                covered: bottom <= top || ! front || ! (shown.contains(front) || front.contains(shown)),
            };
        });

        if (! focus) {
            continue;
        }

        if (focus.key !== '' && focus.key === previous) {
            continue;
        }

        if (focus.key !== '' && reached.has(focus.key)) {
            break;
        }

        previous = focus.key;
        reached.add(focus.key);

        if (! focus.marked) {
            unmarked.push(focus.name);
        }

        if (focus.covered) {
            covered.push(focus.name);
        }
    }

    return { unreached: Object.keys(controls).filter((key) => ! reached.has(key)).map((key) => `${controls[key]} (parou em ${controls[previous] ?? previous})`), unmarked, covered };
};

for (const screen of screens) {
    for (const { width, height } of sizes) {
        for (const theme of ['light', 'dark']) {
            const dark = theme === 'dark';

            if (dark && ! screen.darkEverywhere && ! darkWidths.includes(width)) {
                continue;
            }

            test.describe(() => {
                test.use({
                    viewport: { width, height },
                    storageState: screen.account ? session(screen.account) : undefined,
                });

                test(`${screen.name} ${width}${dark ? ' escuro' : ''}`, async ({ page, browserName }) => {
                    test.skip(dark && ! screen.darkEverywhere && browserName !== 'chromium', 'tema escuro só no chromium');

                    const errors: string[] = [];
                    page.on('pageerror', (error) => errors.push(error.message));
                    page.on('console', (message) => {
                        // O navegador anota o próprio 404 da tela de erro, que é o esperado.
                        const expected = screen.status !== undefined && message.location().url.endsWith(screen.path);

                        if (message.type() === 'error' && ! expected) {
                            errors.push(`${message.text()} ${message.location().url}`);
                        }
                    });

                    await page.addInitScript((value) => localStorage.setItem('theme', value), theme);

                    const response = await page.goto(screen.path);
                    expect(response?.status()).toBe(screen.status ?? 200);

                    // Sessão perdida manda para a entrada com 200: a foto sairia da tela errada.
                    if (screen.account) {
                        await expect(page).not.toHaveURL(/\/(entrar|usuario\/confirmar-senha)$/);
                    }

                    await settle(page);

                    await page.screenshot({
                        path: `shots/${browserName}/${width}/${screen.name}${dark ? '-escuro' : ''}.jpg`,
                        quality: 80,
                        fullPage: true,
                        animations: 'disabled',
                    });

                    expectNone('rolagem lateral', await sideScroll(page));
                    expectNone('console', errors);
                    expectNone('menor que 44 px', await smallTargets(page));
                    expectNone('texto menor que 14 px', await smallTexts(page));

                    if (browserName !== 'chromium') {
                        return;
                    }

                    // Com imagem de fundo o axe não calcula o contraste; o grão do papel sai só para a medição.
                    await page.addStyleTag({ content: 'body, .album-sheet { background-image: none !important; }' });

                    const { violations } = await new AxeBuilder({ page })
                        .options({ runOnly: ['color-contrast', 'target-size'] })
                        .analyze();

                    for (const violation of violations) {
                        expectNone(violation.id, violation.nodes.map((node) => `${node.target.join(' ')}: ${node.any[0]?.message ?? ''}`));
                    }
                });
            });
        }
    }
}

for (const { width, height } of [sizes[0], sizes[4]]) {
    test.describe(() => {
        test.use({ viewport: { width, height } });

        for (const { name, path, field } of [
            { name: 'entrar', path: '/entrar', field: '#email' },
            { name: 'cadastro', path: '/cadastro', field: '#name' },
        ]) {
            test(`${name} ${width} foco no primeiro campo`, async ({ page, browserName }) => {
                await page.goto(path);
                await settle(page);

                const input = page.locator(field);

                for (let press = 0; press < 10 && ! (await input.evaluate((element) => element === document.activeElement)); press++) {
                    await page.keyboard.press('Tab');
                }

                await expect(input).toBeFocused();
                await expect(input).toHaveCSS('outline-style', 'solid');
                await page.screenshot({ path: `shots/${browserName}/${width}/${name}-foco.jpg`, quality: 80, animations: 'disabled' });
            });
        }

        test(`galeria ${width} abre a foto, troca pelas setas e fecha no Esc`, async ({ page, browserName }) => {
            await page.goto('/modelos/couple/polaroid');
            await settle(page);

            const button = page.getByRole('button', { name: 'Ampliar foto 1:' });
            const dialog = page.getByRole('dialog', { name: 'Fotos' });

            await button.focus();
            await page.keyboard.press('Enter');
            await expect(dialog).toBeVisible();
            await expect(dialog.getByText('1 de 8')).toBeVisible();

            await page.keyboard.press('ArrowRight');
            await expect(dialog.getByText('2 de 8')).toBeVisible();
            await page.keyboard.press('ArrowLeft');
            await page.keyboard.press('ArrowLeft');
            await expect(dialog.getByText('8 de 8')).toBeVisible();
            await page.screenshot({ path: `shots/${browserName}/${width}/galeria.jpg`, quality: 80, animations: 'disabled' });

            await page.keyboard.press('Escape');
            await expect(dialog).toBeHidden();
            await expect(button).toBeFocused();
        });

        test(`janela ${width} abre, fecha no Esc e devolve o foco`, async ({ page, browserName }) => {
            await page.goto('/design-system');
            await settle(page);

            const button = page.getByRole('button', { name: 'Excluir página', exact: true }).last();
            const dialog = page.getByRole('dialog', { name: 'Excluir esta página?' });

            await button.focus();
            await page.keyboard.press('Enter');
            await expect(dialog).toBeVisible();
            await page.screenshot({ path: `shots/${browserName}/${width}/janela.jpg`, quality: 80, animations: 'disabled' });

            await page.keyboard.press('Escape');
            await expect(dialog).toBeHidden();
            await expect(button).toBeFocused();
        });
    });
}

for (const { width, height } of [sizes[1], sizes[4]]) {
    for (const { name, path, account } of screens.filter(({ name }) => name === 'landing' || name.startsWith('editor-'))) {
        test.describe(() => {
            test.use({ viewport: { width, height }, storageState: account ? session(account) : undefined });

            test(`${name} ${width} só com o teclado`, async ({ page }) => {
                await page.goto(path);
                await settle(page);

                const saves: string[] = [];
                page.on('request', (request) => {
                    if (request.method() === 'POST') {
                        saves.push(request.postData()?.slice(0, 300) ?? request.url());
                    }
                });

                const { unreached, unmarked, covered } = await tabThrough(page);

                expectNone('o Tab não alcança', unreached);
                expectNone('foco sem contorno', unmarked);
                expectNone('foco coberto por outra coisa', covered);
                expectNone('passar pelo campo grava sem ninguém escrever', saves);
            });
        });
    }

    test.describe(() => {
        test.use({ viewport: { width, height }, contextOptions: { reducedMotion: 'reduce' } });

        for (const { name, path } of [
            { name: 'landing', path: '/' },
            { name: 'entrar', path: '/entrar' },
            { name: 'publica-couple', path: seed.screens['publica-couple'] },
        ]) {
            test(`${name} ${width} sem movimento`, async ({ page, browserName }) => {
                await page.goto(path);
                expectNone('anima ao abrir', await moving(page));
                await settle(page);
                expectNone('anima ao rolar', await moving(page));
                await expect(page.locator('[data-parallax]')).toHaveCount(0);
                await expect(page.getByRole('heading', { level: 1 })).toBeVisible();
                await page.screenshot({ path: `shots/${browserName}/${width}/${name}-sem-movimento.jpg`, quality: 80, fullPage: true });
            });
        }

        test(`galeria ${width} troca a foto sem movimento`, async ({ page }) => {
            await page.goto('/modelos/couple/polaroid');
            await settle(page);
            await page.getByRole('button', { name: 'Ampliar foto 1:' }).click();
            expectNone('anima ao abrir a janela', await moving(page));
            await page.keyboard.press('ArrowRight');
            expectNone('anima ao trocar a foto', await moving(page));
            await expect(page.getByRole('dialog', { name: 'Fotos' }).getByText('2 de 8')).toBeVisible();
        });
    });
}

for (const touch of [true, false]) {
    test.describe(() => {
        test.use({ viewport: { width: 375, height: 812 }, hasTouch: touch, ...(touch ? { isMobile: true } : {}) });

        test(`botão em cima da foto ${touch ? 'visível no toque' : 'escondido até o foco, com mouse'}`, async ({ page, browserName }) => {
            test.skip(browserName !== 'chromium', 'só o chromium imita aparelho sem mouse');

            await page.goto('/design-system');
            await settle(page);

            const button = page.locator('.photo-slot .photo-action').last();

            await expect(button).toHaveCSS('opacity', touch ? '1' : '0');
            await button.focus();
            await expect(button).toHaveCSS('opacity', '1');
        });
    });
}

// Contraste, letra e rolagem do que não é tela inteira: janela do painel e e-mail.
const expectReadable = async (page: Page, browserName: string, scope: string): Promise<void> => {
    expectNone('rolagem lateral', await sideScroll(page));
    expectNone('texto menor que 14 px', await smallTexts(page, scope));

    if (browserName !== 'chromium') {
        return;
    }

    const { violations } = await new AxeBuilder({ page }).include(scope).options({ runOnly: ['color-contrast'] }).analyze();

    for (const violation of violations) {
        expectNone(violation.id, violation.nodes.map((node) => `${node.target.join(' ')}: ${node.any[0]?.message ?? ''}`));
    }
};

const details = [
    { name: 'conversa', path: '/admin/tickets', button: 'Conversa', text: 'Como eu troco a foto da capa?' },
    { name: 'webhook', path: '/admin/payment-webhook-logs', button: 'Ver payload', text: 'evento_de_exemplo' },
    { name: 'acesso', path: '/admin/user-ip-logs', button: 'Detalhes', text: 'Recife' },
    { name: 'acesso-negado', path: '/admin/unauthorized-access-logs', button: 'Detalhes', text: 'ordem' },
];

for (const { width, height } of [sizes[1], sizes[2], sizes[4]]) {
    for (const theme of ['light', 'dark'] as const) {
        const suffix = theme === 'dark' ? '-escuro' : '';

        test.describe(() => {
            test.use({ viewport: { width, height }, storageState: session('administrador'), colorScheme: theme });

            for (const { name, path, button, text } of details) {
                test(`painel ${name} ${width}${suffix}`, async ({ page, browserName }) => {
                    test.skip(theme === 'dark' && browserName !== 'chromium', 'tema escuro só no chromium');

                    await page.addInitScript((value) => localStorage.setItem('theme', value), theme);
                    await page.goto(path, { waitUntil: 'networkidle' });
                    // O registro semeado: a entrada dos próprios testes também anota acessos.
                    const row = name.startsWith('acesso') ? page.getByRole('row').filter({ hasText: '203.0.113.7' }) : page.getByRole('row');
                    await row.getByRole('button', { name: button }).first().click();

                    const dialog = page.locator('.fi-modal-window:visible');
                    await expect(dialog.getByText(text).first()).toBeVisible();
                    await page.waitForLoadState('networkidle');
                    // Conteúdo comprido abre pelo começo, não rolado até o botão de fechar.
                    await expect(dialog.getByRole('heading').first()).toBeInViewport();
                    await page.screenshot({ path: `shots/${browserName}/${width}/admin-janela-${name}${suffix}.jpg`, quality: 80, animations: 'disabled' });
                    await expectReadable(page, browserName, '.fi-modal-window');
                });
            }
        });
    }

    test.describe(() => {
        test.use({ viewport: { width, height } });

        for (const [name, html] of Object.entries(seed.emails)) {
            test(`e-mail ${name} ${width}`, async ({ page, browserName }) => {
                await page.setContent(html);
                await page.screenshot({ path: `shots/${browserName}/${width}/email-${name}.jpg`, quality: 80, fullPage: true });
                await expectReadable(page, browserName, 'body');
            });
        }
    });
}

// Conta do administrador: a página criada aqui não aparece no painel fotografado do cliente.
test.describe(() => {
    test.use({ viewport: { width: 375, height: 667 }, storageState: session('administrador') });

    test('roteiro 375: cria a página, passa pelas cinco etapas e volta da prévia', async ({ page, browserName }) => {
        const shot = (name: string) => page.screenshot({ path: `shots/${browserName}/375/roteiro-${name}.jpg`, quality: 80, animations: 'disabled' });
        const next = page.getByRole('button', { name: 'Continuar', exact: true });
        const heading = (name: string) => page.getByRole('heading', { level: 1, name, exact: true });

        await page.goto('/paginas/criar');
        await page.getByText('Amizade', { exact: true }).click();
        await page.getByLabel('Título da página').fill('Roteiro no celular');
        await page.getByRole('button', { name: 'Criar rascunho' }).click();

        await expect(page).toHaveURL(/\/modelo$/);
        await expect(heading('Modelo')).toBeVisible();
        await next.click();

        await expect(heading('Capa')).toBeVisible();
        await page.getByLabel('Mensagem').fill('Escrito no celular.');
        await next.click();

        await expect(heading('Fotos')).toBeVisible();
        await next.click();

        await expect(heading('Momentos')).toBeVisible();
        await page.getByLabel('Data principal').fill('2016-03-20');
        await next.click();

        await expect(heading('Publicar')).toBeVisible();
        await expect(page.locator('.editor-page')).toBeHidden();
        await page.getByRole('button', { name: 'Ver página' }).click();
        await expect(page.locator('.editor-page')).toBeVisible();
        await expect(page.locator('.editor-form')).toBeHidden();
        await expect(page.locator('.editor-page').getByText('Escrito no celular.').first()).toBeAttached();
        expect(await sideScroll(page)).toEqual([]);
        await shot('ver-pagina');

        await page.getByRole('button', { name: 'Voltar a editar' }).click();
        await expect(heading('Publicar')).toBeVisible();
        await expect(page.locator('.editor-page')).toBeHidden();

        await page.getByRole('button', { name: 'Voltar', exact: true }).click();
        await expect(heading('Momentos')).toBeVisible();
        await expect(page.getByLabel('Data principal')).toHaveValue('2016-03-20');
    });
});

// Para antes de confirmar: sem o código certo a proteção não liga, e a próxima visita à tela descarta a chave.
test.describe(() => {
    test.use({ viewport: { width: 320, height: 568 }, storageState: session('administrador') });

    test('dois fatores 320: a janela de ligar chega ao código', async ({ page, browserName }) => {
        await page.goto('/configuracoes/seguranca', { waitUntil: 'networkidle' });
        await page.getByRole('button', { name: 'Ativar 2FA' }).click();

        const dialog = page.getByRole('dialog').filter({ hasText: 'Ligar a autenticação de dois fatores' });
        await expect(dialog.locator('svg').first()).toBeVisible();
        await dialog.getByRole('button', { name: 'Continuar', exact: true }).click();

        const digit = page.getByLabel('Número 1 de 6');
        await expect(digit).toBeVisible();
        expect((await digit.boundingBox())?.height).toBeGreaterThanOrEqual(44);
        expect(await sideScroll(page)).toEqual([]);
        await page.screenshot({ path: `shots/${browserName}/320/ligar-dois-fatores.jpg`, quality: 80, animations: 'disabled' });
    });
});

// Usa as fotos do rascunho semeado: em APP_ENV=testing o Livewire troca o disco do envio por um que só existe no Pest.
// Escolhe a foto que já estava no lugar e volta o recorte ao centro, para não mudar as fotos dos outros navegadores.
test.describe(() => {
    test.use({ viewport: { width: 375, height: 667 }, storageState: session('cliente') });

    test('fotos 375: escolhe a foto do lugar, recorta e desiste de remover', async ({ page, browserName }) => {
        const shot = (name: string) => page.screenshot({ path: `shots/${browserName}/375/roteiro-${name}.jpg`, quality: 80, animations: 'disabled' });
        const slot = page.getByRole('button', { name: 'Escolher a foto do lugar 1' });
        const picker = page.getByRole('dialog', { name: 'Escolher a foto deste lugar' });

        await page.goto(seed.screens['editor-fotos']);
        await slot.click();
        await expect(picker).toBeVisible();
        await picker.getByRole('button', { name: 'Usar a foto 1' }).click();
        await expect(picker).toBeHidden();

        await slot.click();
        await expect(picker.getByRole('button', { name: 'Usar a foto 1' })).toHaveAttribute('aria-pressed', 'true');

        for (const name of ['Alto, no centro', 'Centro']) {
            const crop = picker.getByRole('button', { name, exact: true });
            await crop.click();
            await expect(crop).toHaveAttribute('aria-pressed', 'true');
        }

        await shot('escolher-foto');
        await page.keyboard.press('Escape');
        await expect(picker).toBeHidden();

        await page.getByRole('button', { name: 'Remover a foto 1' }).click();
        const confirm = page.getByRole('dialog', { name: 'Remover esta foto?' });
        await expect(confirm).toBeVisible();
        await shot('remover-foto');
        await confirm.getByRole('button', { name: 'Cancelar' }).click();
        await expect(confirm).toBeHidden();
        await expect(page.getByRole('img', { name: 'Foto 1', exact: true })).toBeVisible();
    });
});

// O primeiro envio é recusado antes de chegar ao gateway; o teste não dá o segundo, que cobraria.
test.describe(() => {
    test.use({ storageState: session('cliente') });

    test('checkout: preço que muda com a tela aberta pede confirmação', async ({ page, browserName }) => {
        test.skip(browserName !== 'chromium', 'os navegadores dividem o mesmo plano');

        const setPrice = (cents: number) => execFileSync('php', [
            '../../artisan', 'tinker', `--execute=App\\Models\\Plan::query()->where('name', 'Preço alterado')->update(['price_cents' => ${cents}]);`,
        ]);

        for (const { width, height } of [sizes[1], sizes[2], sizes[4]]) {
            await page.setViewportSize({ width, height });
            setPrice(2490);
            await page.goto(seed.screens['checkout-preco-alterado']);
            await settle(page);
            setPrice(3490);
            await page.getByRole('button', { name: 'Ir para o pagamento' }).click();

            await expect(page.getByRole('alert').filter({ hasText: 'mudou de R$ 24,90 para R$ 34,90' })).toBeInViewport();
            await expect(page.getByRole('button', { name: 'Confirmar e pagar R$ 34,90' })).toBeEnabled();
            await page.screenshot({ path: `shots/${browserName}/${width}/checkout-preco-alterado-aviso.jpg`, quality: 80, fullPage: true, animations: 'disabled' });
            await expectReadable(page, browserName, 'main');
        }
    });
});

for (const { width, height } of [sizes[1], sizes[2], sizes[4]]) {
    test.describe(() => {
        test.use({ viewport: { width, height }, storageState: session('administrador') });

        test(`painel planos ${width}: mostra o que está fora de venda`, async ({ page, browserName }) => {
            await page.goto('/admin/plans', { waitUntil: 'networkidle' });
            await expect(page.getByText('Fora de venda')).toHaveCount(1);
            await expect(page.getByText('Fora de venda')).toBeInViewport({ ratio: 1 });
            await page.screenshot({ path: `shots/${browserName}/${width}/admin-planos.jpg`, quality: 80, fullPage: true, animations: 'disabled' });
            expectNone('rolagem lateral', await sideScroll(page));
        });
    });
}
