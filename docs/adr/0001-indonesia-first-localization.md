# ADR 0001: Indonesia-first localization defaults

- Status: Accepted
- Date: 2026-07-21

## Context

Vendora ships as five independently deployable applications. Locale, timezone, currency, formatting, and phone defaults were historically fragmented and India-oriented, while backend settings already provided runtime overrides.

## Decision

Adopt the Indonesia profile documented in `docs/localization/LOCALIZATION_ARCHITECTURE.md`. Centralize defaults once per deployment boundary, retain backend settings and saved language preferences as overrides, and format only at presentation boundaries. Preserve API, database, payment, address, map, and delivery contracts.

## Consequences

- Fresh deployments consistently start in Bahasa Indonesia with IDR/Rp and Jakarta time.
- Existing customized deployments are not silently overwritten.
- Each application contains a small adapter because it must build and deploy independently.
- Translation catalog completeness and residual display formatting are enforceable quality concerns, not business-logic migrations.

