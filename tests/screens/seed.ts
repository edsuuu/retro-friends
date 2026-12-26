import { readFileSync } from 'node:fs';

// Gravado pelo ScreensSeeder: a senha e o código de recuperação são sorteados a cada execução e os endereços do cliente
// são cifrados com a APP_KEY, então nenhum dos dois cabe no código.
export const seed: { password: string; recoveryCode: string; screens: Record<string, string>; emails: Record<string, string> } = JSON.parse(
    readFileSync(new URL('../../storage/app/private/screens.json', import.meta.url), 'utf8'),
);

export type Account = 'cliente' | 'administrador' | 'dois-fatores';

export const session = (account: Account): string => `.auth/${account}.json`;
