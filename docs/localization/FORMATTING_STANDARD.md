# Formatting standard

| Value | Output |
|---|---|
| Date | `20/07/2026` |
| Time | `14:05` |
| Date and time | `20/07/2026 14:05` |
| Integer | `1.234.567` |
| Decimal | `1.234,56` |
| Currency | `Rp 1.500.000` |

Rules:

- Parse transport data before formatting it.
- Use Laravel's localization configuration and `CurrencyService` on the backend.
- Use the helpers in `src/config/localization.ts` on customer web.
- Use `intl` with the surface's centralized `id_ID` locale on Flutter.
- Do not use raw `toFixed`, `number_format`, string concatenation, or device-default date formatting for user-visible money and business dates when a shared formatter exists.
- Ratings, coordinates, percentages, and protocol values are not currencies and keep domain-appropriate precision.

## Freeze status

The centralized formatters implement this standard, but adoption is incomplete in legacy admin/seller Blade views, notification copy, customer-web product/checkout components, and Flutter wallet/date widgets. Those paths are tracked as engineering release blockers in `docs/release/LOCALIZATION_RELEASE_REPORT.md`; this document defines the target standard and must not be interpreted as repository-wide conformance evidence.
