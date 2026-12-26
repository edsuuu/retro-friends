import { expect, test } from '@playwright/test';
import { seed, session, type Account } from './seed';

for (const account of ['cliente', 'administrador'] satisfies Account[]) {
    test(`entrar como ${account}`, async ({ page }) => {
        await page.goto('/entrar', { waitUntil: 'networkidle' });
        await page.locator('#email').fill(`${account}@example.com`);
        await page.locator('#password').fill(seed.password);
        await page.getByRole('button', { name: 'Entrar', exact: true }).click();
        await expect(page).toHaveURL(/\/painel$/);

        // A tela de segurança pede a senha de novo; confirmada aqui, vale para as fotos.
        await page.goto('/configuracoes/seguranca', { waitUntil: 'networkidle' });
        await page.locator('#password').fill(seed.password);
        await page.getByRole('button', { name: 'Confirmar', exact: true }).click();
        await expect(page).toHaveURL(/\/configuracoes\/seguranca$/);

        await page.context().storageState({ path: session(account) });
    });
}
