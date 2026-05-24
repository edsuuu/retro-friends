import { test, expect } from '@playwright/test';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const __dirname = path.dirname(fileURLToPath(import.meta.url));
const fixturesDir = path.resolve(__dirname, '..', 'fixtures');

const PASSWORD = 'SenhaPlaywright123';

function uniqueEmail(prefix = 'pw') {
    return `${prefix}-${Date.now()}-${Math.random().toString(36).slice(2, 8)}@playwright.test`;
}

test('fluxo principal: cadastro e criacao de pagina com upload', async ({ page }) => {
    const email = uniqueEmail();
    const slug = `pw-couple-${Date.now()}-${Math.random().toString(36).slice(2, 6)}`;
    const title = 'Playwright Casal';

    await page.goto('/cadastro');
    await expect(page.getByRole('heading', { name: 'Criar conta' })).toBeVisible();

    await page.locator('#name').fill('Usuario Playwright');
    await page.locator('#email').fill(email);
    await page.locator('#password').fill(PASSWORD);
    await page.locator('#password_confirmation').fill(PASSWORD);
    await page.getByRole('button', { name: 'Criar conta' }).click();

    await page.waitForURL('**/painel');
    await expect(page.getByRole('heading', { name: /Bem-vindo/i })).toBeVisible();

    await page.goto('/paginas/criar');
    await page.locator('input[type="radio"][value="couple"]').check({ force: true });

    await page.locator('#title').fill(title);
    await page.locator('#people_names').fill('Ana, Gabriel');

    await page.locator('#main_date').evaluate((el, value) => {
        if (el._flatpickr) {
            el._flatpickr.setDate(value, true);
        } else {
            el.value = value;
        }

        el.dispatchEvent(new Event('input', { bubbles: true }));
        el.dispatchEvent(new Event('change', { bubbles: true }));
    }, '2024-06-15');

    await page.locator('#message').fill('Mensagem casal criada pelo Playwright para testes E2E.');
    await page.locator('#music_url').fill('https://open.spotify.com/track/playwright-couple');
    await page.locator('#slug').fill(slug);

    const backgroundUpload = page.waitForResponse(
        (response) => /\/livewire[^/]*\/upload-file/.test(response.url()) && response.request().method() === 'POST',
        { timeout: 30_000 }
    );
    await page.locator('#background_image').setInputFiles(path.join(fixturesDir, 'cover.png'));
    await backgroundUpload;

    const photosUpload = page.waitForResponse(
        (response) => /\/livewire[^/]*\/upload-file/.test(response.url()) && response.request().method() === 'POST',
        { timeout: 30_000 }
    );
    await page.locator('#photos').setInputFiles([
        path.join(fixturesDir, 'photo-1.png'),
        path.join(fixturesDir, 'photo-2.png'),
    ]);
    await photosUpload;

    await page.waitForLoadState('networkidle', { timeout: 10_000 }).catch(() => {});
    await page.getByRole('button', { name: /Continuar para preview/i }).click();

    await page.waitForURL('**/previa', { timeout: 30_000 });
    await expect(page.getByText(title).first()).toBeVisible({ timeout: 10_000 });
});
