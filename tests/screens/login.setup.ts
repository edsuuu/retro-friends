import { expect, test, type Page } from '@playwright/test';
import { seed, session, type Account } from './seed';

const login = async (page: Page, account: Account): Promise<void> => {
    await page.waitForLoadState('networkidle');
    await page.locator('#email').fill(`${account}@example.com`);
    await page.locator('#password').fill(seed.password);
    await page.getByRole('button', { name: 'Entrar', exact: true }).click();
};

// O administrador começa pelo endereço do painel dele e tem que voltar para lá depois da entrada do site.
for (const { account, start, target } of [
    { account: 'cliente', start: '/entrar', target: /\/painel$/ },
    { account: 'administrador', start: '/admin', target: /\/admin$/ },
] as const) {
    test(`entrar como ${account}`, async ({ page }) => {
        await page.goto(start);
        await expect(page).toHaveURL(/\/entrar$/);
        await login(page, account);
        await expect(page).toHaveURL(target);
        // O painel do administrador ainda pede os cartões; sair antes disso deixa a resposta atrasada regravar a sessão.
        await page.waitForLoadState('networkidle');

        // A tela de segurança pede a senha de novo; confirmada aqui, vale para as fotos.
        await page.goto('/configuracoes/seguranca', { waitUntil: 'networkidle' });
        await page.locator('#password').fill(seed.password);
        await page.getByRole('button', { name: 'Confirmar', exact: true }).click();
        await expect(page).toHaveURL(/\/configuracoes\/seguranca$/);

        await page.context().storageState({ path: session(account) });
    });
}

// A sessão parada no código serve para as fotos da tela; a segunda entrada vai até o painel.
test('entrar com dois fatores pede o código', async ({ page, browser }) => {
    await page.goto('/entrar');
    await login(page, 'dois-fatores');
    await expect(page).toHaveURL(/\/autenticacao-dois-fatores$/);
    await page.context().storageState({ path: session('dois-fatores') });

    const other = await browser.newPage();
    await other.goto('/entrar');
    await login(other, 'dois-fatores');
    await expect(other).toHaveURL(/\/autenticacao-dois-fatores$/);
    await other.waitForLoadState('networkidle');
    await other.getByRole('button', { name: 'Usar um código de recuperação' }).click();
    await other.locator('#recovery_code').fill('codigo-errado');
    await other.getByRole('button', { name: 'Continuar', exact: true }).click();
    await expect(other.getByText('Código de recuperação inválido.')).toBeVisible();
    await other.locator('#recovery_code').fill(seed.recoveryCode);
    await other.getByRole('button', { name: 'Continuar', exact: true }).click();
    await expect(other).toHaveURL(/\/painel$/);
    await other.close();
});
