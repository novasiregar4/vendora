# Localization architecture

## Purpose

Vendora is Indonesia-first while retaining its existing multi-language and multi-country capabilities. Localization changes are display and configuration concerns; they do not change API field names, stored monetary values, payment semantics, routes, or database schemas.

## Canonical profile

| Setting | Default |
|---|---|
| Country | Indonesia (`ID`) |
| Language | Bahasa Indonesia (`id`, `id_ID`) |
| Timezone | `Asia/Jakarta` |
| Currency | `IDR` (`Rp`) |
| Phone prefix | `+62` |
| Date | `DD/MM/YYYY` |
| Time | 24-hour (`HH:mm`) |
| Decimal / thousands | `,` / `.` |

## Runtime ownership

- Laravel owns server defaults in `config/localization.php`. `config/app.php`, setting types/resources, currency formatting, and phone handling consume that configuration.
- Customer web owns its build-safe adapter in `src/config/localization.ts`. i18next, `Intl` formatters, SEO, settings fallbacks, and phone inputs consume it.
- Each independently deployable Flutter application owns one `lib/config/indonesia_localization.dart` adapter. Generated localization resources and user language persistence remain app-local.
- Persisted backend system settings override packaged defaults. A saved user language overrides the default language. Missing or invalid values fall back to the packaged Indonesia profile.

The small per-application adapters are deployment boundaries, not competing sources inside an application. Values must not be repeated in feature or business-logic modules.

## Data contracts

- API timestamps and decimal monetary payloads keep their current contracts.
- Currency localization happens after parsing, at presentation boundaries.
- UTC or offset-bearing timestamps are converted only for display.
- Payment-provider currency support remains provider configuration and is not inferred from UI locale.

## Translation fallback

Bahasa Indonesia is the default locale. Existing languages remain selectable. Missing Indonesian messages fall back to English so incomplete catalog entries never expose raw translation keys.

## Milestone 1 freeze assessment

The configuration architecture is accepted, but the release freeze is not approved. Central defaults and fallback adapters are present; repository-wide presentation adoption and executable regression evidence are incomplete. See `docs/release/LOCALIZATION_RELEASE_REPORT.md` for the authoritative assessment.
