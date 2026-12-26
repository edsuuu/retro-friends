{{-- Toque de 44 px e letra de 14 px no painel: o Filament entrega controles de 32 a 40 px e o asterisco
     dos campos com 10,5 px. Campo com 16 px para o iPhone não dar zoom ao tocar. --}}
<style>
    .fi-btn,
    .fi-input,
    .fi-select-input,
    .fi-tabs-item,
    .fi-sidebar-item-btn,
    .fi-dropdown-list-item,
    .fi-pagination-item-btn,
    .fi-ta-actions .fi-link {
        min-height: 44px;
    }

    .fi-icon-btn,
    .fi-user-menu-trigger {
        min-width: 44px;
        min-height: 44px;
    }

    .fi-topbar .fi-user-menu-trigger {
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .fi-topbar a:has(> .fi-logo) {
        display: inline-flex;
        align-items: center;
        min-height: 44px;
    }

    .fi-input {
        font-size: 1rem;
    }

    .fi-fo-field-label-required-mark {
        font-size: 1em;
    }

    /* Janelas de detalhe: o CSS pronto do Filament não traz as classes do Tailwind, então elas usam estas. */
    .detail-table {
        width: 100%;
        border: 1px solid var(--gray-200);
        border-collapse: collapse;
        color: var(--gray-950);
        font-size: 0.875rem;
        line-height: 1.5;
    }

    .detail-table :is(th, td) {
        padding: 0.5rem 0.75rem;
        border-top: 1px solid var(--gray-200);
        text-align: start;
        vertical-align: top;
        overflow-wrap: anywhere;
    }

    .detail-table th {
        width: 32%;
        background: var(--gray-50);
        color: var(--gray-700);
        font-weight: 500;
        overflow-wrap: normal;
    }

    .detail-title {
        margin-bottom: 0.25rem;
        color: var(--gray-700);
        font-size: 0.875rem;
        font-weight: 600;
    }

    .detail-code {
        max-height: 32rem;
        overflow: auto;
        padding: 1rem;
        border-radius: 0.5rem;
        background: var(--gray-950);
        color: var(--gray-100);
        font-family: ui-monospace, 'SFMono-Regular', Menlo, monospace;
        font-size: 0.875rem;
        line-height: 1.6;
        white-space: pre-wrap;
        overflow-wrap: anywhere;
    }

    .detail-code:focus-visible {
        outline: 2px solid var(--primary-600);
        outline-offset: 2px;
    }

    .detail-message {
        align-self: flex-start;
        max-width: 85%;
        padding: 0.75rem 1rem;
        border: 1px solid var(--gray-200);
        border-radius: 0.5rem;
        background: var(--gray-50);
        color: var(--gray-950);
        font-size: 0.875rem;
        line-height: 1.5;
        overflow-wrap: anywhere;
    }

    .detail-message-team {
        align-self: flex-end;
        border-color: var(--primary-300);
        background: var(--primary-50);
    }

    .detail-message-author {
        margin-bottom: 0.25rem;
        color: var(--gray-600);
    }

    .detail-message-body {
        white-space: pre-line;
    }

    .dark :is(.detail-table, .detail-table th, .detail-table td, .detail-message) {
        border-color: var(--gray-700);
        color: var(--gray-100);
    }

    .dark .detail-table th,
    .dark .detail-message {
        background: var(--gray-800);
    }

    .dark .detail-title {
        color: var(--gray-200);
    }

    .dark .detail-message.detail-message-team {
        border-color: var(--primary-700);
        background: var(--primary-950);
    }

    .dark .detail-message-author {
        color: var(--gray-300);
    }
</style>
