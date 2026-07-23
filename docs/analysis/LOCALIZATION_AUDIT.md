# Localization audit

> Historical baseline from the pre-implementation audit. Sprint 1 implementation and current operating rules are documented in `docs/localization/`; do not use the gap table below as current configuration evidence.

| Surface | Shipped locales | Currency/time behavior | Indonesia gap |
|---|---|---|---|
| Backend | `en`, `es`, `fr`, `de`, `zh` | setting-driven currency/timezone; locale middleware; system config has India-oriented default timezone in `config/app.php` | Bahasa catalogue missing; IDR formatting policy needed |
| Customer web | `en`, `hi`, `ar` | settings currency plus many symbol concatenations, `toFixed`, browser/default or `en-US` date formatting | no `id`; no central formatting layer |
| Customer app | `ar`, `en`, `fr`, `gu`, `hi`, `te` | default currency fallback `₹`; `en_In` and `en_US` formatting paths | no `id`, IDR, or Asia/Jakarta |
| Seller app | `ar`, `en`, `hi` | backend settings with USD/$ fallback paths | no `id` |
| Rider app | `en`, `hi`, `fr`, `ar`, `te`, `gu` | backend-provided currency symbol | no `id` |

## Findings

The backend country seed already includes Indonesia with `ID`, `IDR`, `Rp`, and Jakarta timezones. That seed data does not configure the platform. Backend currency formatting commonly assumes two decimals; decide and test display/storage rules for zero-decimal IDR. Country, currency, language, and timezone must be changed through an explicit rollout plan rather than simply adding one translation file.

## Required future acceptance coverage

Locale selection/persistence, plural/message translation, Rp/IDR display on totals/refunds/wallets, date/time rendering in Asia/Jakarta, API serialization, payment amount units, generated Flutter l10n, RTL regression, and fallback behavior must be tested across all surfaces.
