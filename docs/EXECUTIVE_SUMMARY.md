# Executive summary

## Repository overview

Vendora is a five-application hyperlocal commerce system centered on a Laravel modular monolith. It includes a Next.js customer storefront and dedicated Flutter clients for customer, seller, and rider workflows. The workspace is a source distribution without Git metadata, CI, or container/deployment definitions.

## Architecture and dependency summary

The backend owns business state and exposes 935 registered routes across customer, admin, seller, rider, and operational surfaces. It has 99 models, 69 services, 208 migrations, events/listeners/observers, payment gateways, FCM, and configurable infrastructure. All clients depend on backend API and settings contracts. Mapping, payment, localization, and address behavior are cross-surface concerns.

## Feature coverage

Core commerce is implemented: identity, catalog, cart, order lifecycle, fulfilment, wallets/payments, notifications, seller/rider operations, subscriptions, advertising, and POS. Some paths remain configuration-dependent or partial, notably gateway activation, web SSR/export, client test coverage, and localization. Indonesia-specific capabilities are not implemented.

## Immediate priorities and risk assessment

1. **Critical:** investigate destructive operational web routes, unprotected test/refund routes, and three runtime `dd()` calls.
2. **High:** repair duplicate test helpers so backend tests run; establish reproducible mobile/web verification and lockfile policy.
3. **High:** protect payment, order/cart, delivery-zone, address, settings, and rider tracking contract changes with characterization tests.
4. **Medium:** resolve customer web SSR/export mode and centralize secrets/configuration.
5. **Medium:** reduce large service/client modules through adapters, not rewrites.

## Recommended Sprint 1

**Goal:** achieve a trustworthy, secure verification baseline without changing business scope.

- Validate and lock down operational/destructive routes and FCM/refund endpoints.
- Remove debug termination calls after route-level reproduction tests.
- Fix test-helper collision; run backend suite and record results.
- Add CI-capable build/analyze/test commands and dependency lock policy for all clients.
- Add API/settings/order/payment/address contract smoke tests.
- Inventory and restrict/rotate map/Firebase/payment credentials.

Estimated effort: 2–4 engineer-weeks, depending on environment access and test fixture repair. This is an estimate, not a schedule commitment.

## Indonesia migration readiness

Localization and basic IDR/timezone capability are feasible after formatting abstraction. OSM/Leaflet rendering is partly present. Nominatim customer-address replacement, Midtrans/Xendit, and Indonesian administrative addresses are high-complexity because they cross stable API, finance, and address contracts. Sequence stabilization first, then additive adapters and staged migration.

## Verification completed

Laravel route listing and environment inspection succeeded. The backend suite was attempted but blocked before execution by duplicate test helper declarations. Web and Flutter builds/tests were not run because dependencies/Flutter SDK were unavailable and web scripts mutate code. No production source changed.
