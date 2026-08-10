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

This is a Laravel 13 SaaS platform ("Eternize") where users create personalized memory pages. The core domain is: **User → CoupleSite → Plan → Payment**.

A page has a `CoupleSiteType` (couple, friendship, retrospective, birthday). The type is the single source of the page's identity: it selects the public Blade template **and** supplies all the per-theme copy (section titles, timeline items, fallback image). Never hardcode theme copy in a Blade view — add it to `CoupleSiteType` and read it from there.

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

### DTOs and Contracts

DTOs and interfaces live **next to the service that owns them**, never in a global `app/DTOs` or `app/Contracts` folder:
- `app/Services/Payments/DTOs/` — `CreatePaymentData`, `PaymentResponseData`
- `app/Services/Payments/Contracts/` — `GatewayClientInterface`, `WebhookGatewayInterface`
- `app/Services/CoupleSites/DTOs/` — `CreateCoupleSiteData`, `UpdateCoupleSiteData`

Always prefer DTOs over raw arrays when passing data between service boundaries.

### Enums

Extensive use of PHP 8.4 backed enums in `app/Enums/`:
- `PaymentStatus` — Pending, Approved, Refused, Expired, Refunded, Cancelled
- `CoupleSiteStatus` — Draft, PendingPayment, Active, Expired
- `CoupleSiteType` — Couple, Friendship, Retrospective, Birthday (also carries all per-theme copy)
- `PaymentGateway` — AbacatePay

### Models

- `User` — implements `FilamentUser` and `Auditable`; roles managed by Spatie Permission (only "Administrador" can access admin panel)
- `CoupleSite` — central entity; has `type`, `status`, `plan_id`, `slug`, publish/expire timestamps. The public URL is always derived from `slug` via `publicLink()`
- `Plan` — has `price_cents`, `duration_days`, `photo_limit`, `features` (JSON), plus AbacatePay sync state (`external_product_id`, `sync_status`). Only a plan where `isSynced()` is true can be paid
- `Payment` — stores `external_payment_id`, `checkout_url`, PIX code, `PaymentStatus`
- `PaymentWebhookLog` — audit trail for every webhook event received
- `AuditLog` — **all security records live here** (`audit_logs`). One table, three behaviours discriminated by the `event` column (`AuditLogEvent`). Do not confuse it with `audits` (Owen IT), which records *model changes*; `audit_logs` records *request/security events*
- `File` — **every uploaded file lives here** (polymorphic `fileable`). A `collection` column separates uses (`gallery`, `background`). `CoupleSite::photos()` / `coverPhoto()` / `backgroundImage()` are just filtered relations over it. There is no separate photos table

### audit_logs: one table, three access patterns

`blocked_ips`, `unauthorized_access_logs` and `user_ip_logs` were merged into `audit_logs`. They are **not** all append-only, so the `unique_key` column carries the constraints that used to be separate table indexes:

| `event` | `unique_key` | Behaviour |
|---|---|---|
| `ip_blocked` | `ip_blocked:<ip>` | State — one active block per IP, read on every request by `BlockUnauthorizedAccess` |
| `user_ip_seen` | `user_ip_seen:<user>:<ip>` | Upsert — one row per user/IP, `login_count` incremented |
| `unauthorized_access` | `NULL` | Append-only — one row per denied request (MySQL allows many NULLs in a UNIQUE index) |

Always set `unique_key` via `AuditLogEvent::uniqueKey()` — writing it by hand breaks the guarantees. Use the `event()` and `activeBlock()` scopes rather than raw wheres.

### Files and storage

All uploads go through `FileService::upload()`, which stores privately on the configured disk and records a `File` row. `File::url()` returns a signed temporary URL, falling back to a plain URL on disks that do not support signing.

The `s3` disk is configured with `'throw' => true` on purpose: without it, a failed upload silently returns `false` and the real cause is lost. Local development points the disk at MinIO (`AWS_ENDPOINT`) — if it is down, uploads throw and are logged with the underlying Flysystem error.

### Plan sync with AbacatePay

Plans are synced to AbacatePay **explicitly** from the Filament panel — on create, on edit (when name/price changed), and via the "Re-sincronizar" action. There is deliberately **no model observer**: sync is a network call and must stay visible at the point where a plan is saved. Freshly seeded plans start unsynced, so sync them in `/admin` before testing checkout.

All models use Owen IT Auditing for change tracking.

### Frontend

- **Livewire 4** + **Flux UI** for interactive components
- **Tailwind CSS 4** for styling
- **Vite** for asset bundling

Livewire components live in `app/Livewire/`.

### Admin Panel

Filament 5.6 at `/admin`, restricted to users with "Administrador" role. Resources in `app/Filament/Resources/`:
- `UserResource`, `CoupleSiteResource`, `PaymentResource`, `PlanResource`, `PaymentWebhookLogResource`, plus security resources (`Accesses`, `BlockedIps`, `UnauthorizedAccessLogs`, `UserIpLogs`)

### Testing

Tests use Pest 4 with SQLite in-memory database, sync queue, and array cache (see `phpunit.xml`). Feature tests are organized under `tests/Feature/Eternize/` for the core domain (payments, webhooks, public/client pages, Filament access).

### Conventions

- No `@php` blocks in Blade. Labels, formatting and derived values come ready from the component/model; the view only displays
- Conditional classes use `@class([...])`, never a ternary inside `class=""`
- Tailwind classes never come from PHP — the backend returns state, the view maps state to classes
- Livewire method order: `mount()` → public actions → private helpers → `render()` last
- Logging always uses a channel and a fixed, descriptive message: `Log::channel('daily')->error('[ERRO] ...', ['exception' => $e, ...])`. Never pass `$e->getMessage()` as the message text

### Localization

Default locale is `pt_BR`. Use Laravel's translation helpers (`__()`, `trans()`) for all user-facing strings.

### Key Environment Variables

```
ABACATEPAY_API_KEY=
ABACATEPAY_WEBHOOK_SECRET=
ABACATEPAY_WEBHOOK_PUBLIC_KEY=
GOOGLE_CLIENT_ID=
GOOGLE_CLIENT_SECRET=

# Storage (MinIO in local development)
FILESYSTEM_DISK=s3
AWS_ENDPOINT=
AWS_BUCKET=
```
