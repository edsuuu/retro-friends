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
</style>
