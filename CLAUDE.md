# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Commands

```bash
# Initial setup
composer setup          # install deps, generate .env, build assets

# Development
composer dev            # starts Laravel server, queue worker, Pail log viewer, and Vite HMR concurrently

# Testing
php artisan test        # run full Pest suite
php artisan test --filter=SomeTestName  # run a single test

# Code quality
composer lint           # fix code style (Pint) and apply Rector refactors
composer lint:check     # check without auto-fixing
composer phpstan        # static analysis (Larastan, level 9)
composer check          # lint + phpstan + test (full CI pipeline)
```

## Architecture Overview

This is a Laravel 13 SaaS platform ("Retro Friends") where users create personalized couple sites. The core domain is: **User → CoupleSite → Plan → Payment**.

### Service Layer

Business logic lives in `app/Services/`. Services are bound through `AppServiceProvider` via interfaces:

- `GatewayClientInterface` → `AbacatePayClient` — creates payment checkouts
- `WebhookGatewayInterface` → `AbacatePayWebhookHandler` — processes incoming webhook events

Key services:
- `PaymentService` — creates payments, calls the gateway client
- `PaymentWebhookService` — idempotent webhook processing (deduplicates by `event_id`), updates payment status, triggers site activation/expiration
- `CoupleSitePublicationService` — activates a couple site after successful payment
- `CoupleSiteExpirationService` — expires sites when payment is refunded/cancelled

### Payment Flow (AbacatePay)

1. `PaymentService::createPayment(CreatePaymentData)` → `AbacatePayClient::createCheckout()` → returns `PaymentResponseData` with checkout URL and PIX code
2. Webhook arrives at `POST /webhooks/abacatepay` (protected by `ValidateAbacatePayWebhook` middleware — validates both query-param secret and HMAC-SHA256 signature)
3. `PaymentWebhookService` checks idempotency, resolves status via `AbacatePayWebhookHandler`, and dispatches site activation or expiration

To add a new payment gateway: implement `GatewayClientInterface` and `WebhookGatewayInterface`, then rebind in `AppServiceProvider`.

### Contracts e DTOs

Interfaces e DTOs moram junto do serviço que os usa — `app/Services/<Domínio>/Contracts/` e
`app/Services/<Domínio>/DTO/` — não numa pasta global em `app/`.

`app/Services/Payments/Contracts/`: `GatewayClientInterface`, `WebhookGatewayInterface`.

`app/Services/<Domínio>/DTO/`:
- `CreatePaymentData`, `PaymentResponseData`
- `CreateCoupleSiteData`, `UpdateCoupleSiteData`

Always prefer DTOs over raw arrays when passing data between service boundaries.

### Enums

Extensive use of PHP 8.4 backed enums in `app/Enums/`:
- `PaymentStatus` — Pending, Approved, Refused, Expired, Refunded, Cancelled
- `CoupleSiteStatus` — Draft, PendingPayment, Active, Expired
- `PlanType` — Essential, Premium, Legacy
- `PaymentGateway` — AbacatePay

### Models

- `User` — implements `FilamentUser` and `Auditable`; roles managed by Spatie Permission (only "Administrador" can access admin panel)
- `CoupleSite` — central entity; has `status`, `plan_id`, `theme_id`, `slug`, publish/expire timestamps
- `Plan` — has `type` (PlanType enum), `price_cents`, `duration_days`, `photo_limit`, `features` (JSON)
- `Payment` — stores `external_payment_id`, `checkout_url`, PIX code, `PaymentStatus`
- `PaymentWebhookLog` — audit trail for every webhook event received

All models use Owen IT Auditing for change tracking.

### Frontend

- **Livewire 4** + **Flux UI** for interactive components
- **Tailwind CSS 4** for styling
- **Vite** for asset bundling

Livewire components live in `app/Livewire/`.

### Admin Panel

Filament 5.6 at `/admin`, restricted to users with "Administrador" role. Resources in `app/Filament/Resources/`:
- `UserResource`, `CoupleSiteResource`, `PaymentResource`, `PlanResource`, `ThemeResource`, `PaymentWebhookLogResource`

### Testing

Tests use Pest 4 with SQLite in-memory database, sync queue, and array cache (see `phpunit.xml`). Feature tests are organized under `tests/Feature/RetroFriends/` for the core domain (payments, webhooks, public/client pages, Filament access).

### Localization

Default locale is `pt_BR`. Use Laravel's translation helpers (`__()`, `trans()`) for all user-facing strings.

### Key Environment Variables

```
ABACATEPAY_API_KEY=
ABACATEPAY_WEBHOOK_SECRET=
ABACATEPAY_WEBHOOK_PUBLIC_KEY=
GOOGLE_CLIENT_ID=
GOOGLE_CLIENT_SECRET=
```
