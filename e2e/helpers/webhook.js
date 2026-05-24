/**
 * Helpers HTTP-only para o endpoint /webhooks/abacatepay.
 *
 * Não toca o banco de dados — só monta os payloads e dispara POSTs como um
 * provider externo faria. O segredo lido aqui é o mesmo que está no `.env`
 * de desenvolvimento (`ABACATEPAY_WEBHOOK_SECRET`); pode ser sobrescrito via
 * variável de ambiente `E2E_WEBHOOK_SECRET` na hora de rodar a suíte.
 */

const WEBHOOK_SECRET =
    process.env.E2E_WEBHOOK_SECRET ?? 'retro-friends-local-webhook-secret';

export async function fireWebhook(request, baseURL, payload, { withSecret = true } = {}) {
    const url = withSecret
        ? `${baseURL}/webhooks/abacatepay?webhookSecret=${encodeURIComponent(WEBHOOK_SECRET)}`
        : `${baseURL}/webhooks/abacatepay`;

    return request.post(url, {
        headers: {
            'Content-Type': 'application/json',
            Accept: 'application/json',
        },
        data: payload,
    });
}

export function approvedPayload(externalId, channel = 'checkout') {
    return {
        id: `evt_paid_${externalId}`,
        event: `${channel}.completed`,
        data: {
            [channel]: {
                id: externalId,
                status: 'PAID',
                methods: [channel === 'checkout' ? 'CARD' : 'PIX'],
            },
        },
    };
}

export function refundedPayload(externalId, channel = 'checkout') {
    return {
        id: `evt_refunded_${externalId}`,
        event: `${channel}.refunded`,
        data: {
            [channel]: { id: externalId, status: 'REFUNDED' },
        },
    };
}

export function disputedPayload(externalId, channel = 'transparent') {
    return {
        id: `evt_disputed_${externalId}`,
        event: `${channel}.disputed`,
        data: {
            [channel]: { id: externalId, status: 'DISPUTED' },
        },
    };
}
