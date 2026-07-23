# Upstream compatibility and extension strategy

## Safe extension points

- New Laravel services, requests, resources, events/listeners, policies, and additive migrations.
- Backend settings types/resources with additive optional fields.
- Customer web `SettingsContext`, `routes/api.ts` wrappers, Location boundary, gateway components, i18n resources.
- Flutter repositories, feature BLoCs, provider adapters, and generated l10n source ARBs.

## Risky files and domains

Large order/cart/dashboard/delivery services and controllers; route files; payment controllers; `AppServiceProvider`; foundational migrations; web `_app`, layouts, API type/client, checkout helpers; customer map/cart; rider tracking.

## Merge strategy

Because no upstream Git metadata is available, first obtain the authoritative repository and establish a branch/remote policy. Keep local changes small and additive, isolate vendor modifications in clearly named adapters/modules, avoid editing generated files, record patch rationale, and reapply changes as a series of independently testable commits. Prefer config/data extension over forks of core workflows.

## Upgrade strategy

Before framework/package upgrades, freeze and run API contract snapshots; build representative checkout, delivery, webhooks, and background-tracking flows; upgrade one application/runtime boundary at a time; then run device/browser/integration checks with real credentials in sandbox environments.
